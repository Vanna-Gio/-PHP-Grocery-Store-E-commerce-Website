<?php
// Include the database configuration file
@include 'config.php';

// Start the session
session_start();

// Get the user ID from the session
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
} else {
    // Redirect to login page if user is not logged in
    header('location:login.php');
    exit(); // Always exit after a header redirect
}

// Initialize messages array
$message = [];

// Handle placing an order
if (isset($_POST['order'])) {
    // Sanitize and validate input data
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    // Use FILTER_SANITIZE_NUMBER_INT for phone number if only digits are allowed
    $number = filter_var($_POST['number'], FILTER_SANITIZE_NUMBER_INT);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $method = filter_var($_POST['method'], FILTER_SANITIZE_STRING);
    $flat = filter_var($_POST['flat'], FILTER_SANITIZE_STRING);
    $city = filter_var($_POST['city'], FILTER_SANITIZE_STRING);
    $state = filter_var($_POST['state'], FILTER_SANITIZE_STRING);
    // Use FILTER_SANITIZE_NUMBER_INT for pin code if only digits are allowed
    $pin_code = filter_var($_POST['pin_code'], FILTER_SANITIZE_NUMBER_INT);

    // Construct the full address
    $address = 'flat no. ' . htmlspecialchars($flat) . ', ' . htmlspecialchars($city) . ', ' . htmlspecialchars($state) . ' - ' . htmlspecialchars($pin_code);

    // Initialize variables for cart products and total price
    $cart_grand_total = 0;
    $cart_products = [];

    // Select items from the user's cart
    $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
    $select_cart->execute([$user_id]);
    if ($select_cart->rowCount() > 0) {
        while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
            // Add product name and quantity to products array
            $cart_products[] = htmlspecialchars($fetch_cart['name']) . ' (' . htmlspecialchars($fetch_cart['quantity']) . ')';
            // Calculate total price for all items in cart
            $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']);
            $cart_grand_total += $sub_total;
        }
    }

    // Join all product strings with a comma and space
    $total_products = implode(', ', $cart_products);
    $placed_on = date('d-M-Y'); // Current date for order placement

    // Only place order if cart is not empty
    if ($cart_grand_total > 0) {
        // Check if an order with the same details already exists (simple duplicate check)
        $check_order = $conn->prepare("SELECT * FROM `orders` WHERE name = ? AND number = ? AND email = ? AND method = ? AND address = ? AND total_products = ? AND total_price = ?");
        $check_order->execute([$name, $number, $email, $method, $address, $total_products, $cart_grand_total]);

        if ($check_order->rowCount() > 0) {
            $message[] = 'order already placed!';
        } else {
            // Insert the new order into the database
            $insert_order = $conn->prepare("INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price, placed_on, payment_status) VALUES(?,?,?,?,?,?,?,?,?,?)");
            $insert_order->execute([$user_id, $name, $number, $email, $method, $address, $total_products, $cart_grand_total, $placed_on, 'pending']);
            $message[] = 'order placed successfully!';

            // Clear the user's cart after successful order placement
            $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
            $delete_cart->execute([$user_id]);
        }
    } else {
        $message[] = 'Your cart is empty!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <section class="display-orders">
        <h1 class="title">your orders</h1>
        <div class="box-container">
            <?php
            $grand_total = 0;
            $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
            $select_cart->execute([$user_id]);
            if ($select_cart->rowCount() > 0) {
                while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
                    $sub_total = ($fetch_cart['price'] * $fetch_cart['quantity']);
                    $grand_total += $sub_total;
            ?>
                    <p> <?= htmlspecialchars($fetch_cart['name']); ?> <span>(<?= htmlspecialchars($fetch_cart['price']); ?> x <?= htmlspecialchars($fetch_cart['quantity']); ?>)</span> </p>
            <?php
                }
            } else {
                echo '<p class="empty">your cart is empty!</p>';
            }
            ?>
        </div>
        <div class="grand-total">Grand Total: <span>$<?= htmlspecialchars($grand_total); ?>/-</span></div>
    </section>

    <section class="checkout-orders">
        <form action="" method="POST">
            <h3>place your order</h3>
            <div class="flex">
                <div class="inputBox">
                    <span>your name: </span>
                    <input type="text" name="name" placeholder="enter your name" class="box" required value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                </div>
                <div class="inputBox">
                    <span>your number: </span>
                    <input type="number" name="number" placeholder="enter your number" class="box" required value="<?= isset($_POST['number']) ? htmlspecialchars($_POST['number']) : ''; ?>">
                </div>
                <div class="inputBox">
                    <span>your email: </span>
                    <input type="email" name="email" placeholder="enter your email" class="box" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="inputBox">
                    <span>payment method: </span>
                    <select name="method" class="box" required>
                        <option value="cash on delivery" <?= (isset($_POST['method']) && $_POST['method'] == 'cash on delivery') ? 'selected' : ''; ?>>cash on delivery</option>
                        <option value="credit card" <?= (isset($_POST['method']) && $_POST['method'] == 'credit card') ? 'selected' : ''; ?>>credit card</option>
                        <option value="ABA" <?= (isset($_POST['method']) && $_POST['method'] == 'ABA') ? 'selected' : ''; ?>>ABA</option>
                        <option value="ACLIDA" <?= (isset($_POST['method']) && $_POST['method'] == 'ACLIDA') ? 'selected' : ''; ?>>ACLIDA</option>
                    </select>
                </div>
                <div class="inputBox">
                    <span>address line 01: </span>
                    <input type="text" name="flat" placeholder="e.g. flat number" class="box" required value="<?= isset($_POST['flat']) ? htmlspecialchars($_POST['flat']) : ''; ?>">
                </div>
                <div class="inputBox">
                    <span>city: </span>
                    <input type="text" name="city" placeholder="e.g. Phnom Penh" class="box" required value="<?= isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>">
                </div>
                <div class="inputBox">
                    <span>state: </span>
                    <input type="text" name="state" placeholder="e.g. Phnom Penh" class="box" required value="<?= isset($_POST['state']) ? htmlspecialchars($_POST['state']) : ''; ?>">
                </div>
                <div class="inputBox">
                    <span>pin code: </span>
                    <input type="number" name="pin_code" placeholder="e.g. 12345" class="box" required value="<?= isset($_POST['pin_code']) ? htmlspecialchars($_POST['pin_code']) : ''; ?>">
                </div>
            </div>
            <input type="submit" name="order" class="btn <?= ($grand_total > 0) ? '' : 'disabled'; ?>" value="place order">
        </form>
    </section>

    <?php
    // Include the footer file
    include 'footer.php';
    ?>
    <script src="js/script.js"></script>
</body>
</html>