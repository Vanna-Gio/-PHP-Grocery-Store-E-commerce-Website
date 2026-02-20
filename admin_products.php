<?php
@include 'config.php';
session_start();
$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
    header('location:login.php');
};
if(isset($_POST['add_product'])){

    $message = array();

    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $category = $_POST['category'];
    $category = filter_var($category, FILTER_SANITIZE_STRING);
    $price = $_POST['price'];
    $price = filter_var($price, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $details = $_POST['details'];
    $details= filter_var($details, FILTER_SANITIZE_STRING);
    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = 'uploaded_img/'.$image;
    $select_products = $conn->prepare("SELECT * FROM `products` WHERE name = ?");
    $select_products->execute([$name]);
    if($select_products->rowCount() > 0){
        $message[] = 'product name already exists!';
    }else{
        $insert_product = $conn->prepare("INSERT INTO `products`(name, category, price, details, image) VALUES(?,?,?,?,?)");
        $insert_product->execute([$name, $category, $price, $details, $image]);
        if($insert_product){
            if($image_size > 2000000){
                $message[] = 'image size is too large!';
            }else{
                move_uploaded_file($image_tmp_name, $image_folder);
                $message[] = 'new product added successfully!';
            }
        }else{
            $message[] = 'could not add the product!';
        }
    }

};
if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    $select_delete_image = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
    $select_delete_image->execute([$delete_id]);
    $fetch_delete_image = $select_delete_image->fetch(PDO::FETCH_ASSOC);
    unlink('uploaded_img/'.$fetch_delete_image['image']);
    $delete_product = $conn->prepare("DELETE FROM `products` WHERE id = ?");
    $delete_product->execute([$delete_id]);
    $delete_wishlist = $conn->prepare("DELETE FROM `whishlist` WHERE pid = ?");
    $delete_wishlist->execute([$delete_id]);
    $delete_cart= $conn->prepare("DELETE FROM `cart` WHERE pid = ?");
    $delete_cart->execute([$delete_id]);
    header('location:admin_products.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- custom css file link -->
    <link rel="stylesheet" href="CSS/admin_style.css">
</head>
<body>
    <?php
    include 'admin_header.php'; ?>
    <section class="add_products">
        <h1 class="title">Add new Products</h1>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="flex">
                <div class="inputBox">
                    <input type="text" name="name" class="box" placeholder="Enter product name" required>
                    <select name="category" class="box" required>
                        <option value="vegetables">vegetables</option>
                        <option value="fruits">fruits</option>
                        
                        <option value="meat">meat</option>
                        <option value="fish">fish</option>
                    </select>
                </div>
                <div class="inputBox">
                    <input type="number" name="price" class="box" placeholder="Enter product price" required>
                    <input type="file" name="image" accept="image/jpg, image/jpeg, image/png" class="box" required>
                </div>
               
            </div>
            <div class="inputBox">
                    <textarea name="details" class="box" placeholder="Enter product description" required></textarea>
            </div>
            <input type="submit" value="Add Product" name="add_product" class="btn">
        </form>

       
    </section>
    <section class="show-products">
        <div class="title">
            products added
        </div>
       
        <div class="box-container">
            <?php
            $select_products = $conn->prepare("SELECT * FROM `products`");
            $select_products->execute();
            if($select_products->rowCount() > 0){
                while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){

            ?>
            <div class="box">
                <div class="price">$<?= $fetch_product['price']; ?></div>
                <img src="uploaded_img/<?= $fetch_product['image']; ?>" alt="">
                <div class="name"><?= $fetch_product['name']; ?></div>
                <div class="category"><?= $fetch_product['category']; ?></div>
                <div class="details"><?= $fetch_product['details']; ?></div>
                <div class="flex-btn">
                    <a href="admin_update_products.php?update=<?= $fetch_product['id']; ?>" class="option-btn">update</a>
                    <a href="admin_products.php?delete=<?= $fetch_product['id']; ?>" class="delete-btn" onclick="return confirm('delete this product?');">delete</a>
                </div>
            </div>
            <?php        
                }

            }else{
                echo '<p class="empty">no products added yet!</p>';
            }
            ?>

        </div>
    </section>
    <?php include 'footer.php'; ?>


 <script src="js/script.js"></script>
</body>
</html>