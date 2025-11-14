<?php
session_start();

// Database connection
$host = 'localhost';
$dbname = 'fasfoodie';
$username = 'root';
$password = 'Mim@12345';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Handle delete action
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['message'] = "Customer deleted successfully";
    header('Location: customerdetails.php');
    exit;
}

// Handle search
$search = '';
$whereClause = '';
$params = [];

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = trim($_GET['search']);
    $whereClause = "WHERE full_name LIKE ? OR phone_number LIKE ? OR email LIKE ? OR username LIKE ? OR address LIKE ?";
    $searchTerm = "%$search%";
    $params = array_fill(0, 5, $searchTerm);
}

// Fetch all customers with optional search
$stmt = $pdo->prepare("SELECT * FROM customers $whereClause ORDER BY created_at DESC");
$stmt->execute($params);
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
            background-color: #f8f9fa;
            overflow-x: hidden;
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
        
        /* Management Section */
        .management-section {
            padding: 120px 0 80px;
            background-color: var(--logo-bg);
            margin-top:110px;
        }
        
        .table-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 20px;
        }
        
        .table-title {
            color: var(--logo-text);
            font-weight: 700;
            margin-bottom: 30px;
        }
        
        .table th {
            background-color: var(--logo-orange);
            color: white;
        }
        
        .action-btn {
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.9rem;
            margin-right: 5px;
        }
        
        .btn-edit {
            background-color: #3498db;
            color: white;
        }
        
        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }
        
        .alert {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 1100;
            opacity: 0;
            transition: opacity 0.5s;
        }
        
        .alert.show {
            opacity: 1;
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

        .search-add-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        
        .search-box {
            width: 300px;
            position: relative;
        }
        
        .search-box input {
            padding-left: 40px;
        }
        
        .search-box i {
            position: absolute;
            left: 12px;
            top: 12px;
            color: #6c757d;
        }
        
        .btn-add {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
        }
        
        .btn-add:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
        }
        
        .btn-add i {
            margin-right: 8px;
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

    <!-- Management Section -->
    <section class="management-section">
        <div class="container">
            <div class="table-container">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="table-title mb-0">Customer Details</h2>
                    <a href="signup.php" class="btn btn-add">
                        <i class="fas fa-user-plus"></i> Add Customer
                    </a>
                </div>
                
                <!-- Search Box -->
                <form method="GET" class="search-add-container mb-4">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" class="form-control" placeholder="Search customers..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Search
                    </button>
                </form>
                
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-success alert-dismissible fade show show" role="alert">
                        <?php echo $_SESSION['message']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['message']); ?>
                <?php endif; ?>
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Username</th>
                                <th>Address</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($customers)): ?>
                                <tr>
                                    <td colspan="8" class="text-center">No customers found</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($customers as $customer): ?>
                                <tr>
                                    <td><?php echo $customer['id']; ?></td>
                                    <td><?php echo htmlspecialchars($customer['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($customer['phone_number']); ?></td>
                                    <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                    <td><?php echo htmlspecialchars($customer['username']); ?></td>
                                    <td><?php echo htmlspecialchars($customer['address']); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($customer['created_at'])); ?></td>
                                    <td>
                                        <a href="editcustomer.php?id=<?php echo $customer['id']; ?>" class="btn btn-edit action-btn">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="customerdetails.php?delete=<?php echo $customer['id']; ?>" class="btn btn-delete action-btn" onclick="return confirm('Are you sure you want to delete this customer?')">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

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
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile Menu Toggle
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

            // Auto-hide alert message
            const alert = document.querySelector('.alert');
            if (alert) {
                setTimeout(() => {
                    alert.classList.remove('show');
                }, 3000);
            }
        });
    </script>
</body>
</html>
