<?php
// Include the database configuration file
@include 'config.php';

// Start the session
session_start();

// Get the user ID from the session
$user_id = $_SESSION['user_id'];

// Redirect to login page if user is not logged in
if (!isset($user_id)) {
    header('location:login.php');
    exit(); // Always exit after a header redirect
}

// Handle adding products from wishlist to cart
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

    // Check if the product is already in the cart
    $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
    $check_cart_numbers->execute([$p_name, $user_id]);

    if ($check_cart_numbers->rowCount() > 0) {
        $message[] = 'already added to cart!';
    } else {
        // If not in cart, check if it's in the wishlist and delete it from there
        $check_wishlist_numbers = $conn->prepare("SELECT * FROM `whishlist` WHERE name = ? AND user_id = ?");
        $check_wishlist_numbers->execute([$p_name, $user_id]);

        if ($check_wishlist_numbers->rowCount() > 0) {
            $delete_wishlist = $conn->prepare("DELETE FROM `whishlist` WHERE name = ? AND user_id = ?");
            $delete_wishlist->execute([$p_name, $user_id]);
        }

        // Insert product into the cart
        $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
        $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
        $message[] = 'added to cart!';
    }
}

// Handle deleting a single product from wishlist
if (isset($_GET['delete'])) {
    $delete_id = (int)filter_var($_GET['delete'], FILTER_SANITIZE_NUMBER_INT); // Cast to integer
    $delete_wishlist_item = $conn->prepare("DELETE FROM `whishlist` WHERE id = ?");
    $delete_wishlist_item->execute([$delete_id]);
    header('location:wishlist.php');
    exit();
}

// Handle deleting all products from wishlist for the current user
if (isset($_GET['delete_all'])) {
    $delete_all_wishlist = $conn->prepare("DELETE FROM `whishlist` WHERE user_id = ?");
    $delete_all_wishlist->execute([$user_id]);
    header('location:wishlist.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>wishlist</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <section class="wishlist">
        <h1 class="title">products added</h1>
        <div class="box-container">
            <?php
            $grand_total = 0;
            $select_wishlist = $conn->prepare("SELECT * FROM `whishlist` WHERE user_id = ?");
            $select_wishlist->execute([$user_id]);
            if ($select_wishlist->rowCount() > 0) {
                while ($fetch_wishlist = $select_wishlist->fetch(PDO::FETCH_ASSOC)) {
            ?>
              <form action="" method="POST" class="box">
                <a href="view_page.php?pid=<?= htmlspecialchars($fetch_wishlist['pid']); ?>" class="fas fa-eye"></a>
                <a href="wishlist.php?delete=<?= htmlspecialchars($fetch_wishlist['id']); ?>" class="fas fa-times" onclick="return confirm('delete this from wishlist?');"></a>
                <img src="uploaded_img/<?= htmlspecialchars($fetch_wishlist['image']); ?>" alt="">
                <div class="name"><?= htmlspecialchars($fetch_wishlist['name']); ?></div>
                <div class="price">$<?= htmlspecialchars($fetch_wishlist['price']); ?>/-</div>
                <input type="number" name="p_qty" class="qty" min="1" value="1">
                <input type="hidden" name="pid" value="<?= htmlspecialchars($fetch_wishlist['pid']); ?>">
                <input type="hidden" name="p_name" value="<?= htmlspecialchars($fetch_wishlist['name']); ?>">
                <input type="hidden" name="p_price" value="<?= htmlspecialchars($fetch_wishlist['price']); ?>">
                <input type="hidden" name="p_image" value="<?= htmlspecialchars($fetch_wishlist['image']); ?>">
                <input type="submit" value="add to cart" class="btn" name="add_to_cart">
              </form>
            <?php
                    // Add item price to grand total
                    $grand_total += $fetch_wishlist['price'];
                }
            } else {
                // If no products in wishlist, display a message
                echo '<p class="empty">No products added to wishlist!</p>';
            }
            ?>
        </div>
        <div class="wishlist-total">
            <p class="grand-total">Grand Total: <span>$<?= htmlspecialchars($grand_total); ?>/-</span></p>
            <a href="shop.php" class="option-btn">continue shopping</a>
            <a href="wishlist.php?delete_all" class="delete-btn <?= ($grand_total > 0) ? '' : 'disabled'; ?>" onclick="return confirm('Delete all items from wishlist?');">delete all</a>
        </div>
    </section>

   <?php
   // Include the footer file
   include 'footer.php';
   ?>
   <script src="js/script.js"></script>
</body>
</html>