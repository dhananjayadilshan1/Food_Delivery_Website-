function selectOrder(element, orderId, orderNum, status, payment, rider, amount, date, statusClass) {
    // Update active state in sidebar
    document.querySelectorAll('.order-list-item').forEach(item => {
        item.classList.remove('active');
    });
    element.classList.add('active');
    
    // Update main details display
    const statusProgress = {
        'Pending': 20,
        'Preparing': 40,
        'Ready': 60,
        'Out for Delivery': 80,
        'Delivered': 100,
        'Cancelled': 100
    };
    
    const statusMap = {
        'Pending': '⏳',
        'Preparing': '👨‍🍳',
        'Ready': '✅',
        'Out for Delivery': '🏍️',
        'Delivered': '📦',
        'Cancelled': '❌'
    };
    
    document.querySelector('.order-id').textContent = 'ORDER #' + orderNum;
    document.querySelector('.order-header .user-info').innerHTML = '<span>📅</span>' + date;
    document.getElementById('detailAmount').textContent = 'Rs. ' + amount;
    document.getElementById('detailPayment').textContent = payment;
    document.getElementById('detailRider').textContent = rider === 'Not Assigned' ? 'Not Assigned Yet' : rider;
    
    // Update status badge
    const statusBadge = document.querySelector('.status-badge');
    statusBadge.innerHTML = '<span>' + (statusMap[status] || '📋') + '</span>' + status;
    statusBadge.className = 'status-badge status-' + status.toLowerCase().replace(/\s/g, '-');
    
    // Update progress bar
    document.getElementById('progressBar').style.width = (statusProgress[status] || 20) + '%';
    
    // Update progress steps
    const steps = ['Pending', 'Preparing', 'Ready', 'Out for Delivery', 'Delivered'];
    const stepIndex = steps.indexOf(status);
    document.querySelectorAll('.progress-step').forEach((step, idx) => {
        if (idx <= stepIndex) {
            step.classList.add('active');
        } else {
            step.classList.remove('active');
        }
    });
    
    // Update View Details button
    document.getElementById('viewDetailsBtn').onclick = function() {
        viewOrderDetails(orderId);
    };
}

function viewOrderDetails(orderId) {
    document.getElementById('modalBody').innerHTML = `
        <div style="text-align: center; padding: 60px 20px;">
            <div style="font-size: 48px; margin-bottom: 20px; opacity: 0.5;">⏳</div>
            <div style="color: var(--text-secondary); font-size: 16px;">Loading order details...</div>
        </div>
    `;
    document.getElementById('orderModal').classList.add('active');
    
    fetch('api/get_customer_order_details.php?order_id=' + encodeURIComponent(orderId))
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayOrderDetails(data.order, data.items);
            } else {
                document.getElementById('modalBody').innerHTML = `
                    <div style="text-align: center; padding: 40px 20px; color: var(--danger);">
                        <div style="font-size: 48px; margin-bottom: 20px;">❌</div>
                        <h3 style="color: var(--danger); margin-bottom: 10px;">Failed to load order details</h3>
                        <p>Please try again later.</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('modalBody').innerHTML = `
                <div style="text-align: center; padding: 40px 20px; color: var(--danger);">
                    <div style="font-size: 48px; margin-bottom: 20px;">⚠️</div>
                    <h3 style="color: var(--danger); margin-bottom: 10px;">Error loading order details</h3>
                    <p>Please check your connection and try again.</p>
                </div>
            `;
        });
}

function displayOrderDetails(order, items) {
    let itemsHtml = '';
    let total = 0;
    
    items.forEach(item => {
        const itemTotal = item.quantity * item.price;
        total += itemTotal;
        itemsHtml += `
            <tr>
                <td style="padding: 16px; border-bottom: 1px solid var(--border);">
                    <div style="font-weight: 600; color: var(--text-primary);">${escapeHtml(item.item_name)}</div>
                </td>
                <td style="padding: 16px; border-bottom: 1px solid var(--border); text-align: center; color: var(--text-primary); font-weight: 600;">
                    ${item.quantity}
                </td>
                <td style="padding: 16px; border-bottom: 1px solid var(--border); text-align: right; color: var(--text-secondary);">
                    Rs. ${parseFloat(item.price).toFixed(2)}
                </td>
                <td style="padding: 16px; border-bottom: 1px solid var(--border); text-align: right; font-weight: 700; color: var(--accent);">
                    Rs. ${itemTotal.toFixed(2)}
                </td>
            </tr>
        `;
    });
    
    const statusClass = getStatusBadgeClass(order.order_status);
    const statusIcon = getStatusIcon(order.order_status);
    
    document.getElementById('modalBody').innerHTML = `
        <div style="background: var(--light-bg); padding: 25px; border-radius: var(--radius-sm); margin-bottom: 30px; border: 1px solid var(--border);">
            <h3 style="margin-bottom: 20px; color: var(--text-primary); font-size: 18px; display: flex; align-items: center; gap: 10px;">
                <span>📋</span> Order Information
            </h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 5px; font-weight: 600;">Order ID</div>
                    <div style="font-weight: 700; color: var(--text-primary);">${escapeHtml(order.order_id)}</div>
                </div>
                <div>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 5px; font-weight: 600;">Order Date</div>
                    <div style="font-weight: 700; color: var(--text-primary);">${new Date(order.created_at).toLocaleString()}</div>
                </div>
                <div>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 5px; font-weight: 600;">Status</div>
                    <span class="status-badge ${statusClass}" style="margin: 0;">
                        <span>${statusIcon}</span> ${escapeHtml(order.order_status)}
                    </span>
                </div>
                <div>
                    <div style="font-size: 12px; color: var(--text-secondary); margin-bottom: 5px; font-weight: 600;">Payment Method</div>
                    <div style="font-weight: 700; color: var(--text-primary);">${escapeHtml(order.payment_method || 'N/A')}</div>
                </div>
            </div>
        </div>
        
        <h3 style="margin-bottom: 20px; color: var(--text-primary); font-size: 18px; display: flex; align-items: center; gap: 10px;">
            <span>🍕</span> Order Items
        </h3>
        <div style="border: 1px solid var(--border); border-radius: var(--radius-sm); overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: var(--primary); color: white;">
                        <th style="padding: 16px; text-align: left; font-weight: 600;">Item Name</th>
                        <th style="padding: 16px; text-align: center; font-weight: 600;">Quantity</th>
                        <th style="padding: 16px; text-align: right; font-weight: 600;">Unit Price</th>
                        <th style="padding: 16px; text-align: right; font-weight: 600;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    ${itemsHtml}
                </tbody>
                <tfoot>
                    <tr style="background: var(--light-bg);">
                        <td colspan="3" style="padding: 20px; text-align: right; font-weight: 700; color: var(--text-primary);">Total Amount:</td>
                        <td style="padding: 20px; text-align: right; color: var(--accent); font-size: 20px; font-weight: 800;">
                            Rs. ${total.toFixed(2)}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    `;
}

function closeOrderModal() {
    document.getElementById('orderModal').classList.remove('active');
}

function escapeHtml(text) {
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}

function getStatusBadgeClass(status) {
    const statusMap = {
        'Pending': 'status-pending',
        'Preparing': 'status-preparing',
        'Ready': 'status-ready',
        'Out for Delivery': 'status-delivering',
        'Delivered': 'status-delivered',
        'Cancelled': 'status-cancelled'
    };
    return statusMap[status] || 'status-pending';
}

function getStatusIcon(status) {
    const iconMap = {
        'Pending': '⏳',
        'Preparing': '👨‍🍳',
        'Ready': '✅',
        'Out for Delivery': '🏍️',
        'Delivered': '📦',
        'Cancelled': '❌'
    };
    return iconMap[status] || '📋';
}

// Close modal when clicking outside
document.getElementById('orderModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeOrderModal();
    }
});