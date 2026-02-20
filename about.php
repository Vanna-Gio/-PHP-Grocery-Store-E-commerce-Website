<?php
@include 'config.php';
session_start();
$admin_id = $_SESSION['user_id'];
if(!isset($admin_id)){
    header('location:login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>about</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- custom css file link -->
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
    include 'header.php';
    ?>
    <section class="about">
        <div class="row">
            <div class="box">
                <img src="image/bag.jpg" alt="">
                <h3>Why choose us</h3>
                <p>We provide high-quality products, excellent customer service, and a commitment to your satisfaction. Our team is dedicated to ensuring you have the best experience possible.</p>
                <a href="contact.php" class="btn">Contact Us</a>
            </div>
            <div class="box">
                <img src="image/aboutus.jpg" alt="">
                <h3>What we provide?</h3>
                <p>We offer a wide range of fresh fruits, fast delivery, and reliable customer support to meet all your needs.</p>
                <a href="shop.php" class="btn">Our Shop</a>
            </div>
        </div>
       
    </section>
    <section class="review">
        <h1 class="title">Client reviews</h1>
        <div class="box-container">
            <div class="box">
                <img src="image/user1.jpg" alt="">
                <p>"The best fruit delivery service I've ever used! Fresh and delicious."</p>
                
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <h3>Sovanna Ra</h3>
            </div>
            <div class="box">
                <img src="image/user2.jpg" alt="">
                <p>"Great selection of fruits and fast delivery. Highly recommend!"</p>
              
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <h3>Vanna Gio</h3>
            </div>
        </div>
    </section>
    
<?php
include 'footer.php';
?>
   
</body>
</html>