<?php
@include 'config.php';
session_start();
$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
    header('location:login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="CSS/admin_style.css">
</head>
<body>
    <?php
    include 'admin_header.php'; ?>

    <section class="dashboard">
        <h1 class="title">Admin Dashboard</h1>
        <div class="box-container">
            <div class="box">
                <?php
                $total_pendings = 0;
                $select_pendings = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
                $select_pendings->execute(['pending']);
                while($fetch_pendings = $select_pendings->fetch(PDO::FETCH_ASSOC)){
                    $total_pendings += $fetch_pendings['total_price'];
                }
                ?>
                <h3>$<?= $total_pendings; ?>/-</h3>
                <p>Total Pendings</p>
                <a href="admin_orders.php?payment_status=pending" class= "btn">see orders</a>
            </div>
            <div class="box">
                <?php
                $total_completed = 0;
                $select_completed = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
                $select_completed->execute(['completed']);
                while($fetch_completed = $select_completed->fetch(PDO::FETCH_ASSOC)){
                    $total_completed += $fetch_completed['total_price'];
                }
                ?>
                <h3>$<?= $total_completed; ?>/-</h3>
                <p> Completed orders</p>
                <a href="admin_orders.php?payment_status=completed" class= "btn">see orders</a>
            </div>

            <div class="box">
                <?php
                $select_orders = $conn->prepare("SELECT * FROM `users` WHERE user_type = ?");
                $select_orders->execute(['user']);
                $total_orders = $select_orders->rowCount();
                ?>
                <h3><?= $total_orders; ?></h3>
                <p>orders placed</p>
                <a href="admin_orders.php" class= "btn">see users</a>
            </div>
            <div class="box">
                <?php
                $select_products = $conn->prepare("SELECT * FROM `products`");
                $select_products->execute();
                $total_products = $select_products->rowCount();
                ?>
                <h3><?= $total_products; ?></h3>
                <p> Products added</p>
                <a href="admin_products.php" class= "btn">see products</a>
            </div>
            <div class="box">
                <?php
                $select_users = $conn->prepare("SELECT * FROM `users` WHERE user_type =  ?");
                $select_users->execute(['user']);
                $total_users = $select_users->rowCount();
                ?>
                <h3><?= $total_users; ?></h3>
                <p> Users registered</p>
                <a href="admin_users.php?user_type=user" class= "btn">see users</a>
            </div>
            <div class="box">
                <?php
                $select_admins = $conn->prepare("SELECT * FROM `users` WHERE user_type = ?");
                $select_admins->execute(['admin']);
                $total_admins = $select_admins->rowCount();
                ?>
                <h3><?= $total_admins; ?></h3>
                <p> Admins registered</p>
                <a href="admin_users.php?user_type=admin" class= "btn">see admins</a>
            </div>
            <div class="box">
                <?php
                $select_messages = $conn->prepare("SELECT * FROM `message`");
                $select_messages->execute();
                $total_messages = $select_messages->rowCount();
                ?>
                <h3><?= $total_messages; ?></h3>
                <p> Messages received</p>
                <a href="admin_contacts.php" class= "btn">see messages</a>
            </div>

        </div>

    </section>

    <?php include 'footer.php'; ?>

 <script src="js/script.js"></script>
</body>
</html>