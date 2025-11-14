<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root"; 
$password = "Mim@12345"; 
$dbname = "fasfoodie";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$fullName = $address = $phone = $email = "";
$orderItems = [];
$subtotal = 0;
$deliveryFee = 200;
$totalPrice = 0;
$errors = [];

// Process cart data from POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cart_data'])) {
    $cart = json_decode($_POST['cart_data'], true);
    $_SESSION['cart'] = $cart;
}

// Get cart from session
$cart = $_SESSION['cart'] ?? [];

// Calculate order details
foreach ($cart as $item) {
    $orderItems[] = [
        'id' => $item['id'],
        'name' => $item['name'],
        'quantity' => $item['quantity'],
        'price' => $item['price'],
        'total' => $item['price'] * $item['quantity']
    ];
    $subtotal += $item['price'] * $item['quantity'];
}
$totalPrice = $subtotal + $deliveryFee;

// Handle quantity updates
if (isset($_POST['action'])) {
    $id = $_POST['id'] ?? 0;
    
    foreach ($cart as &$item) {
        if ($item['id'] == $id) {
            if ($_POST['action'] == 'increment') {
                $item['quantity']++;
            } elseif ($_POST['action'] == 'decrement') {
                $item['quantity'] = max(1, $item['quantity'] - 1);
            } elseif ($_POST['action'] == 'remove') {
                $cart = array_filter($cart, function($cartItem) use ($id) {
                    return $cartItem['id'] != $id;
                });
            }
            break;
        }
    }
    
    $_SESSION['cart'] = $cart;
    header("Location: additems.php");
    exit();
}

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['place_order'])) {
    // Validate full name
    if (empty($_POST["fullName"])) {
        $errors['fullName'] = "Full Name is required";
    } else {
        $fullName = test_input($_POST["fullName"]);
        if (!preg_match("/^[a-zA-Z ]*$/", $fullName)) {
            $errors['fullName'] = "Only letters and white space allowed";
        }
    }
    
    // Validate address
    if (empty($_POST["address"])) {
        $errors['address'] = "Address is required";
    } else {
        $address = test_input($_POST["address"]);
    }
    
    // Validate phone
    if (empty($_POST["phone"])) {
        $errors['phone'] = "Phone number is required";
    } else {
        $phone = test_input($_POST["phone"]);
        if (!preg_match("/^07[0-9]{8}$/", $phone)) {
            $errors['phone'] = "Phone must start with 07 and be 10 digits";
        }
    }
    
    // Validate email
    if (empty($_POST["email"])) {
        $errors['email'] = "Email is required";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !strpos($email, '@gmail.com')) {
            $errors['email'] = "Valid Gmail address is required";
        }
    }
    
    // If no errors, save to database
    if (empty($errors)) {
        // Prepare order items as JSON
        $orderItemsJson = json_encode($orderItems);
        
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO orders (full_name, address, phone, email, order_items, subtotal, delivery_fee, total_price, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $status = "Pending";
        $stmt->bind_param("sssssddds", $fullName, $address, $phone, $email, $orderItemsJson, $subtotal, $deliveryFee, $totalPrice, $status);
        
        if ($stmt->execute()) {
            // Clear cart after successful order
            unset($_SESSION['cart']);
            header("Location: ordersuccess.php");
            exit();
        } else {
            $errors['database'] = "Error saving order: " . $conn->error;
        }
    }
}

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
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
        
        .nav-link {
            color: #333;
            font-weight: 500;
            margin: 0 10px;
            position: relative;
        }
        
        .nav-link:hover {
            color: var(--logo-orange);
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
        
        /* Cart Page Styles */
        .cart-container {
            max-width: 1200px;
            margin: 30px auto;
        }
        
        .cart-header {
            margin-bottom: 30px;
        }
        
        .cart-title {
            color: var(--logo-text);
            font-weight: 600;
        }
        
        .cart-item {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
        }
        
        .cart-item-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 20px;
        }
        
        .cart-item-details {
            flex-grow: 1;
        }
        
        .cart-item-title {
            font-weight: 600;
            color: var(--logo-text);
            margin-bottom: 5px;
        }
        
        .cart-item-price {
            color: var(--logo-orange);
            font-weight: 600;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            margin: 10px 0;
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
            width: 50px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 5px;
            margin: 0 10px;
        }
        
        .remove-btn {
            background: none;
            border: none;
            color: #dc3545;
            cursor: pointer;
            margin-left: 20px;
        }
        
        .remove-btn:hover {
            color: #c82333;
        }
        
        .summary-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 20px;
            position: sticky;
            top: 100px;
        }
        
        .summary-title {
            color: var(--logo-text);
            font-weight: 600;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .summary-total {
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--logo-orange);
            border-top: 1px solid #eee;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        .btn-checkout {
            background-color: var(--logo-orange);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 500;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s;
        }
        
        .btn-checkout:hover {
            background-color: #e07d00;
            transform: translateY(-2px);
        }
        
        .empty-cart {
            text-align: center;
            padding: 50px 0;
        }
        
        .empty-cart-icon {
            font-size: 5rem;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        /* Footer Styles */
        footer {
            background-color: #2c3e50;
            color: white;
            padding: 50px 0 20px;
            margin-top: 50px;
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
            .cart-item {
                flex-direction: column;
                text-align: center;
            }
            
            .cart-item-img {
                margin-right: 0;
                margin-bottom: 15px;
            }
            
            .quantity-control {
                justify-content: center;
            }
            
            .remove-btn {
                margin-left: 0;
                margin-top: 10px;
            }
        }
        
        /* Checkout Form Styles */
        .checkout-form {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 30px;
            margin-top: 30px;
        }
        
        .form-label {
            font-weight: 500;
            color: var(--logo-text);
        }
        
        .form-control:focus {
            border-color: var(--logo-orange);
            box-shadow: 0 0 0 0.25rem rgba(255, 139, 0, 0.25);
        }
        
        .invalid-feedback {
            color: #dc3545;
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
                    <a href="signin.php"> 
                    <button class="sign-in-btn d-none d-md-inline-flex">
                        <i class="fas fa-user"></i> Sign In
                    </button>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Cart Content -->
    <div class="container cart-container">
        <div class="cart-header">
            <h1 class="cart-title"><i class="fas fa-shopping-cart me-2"></i> Your Cart</h1>
        </div>
        
        <div class="row">
            <div class="col-lg-8">
                <?php if (!empty($orderItems)): ?>
                    <?php foreach ($orderItems as $item): ?>
                        <div class="cart-item">
                            <img src="Images/<?php echo $item['id']; ?>.jpeg" alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-item-img">
                            <div class="cart-item-details">
                                <h3 class="cart-item-title"><?php echo htmlspecialchars($item['name']); ?></h3>
                                <div class="cart-item-price">Rs. <?php echo number_format($item['price'], 2); ?></div>
                                
                                <form method="post" class="quantity-control">
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    
                                    <button type="submit" name="action" value="decrement" class="quantity-btn">-</button>
                                    <input type="text" class="quantity-input" value="<?php echo $item['quantity']; ?>" readonly>
                                    <button type="submit" name="action" value="increment" class="quantity-btn">+</button>
                                    
                                    <button type="submit" name="action" value="remove" class="remove-btn">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </form>
                            </div>
                            <div class="cart-item-total">
                                <strong>Rs. <?php echo number_format($item['total'], 2); ?></strong>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-cart">
                        <div class="empty-cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h3>Your cart is empty</h3>
                        <p>Looks like you haven't added any items to your cart yet.</p>
                        <a href="ourmenu.php" class="btn btn-primary">Browse Menu</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($orderItems)): ?>
            <div class="col-lg-4">
                <div class="summary-card">
                    <h4 class="summary-title">Order Summary</h4>
                    
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>Rs. <?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Delivery Fee:</span>
                        <span>Rs. <?php echo number_format($deliveryFee, 2); ?></span>
                    </div>
                    
                    <div class="summary-row summary-total">
                        <span>Total:</span>
                        <span>Rs. <?php echo number_format($totalPrice, 2); ?></span>
                    </div>
                    
                    <button class="btn-checkout" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                        <i class="fas fa-credit-card me-2"></i> Proceed to Checkout
                    </button>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($orderItems)): ?>
        <!-- Checkout Form Modal -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #e07d00; color: white;">
                <h5 class="modal-title" id="checkoutModalLabel">Complete Your Order</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fullName" class="form-label">Full Name</label>
                                <input type="text" class="form-control <?php echo (!empty($errors['fullName'])) ? 'is-invalid' : ''; ?>" 
                                       id="fullName" name="fullName" value="<?php echo $fullName; ?>" required>
                                <div class="invalid-feedback"><?php echo $errors['fullName'] ?? ''; ?></div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control <?php echo (!empty($errors['address'])) ? 'is-invalid' : ''; ?>" 
                                          id="address" name="address" rows="3" required><?php echo $address; ?></textarea>
                                <div class="invalid-feedback"><?php echo $errors['address'] ?? ''; ?></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control <?php echo (!empty($errors['phone'])) ? 'is-invalid' : ''; ?>" 
                                       id="phone" name="phone" value="<?php echo $phone; ?>" required>
                                <div class="invalid-feedback"><?php echo $errors['phone'] ?? ''; ?></div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control <?php echo (!empty($errors['email'])) ? 'is-invalid' : ''; ?>" 
                                       id="email" name="email" value="<?php echo $email; ?>" required>
                                <div class="invalid-feedback"><?php echo $errors['email'] ?? ''; ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h5>Order Summary</h5>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orderItems as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td>Rs. <?php echo number_format($item['total'], 2); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2">Subtotal:</th>
                                        <td>Rs. <?php echo number_format($subtotal, 2); ?></td>
                                    </tr>
                                    <tr>
                                        <th colspan="2">Delivery Fee:</th>
                                        <td>Rs. <?php echo number_format($deliveryFee, 2); ?></td>
                                    </tr>
                                    <tr class="table-active">
                                        <th colspan="2">Total:</th>
                                        <td>Rs. <?php echo number_format($totalPrice, 2); ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" name="place_order" class="btn btn-lg" style="background-color: #e07d00; color: white; border: none;">
                            <i class="fas fa-check-circle me-2"></i> Place Order
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
        <?php endif; ?>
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
    
</body>
</html>