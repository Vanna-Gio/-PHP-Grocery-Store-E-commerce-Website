<?php
// PHP code to display messages, typically from form submissions or alerts.
if(isset($message)){
    foreach($message as $msg){
        echo '<div class="message">
            <span>'.$msg.'</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        </div>';
    }
}
?>

<header class="header">
    <div class="flex">
        <a href="home.php" class="logo">Grocery<span>Store.</span></a>
        <nav class="navbar">
            <a href="home.php">home</a>
            <a href="shop.php">shop</a>
            <a href="orders.php">orders</a>
            <a href="about.php">about</a>
            <a href="contact.php">contacts</a>
        </nav>
        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <div id="user-btn" class="fas fa-user"></div>
            <a href="search_page.php" id="search-btn" class="fas fa-search"></a>
            <?php 
                            $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
                            $count_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
                            $count_cart_items->execute([$user_id]);
                            $count_wishlist_items = $conn->prepare("SELECT * FROM `whishlist` WHERE user_id = ?");
                            $count_wishlist_items->execute([$user_id]);
                        ?> <a href="wishlist.php"><i class="fas fa-heart"></i><span>(<?= $count_wishlist_items->rowCount();?>)</span></a>
                        <a href="cart.php"><i class="fas fa-shopping-cart"></i><span>(<?= $count_cart_items->rowCount();?>)</span></a>
           
        </div>
        <div class="profile">
            <?php
            // Prepare and execute a SQL query to select user profile data.
            // Assumes $conn is a valid PDO connection object and $_SESSION['user_id'] is set.
            $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ? LIMIT 1");
            $select_profile->execute([$_SESSION['user_id']]);
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
            ?>
            <img src="uploaded_img/<?php echo htmlspecialchars($fetch_profile['image']); ?>" alt="">
            <p><?php echo htmlspecialchars($fetch_profile['name']); ?></p>
            <a href="user_update_profile.php" class="btn">update profile</a>
            <a href="logout.php" class="delete-btn">logout</a>
            <div class="flex-btn">
                <a href="login.php" class="option-btn">login </a>
                <a href="register.php" class="option-btn">register </a>
            </div>
        </div>
        
    </div>
</header>