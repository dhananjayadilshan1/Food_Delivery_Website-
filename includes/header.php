<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Hub - Food Delivery System</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/auth.css">
    <link rel="stylesheet" href="assets/css/home.css">
    <link rel="stylesheet" href="assets/css/items.css">
    <link rel="stylesheet" href="assets/css/place_order.css">
    <link rel="stylesheet" href="assets/css/order_details.css">
    <link rel="stylesheet" href="assets/css/payments.css">
    <link rel="stylesheet" href="assets/css/admin_dashboard.css">
    <link rel="stylesheet" href="assets/css/contact.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-brand">
                <img src="includes/image/logo.png" alt="Food Hub Logo" style="height: 80px; width: auto;">
            </a>

            <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">☰</button>

            <ul class="nav-menu" id="navMenu">
                <li><a href="?page=home" class="nav-link <?php echo $page === 'home' ? 'active' : ''; ?>">Home</a></li>
                <li><a href="?page=items" class="nav-link <?php echo $page === 'items' ? 'active' : ''; ?>">Menu</a></li>
                <li><a href="?page=contact" class="nav-link <?php echo $page === 'contact' ? 'active' : ''; ?>">Contact</a></li>

                <?php if (isset($_SESSION['customer_id'])): ?>
                    <li><a href="?page=order_details" class="nav-link <?php echo $page === 'order_details' ? 'active' : ''; ?>">My Orders</a></li>
                    <li>
                        <div class="nav-user">
                            <span class="nav-user-name">👤 <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Customer'); ?></span>
                            <a href="?logout=1" class="nav-logout">Logout</a>
                        </div>
                    </li>
                <?php elseif (isset($_SESSION['admin_id'])): ?>
                    <li><a href="?page=admin" class="nav-link <?php echo $page === 'admin' ? 'active' : ''; ?>">Admin Panel</a></li>
                    <li>
                        <div class="nav-user">
                            <span class="nav-user-name">👤 <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
                            <a href="?logout=1" class="nav-logout">Logout</a>
                        </div>
                    </li>
                <?php else: ?>
                    <li><a href="?page=auth" class="nav-link <?php echo $page === 'auth' ? 'active' : ''; ?>">Login / Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Alert Messages -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            ✅ <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            ❌ <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="main-content">