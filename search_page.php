<?php
@include 'config.php';
session_start();
$admin_id = $_SESSION['user_id'];
if(!isset($admin_id)){
    header('location:login.php');
};
if(isset($_POST['add_to_wishlist'])){
    $pid = filter_var($_POST['pid'], FILTER_SANITIZE_NUMBER_INT);
    $p_name = filter_var($_POST['p_name'], FILTER_SANITIZE_STRING);
    $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_STRING);
    
    $check_wishlist_numbers = $conn->prepare("SELECT * FROM `whishlist` WHERE name = ? AND user_id = ?");
    $check_wishlist_numbers->execute([$p_name, $admin_id]);

    $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
    $check_cart_numbers->execute([$p_name, $admin_id]);
    
    if($check_wishlist_numbers->rowCount() > 0){
        $message[] = 'already added to wishlist!';
    } elseif($check_cart_numbers->rowCount() > 0){
        $message[] = 'already added to cart!';
    } else {
        $insert_wishlist = $conn->prepare("INSERT INTO `whishlist`(user_id, pid, name, price, image) VALUES(?,?,?,?,?)");
        $insert_wishlist->execute([$admin_id, $pid, $p_name, $p_price, $p_image]);
        $message[] = 'added to wishlist!';
    }
}
if(isset($_POST['add_to_cart'])){
    $pid = filter_var($_POST['pid'], FILTER_SANITIZE_NUMBER_INT);
    $p_name = filter_var($_POST['p_name'], FILTER_SANITIZE_STRING);
    $p_price = filter_var($_POST['p_price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $p_image = filter_var($_POST['p_image'], FILTER_SANITIZE_STRING);
    $p_qty = filter_var($_POST['p_qty'], FILTER_SANITIZE_NUMBER_INT);

    $check_wishlist_numbers = $conn->prepare("SELECT * FROM `whishlist` WHERE name = ? AND user_id = ?");
    $check_wishlist_numbers->execute([$p_name, $admin_id]);

    if($check_wishlist_numbers->rowCount() > 0){
        $delete_wishlist = $conn->prepare("DELETE FROM `whishlist` WHERE name = ? AND user_id = ?");
        $delete_wishlist->execute([$p_name, $admin_id]);
    }

    $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
    $check_cart_numbers->execute([$p_name, $admin_id]);
    
    if($check_cart_numbers->rowCount() > 0){
        $message[] = 'already added to cart!';
    } else {
        $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, image, quantity) VALUES(?,?,?,?,?,?)");
        $insert_cart->execute([$admin_id, $pid, $p_name, $p_price, $p_image, $p_qty]);
        $message[] = 'added to cart!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>search page</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- custom css file link -->
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
    include 'header.php';
    ?>
    <section class="search-form">
        <form action="" method="post">
            <input type="text" name="search_box" placeholder="search products..." class="box" required>
            <button type="submit" name="search_btn" class="btn">search</button>
        </form>
    </section>
<?php
if(isset($_POST['search_btn'])){
  
?>
    <section class="product" style="padding-top: 0;">
        
        <div class="box-container">
            
            <?php
            $search_box = $_POST['search_box'];
            $search_box = filter_var($search_box, FILTER_SANITIZE_STRING);
            $select_products = $conn->prepare("SELECT * FROM `products` WHERE name LIKE '%{$search_box}%' OR category LIKE '%{$search_box}%'");
            $select_products->execute();
            if($select_products->rowCount() > 0){
                while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
            ?>
            <form action="" class="box" method="POST">
                <div class="price">$<span><?=$fetch_product['price']; ?></span>/-</div>
                <a href="view.page.php?pid=<?= $fetch_product['id']; ?>" class="fas fa-eye"></a>
                <img src="uploaded_img/<?=$fetch_product['image']; ?>" alt="">
                <div class="name"><?= $fetch_product['name']; ?></div>
                <input type="hidden" value="<?= $fetch_product['id']; ?>" name="pid" >
                <input type="hidden" value="<?= $fetch_product['name']; ?>" name="p_name" >
                <input type="hidden" value="<?= $fetch_product['price']; ?>" name="p_price" >
                <input type="hidden" value="<?= $fetch_product['image']; ?>" name="p_image" >
                <input type="number" min="1" value="1" name="p_qty" class="qty">       
                <input type="submit"  value="add to wishlist" class="option-btn" name="add_to_wishlist">
                <input type="submit"  value="add to cart" class="btn" name="add_to_cart">
                

            </form>
            <?php
                }
            }else{
                echo '<p class="empty">no products added yet!</p>';
            }
            ?>
        </div>
    </section>
    <?php
    } else {
        echo '<p class="empty">no result found!</p>';
    }
    ?>
    <?php 
    $filter_path = __DIR__ . '/filter.php';
    if (file_exists($filter_path)) {
        include $filter_path;
    } else {
        // Optionally display a message or handle the missing file gracefully
        // echo '<!-- filter.php not found -->';
    }
    ?>
    <?php include 'footer.php'; ?>

   
<script src="js/script.js"></script>
   
</body>
</html>