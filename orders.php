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
    <title>orderse</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- custom css file link -->
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
    include 'header.php';
    ?>
    <section class="placed-orders">
        <h1 class="title">Placed orders</h1>
        <div class="box-container">
        <?php
               $select_orders = $conn->prepare("SELECT * FROM `orders` WHERE user_id = ?");
               $select_orders->execute([$admin_id]);
               if($select_orders->rowCount() > 0){
                   while($order = $select_orders->fetch(PDO::FETCH_ASSOC)){
            ?>
                       <div class="box">
                           <p>placed on: <span><?= $order['placed_on']; ?></span></p>
                           <p>name: <span><?= $order['name']; ?></span></p>
                           <p>email: <span><?= $order['email']; ?></span></p>
                           <p>address: <span><?= $order['address']; ?></span></p>
                           <p>payment method: <span><?= $order['method']; ?></span></p>
                           <p>total price: <span>$<?= $order['total_price']; ?>/-</span></p>
                           <p>payment status: <span style="color:<?= ($order['payment_status'] == 'pending') ? 'red' : 'green'; ?>"><?= $order['payment_status']; ?></span></p>
                       </div>
            <?php
                   }
               } else {
                   echo '<p class="empty">No orders placed yet!</p>';
               }
            ?>
   
        </div>
         </section>
   
    <?php
   include 'footer.php';
   ?>
   <script src="js/script.js"></script>

   
</body>
</html>