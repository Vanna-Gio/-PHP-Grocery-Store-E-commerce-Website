<?php
// Include the database configuration file
@include 'config.php';

// Start the session
session_start();

// Get the user ID from the session
// Note: Changed from $admin_id to $user_id for consistency with other files and typical user sessions
$user_id = $_SESSION['user_id'];

// Redirect to login page if user is not logged in
if (!isset($user_id)) {
    header('location:login.php');
    exit(); // Always exit after a header redirect
}

// Handle deleting a single item from the cart
if (isset($_GET['delete'])) {
    // Sanitize and validate the ID of the item to be deleted
    $delete_id = filter_var($_GET['delete'], FILTER_SANITIZE_NUMBER_INT);
    $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE id = ?");
    $delete_cart_item->execute([$delete_id]);
    header('location:cart.php'); // Redirect back to cart page
    exit(); // Always exit after a header redirect
}

// Handle deleting all items from the cart for the current user
if (isset($_GET['delete_all'])) {
    $delete_cart_item = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
    $delete_cart_item->execute([$user_id]); // Corrected: $user_id was undefined here
    header('location:cart.php'); // Redirect back to cart page
    exit(); // Always exit after a header redirect
}

// Handle updating the quantity of a cart item
if (isset($_POST['update_qty'])) {
    // Sanitize and validate cart ID
    $cart_id = filter_var($_POST['cart_id'], FILTER_SANITIZE_NUMBER_INT);

    // Sanitize and validate new quantity
    $p_qty = filter_var($_POST['p_qty'], FILTER_SANITIZE_NUMBER_INT); // Corrected: use FILTER_SANITIZE_NUMBER_INT

    // Update the quantity in the cart table
    $update_qty = $conn->prepare("UPDATE `cart` SET quantity = ? WHERE id = ?");
    $update_qty->execute([$p_qty, $cart_id]);
    $message[] = 'cart quantity updated!'; // Add a message for the user
};
if (isset($_POST['add_to_cart'])) {
    // Sanitize and validate product ID
    $pid = filter_var($_POST['pid'], FILTER_SANITIZE_NUMBER_INT);

    // Sanitize and validate product name
    $p_name = filter_var($_POST['p_name'], FILTER_SANITIZE_STRING);

    // Sanitize and validate product price
    $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

    // Sanitize and validate product image name
    $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_STRING);

    // Sanitize and validate quantity
    $p_qty = filter_var($_POST['p_qty'], FILTER_SANITIZE_NUMBER_INT);

    // Check if the product is already in the wishlist and remove it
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
        $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
        $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
        $message[] = 'added to cart!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>shopping cart</title>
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
    <section class="shopping-cart">
        <h1 class="title">products added to cart</h1>
        <div class="box-container">
            <?php
            $grand_total = 0; // Initialize grand total

            // Select all cart items for the current user
            $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
            $select_cart->execute([$user_id]);

            // Check if there are cart items to display
            if ($select_cart->rowCount() > 0) {
                // Loop through each cart item and display it
                while ($fetch_cart = $select_cart->fetch(PDO::FETCH_ASSOC)) {
            ?>
              <form action="" method="POST" class="box">
                <!-- Delete link with corrected PHP tag and JavaScript return statement -->
                <a href="cart.php?delete=<?= htmlspecialchars($fetch_cart['id']); ?>" class="fas fa-times" onclick="return confirm('Delete this item from cart?');"></a>
                <a href="view_page.php?pid=<?= htmlspecialchars($fetch_cart['pid']); ?>" class="fas fa-eye"></a>

                <img src="uploaded_img/<?= htmlspecialchars($fetch_cart['image']); ?>" alt="">
                <div class="name"><?= htmlspecialchars($fetch_cart['name']); ?></div>
                <div class="price">$<span><?= htmlspecialchars($fetch_cart['price']); ?></span>/-</div>

                <input type="hidden" name="cart_id" value="<?= htmlspecialchars($fetch_cart['id']); ?>">
                <input type="hidden" name="p_name" value="<?= htmlspecialchars($fetch_cart['name']); ?>">
                <input type="hidden" name="p_price" value="<?= htmlspecialchars($fetch_cart['price']); ?>">
                <input type="hidden" name="p_image" value="<?= htmlspecialchars($fetch_cart['image']); ?>">
               <div class="flex-btn">
                    <input type="number" name="p_qty" value="<?= htmlspecialchars($fetch_cart['quantity']); ?>" min="1" class="qty">
                    <input type="submit" value="update" class="option-btn" name="update_qty">
               </div>
               <div class="sub-total"> Sub total: <span>$<?= htmlspecialchars($sub_total = ($fetch_cart['price'] * $fetch_cart['quantity'])); ?>/-</span></div>
              </form>
            <?php
                    // Add subtotal to grand total
                    $grand_total += $sub_total;
                }
            } else {
                // If no products in cart, display a message
                echo '<p class="empty">No products added to cart!</p>';
            }
            ?>
        </div>
        <div class="cart-total">
            <p class="grand-total">Grand Total: <span>$<?= htmlspecialchars($grand_total); ?>/-</span></p>
            <a href="shop.php" class="option-btn">continue shopping</a>
            <!-- Delete all button, disabled if grand_total is 0 or less -->
            <a href="cart.php?delete_all" class="delete-btn <?= ($grand_total > 0) ? '' : 'disabled'; ?>" onclick="return confirm('Delete all items from cart?');">delete all</a>
            <!-- Proceed to checkout button, disabled if grand_total is 0 or less -->
            <a href="checkout.php" class="btn <?= ($grand_total > 0) ? '' : 'disabled'; ?>">proceed to checkout</a>
        </div>
    </section>
    <?php
    // Include the footer file
    include 'footer.php';
    ?>
    <script src="js/script.js"></script>
</body>
</html>
