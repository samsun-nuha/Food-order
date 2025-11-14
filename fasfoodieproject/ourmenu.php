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
            background-color: var(--logo-bg);
        }
        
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

        /* Menu Section */
        .menu-section {
            padding: 100px 0 50px;
        }
        
        .category-tabs {
            position: sticky;
            top: 80px;
            z-index: 900;
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            margin-bottom: 30px;
        }
        
        .category-btn {
            background: none;
            border: none;
            color: var(--logo-text);
            font-weight: 500;
            padding: 8px 15px;
            margin: 0 5px;
            border-radius: 20px;
            transition: all 0.3s;
        }
        
        .category-btn:hover, .category-btn.active {
            background-color: var(--logo-orange);
            color: white;
        }
        
        .menu-container {
            padding-top: 20px;
        }
        
        .menu-item-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            margin-bottom: 25px;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .menu-item-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .menu-item-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .menu-item-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .menu-item-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--logo-text);
            margin-bottom: 10px;
        }
        
        .menu-item-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--logo-orange);
            margin-bottom: 15px;
        }
        
        .menu-item-desc {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
            flex-grow: 1;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: var(--logo-orange);
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            cursor: pointer;
        }
        
        .quantity-input {
            width: 40px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 5px;
            margin: 0 10px;
        }
        
        .add-to-cart-btn {
            background-color: var(--logo-orange);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .add-to-cart-btn:hover {
            background-color: #e07d00;
        }
        
        .add-to-cart-btn i {
            margin-right: 8px;
        }
        
        /* Cart Button */
        .cart-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: var(--logo-orange);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 5px 15px rgba(255, 139, 0, 0.4);
            z-index: 1000;
            transition: all 0.3s;
        }
        
        .cart-btn:hover {
            transform: scale(1.1);
            background-color: #e07d00;
        }
        
        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #ff0000;
            color: white;
            width: 25px;
            height: 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: bold;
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
            .category-tabs {
                overflow-x: auto;
                white-space: nowrap;
                display: flex;
                padding: 15px 10px;
            }
            
            .category-btn {
                margin: 0 5px;
            }
        }
        
        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
            
            .desktop-nav {
                display: none;
            }
            
            .menu-section {
                padding: 80px 0 30px;
            }
            
            .menu-item-img {
                height: 180px;
            }
        }
        
        @media (max-width: 576px) {
            .logo-img {
                height: 50px;
            }
            
            .menu-item-img {
                height: 150px;
            }
            
            .cart-btn {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
                bottom: 20px;
                right: 20px;
            }
            
            .cart-count {
                width: 20px;
                height: 20px;
                font-size: 0.7rem;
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
                                <a class="nav-link active" href="ourmenu.php">Our Menu</a>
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
            <a href="ourmenu.php" class="mobile-nav-link active">Our Menu</a>
            <a href="services.php" class="mobile-nav-link">Services</a>
            <a href="aboutus.php" class="mobile-nav-link">About Us</a>
            <a href="contactus.php" class="mobile-nav-link">Contact Us</a>
            <a href="signin.php" class="mobile-nav-link">
                <i class="fas fa-user"></i> Sign In
            </a>
        </nav>
    </div>
    <div class="overlay"></div>

    <!-- Menu Section -->
    <section class="menu-section">
        <div class="container">
            <!-- Category Tabs -->
            <div class="category-tabs">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <button class="category-btn active" data-category="all">All</button>
                            <button class="category-btn" data-category="biryani">Biryani</button>
                            <button class="category-btn" data-category="sawans">Sawans</button>
                            <button class="category-btn" data-category="chicken">Chicken</button>
                            <button class="category-btn" data-category="beef">Beef</button>
                            <button class="category-btn" data-category="mutton">Mutton</button>
                            <button class="category-btn" data-category="seafood">Sea Food</button>
                            <button class="category-btn" data-category="vegetarian">Vegetarian</button>
                            <button class="category-btn" data-category="egg">Egg</button>
                            <button class="category-btn" data-category="koththu">Koththu</button>
                            <button class="category-btn" data-category="rice">Rice</button>
                            <button class="category-btn" data-category="juice">Juice</button>
                            <button class="category-btn" data-category="breads">Oven Fresh Breads</button>
                            <button class="category-btn" data-category="desserts">Desserts</button>
                            <button class="category-btn" data-category="drinks">Soft Drinks</button>
                            <button class="category-btn" data-category="water">Water</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Menu Items -->
            <div class="menu-container">
                <div class="row" id="menu-items-container">
                    <!-- Menu items will be loaded here dynamically -->
                </div>
            </div>
        </div>
    </section>

    <!-- Cart Button -->
    <form action="additems.php" method="post" id="cart-form" style="display:none;">
    <input type="hidden" name="cart_data" id="cart-data-input">
</form>

<a href="#" class="cart-btn" id="cart-btn" onclick="submitCart()">
    <i class="fas fa-shopping-cart"></i>
    <span class="cart-count" id="cart-count">0</span>
</a>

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
        // Mobile Menu Toggle (same as index.php)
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

        // Menu Data
        const menuItems = [
            // Biryani
            { id: 1, name: "Chicken Biryani", price: 1100, category: "biryani", image: "Images/1.jpeg", description: "Fragrant basmati rice cooked with tender chicken pieces and aromatic spices." },
            { id: 2, name: "Beef Biryani", price: 1300, category: "biryani", image: "Images/2.jpeg", description: "Flavorful rice dish with succulent beef pieces and a blend of spices." },
            { id: 3, name: "Mutton Biryani", price: 1500, category: "biryani", image: "Images/3.jpeg", description: "Rich and aromatic biryani with tender mutton pieces." },
            { id: 4, name: "Fish Biryani", price: 1000, category: "biryani", image: "Images/4.jpeg", description: "Delicate fish pieces layered with fragrant rice and spices." },
            { id: 5, name: "Egg Biryani", price: 800, category: "biryani", image: "Images/5.jpeg", description: "Fluffy rice with boiled eggs and aromatic spices." },
            { id: 6, name: "Vegetable Biryani", price: 600, category: "biryani", image: "Images/6.jpeg", description: "Colorful mix of vegetables with fragrant basmati rice." },
            
            // Sawans
            { id: 7, name: "Chicken Biryani Sawan", price: 3300, category: "sawans", image: "Images/7.jpeg", description: "Large serving of our famous chicken biryani for gatherings." },
            { id: 8, name: "Beef Biryani Sawan", price: 3900, category: "sawans", image: "Images/8.jpeg", description: "Generous portion of beef biryani perfect for family meals." },
            { id: 9, name: "Mutton Biryani Sawan", price: 4500, category: "sawans", image: "Images/9.jpeg", description: "Large serving of our premium mutton biryani." },
            { id: 10, name: "Fish Biryani Sawan", price: 3000, category: "sawans", image: "Images/10.jpeg", description: "Substantial fish biryani portion for seafood lovers." },
            { id: 11, name: "Egg Biryani Sawan", price: 2400, category: "sawans", image: "Images/11.jpeg", description: "Large serving of egg biryani at great value." },
            { id: 12, name: "Vegetable Biryani Sawan", price: 1800, category: "sawans", image: "Images/12.jpeg", description: "Vegetarian delight in a large family portion." },
            
            // Chicken
            { id: 13, name: "Chicken 65", price: 1260, category: "chicken", image: "Images/13.jpeg", description: "Spicy, deep-fried chicken appetizer with bold flavors." },
            { id: 14, name: "Tandoori Chicken", price: 1100, category: "chicken", image: "Images/14.jpeg", description: "Chicken marinated in yogurt and spices, cooked in tandoor." },
            { id: 15, name: "Hariyan Chicken Kebab", price: 1350, category: "chicken", image: "Images/15.jpeg", description: "Succulent chicken kebabs with Haryanvi spices." },
            { id: 16, name: "Chicken Masala", price: 1250, category: "chicken", image: "Images/16.jpeg", description: "Chicken cooked in rich, aromatic masala gravy." },
            { id: 17, name: "Chicken Kuruma", price: 1320, category: "chicken", image: "Images/17.jpeg", description: "Mild and creamy chicken curry with coconut milk." },
            { id: 18, name: "FAS Spicy Chicken", price: 1290, category: "chicken", image: "Images/18.jpeg", description: "Our signature spicy chicken dish with special blend of spices." },
            { id: 19, name: "Butter Chicken", price: 1320, category: "chicken", image: "Images/19.jpeg", description: "Creamy tomato-based curry with tender chicken pieces." },
            { id: 20, name: "Chicken Kadai", price: 1700, category: "chicken", image: "Images/20.jpeg", description: "Chicken cooked with bell peppers and onions in kadai style." },
            { id: 21, name: "Chicken Tikka Masala", price: 1760, category: "chicken", image: "Images/21.jpeg", description: "Grilled chicken chunks in spiced curry sauce." },
            { id: 22, name: "Devilled Chicken", price: 1400, category: "chicken", image: "Images/22.jpeg", description: "Spicy and tangy chicken dish with a kick." },
            { id: 23, name: "Pepper Chicken", price: 1440, category: "chicken", image: "Images/23.jpeg", description: "Chicken cooked with freshly ground black pepper." },
            { id: 24, name: "Chilli Chicken", price: 1400, category: "chicken", image: "Images/24.jpeg", description: "Indo-Chinese style chicken with green chilies." },
            
            // Beef
            { id: 25, name: "Devilled Beef", price: 1450, category: "beef", image: "Images/25.jpeg", description: "Spicy and tangy beef dish with bold flavors." },
            { id: 26, name: "Pepper Beef", price: 1490, category: "beef", image: "Images/26.jpeg", description: "Beef cooked with freshly ground black pepper." },
            { id: 27, name: "Mongolian Beef", price: 1520, category: "beef", image: "Images/27.jpeg", description: "Tender beef strips in sweet and savory sauce." },
            
            // Mutton
            { id: 28, name: "Devilled Mutton", price: 2000, category: "mutton", image: "Images/28.jpeg", description: "Spicy and flavorful mutton dish with a kick." },
            
            // Sea Food
            { id: 29, name: "Prawns Masala", price: 1300, category: "seafood", image: "Images/29.jpeg", description: "Juicy prawns cooked in aromatic masala gravy." },
            { id: 30, name: "Crab Masala", price: 2700, category: "seafood", image: "Images/30.jpeg", description: "Fresh crab cooked with spices in rich gravy." },
            { id: 31, name: "Fish Masala", price: 1300, category: "seafood", image: "Images/31.jpeg", description: "Fish fillets cooked in flavorful masala sauce." },
            
            // Vegetarian
            { id: 32, name: "Butter Paneer", price: 1490, category: "vegetarian", image: "Images/32.jpeg", description: "Paneer cubes in rich, creamy tomato gravy." },
            { id: 33, name: "Bean Curd", price: 1500, category: "vegetarian", image: "Images/33.jpeg", description: "Tofu cooked with vegetables in light sauce." },
            { id: 34, name: "Dhal Fry", price: 350, category: "vegetarian", image: "Images/34.jpeg", description: "Lentils tempered with spices and herbs." },
            { id: 35, name: "Mixed Curry", price: 600, category: "vegetarian", image: "Images/35.jpeg", description: "Assorted vegetables in flavorful curry." },
            
            // Egg
            { id: 36, name: "Egg Poriyal", price: 200, category: "egg", image: "Images/36.jpeg", description: "Boiled eggs stir-fried with spices and onions." },
            { id: 37, name: "Omlet", price: 120, category: "egg", image: "Images/37.jpeg", description: "Fluffy eggs cooked to perfection." },
            { id: 38, name: "Egg Curry", price: 270, category: "egg", image: "Images/38.jpeg", description: "Boiled eggs in spiced tomato gravy." },
            
            // Koththu
            { id: 39, name: "Chicken Koththu", price: 1100, category: "koththu", image: "Images/39.jpeg", description: "Chopped roti with chicken, vegetables and spices." },
            { id: 40, name: "Beef Koththu", price: 1400, category: "koththu", image: "Images/40.jpeg", description: "Chopped roti with beef, vegetables and spices." },
            { id: 41, name: "Idiyappa Koththu", price: 1200, category: "koththu", image: "Images/41.jpeg", description: "String hoppers chopped and stir-fried with spices." },
            { id: 42, name: "Dolphin Koththu", price: 1700, category: "koththu", image: "Images/42.jpeg", description: "Special koththu with mixed meats and extra ingredients." },
            { id: 43, name: "Cheese Koththu", price: 1900, category: "koththu", image: "Images/43.jpeg", description: "Koththu with melted cheese for extra richness." },
            { id: 44, name: "Egg Koththu", price: 900, category: "koththu", image: "Images/44.jpeg", description: "Chopped roti with egg, vegetables and spices." },
            
            // Rice
            { id: 45, name: "Fried Rice", price: 1300, category: "rice", image: "Images/45.jpeg", description: "Stir-fried rice with vegetables and eggs." },
            { id: 46, name: "Mixed Rice", price: 1700, category: "rice", image: "Images/46.jpeg", description: "Rice cooked with assorted meats and vegetables." },
            
            // Juice
            { id: 47, name: "Mojito", price: 400, category: "juice", image: "Images/47.jpeg", description: "Refreshing mint lime drink." },
            { id: 48, name: "Lime Juice", price: 350, category: "juice", image: "Images/48.jpeg", description: "Freshly squeezed lime with sugar and water." },
            { id: 49, name: "Papaya Juice", price: 380, category: "juice", image: "Images/49.jpeg", description: "Sweet and nutritious papaya drink." },
            { id: 50, name: "Water Melon Juice", price: 400, category: "juice", image: "Images/50.jpeg", description: "Refreshing watermelon drink." },
            { id: 51, name: "Mango Juice", price: 450, category: "juice", image: "Images/51.jpeg", description: "Sweet and tangy mango drink." },
            { id: 52, name: "Falooda", price: 500, category: "juice", image: "Images/52.jpeg", description: "Sweet rose-flavored milk drink with vermicelli." },
            { id: 53, name: "Vanilla Milkshake", price: 550, category: "juice", image: "Images/53.jpeg", description: "Creamy vanilla flavored milkshake." },
            { id: 54, name: "Chocolate Milkshake", price: 750, category: "juice", image: "Images/54.jpeg", description: "Rich chocolate flavored milkshake." },
            { id: 55, name: "Avocado Milkshake", price: 800, category: "juice", image: "Images/54-1.jpeg", description: "Creamy and nutritious avocado drink." },
            { id: 56, name: "Lassi", price: 350, category: "juice", image: "Images/55.jpeg", description: "Traditional yogurt-based drink." },
            
            // Oven Fresh Breads
            { id: 57, name: "Parata", price: 60, category: "breads", image: "Images/56.jpeg", description: "Flaky, layered flatbread." },
            { id: 58, name: "Chapathi", price: 60, category: "breads", image: "Images/57.jpeg", description: "Soft whole wheat flatbread." },
            { id: 59, name: "Naan", price: 100, category: "breads", image: "Images/58.jpeg", description: "Leavened, oven-baked flatbread." },
            { id: 60, name: "Butter Naan", price: 150, category: "breads", image: "Images/59.jpeg", description: "Naan bread brushed with butter." },
            { id: 61, name: "Rumali Roti", price: 150, category: "breads", image: "Images/60.jpeg", description: "Thin, handkerchief-like bread." },
            { id: 62, name: "Kuppish", price: 100, category: "breads", image: "Images/61.jpeg", description: "Traditional Sri Lankan bread." },
            
            // Desserts
            { id: 63, name: "Brownie", price: 180, category: "desserts", image: "Images/62.jpeg", description: "Chocolatey, fudgy square." },
            { id: 64, name: "Watalappam", price: 200, category: "desserts", image: "Images/63.jpeg", description: "Traditional Sri Lankan coconut custard." },
            { id: 65, name: "Kulfi", price: 170, category: "desserts", image: "Images/64.jpeg", description: "Creamy, dense ice cream." },
            { id: 66, name: "Ice Cream", price: 220, category: "desserts", image: "Images/65.jpeg", description: "Creamy frozen dessert in various flavors." },
            { id: 67, name: "Fruit Salad", price: 300, category: "desserts", image: "Images/66.jpeg", description: "Assorted fresh fruits." },
            { id: 68, name: "Pudding", price: 220, category: "desserts", image: "Images/67.jpeg", description: "Creamy, sweet dessert." },
            { id: 69, name: "Gulab Jamun", price: 200, category: "desserts", image: "Images/68.jpeg", description: "Milk-solid-based sweet in sugar syrup." },
            
            // Soft Drinks
            { id: 70, name: "Pepsi", price: 260, category: "drinks", image: "Images/69.jpeg", description: "Carbonated cola drink." },
            { id: 71, name: "Mountain Dew", price: 260, category: "drinks", image: "Images/70.jpeg", description: "Citrus-flavored soda." },
            { id: 72, name: "Necto", price: 260, category: "drinks", image: "Images/71.jpeg", description: "Local fruit-flavored soda." },
            { id: 73, name: "7up", price: 260, category: "drinks", image: "Images/72.jpeg", description: "Lemon-lime flavored soda." },
            { id: 74, name: "EGB", price: 260, category: "drinks", image: "Images/73.jpeg", description: "Ginger beer." },
            
            // Water
            { id: 75, name: "Water Bottle Small", price: 100, category: "water", image: "Images/74.jpeg", description: "500ml bottled water." },
            { id: 76, name: "Water Bottle Medium", price: 150, category: "water", image: "Images/74.jpeg", description: "1L bottled water." },
            { id: 77, name: "Water Bottle Large", price: 250, category: "water", image: "Images/74.jpeg", description: "1.5L bottled water." }
        ];

        // Cart functionality
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        
        // Initialize the page
        function initPage() {
            renderMenuItems('all');
            setupCategoryButtons();
            updateCartCount();
        }
        
        // Render menu items based on category
        function renderMenuItems(category) {
            const container = document.getElementById('menu-items-container');
            container.innerHTML = '';
            
            const filteredItems = category === 'all' 
                ? menuItems 
                : menuItems.filter(item => item.category === category);
            
            if (filteredItems.length === 0) {
                container.innerHTML = '<div class="col-12 text-center py-5"><h4>No items found in this category</h4></div>';
                return;
            }
            
            filteredItems.forEach(item => {
                const cartItem = cart.find(ci => ci.id === item.id);
                const quantity = cartItem ? cartItem.quantity : 0;
                
                const itemElement = document.createElement('div');
                itemElement.className = 'col-lg-3 col-md-4 col-sm-6 mb-4';
                itemElement.innerHTML = `
                    <div class="menu-item-card">
                        <img src="${item.image}" alt="${item.name}" class="menu-item-img">
                        <div class="menu-item-body">
                            <h3 class="menu-item-title">${item.name}</h3>
                            <div class="menu-item-price">Rs. ${item.price.toFixed(2)}</div>
                            <p class="menu-item-desc">${item.description}</p>
                            <div class="quantity-control">
                                <button class="quantity-btn minus" data-id="${item.id}">-</button>
                                <input type="number" class="quantity-input" value="${quantity}" min="0" data-id="${item.id}">
                                <button class="quantity-btn plus" data-id="${item.id}">+</button>
                                <button class="add-to-cart-btn" data-id="${item.id}">
                                    <i class="fas fa-cart-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                container.appendChild(itemElement);
            });
            
            setupQuantityButtons();
        }
        
        // Setup category buttons
        function setupCategoryButtons() {
            const buttons = document.querySelectorAll('.category-btn');
            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    buttons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');
                    const category = this.getAttribute('data-category');
                    renderMenuItems(category);
                });
            });
        }
        
        // Setup quantity buttons
        function setupQuantityButtons() {
            document.querySelectorAll('.quantity-btn.minus').forEach(button => {
                button.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    updateQuantity(id, -1);
                });
            });
            
            document.querySelectorAll('.quantity-btn.plus').forEach(button => {
                button.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    updateQuantity(id, 1);
                });
            });
            
            document.querySelectorAll('.quantity-input').forEach(input => {
                input.addEventListener('change', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    const newQuantity = parseInt(this.value) || 0;
                    setQuantity(id, newQuantity);
                });
            });
            
            document.querySelectorAll('.add-to-cart-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    const input = document.querySelector(`.quantity-input[data-id="${id}"]`);
                    const quantity = parseInt(input.value) || 0;
                    setQuantity(id, quantity);
                    
                    // Show notification
                    if (quantity > 0) {
                        const item = menuItems.find(item => item.id === id);
                        showNotification(`${quantity} ${item.name} added to cart`);
                    }
                });
            });
        }
        
        // Update quantity by delta
        function updateQuantity(id, delta) {
            const item = menuItems.find(item => item.id === id);
            if (!item) return;
            
            const cartIndex = cart.findIndex(ci => ci.id === id);
            let newQuantity = 0;
            
            if (cartIndex >= 0) {
                newQuantity = Math.max(0, cart[cartIndex].quantity + delta);
                if (newQuantity > 0) {
                    cart[cartIndex].quantity = newQuantity;
                } else {
                    cart.splice(cartIndex, 1);
                }
            } else if (delta > 0) {
                newQuantity = delta;
                cart.push({ id, quantity: newQuantity, name: item.name, price: item.price });
            }
            
            saveCart();
            updateInputValue(id, newQuantity);
            updateCartCount();
        }
        
        // Set quantity directly
        function setQuantity(id, quantity) {
            quantity = Math.max(0, quantity);
            const item = menuItems.find(item => item.id === id);
            if (!item) return;
            
            const cartIndex = cart.findIndex(ci => ci.id === id);
            
            if (quantity > 0) {
                if (cartIndex >= 0) {
                    cart[cartIndex].quantity = quantity;
                } else {
                    cart.push({ id, quantity, name: item.name, price: item.price });
                }
            } else if (cartIndex >= 0) {
                cart.splice(cartIndex, 1);
            }
            
            saveCart();
            updateInputValue(id, quantity);
            updateCartCount();
        }
        
        // Update input value
        function updateInputValue(id, quantity) {
            const input = document.querySelector(`.quantity-input[data-id="${id}"]`);
            if (input) {
                input.value = quantity;
            }
        }
        
        // Save cart to localStorage
        function saveCart() {
            localStorage.setItem('cart', JSON.stringify(cart));
        }
        
        

        // Filter out items that don't exist in the menu
        cart = cart.filter(cartItem => menuItems.some(menuItem => menuItem.id === cartItem.id));
        saveCart(); // Save the filtered cart
        
        // Update cart count
        function updateCartCount() {
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            document.getElementById('cart-count').textContent = count;
        }
        
        // Show notification
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'position-fixed bottom-0 end-0 p-3';
            notification.style.zIndex = '1100';
            notification.innerHTML = `
                <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="toast-header bg-success text-white">
                        <strong class="me-auto">Added to Cart</strong>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                    <div class="toast-body bg-light">
                        ${message}
                    </div>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.remove();
            }, 3000);
        }
        
        // Initialize the page when loaded
        window.addEventListener('load', initPage);

        function submitCart() {
    // Get cart from localStorage
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    // Set the hidden input value
    document.getElementById('cart-data-input').value = JSON.stringify(cart);
    
    // Submit the form
    document.getElementById('cart-form').submit();
}
    </script>
</body>
</html>