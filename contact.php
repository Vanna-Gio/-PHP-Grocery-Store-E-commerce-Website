<?php
@include 'config.php';
session_start();
$admin_id = $_SESSION['user_id'];
if(!isset($admin_id)){
    header('location:login.php');
};
if(isset($_POST['send'])){
    $user_id = $_SESSION['user_id'];
    $user_id = filter_var($user_id, FILTER_SANITIZE_NUMBER_INT);
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $number = filter_var($_POST['number'], FILTER_SANITIZE_NUMBER_INT);
    $msg = filter_var($_POST['msg'], FILTER_SANITIZE_STRING);

    $select_contact = $conn->prepare("SELECT * FROM `message` WHERE name = ? AND email = ? AND number = ? AND message = ?");
    $select_contact->execute([$name, $email, $number, $msg]);
    if($select_contact->rowCount() > 0){
        $message[] = 'message sent already!';
    }else{
        $insert_contact = $conn->prepare("INSERT INTO `message`(user_id, name, email, number, message) VALUES(?,?,?,?,?)");
        $insert_contact->execute([$user_id, $name, $email, $number, $msg]);
        $message[] = 'message sent successfully!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>contact</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- custom css file link -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php
    include 'header.php';
    ?>
    <section class="contact">
        <h1 class="title">get in touch</h1>
        <form action="" method= "POST">
            <input type="text" name="name" class="box" placeholder="enter your name" required>
            <input type="email" name="email" class="box" placeholder="enter your email" required>
            <input type="number" name="number" class="box" min="0" placeholder="enter your number" required>
           <textarea name="msg" class="box" placeholder="enter your message" required cols="30"  rows= "10"></textarea>
            <input type="submit" value="send message" class="btn" name="send">
        </form>
    </section>



   <?php
   include 'footer.php';
    ?>
<script src="js/script.js"></script>
   
</body>
</html>