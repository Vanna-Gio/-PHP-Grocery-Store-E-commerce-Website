<?php
include 'config.php';
if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $pass = $_POST['pass'];
    $pass = filter_var($pass, FILTER_SANITIZE_STRING);
    $cpass = $_POST['cpass'];
    $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

    // Check if image is uploaded
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $image = $_FILES['image']['name'];
        $image = filter_var($image, FILTER_SANITIZE_STRING);
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = 'uploaded_img/'.$image;
    } else {
        $image = '';
        $image_size = 0;
        $image_tmp_name = '';
        $image_folder = '';
    }

    $select = $conn->prepare("SELECT * FROM `users` WHERE email = ?");
    $select->execute([$email]);
    if($select->rowCount() > 0){
        $message[] = 'user already exists!';
    }else{
        if($pass != $cpass){
            $message[] = 'confirm password not matched!';
        }elseif($image_size > 2000000){
            $message[] = 'image size is too large!';
        }else{
            // Use password_hash for better security
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO `users`(name, email, password, image) VALUES(?,?,?,?)");
            $insert->execute([$name, $email, $hashed_pass, $image]);
            if($image_tmp_name && $image_folder){
                move_uploaded_file($image_tmp_name, $image_folder);
            }
            $message[] = 'registered successfully!';
            header('location:login.php');
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>register</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- custom css file link -->
    <link rel="stylesheet" href="css/components.css">
</head>
<body>
    
    <?php
    if(isset($message)){
        foreach($message as $msg){
            echo '<div class="message">
                <span>'.$msg.'</span>
                <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
        
    
            </div>';
        }
    }
    ?>
    <section class="form-container">
    <form action="" enctype="multipart/form-data" method="POST">
        <h3>Register Now</h3>
        <input type="text" name="name" placeholder="Enter your name" class="box" required> 
        <input type="email" name="email" placeholder="Enter your email" class="box" required>
        <input type="password" name="pass" placeholder="Enter your password" class="box" required>
        <input type="password" name="cpass" placeholder="Confirm your password" class="box" required>
        <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png" required>
        <input type="submit" value="register now" class="btn" name="submit">
        <p>Already have an account? <a href="login.php">Login now</a></p>
</form>
    </section>
</body>
</html>