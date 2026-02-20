<?php
// Include the database configuration file
@include 'config.php';

// Start the session
session_start();

// Ensure database connection is established
// If connection is not set or is false, terminate the script
if (!isset($conn) || !$conn) {
    die('Database connection not established.');
}

// Get the user ID from the session
$user_id = $_SESSION['user_id'];

// Redirect to login page if user is not logged in
if (!isset($user_id)) {
    header('location:login.php');
    exit(); // Always exit after a header redirect
}

// Handle adding products to the wishlist
if (isset($_POST['add_to_wishlist'])) {
    // Sanitize and validate product ID
    $pid = filter_var($_POST['pid'], FILTER_SANITIZE_NUMBER_INT);

    // Sanitize and validate product name (should be string)
    $p_name = filter_var($_POST['p_name'], FILTER_SANITIZE_STRING);

    // Sanitize and validate product price (allow floating point numbers)
    $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

    // Sanitize and validate product image name
    $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_STRING);

    // Check if the product is already in the wishlist for the current user
    $check_wishlist_numbers = $conn->prepare("SELECT * FROM `whishlist` WHERE name = ? AND user_id = ?");
    $check_wishlist_numbers->execute([$p_name, $user_id]);

    // Check if the product is already in the cart for the current user
    $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
    $check_cart_numbers->execute([$p_name, $user_id]);

    if ($check_wishlist_numbers->rowCount() > 0) {
        // If already in wishlist, show a message
        $message[] = 'already added to wishlist!';
    } elseif ($check_cart_numbers->rowCount() > 0) {
        // If already in cart, show a message
        $message[] = 'already added to cart!';
    } else {
        // If not in wishlist or cart, insert into wishlist
        $insert_wishlist = $conn->prepare("INSERT INTO `whishlist`(user_id, pid, name, price, image) VALUES(?,?,?,?,?)");
        $insert_wishlist->execute([$user_id, $pid, $p_name, $p_price, $p_image]);
        $message[] = 'added to wishlist!';
    }
}

// Handle adding products to the cart
if (isset($_POST['add_to_cart'])) {
    // Sanitize and validate product ID
    $pid = filter_var($_POST['pid'], FILTER_SANITIZE_NUMBER_INT);

    // Sanitize and validate product name
    $p_name = filter_var($_POST['p_name'], FILTER_SANITIZE_STRING);

    // Sanitize and validate product price
    $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

    // Sanitize and validate product image name
    $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_STRING);

    // Sanitize and validate quantity (should be integer)
    $p_qty = filter_var($_POST['p_qty'], FILTER_SANITIZE_NUMBER_INT);

    // Check if the product is in the wishlist and remove it if present
    $check_wishlist_numbers = $conn->prepare("SELECT * FROM `whishlist` WHERE name = ? AND user_id = ?");
    $check_wishlist_numbers->execute([$p_name, $user_id]);

    if ($check_wishlist_numbers->rowCount() > 0) {
        $delete_wishlist = $conn->prepare("DELETE FROM `whishlist` WHERE name = ? AND user_id = ?");
        $delete_wishlist->execute([$p_name, $user_id]);
    }

    // Check if the product is already in the cart
    $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
    $check_cart_numbers->execute([$p_name, $user_id]);

    if ($check_cart_numbers->rowCount() > 0) {
        // If already in cart, show a message
        $message[] = 'already added to cart!';
    } else {
        // If not in cart, insert into cart
        $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, image, quantity) VALUES(?,?,?,?,?,?)");
        $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_image, $p_qty]);
        $message[] = 'added to cart!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shop</title>
    <!-- font awesome cdn link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- custom css file link -->
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
    // Include the header file
    include 'header.php';

    // Display messages if any
    if(isset($message)){
        foreach($message as $msg){
            echo '<div class="message"><span>' . $msg . '</span> <i class="fas fa-times" onclick="this.parentElement.remove();"></i></div>';
        }
    }
    ?>
    <section class="p-category">
        <a href="category.php?category=fruits">fruits</a>
        <a href="category.php?category=vegetables">vegetables</a>
        <a href="category.php?category=meat">meat</a>
        <a href="category.php?category=fish">fish</a>
    </section>

    <section class="product">
        <h1 class="title">latest products</h1>
        <div class="box-container">
            <?php
            // Select all products from the database
            $select_products = $conn->prepare("SELECT * FROM `products`");
            $select_products->execute();

            // Check if there are products to display
            if ($select_products->rowCount() > 0) {
                // Loop through each product and display it
                while ($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)) {
            ?>
            <form action="" class="box" method="POST">
                <div class="price">$<span><?= htmlspecialchars($fetch_product['price']); ?></span>/-</div>
                <a href="view_page.php?pid=<?= htmlspecialchars($fetch_product['id']); ?>" class="fas fa-eye"></a>
                <img src="uploaded_img/<?= htmlspecialchars($fetch_product['image']); ?>" alt="">
                <div class="name"><?= htmlspecialchars($fetch_product['name']); ?></div>
                <input type="hidden" value="<?= htmlspecialchars($fetch_product['id']); ?>" name="pid">
                <input type="hidden" value="<?= htmlspecialchars($fetch_product['name']); ?>" name="p_name">
                <input type="hidden" value="<?= htmlspecialchars($fetch_product['price']); ?>" name="p_price">
                <input type="hidden" value="<?= htmlspecialchars($fetch_product['image']); ?>" name="p_image">
                <input type="number" min="1" value="1" name="p_qty" class="qty">
                <input type="submit" value="add to wishlist" class="option-btn" name="add_to_wishlist">
                <input type="submit" value="add to cart" class="btn" name="add_to_cart">
            </form>
            <?php
                }
            } else {
                // If no products are added yet, display a message
                echo '<p class="empty">no products added yet!</p>';
            }
            ?>
        </div>
    </section>

    <?php
    // Include the footer file
    include 'footer.php';
    ?>
    <script src="js/script.js"></script>
</body>
</html>
