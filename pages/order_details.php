<?php

$orders = [];
if ($db) {
    if (isset($_SESSION['customer_id'])) {
        $stmt = $db->prepare("
            SELECT o.*, c.full_name as customer_name, c.customer_id,
                   CONCAT(r.first_name, ' ', r.last_name) as rider_name
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.customer_id
            LEFT JOIN riders r ON o.employee_id = r.employee_id
            WHERE o.customer_id = :customer_id
            ORDER BY o.created_at DESC
        ");
        $stmt->execute(['customer_id' => $_SESSION['customer_id']]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

function getStatusBadgeClass($status) {
    $statusMap = [
        'Pending' => 'status-pending',
        'Preparing' => 'status-preparing',
        'Ready' => 'status-ready',
        'Out for Delivery' => 'status-delivering',
        'Delivered' => 'status-delivered',
        'Cancelled' => 'status-cancelled'
    ];
    return $statusMap[$status] ?? 'status-pending';
}

function getStatusIcon($status) {
    $iconMap = [
        'Pending' => '⏳',
        'Preparing' => '👨‍🍳',
        'Ready' => '✅',
        'Out for Delivery' => '🏍️',
        'Delivered' => '📦',
        'Cancelled' => '❌'
    ];
    return $iconMap[$status] ?? '📋';
}
?>

<div class="order-dashboard">
    <div class="page-header">
        <h1 class="page-title">📦 Order History</h1>
        <p class="page-subtitle">Track and manage your food delivery orders</p>
    </div>
    
    <?php if (!empty($orders)): ?>
    <div class="orders-stats">
        <div class="stat-card">
            <div class="stat-number"><?php echo count($orders); ?></div>
            <div class="stat-label">Total Orders</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">
                <?php 
                $delivered = array_filter($orders, function($order) {
                    return $order['order_status'] === 'Delivered';
                });
                echo count($delivered);
                ?>
            </div>
            <div class="stat-label">Delivered</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">
                <?php 
                $active = array_filter($orders, function($order) {
                    return in_array($order['order_status'], ['Pending', 'Preparing', 'Ready', 'Out for Delivery']);
                });
                echo count($active);
                ?>
            </div>
            <div class="stat-label">Active Orders</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">
                Rs. <?php 
                $totalSpent = array_sum(array_column($orders, 'total_amount'));
                echo number_format($totalSpent, 0);
                ?>
            </div>
            <div class="stat-label">Total Spent</div>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (empty($orders)): ?>
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <h3>No Orders Yet</h3>
            <p>You haven't placed any orders yet. Start by browsing our delicious menu and place your first order!</p>
            <a href="?page=items" class="btn-browse">
                <span>🍽️</span> Browse Menu
            </a>
        </div>
    <?php else: ?>
        <div class="orders-container">
            <!-- Sidebar: Orders List -->
            <div class="orders-sidebar">
                <h3 style="margin-bottom: 15px; color: var(--text-primary); font-size: 16px; font-weight: 700;">📋 Your Orders</h3>
                <div class="orders-list">
                    <?php foreach ($orders as $idx => $order): ?>
                        <div class="order-list-item <?php echo $idx === 0 ? 'active' : ''; ?>" onclick="selectOrder(this, '<?php echo htmlspecialchars($order['order_id']); ?>', '<?php echo htmlspecialchars($order['order_id']); ?>', '<?php echo htmlspecialchars($order['order_status']); ?>', '<?php echo htmlspecialchars($order['payment_method'] ?? 'Not Set'); ?>', '<?php echo htmlspecialchars($order['rider_name'] ?? 'Not Assigned'); ?>', '<?php echo number_format($order['total_amount'], 2); ?>', '<?php echo date('M d, Y', strtotime($order['created_at'])); ?>', '<?php echo htmlspecialchars($order['order_status']); ?>')">
                            <div class="order-list-id">Order #<?php echo htmlspecialchars($order['order_id']); ?></div>
                            <div class="order-list-date"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></div>
                            <div class="order-list-amount">Rs. <?php echo number_format($order['total_amount'], 2); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Main: Order Details -->
            <div class="orders-main" id="ordersMain">
                <?php $firstOrder = reset($orders); ?>
                <div class="order-header">
                    <div>
                        <div class="order-id">ORDER #<?php echo htmlspecialchars($firstOrder['order_id']); ?></div>
                        <div class="user-info">
                            <span>📅</span>
                            <?php echo date('M d, Y - h:i A', strtotime($firstOrder['created_at'])); ?>
                        </div>
                        <?php if ($firstOrder['customer_name']): ?>
                            <div class="user-info">
                                <span>👤</span>
                                <?php echo htmlspecialchars($firstOrder['customer_name']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <span class="status-badge <?php echo getStatusBadgeClass($firstOrder['order_status']); ?>">
                            <span><?php echo getStatusIcon($firstOrder['order_status']); ?></span>
                            <?php echo htmlspecialchars($firstOrder['order_status']); ?>
                        </span>
                    </div>
                </div>
                
                <div class="order-details">
                    <div class="detail-group">
                        <div class="detail-label">Total Amount</div>
                        <div class="detail-value">
                            <span>💰</span>
                            <span id="detailAmount">Rs. <?php echo number_format($firstOrder['total_amount'], 2); ?></span>
                        </div>
                    </div>
                    
                    <div class="detail-group">
                        <div class="detail-label">Payment Method</div>
                        <div class="detail-value">
                            <span>💳</span>
                            <span id="detailPayment"><?php echo htmlspecialchars($firstOrder['payment_method'] ?? 'Not Set'); ?></span>
                        </div>
                    </div>
                    
                    <div class="detail-group">
                        <div class="detail-label">Delivery Rider</div>
                        <div class="detail-value">
                            <span>🏍️</span>
                            <span id="detailRider"><?php echo htmlspecialchars($firstOrder['rider_name'] ?? 'Not Assigned Yet'); ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="order-timeline">
                    <div class="timeline-title">
                        <span>📍</span> Order Progress
                    </div>
                    <div class="progress-container">
                        <div class="progress-bar" id="progressBar" style="width: <?php 
                            $statusProgress = [
                                'Pending' => 20,
                                'Preparing' => 40,
                                'Ready' => 60,
                                'Out for Delivery' => 80,
                                'Delivered' => 100,
                                'Cancelled' => 100
                            ];
                            echo $statusProgress[$firstOrder['order_status']] ?? 20;
                        ?>%"></div>
                        <div class="progress-steps" id="progressSteps">
                            <?php
                            $steps = ['Pending', 'Preparing', 'Ready', 'Out for Delivery', 'Delivered'];
                            $currentStatus = $firstOrder['order_status'];
                            foreach ($steps as $step) {
                                $isActive = array_search($step, $steps) <= array_search($currentStatus, $steps);
                                echo '<div class="progress-step ' . ($isActive ? 'active' : '') . '">';
                                echo '<div class="step-dot"></div>';
                                echo '<div class="step-label">' . $step . '</div>';
                                echo '</div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
                
                <button class="view-details-btn" id="viewDetailsBtn" onclick="viewOrderDetails('<?php echo htmlspecialchars($firstOrder['order_id']); ?>')">
                    <span>👁️</span> View Full Details
                </button>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Order Details Modal -->
<div class="order-modal" id="orderModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeOrderModal()">×</button>
        <h2 class="modal-header" id="modalTitle">
            <span>📦</span> Order Details
        </h2>
        <div id="modalBody"></div>
    </div>
</div>