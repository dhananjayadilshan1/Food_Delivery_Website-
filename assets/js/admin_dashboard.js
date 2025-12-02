// Show different admin sections
function showAdminSection(sectionId) {
    document.querySelectorAll('.section-container').forEach(section => section.classList.remove('active'));
    document.querySelectorAll('.menu-item').forEach(item => item.classList.remove('active'));
    document.getElementById(sectionId + '-section').classList.add('active');
    event.target.closest('.menu-item').classList.add('active');
    
    // Scroll to top when switching sections
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Item Modal Functions
function openItemModal(action, itemData = null) {
    const modal = document.getElementById('itemModal');
    const title = document.getElementById('itemModalTitle');
    if (action === 'add') {
        title.textContent = 'Add New Item';
        document.getElementById('item_action').value = 'add';
        document.getElementById('item_id').value = '<?php echo $newItemId; ?>';
        document.getElementById('item_name').value = '';
        document.getElementById('price').value = '';
        document.getElementById('description').value = '';
        document.getElementById('category_id').value = '';
        document.getElementById('status').value = 'active';
    }
    modal.classList.add('active');
}

function closeItemModal() { 
    document.getElementById('itemModal').classList.remove('active'); 
}

function editItem(itemData) {
    document.getElementById('itemModalTitle').textContent = 'Edit Item';
    document.getElementById('item_action').value = 'edit';
    document.getElementById('item_id').value = itemData.item_id;
    document.getElementById('item_name').value = itemData.item_name;
    document.getElementById('price').value = itemData.price;
    document.getElementById('description').value = itemData.description || '';
    document.getElementById('category_id').value = itemData.category_id || '';
    document.getElementById('status').value = itemData.status || 'active';
    document.getElementById('itemModal').classList.add('active');
}

function deleteItem(itemId) {
    if (confirm('Are you sure you want to delete this item?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'api/delete_item.php';
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'item_id';
        input.value = itemId;
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}

// Rider Modal Functions
function openRiderModal() { 
    document.getElementById('riderModal').classList.add('active'); 
}

function closeRiderModal() { 
    document.getElementById('riderModal').classList.remove('active'); 
}

function deleteRider(employeeId) {
    if (confirm('Are you sure you want to delete this rider?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'api/delete_rider.php';
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'employee_id';
        input.value = employeeId;
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}

// Vehicle Modal Functions
function openVehicleModal() { 
    document.getElementById('vehicleModal').classList.add('active'); 
}

function closeVehicleModal() { 
    document.getElementById('vehicleModal').classList.remove('active'); 
}

function deleteVehicle(vehicleId) {
    if (confirm('Are you sure you want to delete this vehicle?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'api/delete_vehicle.php';
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'vehicle_id';
        input.value = vehicleId;
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}

// Order Details Functions
function viewOrderDetails(orderId) {
    document.getElementById('orderDetailsModal').classList.add('active');
    document.getElementById('orderDetailsContent').innerHTML = `
        <div style="text-align: center; padding: 40px;">
            <div style="font-size: 48px; margin-bottom: 15px;">⏳</div>
            <p style="color: var(--text-secondary);">Loading order details...</p>
        </div>
    `;
    
    fetch('api/get_order_details.php?order_id=' + encodeURIComponent(orderId))
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayOrderDetails(data.order, data.items, data.availableRiders);
            } else {
                document.getElementById('orderDetailsContent').innerHTML = `
                    <div style="text-align: center; padding: 40px; color: var(--danger);">
                        <div style="font-size: 48px; margin-bottom: 15px;">❌</div>
                        <h3>Failed to load order details</h3>
                        <p>${data.message || 'Please try again later.'}</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('orderDetailsContent').innerHTML = `
                <div style="text-align: center; padding: 40px; color: var(--danger);">
                    <div style="font-size: 48px; margin-bottom: 15px;">⚠️</div>
                    <h3>Error loading order details</h3>
                    <p>Please check your connection and try again.</p>
                </div>
            `;
        });
}

function displayOrderDetails(order, items, availableRiders) {
    let itemsHtml = '';
    let total = 0;
    
    items.forEach(item => {
        const itemTotal = item.quantity * item.price;
        total += itemTotal;
        itemsHtml += `
            <tr>
                <td>${escapeHtml(item.item_name)}</td>
                <td style="text-align: center;">${item.quantity}</td>
                <td style="text-align: right;">Rs. ${parseFloat(item.price).toFixed(2)}</td>
                <td style="text-align: right; font-weight: 700; color: var(--accent);">Rs. ${itemTotal.toFixed(2)}</td>
            </tr>
        `;
    });
    
    let ridersOptionsHtml = '<option value="">Select a rider...</option>';
    availableRiders.forEach(rider => {
        const selected = order.employee_id === rider.employee_id ? 'selected' : '';
        ridersOptionsHtml += `
            <option value="${rider.employee_id}" ${selected}>
                ${rider.first_name} ${rider.last_name} ${rider.vehicle_no ? '(' + rider.vehicle_type + ' - ' + rider.vehicle_no + ')' : '(No Vehicle)'}
            </option>
        `;
    });
    
    const statusOptions = ['Pending', 'Confirmed', 'Preparing', 'Ready', 'Out for Delivery', 'Delivered'];
    let statusSelectHtml = '';
    statusOptions.forEach(status => {
        const selected = order.order_status === status ? 'selected' : '';
        statusSelectHtml += `<option value="${status}" ${selected}>${status}</option>`;
    });
    
    document.getElementById('orderDetailsContent').innerHTML = `
        <div class="order-details-section">
            <h3>📋 Order Information</h3>
            <div class="order-info-grid">
                <div class="order-info-item">
                    <div class="order-info-label">Order ID</div>
                    <div class="order-info-value">${escapeHtml(order.order_id)}</div>
                </div>
                <div class="order-info-item">
                    <div class="order-info-label">Order Date</div>
                    <div class="order-info-value">${new Date(order.created_at).toLocaleString()}</div>
                </div>
                <div class="order-info-item">
                    <div class="order-info-label">Customer Name</div>
                    <div class="order-info-value">${escapeHtml(order.customer_name || 'N/A')}</div>
                </div>
                <div class="order-info-item">
                    <div class="order-info-label">Contact</div>
                    <div class="order-info-value">${escapeHtml(order.customer_contact || 'N/A')}</div>
                </div>
                <div class="order-info-item">
                    <div class="order-info-label">Payment Method</div>
                    <div class="order-info-value">${escapeHtml(order.payment_method || 'Not Set')}</div>
                </div>
                <div class="order-info-item">
                    <div class="order-info-label">Current Status</div>
                    <div class="order-info-value">
                        <span class="status-badge status-${order.order_status.toLowerCase()}">${escapeHtml(order.order_status)}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="order-details-section">
            <h3>🏠 Delivery Address</h3>
            <div style="background: #FFF8E7; padding: 15px; border-radius: 8px; border: 1px solid var(--border);">
                <p style="margin-bottom: 5px;"><strong>Location:</strong> ${escapeHtml(order.location_no || 'N/A')}, ${escapeHtml(order.lane || 'N/A')}</p>
                <p style="margin-bottom: 5px;"><strong>Street:</strong> ${escapeHtml(order.street || 'N/A')}</p>
                <p><strong>City:</strong> ${escapeHtml(order.city || 'N/A')}</p>
            </div>
        </div>
        
        <div class="order-details-section">
            <h3>🍕 Order Items</h3>
            <table class="order-items-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th style="text-align: center;">Quantity</th>
                        <th style="text-align: right;">Unit Price</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    ${itemsHtml}
                </tbody>
                <tfoot>
                    <tr class="order-total-row">
                        <td colspan="3" style="text-align: right; padding: 15px;"><strong>Total Amount:</strong></td>
                        <td style="text-align: right; font-size: 20px; padding: 15px;"><strong>Rs. ${total.toFixed(2)}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="order-details-section">
            <h3>🏍️ Rider Assignment & Status Update</h3>
            <div class="rider-assignment-section">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Update Order Status</label>
                    <select id="orderStatus" class="form-control" style="width: 100%; padding: 12px; border: 2px solid var(--primary); border-radius: 6px;">
                        ${statusSelectHtml}
                    </select>
                </div>
                <div class="rider-select-group">
                    <div class="form-group" style="flex: 1; margin: 0;">
                        <label>Assign Rider</label>
                        <select id="riderSelect" style="width: 100%; padding: 12px; border: 2px solid var(--primary); border-radius: 6px;">
                            ${ridersOptionsHtml}
                        </select>
                    </div>
                    <button class="btn btn-success" onclick="assignRiderToOrder('${order.order_id}')">
                        ✅ Update Order
                    </button>
                </div>
                ${order.rider_name ? `
                    <div style="margin-top: 15px; padding: 12px; background: white; border-radius: 6px; border: 1px solid var(--border);">
                        <strong>Current Rider:</strong> ${escapeHtml(order.rider_name)}<br>
                        <strong>Contact:</strong> ${escapeHtml(order.rider_contact || 'N/A')}<br>
                        <strong>Vehicle:</strong> ${escapeHtml(order.vehicle_type || 'N/A')} - ${escapeHtml(order.vehicle_no || 'N/A')}
                    </div>
                ` : ''}
            </div>
        </div>
    `;
}

function assignRiderToOrder(orderId) {
    const riderId = document.getElementById('riderSelect').value;
    const orderStatus = document.getElementById('orderStatus').value;
    
    if (!riderId) {
        alert('Please select a rider');
        return;
    }
    
    const formData = new FormData();
    formData.append('order_id', orderId);
    formData.append('rider_id', riderId);
    formData.append('order_status', orderStatus);
    
    fetch('api/assign_rider.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ Order updated successfully!');
            closeOrderDetailsModal();
            location.reload();
        } else {
            alert('❌ Failed to update order: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('❌ An error occurred while updating the order');
    });
}

function closeOrderDetailsModal() {
    document.getElementById('orderDetailsModal').classList.remove('active');
}

// Utility function to escape HTML
function escapeHtml(text) {
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('active');
    }
}

// Admin Items filtering
function filterAdminItems() {
    const select = document.getElementById('adminCategoryFilter');
    if (!select) return;
    const selected = select.value;
    const cards = document.querySelectorAll('.items-grid .item-card');
    let visible = 0;
    cards.forEach(card => {
        const cardCat = card.dataset.categoryId || '';
        if (!selected || selected === cardCat) {
            card.style.display = '';
            visible++;
        } else {
            card.style.display = 'none';
        }
    });
    // optionally show a 'no items' message
    const itemsGrid = document.querySelector('.items-grid');
    if (itemsGrid) {
        let emptyMsg = itemsGrid.querySelector('.admin-filter-empty');
        if (visible === 0) {
            if (!emptyMsg) {
                emptyMsg = document.createElement('div');
                emptyMsg.className = 'admin-filter-empty';
                emptyMsg.style.cssText = 'grid-column: 1/-1; text-align:center; padding:40px; color:var(--text-secondary);';
                emptyMsg.textContent = 'No items match the selected category.';
                itemsGrid.appendChild(emptyMsg);
            }
        } else {
            if (emptyMsg) emptyMsg.remove();
        }
    }
}

// wire up category filter on page load (if present)
document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('adminCategoryFilter');
    if (select) {
        select.addEventListener('change', filterAdminItems);
        // run once to apply default filter
        filterAdminItems();
    }
});