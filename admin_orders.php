<?php
@include 'config.php';
session_start();
$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
    header('location:login.php');
}
if(isset($_POST['update_order'])){
    if(isset($_POST['order_id']) && isset($_POST['update_payment'])){
        $order_id = (int)$_POST['order_id']; // Cast to integer for safety
        $update_payment = $_POST['update_payment'];

        // Validate the payment status against allowed values
        $allowed_payment_statuses = ['pending', 'completed'];
        if (in_array($update_payment, $allowed_payment_statuses)) {
            $update_stmt = $conn->prepare("UPDATE `orders` SET payment_status = ? WHERE id = ?");
            $update_stmt->execute([$update_payment, $order_id]);
            $message[] = 'payment status updated successfully!';
        } else {
            $message[] = 'Invalid payment status selected.';
        }
    } else {
        $message[] = 'Please select an order and payment status.';
    }
}
if(isset($_GET['delete'])){
    $delete_id = (int)$_GET['delete']; // Cast to integer for safety
    $delete_order = $conn->prepare("DELETE FROM `orders` WHERE id = ?");
    $delete_order->execute([$delete_id]);
    header('location:admin_orders.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="CSS/admin_style.css">
</head>
<body>
    <?php
    include 'admin_header.php'; ?>
    <section class="placed-orders">
        <h1 class="title">Placed orders</h1>
        <div class="box-container">
            <?php
                // Initialize the query and parameters
                $sql = "SELECT * FROM `orders`";
                $params = [];

                // Check if payment_status parameter is set in the URL
                if (isset($_GET['payment_status'])) {
                    $payment_status = $_GET['payment_status'];
                    // Validate payment_status to prevent arbitrary values
                    $allowed_statuses = ['pending', 'completed'];
                    if (in_array($payment_status, $allowed_statuses)) {
                        $sql .= " WHERE payment_status = ?";
                        $params[] = $payment_status;
                    }
                }

                $select_orders = $conn->prepare($sql);
                $select_orders->execute($params);

                if($select_orders->rowCount() > 0){
                    while($fetch_orders = $select_orders->fetch(PDO::FETCH_ASSOC)){
            ?>
            <div class="box">
                <p>user id: <span><?= $fetch_orders['user_id']; ?></span></p>
                <p>placed on: <span><?= $fetch_orders['placed_on']; ?></span></p>
                <p>name: <span><?= $fetch_orders['name']; ?></span></p>
                <p>email: <span><?= $fetch_orders['email']; ?></span></p>
                <p>number: <span><?= $fetch_orders['number']; ?></span></p>
                <p>address: <span><?= $fetch_orders['address']; ?></span></p>
                <p>total products: <span><?= $fetch_orders['total_products']; ?></span></p>
                <p>total price: <span>$<?= $fetch_orders['total_price']; ?>/-</span></p>
                <p>payment method: <span><?= $fetch_orders['method']; ?></span></p>
                <form action="" method="POST">
                    <input type="hidden" name="order_id" value="<?= $fetch_orders['id']; ?>">
                    <select name="update_payment" class="drop-down">
                        <option value="" selected disabled><?= $fetch_orders['payment_status']; ?></option>
                        <option value="pending">pending</option>
                        <option value="completed">completed</option>
                    </select>
                    <div class="flex-btn">
                        <input type="submit" value="update" name="update_order" class="btn">
                        <a href="admin_orders.php?delete=<?= $fetch_orders['id']; ?>" class="delete-btn" onclick="return confirm('delete this order?');">delete</a>

                    </div>
                </form>

            </div>
            <?php
                 }

                }else{
                    echo '<p class="empty">no orders placed yet!</p>';
                }
            ?>

        </div>
    </section>

    <?php include 'footer.php'; ?>

 <script src="js/script.js"></script>
</body>
</html>