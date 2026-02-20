<?php
@include 'config.php';
session_start();
$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
    header('location:login.php');
    exit();
}

// Fetch current profile info
$fetch_profile = [];
$profile_stmt = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
$profile_stmt->execute([$admin_id]);
if($profile_stmt->rowCount() > 0){
    $fetch_profile = $profile_stmt->fetch(PDO::FETCH_ASSOC);
}

if(isset($_POST['update_profile'])){

    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $update_profile = $conn->prepare("UPDATE `users` SET name = ?, email = ? WHERE id = ?");
    $update_profile->execute([$name, $email, $admin_id]);

    // Image update
    $image = isset($_FILES['image']['name']) ? $_FILES['image']['name'] : '';
    $image_size = isset($_FILES['image']['size']) ? $_FILES['image']['size'] : 0;
    $image_tmp_name = isset($_FILES['image']['tmp_name']) ? $_FILES['image']['tmp_name'] : '';
    $image_folder = 'uploaded_img/'.$image;
    $old_image = isset($_POST['old_image']) ? $_POST['old_image'] : '';

    if(!empty($image)){
        if($image_size > 2000000){
            $message[] = 'image size is too large!';
        }else{
            $update_image = $conn->prepare("UPDATE `users` SET image = ? WHERE id = ?");
            $update_image->execute([$image, $admin_id]);
            move_uploaded_file($image_tmp_name, $image_folder);
            if($old_image && file_exists('uploaded_img/'.$old_image)){
                unlink('uploaded_img/'.$old_image);
            }
            $message[] = 'profile updated successfully!';
        }
    }

    // Password update
    $old_pass = isset($_POST['old_pass']) ? $_POST['old_pass'] : '';
    $update_pass = isset($_POST['update_pass']) ? $_POST['update_pass'] : '';
    $new_pass = isset($_POST['new_pass']) ? $_POST['new_pass'] : '';
    $cnew_pass = isset($_POST['cnew_pass']) ? $_POST['cnew_pass'] : '';

    if(!empty($update_pass) && !empty($new_pass) && !empty($cnew_pass)){
        // Check old password
        if(!password_verify($update_pass, $fetch_profile['password'])){
            $message[] = 'old password not matched!';
        }elseif($new_pass != $cnew_pass){
            $message[] = 'confirm password not matched!';
        }else{
            $hashed_new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $update_pass_query = $conn->prepare("UPDATE `users` SET password = ? WHERE id = ?");
            $update_pass_query->execute([$hashed_new_pass, $admin_id]);
            $message[] = 'password updated successfully!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update  admin profile</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- custom css file link -->
    <link rel="stylesheet" href="css/components.css">
</head>
<body>
    <?php
    include 'admin_header.php'; ?>
    <section class="update-profile">
        <h1 class="tilte">update profile</h1>
       
        <form action="" method="POST" enctype="multipart/form-data">
            <img src="uploaded_img/<?php echo $fetch_profile['image']; ?>"  alt="">
            <div class="flex">
               
               <div class="inputBox">
                <span>username</span>
                <input type="text" name="name" required placeholder="update username" class="box" value="<?php echo $fetch_profile['name']; ?>" required>
                <span>update email</span>
                <input type="email" name="email" required placeholder="update email" class="box" value="<?php echo $fetch_profile['email']; ?>" required>
                <span>update picture</span>
                <input type="file" name="image" accept="image/jpg, image/jpeg, image/png" class="box" >
                <input type="hidden" name="old_image" value="<?php echo $fetch_profile['image']; ?>" >
               
               </div>
         
               <div class="inputBox">
                <input type="hidden" name="old_pass" value="<?php echo $fetch_profile['password']; ?>">
                
                    <span>old password</span>
                    <input type="password" name="update_pass" placeholder="enter old password" class="box" >
                    <span>new password</span>
                    <input type="password" name="new_pass" placeholder="enter new password" class="box" >
                    <span>confirm new password</span>
                    <input type="password" name="cnew_pass" placeholder="confirm new password" class="box" >

               </div>
            </div>
            <div class="flex-btn">
                <input type="submit" class="btn" name="update_profile" value="update now">
                <a href="admin_page.php" class="option-btn">go back</a>
            </div>
        </form>
    </section>


    <?php include 'footer.php'; ?>

 <script src="js/script.js"></script>
</body>
</html>