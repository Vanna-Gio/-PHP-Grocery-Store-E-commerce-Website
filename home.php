<?php
@include 'config.php';
session_start();
$admin_id = $_SESSION['user_id'];
$user_id = $_SESSION['user_id'];
if(!isset($admin_id)){
    header('location:login.php');
}
if(isset($_POST['add_to_wishlist'])){
    $pid = $_POST['pid'];
    $pid = filter_var($pid, FILTER_SANITIZE_NUMBER_INT);
    $p_name = $_POST['p_name'];
    $p_name = filter_var($p_name, FILTER_SANITIZE_STRING);
    $p_price = $_POST['p_price'];
    $p_price = filter_var($p_price, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $p_image = $_POST['p_image'];
    $p_image = filter_var($p_image, FILTER_SANITIZE_STRING);

    $check_wishlist_numbers = $conn->prepare("SELECT * FROM `whishlist` WHERE name = ? AND user_id = ?");
    $check_wishlist_numbers->execute([$p_name, $user_id]);

    $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
    $check_cart_numbers->execute([$p_name, $user_id]);
    if($check_wishlist_numbers->rowCount() > 0){
        $message[] = 'already added to wishlist!';
    }elseif($check_cart_numbers->rowCount() > 0){
        $message[] = 'already added to cart!';
    }else{
        $insert_wishlist = $conn->prepare("INSERT INTO `whishlist`(user_id, pid, name, price, image) VALUES(?,?,?,?,?)");
        $insert_wishlist->execute([$user_id, $pid, $p_name, $p_price, $p_image]);
        $message[] = 'added to wishlist!';
    }
    

}

if(isset($_POST['add_to_cart'])){
    $pid = $_POST['pid'];
    $pid = filter_var($pid, FILTER_SANITIZE_NUMBER_INT);
    $p_name = $_POST['p_name'];
    $p_name = filter_var($p_name, FILTER_SANITIZE_STRING);
    $p_price = $_POST['p_price'];
    $p_price = filter_var($p_price, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $p_image = $_POST['p_image'];
    $p_image = filter_var($p_image, FILTER_SANITIZE_STRING);
    $p_qty = $_POST['p_qty'];
    $p_qty = filter_var($p_qty, FILTER_SANITIZE_NUMBER_INT);

    $check_wishlist_numbers = $conn->prepare("SELECT * FROM `whishlist` WHERE name = ? AND user_id = ?");
    $check_wishlist_numbers->execute([$p_name, $user_id]);

    if($check_wishlist_numbers->rowCount() > 0){
        $delete_wishlist = $conn->prepare("DELETE FROM `whishlist` WHERE name = ? AND user_id = ?");
        $delete_wishlist->execute([$p_name, $user_id]);
    }

    $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
    $check_cart_numbers->execute([$p_name, $user_id]);
    if($check_cart_numbers->rowCount() > 0){
        $message[] = 'already added to cart!';
    } else {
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
    <title>home page</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- custom css file link -->
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
    include 'header.php';
    ?>
    <section class="home-bg">
        
        <div class="home ">
            <div class="content">
                <span>don't panic, go organice</span>
                <h3>Reach For A Healthier You with Organic Foods</h3>
                <p></p>
                <a href="shop.php" class="btn">shop now</a>
            </div>
        </div>
    </section>
    

<section class="home-category">
    <h1 class="title">shop by category</h1>
    <div class="box-container">
        <div class="box">
            <img src="image/orange.jpg" alt="">
            <h3>fruits</h3>
            <p>fresh and organic fruits</p>
            <a href="category.php?category=fruits" class="btn">fruits</a>
        </div>
        <div class="box">
            <img src="https://tse3.mm.bing.net/th/id/OIP.o5JFt17dvD7a27DlEPCxrAHaHa?r=0&w=512&h=512&rs=1&pid=ImgDetMain&o=7&rm=3" alt="">
            <h3>meat</h3>
            <p>fresh and organic meat</p>
            <a href="category.php?category=meat" class="btn">meat</a>
        </div>
        <div class="box">
            <img src="https://tse1.mm.bing.net/th/id/OIP.jF_A79BeTi7Fl5plHBHW9gHaFj?r=0&w=1470&h=1103&rs=1&pid=ImgDetMain&o=7&rm=3" alt="">
            <h3>vegetables</h3>
            <p>fresh and organic vegetables</p>
            <a href="category.php?category=vegetables" class="btn">vegetables</a>
        </div>
        <div class="box">
            <img src="https://img.freepik.com/premium-photo/fresh-fish-sale-fish-market_789279-7631.jpg" alt="">
            <h3>fish</h3>
            <p>fresh and organic fish</p>
            <a href="category.php?category=fish" class="btn">fish</a>
        </div>
    </div>
</section>

<section class="product ">
    <h1 class="title">latest products</h1>
    <div class="box-container">
        
        <?php
        $select_products = $conn->prepare("SELECT * FROM `products` ");
        $select_products->execute();
        if($select_products->rowCount() > 0){
            while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
        ?>
        <form action="" class="box" method="POST">
            <div class="price">$<span><?=$fetch_product['price']; ?></span>/-</div>
            <a href="view_page.php?pid=<?= $fetch_product['id']; ?>" class="fas fa-eye"></a>
            <img src="uploaded_img/<?=$fetch_product['image']; ?>" alt="">
            <div class="name"><?= $fetch_product['name']; ?></div>
            <input type="hidden" value="<?= $fetch_product['id']; ?>" name="pid" >
            <input type="hidden" value="<?= $fetch_product['name']; ?>" name="p_name" >
            <input type="hidden" home-bg ="<?= $fetch_product['price']; ?>" name="p_price" >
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

    <!-- Your main page content goes here -->
<?php include 'footer.php'; ?>
   
<script src="js/script.js"></script>
   
</body>
</html>