<?php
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

// Handle form submission
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    // Validate full name (no numbers or special characters)
    if (!preg_match("/^[a-zA-Z ]*$/", $full_name)) {
        $errors['full_name'] = "Only letters and white space allowed";
    }

    // Validate email (must be @gmail.com)
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !strpos($email, '@gmail.com')) {
        $errors['email'] = "Valid Gmail address is required";
    }

    // Validate message
    if (empty($message)) {
        $errors['message'] = "Message is required";
    }

    // If no errors, insert into database
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO feedbacks (full_name, email, message, status) VALUES (?, ?, ?, 'pending')");
        $stmt->execute([$full_name, $email, $message]);
        
        $success = true;
    }
}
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
            overflow-x: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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
        
        .sign-in-btn {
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
        
        .sign-in-btn:hover {
            background-color: #e07d00;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 139, 0, 0.3);
        }
        
        .sign-in-btn i {
            margin-right: 8px;
        }

        /* Contact Section */
        .contact-section {
            padding: 100px 0 80px;
            background-color: var(--logo-bg);
            margin-top: 80px; /* To account for fixed header */
        }
        
        .contact-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 30px;
        }
        
        .contact-title {
            color: var(--logo-text);
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-control {
            height: 50px;
            border-radius: 8px;
            padding-left: 15px;
            border: 1px solid #ddd;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: var(--logo-orange);
            box-shadow: 0 0 0 0.25rem rgba(255, 139, 0, 0.25);
        }
        
        textarea.form-control {
            height: auto;
            min-height: 150px;
        }
        
        .btn-submit {
            background-color: var(--logo-orange);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        
        .btn-submit:hover {
            background-color: #e07d00;
            transform: translateY(-2px);
        }
        
        .error-message {
            color: #dc3545;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .is-invalid {
            border-color: #dc3545;
        }

        .success-message {
            color: #28a745;
            font-size: 1rem;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .contact-info {
            padding: 20px;
            background-color: var(--logo-bg);
            border-radius: 10px;
            height: 100%;
        }
        
        .contact-info-item {
            margin-bottom: 25px;
            display: flex;
            align-items: flex-start;
        }
        
        .contact-info-icon {
            font-size: 1.5rem;
            color: var(--logo-orange);
            margin-right: 15px;
            margin-top: 5px;
        }
        
        .contact-info-title {
            font-weight: 600;
            color: var(--logo-text);
            margin-bottom: 5px;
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
            margin-top: auto;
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
        
        /* Responsive Styles */
        @media (max-width: 768px) {
            .contact-section {
                padding: 80px 0 60px;
                margin-top: 70px;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .desktop-nav {
                display: none;
            }
            
            .contact-info {
                margin-top: 30px;
            }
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
                                <a class="nav-link active" href="contactus.php">Contact Us</a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <div class="col-md-2 col-6 text-end">
                    <a href="signin.php"> 
                    <button class="sign-in-btn d-none d-md-inline-flex">
                        <i class="fas fa-user"></i> Sign In
                    </button>
                    <button class="mobile-menu-btn">
                        <i class="fas fa-bars"></i>
                    </button>
                    </a>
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
            <a href="contactus.php" class="mobile-nav-link active">Contact Us</a>
            <a href="signin.php" class="mobile-nav-link">
                <i class="fas fa-user"></i> Sign In
            </a>
        </nav>
    </div>
    <div class="overlay"></div>

    <!-- Contact Section -->
    <main class="flex-grow-1">
        <section class="contact-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="contact-container">
                            <h2 class="contact-title">Get In Touch</h2>
                            
                            <?php if ($success): ?>
                                <div class="success-message">
                                    <p>Thank you for your feedback! We'll get back to you soon.</p>
                                </div>
                            <?php endif; ?>
                            
                            <form id="contactForm" method="POST">
                                <div class="mb-4">
                                    <label for="full_name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control <?php echo isset($errors['full_name']) ? 'is-invalid' : '' ?>" 
                                           id="full_name" name="full_name" placeholder="Enter your full name" 
                                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : '' ?>" required>
                                    <?php if (isset($errors['full_name'])): ?>
                                        <div class="error-message"><?php echo $errors['full_name']; ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : '' ?>" 
                                           id="email" name="email" placeholder="example@gmail.com" 
                                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="error-message"><?php echo $errors['email']; ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control <?php echo isset($errors['message']) ? 'is-invalid' : '' ?>" 
                                              id="message" name="message" placeholder="Enter your message" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '' ?></textarea>
                                    <?php if (isset($errors['message'])): ?>
                                        <div class="error-message"><?php echo $errors['message']; ?></div>
                                    <?php endif; ?>
                                </div>
                                
                                <button type="submit" class="btn btn-submit">
                                    <i class="fas fa-paper-plane"></i> Send Message
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 mb-4">
                        <div class="contact-info">
                            <h3 class="contact-title">Contact Information</h3>
                            
                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h4 class="contact-info-title">Address</h4>
                                    <p>Faculty of Applied Science, Sammanthurai</p>
                                </div>
                            </div>
                            
                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <h4 class="contact-info-title">Phone</h4>
                                    <p>0752123521</p>
                                    <p>+94 752123521</p>
                                </div>
                            </div>
                            
                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h4 class="contact-info-title">Email</h4>
                                    <p>fasfoodie@gmail.com</p>
                                    <p>support@fasfoodie.com</p>
                                </div>
                            </div>
                            
                            <div class="contact-info-item">
                                <div class="contact-info-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h4 class="contact-info-title">Opening Hours</h4>
                                    <p>Monday - Friday: 9:00 AM - 10:00 PM</p>
                                    <p>Saturday - Sunday: 10:00 AM - 11:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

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

            // Form validation
            const form = document.getElementById('contactForm');
            
            form.addEventListener('submit', function(e) {
                let valid = true;
                
                // Validate full name (no numbers or special characters)
                const fullName = document.getElementById('full_name');
                if (!/^[a-zA-Z ]*$/.test(fullName.value)) {
                    fullName.classList.add('is-invalid');
                    valid = false;
                } else {
                    fullName.classList.remove('is-invalid');
                }
                
                // Validate email (must contain @gmail.com)
                const email = document.getElementById('email');
                if (!email.value.includes('@gmail.com') || !/^[^@]+@[^@]+\.[^@]+$/.test(email.value)) {
                    email.classList.add('is-invalid');
                    valid = false;
                } else {
                    email.classList.remove('is-invalid');
                }
                
                if (!valid) {
                    e.preventDefault();
                    form.classList.add('shake');
                    setTimeout(() => {
                        form.classList.remove('shake');
                    }, 500);
                }
            });
        });
    </script>
</body>
</html>