<?php
@include 'config.php';
session_start();
$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
    header('location:login.php');
}
if(isset($_GET['delete'])){

    $delete_id = (int)$_GET['delete']; // Cast to integer for safety
    $delete_user = $conn->prepare("DELETE FROM `users` WHERE id = ?");
    $delete_user->execute([$delete_id]);
    header('location:admin_users.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>users</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- custom css file link -->
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
    <?php
    include 'admin_header.php'; ?>

<section class="user-accounts">
    <h1 class="title">User Accounts</h1>
    <div class="box-container">
        <?php
        // Initialize the query and parameters
        $sql = "SELECT * FROM `users`";
        $params = [];

        // Check if user_type parameter is set in the URL
        if (isset($_GET['user_type'])) {
            $user_type = $_GET['user_type'];
            // Validate user_type to prevent arbitrary values
            if ($user_type === 'user' || $user_type === 'admin') {
                $sql .= " WHERE user_type = ?";
                $params[] = $user_type;
            }
        }

        $select_users = $conn->prepare($sql);
        $select_users->execute($params);

        if ($select_users->rowCount() > 0) {
            while($fetch_user = $select_users->fetch(PDO::FETCH_ASSOC)){
        ?>
                <div class="box" style="<?php if($fetch_user['id'] == $admin_id) {echo 'display:none;';}; ?>">
                    <img src="uploaded_img/<?php echo htmlspecialchars($fetch_user['image']); ?>" alt="">
                    <p> User ID: <span><?= $fetch_user['id']; ?></span> </p>
                    <p> Username: <span><?= $fetch_user['name']; ?></span> </p>
                    <p> Email: <span><?= $fetch_user['email']; ?></span> </p>
                    <p> User Type: <span style="<?php if ($fetch_user['user_type'] ==
                    'admin'){echo 'color: orange;';}; ?>"><?= $fetch_user['user_type']; ?></span> </p>
                    <a href="admin_users.php?delete=<?= $fetch_user['id']; ?>" onclick="return confirm('delete this user?');" class="delete-btn">Delete</a>
                </div>
        <?php
            }
        } else {
            echo '<p class="empty">No users found!</p>';
        }
        ?>
    </div>
    </section>


    <?php include 'footer.php'; ?>
 <script src="js/script.js"></script>
</body>
</html>