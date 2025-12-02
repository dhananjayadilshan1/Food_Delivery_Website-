<?php


$stats = ['total_orders' => 0, 'pending_orders' => 0, 'active_riders' => 0, 'total_revenue' => 0, 'total_items' => 0];

if ($db) {
    $stmt = $db->query("SELECT COUNT(*) as count FROM orders");
    $stats['total_orders'] = $stmt->fetch()['count'];
    
    $stmt = $db->query("SELECT COUNT(*) as count FROM orders WHERE order_status = 'Pending'");
    $stats['pending_orders'] = $stmt->fetch()['count'];
    
    $stmt = $db->query("SELECT COUNT(*) as count FROM riders WHERE status = 'active'");
    $stats['active_riders'] = $stmt->fetch()['count'];
    
    $stmt = $db->query("SELECT COALESCE(SUM(total_amount), 0) as revenue FROM orders WHERE order_status = 'Delivered'");
    $stats['total_revenue'] = $stmt->fetch()['revenue'];
    
    $stmt = $db->query("SELECT COUNT(*) as count FROM items");
    $stats['total_items'] = $stmt->fetch()['count'];
    
    $categories = [];
    $stmt = $db->query("SELECT * FROM categories ORDER BY category_name");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $items = [];
    $stmt = $db->query("SELECT i.*, c.category_name FROM items i LEFT JOIN categories c ON i.category_id = c.category_id ORDER BY i.created_at DESC");
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $recent_orders = [];
    $stmt = $db->query("SELECT o.*, c.full_name as customer_name, c.contact_no as customer_contact, 
                        CONCAT(r.first_name, ' ', r.last_name) as rider_name 
                        FROM orders o 
                        LEFT JOIN customers c ON o.customer_id = c.customer_id 
                        LEFT JOIN riders r ON o.employee_id = r.employee_id 
                        ORDER BY o.created_at DESC LIMIT 100");
    $recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $riders = [];
    $stmt = $db->query("SELECT * FROM riders ORDER BY created_at DESC");
    $riders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $vehicles = [];
    $stmt = $db->query("SELECT * FROM vehicles ORDER BY created_at DESC");
    $vehicles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $active_riders = [];
    $stmt = $db->query("SELECT employee_id, first_name, last_name FROM riders WHERE status = 'active' ORDER BY first_name");
    $active_riders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Fetch contact messages
    $contact_messages = [];
    $stmt = $db->query("SELECT * FROM contacts ORDER BY created_at DESC");
    $contact_messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$database = new Database();
$newItemId = $database->generateID('ITM');
$newEmployeeId = $database->generateID('EMP');
$newVehicleId = $database->generateID('VEH');
?>

<!-- Pass PHP variables to JavaScript -->
<script>
    var newItemId = '<?php echo $newItemId; ?>';
</script>

<div class="admin-layout">
    <div class="admin-sidebar">
        <div class="sidebar-menu">
            <div class="menu-item active" onclick="showAdminSection('overview')">
                <span>📊</span> <span>Overview</span>
            </div>
            <div class="menu-item" onclick="showAdminSection('items')">
                <span>🍕</span> <span>Item Management</span>
            </div>
            <div class="menu-item" onclick="showAdminSection('orders')">
                <span>📦</span> <span>Order Management</span>
            </div>
            <div class="menu-item" onclick="showAdminSection('riders')">
                <span>🏍️</span> <span>Rider Management</span>
            </div>
            <div class="menu-item" onclick="showAdminSection('vehicles')">
                <span>🚗</span> <span>Vehicle Management</span>
            </div>
            <div class="menu-item" onclick="showAdminSection('contacts')">
                <span>📧</span> <span>Contact Messages</span>
            </div>
        </div>
    </div>
    
    <div class="admin-content">
        <!-- Overview Section -->
        <div id="overview-section" class="section-container active">
            <div class="page-title-section">
                <div class="page-title">📊 Dashboard Overview</div>
                <div class="page-subtitle">Monitor your food delivery business performance</div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div class="stat-label">Total Orders</div>
                    <div class="stat-value"><?php echo $stats['total_orders']; ?></div>
                    <div class="stat-footer">Pending: <?php echo $stats['pending_orders']; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🏍️</div>
                    <div class="stat-label">Active Riders</div>
                    <div class="stat-value"><?php echo $stats['active_riders']; ?></div>
                    <div class="stat-footer">Ready for delivery</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-label">Total Revenue</div>
                    <div class="stat-value">Rs. <?php echo number_format($stats['total_revenue'], 0); ?></div>
                    <div class="stat-footer">From delivered orders</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🍕</div>
                    <div class="stat-label">Menu Items</div>
                    <div class="stat-value"><?php echo $stats['total_items']; ?></div>
                    <div class="stat-footer">Available for order</div>
                </div>
            </div>
            
            <div class="scrollable-content">
                <div class="section-header">
                    <h2 class="section-title">Recent Orders</h2>
                </div>
                <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Rider</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $recent_orders_preview = array_slice($recent_orders, 0, 10);
                        foreach ($recent_orders_preview as $order): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($order['order_id']); ?></strong></td>
                                <td><?php echo htmlspecialchars($order['customer_name'] ?? 'N/A'); ?></td>
                                <td><strong>Rs. <?php echo number_format($order['total_amount'], 2); ?></strong></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($order['order_status']); ?>">
                                        <?php echo htmlspecialchars($order['order_status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($order['rider_name'] ?? 'Not Assigned'); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="viewOrderDetails('<?php echo $order['order_id']; ?>')">
                                        👁️ View
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
        
        <!-- Items Section -->
        <div id="items-section" class="section-container">
            <div class="page-title-section">
                <div class="page-title">🍕 Item Management</div>
                <div class="page-subtitle">Manage your menu items and food offerings</div>
            </div>
            
            <div class="scrollable-content">
                <div class="section-header">
                    <h2 class="section-title">Menu Items</h2>
                    <div class="header-controls" style="display:flex; gap:10px; align-items:center;">
                        <select id="adminCategoryFilter" class="form-control" onchange="filterAdminItems()" style="padding:8px; border-radius:6px; border:1px solid var(--border);">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['category_id']; ?>"><?php echo htmlspecialchars($cat['category_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-primary" onclick="openItemModal('add')">➕ Add New Item</button>
                    </div>
                </div>
                <div class="items-grid">
                    <?php foreach ($items as $item): ?>
                        <div class="item-card" data-category-id="<?php echo $item['category_id'] ?? ''; ?>" data-category-name="<?php echo htmlspecialchars($item['category_name'] ?? ''); ?>">
                            <?php if (!empty($item['item_image']) && file_exists($item['item_image'])): ?>
                                <img src="<?php echo htmlspecialchars($item['item_image']); ?>" class="item-image" alt="<?php echo htmlspecialchars($item['item_name']); ?>">
                            <?php else: ?>
                                <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&h=300&fit=crop" class="item-image" alt="Food">
                            <?php endif; ?>
                            <div class="item-body">
                                <h3 class="item-name"><?php echo htmlspecialchars($item['item_name']); ?></h3>
                                <div class="item-category">🏷️ <?php echo htmlspecialchars($item['category_name'] ?? 'No Category'); ?></div>
                                <div class="item-footer">
                                    <div class="item-price">Rs. <?php echo number_format($item['price'], 2); ?></div>
                                    <div class="item-actions-btn">
                                        <button class="btn btn-sm btn-primary" onclick='editItem(<?php echo json_encode($item); ?>)'>✏️ Edit</button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteItem('<?php echo $item['item_id']; ?>')">🗑️</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Orders Section -->
        <div id="orders-section" class="section-container">
            <div class="page-title-section">
                <div class="page-title">📦 Order Management</div>
                <div class="page-subtitle">Track and manage customer orders</div>
            </div>
            
            <div class="scrollable-content">
                <div class="section-header">
                    <h2 class="section-title">All Orders</h2>
                </div>
                <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Rider</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($order['order_id']); ?></strong></td>
                                <td><?php echo htmlspecialchars($order['customer_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($order['customer_contact'] ?? 'N/A'); ?></td>
                                <td><strong>Rs. <?php echo number_format($order['total_amount'], 2); ?></strong></td>
                                <td>
                                    <span class="status-badge status-<?php echo strtolower($order['order_status']); ?>">
                                        <?php echo htmlspecialchars($order['order_status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($order['rider_name'] ?? 'Not Assigned'); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="viewOrderDetails('<?php echo $order['order_id']; ?>')">
                                        👁️ View
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
        
        <!-- Riders Section -->
        <div id="riders-section" class="section-container">
            <div class="page-title-section">
                <div class="page-title">🏍️ Rider Management</div>
                <div class="page-subtitle">Manage your delivery riders and staff</div>
            </div>
            
            <div class="scrollable-content">
                <div class="section-header">
                    <h2 class="section-title">Delivery Riders</h2>
                    <button class="btn btn-primary" onclick="openRiderModal()">➕ Add New Rider</button>
                </div>
                <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>License No</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riders as $rider): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($rider['employee_id']); ?></td>
                                <td><?php echo htmlspecialchars($rider['first_name'] . ' ' . $rider['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($rider['contact_no'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($rider['license_no'] ?? 'N/A'); ?></td>
                                <td><span class="status-badge status-<?php echo $rider['status'] == 'active' ? 'confirmed' : 'pending'; ?>"><?php echo strtoupper($rider['status']); ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-danger" onclick="deleteRider('<?php echo $rider['employee_id']; ?>')">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
        
        <!-- Vehicles Section -->
        <div id="vehicles-section" class="section-container">
            <div class="page-title-section">
                <div class="page-title">🚗 Vehicle Management</div>
                <div class="page-subtitle">Manage delivery vehicles and assignments</div>
            </div>
            
            <div class="scrollable-content">
                <div class="section-header">
                    <h2 class="section-title">Delivery Vehicles</h2>
                    <button class="btn btn-primary" onclick="openVehicleModal()">➕ Add New Vehicle</button>
                </div>
                <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Vehicle ID</th>
                            <th>Registration No</th>
                            <th>Type</th>
                            <th>Assigned Rider</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($vehicles as $vehicle): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($vehicle['vehicle_id']); ?></td>
                                <td><?php echo htmlspecialchars($vehicle['vehicle_no']); ?></td>
                                <td><?php echo htmlspecialchars($vehicle['vehicle_type']); ?></td>
                                <td><?php echo htmlspecialchars($vehicle['assigned_rider'] ?? 'Not Assigned'); ?></td>
                                <td><span class="status-badge status-confirmed"><?php echo strtoupper($vehicle['status']); ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-danger" onclick="deleteVehicle('<?php echo $vehicle['vehicle_id']; ?>')">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <!-- Contact Messages Section -->
        <div id="contacts-section" class="section-container">
            <div class="page-title-section">
                <div class="page-title">📧 Contact Messages</div>
                <div class="page-subtitle">View and manage customer inquiries and feedback</div>
            </div>
            
            <div class="scrollable-content">
                <div class="section-header">
                    <h2 class="section-title">Customer Messages</h2>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($contact_messages)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px; color: #999;">
                                    📭 No contact messages yet
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($contact_messages as $message): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($message['id']); ?></td>
                                    <td><?php echo htmlspecialchars($message['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($message['email']); ?></td>
                                    <td><strong><?php echo htmlspecialchars($message['subject']); ?></strong></td>
                                    <td>
                                        <div style="max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <?php echo htmlspecialchars($message['message']); ?>
                                        </div>
                                    </td>
                                    <td><?php echo date('M d, Y H:i', strtotime($message['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info" onclick="viewContactMessage(<?php echo htmlspecialchars(json_encode($message)); ?>)">
                                            👁️ View
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteContactMessage('<?php echo $message['id']; ?>')">
                                            🗑️
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Item Modal -->
<div class="modal" id="itemModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeItemModal()">×</button>
        <h2 class="modal-header" id="itemModalTitle">Add New Item</h2>
        <form action="api/save_item.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="item_id" id="item_id" value="">
            <input type="hidden" name="action" id="item_action" value="add">
            <div class="form-grid">
                <div class="form-group form-group-full">
                    <label>Item Image</label>
                    <input type="file" name="item_image" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Item Name *</label>
                    <input type="text" name="item_name" id="item_name" required>
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category_id" id="category_id" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['category_id']; ?>"><?php echo htmlspecialchars($category['category_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Price (Rs.) *</label>
                    <input type="number" name="price" id="price" step="0.01" min="0" required>
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" id="status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="form-group form-group-full">
                    <label>Description</label>
                    <textarea name="description" id="description" rows="4"></textarea>
                </div>
                <div class="form-group-full" style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-danger" onclick="closeItemModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">💾 Save Item</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Rider Modal -->
<div class="modal" id="riderModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeRiderModal()">×</button>
        <h2 class="modal-header">Add New Rider</h2>
        <form action="api/register_rider.php" method="POST">
            <div class="form-grid">
                <div class="form-group"><label>Employee ID</label><input type="text" name="employee_id" value="<?php echo $newEmployeeId; ?>" readonly></div>
                <div class="form-group"><label>First Name *</label><input type="text" name="first_name" required></div>
                <div class="form-group"><label>Middle Name</label><input type="text" name="middle_name"></div>
                <div class="form-group"><label>Last Name *</label><input type="text" name="last_name" required></div>
                <div class="form-group"><label>Date of Birth</label><input type="date" name="dob"></div>
                <div class="form-group"><label>Contact No</label><input type="tel" name="contact_no"></div>
                <div class="form-group"><label>License No</label><input type="text" name="license_no"></div>
                <div class="form-group"><label>Status</label><select name="status"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
                <div class="form-group-full" style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-danger" onclick="closeRiderModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">💾 Save Rider</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Vehicle Modal -->
<div class="modal" id="vehicleModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeVehicleModal()">×</button>
        <h2 class="modal-header">Add New Vehicle</h2>
        <form action="api/register_vehicle.php" method="POST">
            <div class="form-grid">
                <div class="form-group"><label>Vehicle ID</label><input type="text" name="vehicle_id" value="<?php echo $newVehicleId; ?>" readonly></div>
                <div class="form-group"><label>Vehicle No *</label><input type="text" name="vehicle_no" required></div>
                <div class="form-group"><label>Type *</label><select name="vehicle_type" required><option value="">Select type...</option><option value="Bike">Bike</option><option value="Car">Car</option><option value="Van">Van</option></select></div>
                <div class="form-group"><label>Assign Rider</label><select name="assigned_rider"><option value="">Select rider...</option><?php foreach ($active_riders as $rider): ?><option value="<?php echo $rider['employee_id']; ?>"><?php echo $rider['employee_id'] . ' - ' . $rider['first_name'] . ' ' . $rider['last_name']; ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label>Status</label><select name="status"><option value="active">Active</option><option value="maintenance">Maintenance</option></select></div>
                <div class="form-group-full" style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-danger" onclick="closeVehicleModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">💾 Save Vehicle</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Order Details Modal -->
<div class="modal" id="orderDetailsModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeOrderDetailsModal()">×</button>
        <h2 class="modal-header">📦 Order Details</h2>
        <div id="orderDetailsContent">
            <div style="text-align: center; padding: 40px;">
                <div style="font-size: 48px; margin-bottom: 15px;">⏳</div>
                <p style="color: var(--text-secondary);">Loading order details...</p>
            </div>
        </div>
    </div>
</div>

<!-- Contact Message Modal -->
<div class="modal" id="contactMessageModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeContactMessageModal()">×</button>
        <h2 class="modal-header">📧 Contact Message Details</h2>
        <div id="contactMessageContent">
            <div style="padding: 20px;">
                <div class="form-grid">
                    <div class="form-group">
                        <label><strong>Name:</strong></label>
                        <p id="contact-name"></p>
                    </div>
                    <div class="form-group">
                        <label><strong>Email:</strong></label>
                        <p id="contact-email"></p>
                    </div>
                    <div class="form-group form-group-full">
                        <label><strong>Subject:</strong></label>
                        <p id="contact-subject"></p>
                    </div>
                    <div class="form-group form-group-full">
                        <label><strong>Message:</strong></label>
                        <p id="contact-message" style="white-space: pre-wrap; background: #f5f5f5; padding: 15px; border-radius: 8px;"></p>
                    </div>
                    <div class="form-group form-group-full">
                        <label><strong>Date:</strong></label>
                        <p id="contact-date"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Contact message functions
function viewContactMessage(message) {
    document.getElementById('contact-name').textContent = message.full_name;
    document.getElementById('contact-email').textContent = message.email;
    document.getElementById('contact-subject').textContent = message.subject;
    document.getElementById('contact-message').textContent = message.message;
    document.getElementById('contact-date').textContent = new Date(message.created_at).toLocaleString();
    document.getElementById('contactMessageModal').classList.add('active');
}

function closeContactMessageModal() {
    document.getElementById('contactMessageModal').classList.remove('active');
}

function deleteContactMessage(id) {
    if (confirm('Are you sure you want to delete this message?')) {
        window.location.href = 'api/delete_contact.php?id=' + id;
    }
}
</script>