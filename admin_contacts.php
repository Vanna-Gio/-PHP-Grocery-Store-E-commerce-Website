<?php
@include 'config.php';
session_start();
$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
    header('location:login.php');
}
if(isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $delete_messages = $conn->prepare("DELETE FROM `message` WHERE id = ?");
    $delete_messages->execute([$delete_id]);
    header('location:admin_contacts.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>message</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- custom css file link -->
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
    <?php
    include 'admin_header.php'; ?>

    <section class="messages">
        <h1 class="title">Messages</h1>
        <div class="box-container">
            <?php
            $select_messages = $conn->prepare("SELECT * FROM `message`");
            $select_messages->execute();
            if($select_messages->rowCount() > 0){
                while($fetch_contact = $select_messages->fetch(PDO::FETCH_ASSOC)){
                    ?>
                    <div class="box">
                        <p> User ID : <span><?= $fetch_contact['user_id']; ?></span> </p>
                        <p> Name : <span><?= $fetch_contact['name']; ?></span> </p>
                        <p> Number : <span><?= $fetch_contact['number']; ?></span> </p>
                        <p> Email : <span><?= $fetch_contact['email']; ?></span> </p>
                        <p> Message : <span><?= $fetch_contact['message']; ?></span> </p>
                        <a href="admin_contacts.php?delete=<?= $fetch_contact['id']; ?>" onclick="return confirm('Delete this message?');" class="delete-btn">Delete</a>
                    </div>
                    <?php
                }
            } else {
                echo '<p class="empty">No messages found!</p>';
            }
            ?>
        </div>
    </section>

    <?php include 'footer.php'; ?>

 <script src="js/script.js"></script>
</body>
</html>