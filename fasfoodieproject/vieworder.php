<?php
// Database connection
$servername = "localhost";
$username = "root"; 
$password = 'Mim@12345'; 
$dbname = "fasfoodie";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get order ID from URL
$order_id = $_GET['id'] ?? 0;

// Fetch order details
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    die("Order not found");
}

// Decode order items as associative array
$order_items = json_decode($order['order_items'], true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAS FOODIE</title>
    <link rel="icon" type="image/jpg" href="Images/fasfoodie.jpg">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --logo-orange: #ff8b00;
            --logo-gray: #727272;
            --logo-text: #723d2f;
            --logo-bg: #fffbf5;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--logo-bg);
            padding-top: 80px;
        }
        
        /* Header Styles */
        header {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            padding: 10px 0;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
            height: 80px;
        }
        
        .logo-img {
            height: 60px;
            width: auto;
            max-width: 100%;
        }
        
        .mobile-logo-img {
            height: 50px;
            width: auto;
            max-width: 100%;
        }
        
        .nav-link {
            color: #333;
            font-weight: 500;
            margin: 0 10px;
            position: relative;
        }
        
        .nav-link:hover {
            color: var(--logo-orange);
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: var(--logo-orange);
            transition: width 0.3s;
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .dashboard-btn {
            background-color: var(--logo-orange);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }
        
        .dashboard-btn:hover {
            background-color: #e07d00;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 139, 0, 0.3);
        }
        
        .dashboard-btn i {
            margin-right: 8px;
        }

        /* Order Details Styles */
        .order-details-container {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }
        
        .order-header {
            background-color: var(--logo-orange);
            color: white;
            padding: 20px;
        }
        
        .order-body {
            padding: 30px;
        }
        
        .customer-info, .order-summary {
            margin-bottom: 30px;
        }
        
        .info-label {
            font-weight: 500;
            color: var(--logo-text);
        }
        
        .order-items {
            margin-bottom: 20px;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .order-total {
            font-weight: bold;
            font-size: 1.1rem;
            color: var(--logo-orange);
            border-top: 1px solid #ddd;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .status-delivered {
            background-color: #d4edda;
            color: #155724;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .btn-back {
            background-color: var(--logo-orange);
            border-color: var(--logo-orange);
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-back:hover {
            background-color: #e07d00;
            border-color: #e07d00;
            transform: translateY(-2px);
        }
        
        /* Mobile Menu Styles */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--logo-text);
        }
        
        .mobile-menu {
            position: fixed;
            top: 0;
            left: -300px;
            width: 250px;
            height: 100vh;
            background-color: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1100;
            transition: all 0.3s;
            padding: 20px;
        }
        
        .mobile-menu.active {
            left: 0;
        }
        
        .mobile-menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .mobile-menu-logo {
            display: flex;
            flex-direction: column;
        }
        
        .mobile-nav {
            display: flex;
            flex-direction: column;
        }
        
        .mobile-nav-link {
            padding: 12px 0;
            color: #333;
            font-weight: 500;
            border-bottom: 1px solid #eee;
        }
        
        .mobile-nav-link:hover {
            color: var(--logo-orange);
        }
        
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1050;
            display: none;
        }
        
        .overlay.active {
            display: block;
        }
        
        /* Footer Styles */
        footer {
            background-color: #2c3e50;
            color: white;
            padding: 50px 0 20px;
        }
        
        .footer-logo {
            font-size: 24px;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
        }
        
        .footer-logo span {
            color: var(--logo-orange);
        }
        
        .footer-heading {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--logo-orange);
        }
        
        .footer-contact p {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        
        .footer-contact i {
            margin-right: 10px;
            color: var(--logo-orange);
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-icons a {
            color: white;
            font-size: 1.2rem;
            transition: all 0.3s;
        }
        
        .social-icons a:hover {
            color: var(--logo-orange);
            transform: translateY(-3px);
        }
        
        .copyright {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-2 col-6">
                    <div class="logo-container">
                        <img src="Images/fasfoodie.jpg" alt="FAS FOODIE Logo" class="logo-img">
                    </div>
                </div>
                <div class="col-md-8 d-none d-md-block">
                    <nav class="desktop-nav">
                        <ul class="nav justify-content-center">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="ourmenu.php">Our Menu</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="services.php">Services</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="aboutus.php">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="contactus.php">Contact Us</a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="col-md-2 col-6 text-end">
                    <a href="manage.php"> 
                        <button class="dashboard-btn d-none d-md-inline-flex">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </button>
                    </a>
                    <button class="mobile-menu-btn">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <div class="mobile-menu">
        <div class="mobile-menu-header">
            <div class="mobile-menu-logo">
                <img src="Images/fasfoodie.jpg" alt="FAS FOODIE Logo" class="mobile-logo-img">
            </div>
            <button class="mobile-menu-close">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="mobile-nav">
            <a href="index.php" class="mobile-nav-link">Home</a>
            <a href="ourmenu.php" class="mobile-nav-link">Our Menu</a>
            <a href="services.php" class="mobile-nav-link">Services</a>
            <a href="aboutus.php" class="mobile-nav-link">About Us</a>
            <a href="contactus.php" class="mobile-nav-link">Contact Us</a>
            <a href="manage.php" class="mobile-nav-link">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="logout.php" class="mobile-nav-link">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>
    <div class="overlay"></div>

    <!-- Order Details -->
    <div class="container">
        <div class="order-details-container">
            <div class="order-header">
                <h3><i class="fas fa-receipt me-2"></i> Order Details - #<?php echo $order['id']; ?></h3>
            </div>
            <div class="order-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="customer-info">
                            <h5 class="mb-4"><i class="fas fa-user me-2"></i> Customer Information</h5>
                            <div class="mb-3">
                                <div class="info-label">Full Name</div>
                                <div><?php echo htmlspecialchars($order['full_name']); ?></div>
                            </div>
                            <div class="mb-3">
                                <div class="info-label">Address</div>
                                <div><?php echo htmlspecialchars($order['address']); ?></div>
                            </div>
                            <div class="mb-3">
                                <div class="info-label">Phone</div>
                                <div><?php echo htmlspecialchars($order['phone']); ?></div>
                            </div>
                            <div class="mb-3">
                                <div class="info-label">Email</div>
                                <div><?php echo htmlspecialchars($order['email']); ?></div>
                            </div>
                            <div class="mb-3">
                                <div class="info-label">Order Date</div>
                                <div><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></div>
                            </div>
                            <div class="mb-3">
                                <div class="info-label">Status</div>
                                <div>
                                    <?php if ($order['status'] == 'Pending'): ?>
                                        <span class="status-pending">Pending</span>
                                    <?php else: ?>
                                        <span class="status-delivered">Delivered</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="order-summary">
                            <h5 class="mb-4"><i class="fas fa-list-alt me-2"></i> Order Summary</h5>
                            
                            <div class="order-items">
                                <?php foreach ($order_items as $item): ?>
                                    <div class="order-item">
                                        <span><?php echo htmlspecialchars($item['name']); ?> (Qty: <?php echo $item['quantity']; ?>)</span>
                                        <span>Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="order-item">
                                <span>Subtotal:</span>
                                <span>Rs. <?php echo number_format($order['subtotal'], 2); ?></span>
                            </div>
                            
                            <div class="order-item">
                                <span>Delivery Fee:</span>
                                <span>Rs. <?php echo number_format($order['delivery_fee'], 2); ?></span>
                            </div>
                            
                            <div class="order-total">
                                <span>Total:</span>
                                <span>Rs. <?php echo number_format($order['total_price'], 2); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="orders.php" class="btn btn-back">
                        <i class="fas fa-arrow-left me-2"></i> Back to Orders
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="footer-logo">FAS <span>FOODIE</span></div>
                    <p>Delivering delicious food with love since 2020. Our restaurant offers the best dishes in town with quick delivery service.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <h4 class="footer-heading">Contact Info</h4>
                    <div class="footer-contact">
                        <p><i class="fas fa-map-marker-alt"></i> Faculty of Applied Science, Sammanthurai</p>
                        <p><i class="fas fa-phone"></i> 0752123521</p>
                        <p><i class="fas fa-envelope"></i> fasfoodie@gmail.com</p>
                        <p><i class="fas fa-globe"></i> www.fasfoodie.com</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <h4 class="footer-heading">Opening Hours</h4>
                    <div class="footer-contact">
                        <p><i class="far fa-clock"></i> Monday - Friday: 9:00 AM - 10:00 PM</p>
                        <p><i class="far fa-clock"></i> Saturday: 10:00 AM - 11:00 PM</p>
                        <p><i class="far fa-clock"></i> Sunday: 10:00 AM - 9:00 PM</p>
                    </div>
                </div>
            </div>
            <div class="copyright">
                <p>© 2025 FAS FOODIE Restaurant. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script>
        // Mobile Menu Toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
            const mobileMenuClose = document.querySelector('.mobile-menu-close');
            const mobileMenu = document.querySelector('.mobile-menu');
            const overlay = document.querySelector('.overlay');
            
            mobileMenuBtn.addEventListener('click', function() {
                mobileMenu.classList.add('active');
                overlay.classList.add('active');
            });
            
            mobileMenuClose.addEventListener('click', function() {
                mobileMenu.classList.remove('active');
                overlay.classList.remove('active');
            });
            
            overlay.addEventListener('click', function() {
                mobileMenu.classList.remove('active');
                overlay.classList.remove('active');
            });
        });
    </script>
</body>
</html>