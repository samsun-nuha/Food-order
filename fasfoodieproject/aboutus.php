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

        /* About Us Section */
        .about-section {
            padding: 100px 0;
            background-color: var(--logo-bg);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
            color: var(--logo-text);
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .section-title p {
            color: var(--logo-gray);
            font-size: 1.1rem;
            max-width: 700px;
            margin: 0 auto;
        }
        
        .about-content {
            display: flex;
            align-items: center;
            margin-bottom: 50px;
        }
        
        .about-img {
            flex: 1;
            padding-right: 30px;
        }
        
        .about-img img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .about-text {
            flex: 1;
            padding-left: 30px;
        }
        
        .about-text h3 {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--logo-text);
        }
        
        .about-text p {
            margin-bottom: 15px;
            color: #555;
            line-height: 1.6;
        }
        
        .highlight {
            color: var(--logo-orange);
            font-weight: 600;
        }
        
        /* Team Section */
.team-section {
    padding: 80px 0;
    background-color: white;
    text-align: center;
}

.team-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 30px;
    padding: 20px;
}

.team-img {
    width: 200px;
    height: 230px;
    border-radius: 50%;
    object-fit: cover;
    margin: 0 auto 20px;
    border: 5px solid var(--logo-bg);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    display: block;
}

.team-name {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 10px;
    color: var(--logo-text);
    text-align: center;
    width: 100%;
}

.team-social {
    display: flex;
    justify-content: center;
    gap: 15px;
    width: 100%;
    margin-top: 10px;
}

.team-social a {
    color: var(--logo-gray);
    font-size: 1.1rem;
    transition: all 0.3s;
}

.team-social a:hover {
    color: var(--logo-orange);
    transform: translateY(-3px);
}
        
       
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
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .about-content {
                flex-direction: column;
            }
            
            .about-img, .about-text {
                padding: 0;
                width: 100%;
            }
            
            .about-img {
                margin-bottom: 30px;
            }
        }
        
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
            
            .desktop-nav {
                display: none;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .about-section, .team-section {
                padding: 60px 0;
            }
        }
        
        @media (max-width: 576px) {
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .logo-img {
                height: 50px;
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
                                <a class="nav-link active" href="aboutus.php">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="contactus.php">Contact Us</a>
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
            <a href="aboutus.php" class="mobile-nav-link active">About Us</a>
            <a href="contactus.php" class="mobile-nav-link">Contact Us</a>
            <a href="signin.php" class="mobile-nav-link">
                <i class="fas fa-user"></i> Sign In
            </a>
        </nav>
    </div>
    <div class="overlay"></div>

    <!-- About Us Section -->
    <section class="about-section">
        <div class="container">
            <div class="section-title">
                <h2>About FAS FOODIE</h2>
                <p>Our journey from a small kitchen to becoming your favorite restaurant</p>
            </div>
            <div class="about-content">
                <div class="about-img">
                    <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" alt="Our Restaurant">
                </div>
                <div class="about-text">
                    <h3>Our Story</h3>
                    <p>Founded in 2020, <span class="highlight">FAS FOODIE</span> began as a small food stall near the Faculty of Applied Science with a simple mission: to serve delicious, affordable food made with love and fresh ingredients.</p>
                    <p>What started as a passion project by three friends quickly grew into a beloved local eatery. Our commitment to quality and customer satisfaction helped us expand to our current location, where we continue to serve the community with the same dedication.</p>
                    <p>Today, FAS FOODIE is more than just a restaurant - it's a place where people come together to enjoy good food and create lasting memories.</p>
                    <h3>Our Philosophy</h3>
                    <p>We believe in <span class="highlight">fresh ingredients</span>, <span class="highlight">authentic flavors</span>, and <span class="highlight">exceptional service</span>. Every dish we serve is prepared with care, using traditional recipes and modern techniques to create a unique dining experience.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <i class="fas fa-utensils fa-3x mb-3" style="color: var(--logo-orange);"></i>
                        <h4>100+ Dishes</h4>
                        <p>An extensive menu featuring local and international cuisine</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <i class="fas fa-users fa-3x mb-3" style="color: var(--logo-orange);"></i>
                        <h4>5000+ Customers</h4>
                        <p>Serving satisfied customers since our opening</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <i class="fas fa-award fa-3x mb-3" style="color: var(--logo-orange);"></i>
                        <h4>5 Awards</h4>
                        <p>Recognized for excellence in food and service</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
<section class="team-section">
    <div class="container">
        <div class="section-title">
            <h2>Meet Our Team</h2>
            <p>The talented people behind your favorite dishes</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-3 col-md-6">
                <div class="team-card">
                    <img src="Images/u2.jpeg" alt="Team Member" class="team-img">
                    <h4 class="team-name">Mohamed Imran</h4>
                    <div class="team-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="team-card">
                    <img src="Images/u1.jpeg" alt="Team Member" class="team-img">
                    <h4 class="team-name">Fathima Nusra</h4>
                    <div class="team-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="team-card">
                    <img src="Images/u1.jpeg" alt="Team Member" class="team-img">
                    <h4 class="team-name">Samsun Nuha</h4>
                    <div class="team-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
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
            
            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                        
                        // Close mobile menu if open
                        mobileMenu.classList.remove('active');
                        overlay.classList.remove('active');
                    }
                });
            });
        });
    </script>
</body>
</html>