<?php
include 'config.php';
session_start();
if(isset($_POST['submit'])){

    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $pass = $_POST['pass'];

    $select = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
    $select->execute([$email]);
    $row = $select->fetch(PDO::FETCH_ASSOC);

    if($row && password_verify($pass, $row['password'])){
        if($row['user_type'] == 'admin'){
            $_SESSION['admin_id'] = $row['id'];
            header('location:admin_page.php');
            exit();
        }elseif($row['user_type'] == 'user'){
            $_SESSION['user_id'] = $row['id'];
            header('location:home.php');
            exit();
        }else{
            $message[] = 'user type not found!';
        }
    }else{
        $message[] = 'incorrect email or password!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- custom css file link -->
    <link rel="stylesheet" href="css/components.css">
</head>
<body>
    
    <?php
    if(isset($message)){
        foreach($message as $message){
            echo '<div class="message">
                <span>'.$message.'</span>
                <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        
    
            </div>';
        }
    }
    ?>
    <section class="form-container">
        <form action="" enctype="multipart/form-data" method="POST">
            <h3>Login Now</h3>
           
            <input type="email" name="email" placeholder="Enter your email" class="box" required>
            <input type="password" name="pass" placeholder="Enter your password" class="box" required>
            
            <input type="submit" value="login now" class="btn" name="submit">
            <p>Don't  have an accout? <a href="register.php">register now</a></p>
        </form>
    </section>
</body>
</html>