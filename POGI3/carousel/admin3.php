<?php 

@include 'cart.php';

if(isset($_POST['add_product'])){
    $p_name = $_POST ['p_name'];
    $p_prce = $_POST ['p_price'];
    $p_image = $FILES ['p_image']['name'];
    $p_image_tmp_image = $_FILES ['p_image']['tmp_name'];
    $p_image_folder = 'uploaded_img' .$p_iamge;

        $insert_query = mysqli_query ($conn, "INSERT INTO 'products'(name,price,image) VALUES('$p_name', 
        '$p_price', '$p_image')") or die('query failed');

        if($insert_query) {
            move_uploaded_file($p_image_tmp_image, $p_image_folder);
            $message [] = 'Product add succesfully';
        } else {
            $message [] = 'Could Not add the product';
        }
    };
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- font awesome cdn link cdnjs.com-->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
     <link rel="stylesheet" href="style.css">

</head>
<body>

<?php

if(isset($message)) {
    foreach($message as $message) {
        echo '<div class="message"><span>'. $message.'</span> <i class="fas fa-times" onclick="this.parentElement.style.display = 
        `none`;"></i</div>';
    };
};
?>
    
     <?php include 'header.php';?>

     <div class="container">

     <section>
        <form ation="upload.php" method="post" class="add-product-form" enctype="multipart/form-data">

        <h3>Add a new product</h3>
        <input type="text" name="p_name" placeholder="enter the product id" class="box" required>
        <input type="number" name="p_price" min="0" placeholder="enter the product name" class="box" required>
        <input type="file" name="p_image" accept="image/png, image/jpg, image/jpeg" class="box" required>
        <input type="submit" value="add the product" name="add_product" class="btn">
</form>
</section>
<section class="display-product-table">
    <table>
        <thead>
            <th>product image</th>
            <th>product name</th>
            <th>product price</th>
            <th>action</th>
        </thead>

        <tbody>
            <?php
            
            $select_products = mysqli_query($conn, "SELECT * FROM `cart`");
            if(mysqli_num_rows($select_products)> 0) {
                while($rows = mysqli_fetch_assoc($select_products)){

            ?>
            <tr>
                <td><img src="uploaded_img/<?php echo $rows['image'];?>"height="100" alt=""></td>
                <td><?php echo $rows['name']; ?></td>
                <td><?php echo $rows['price'];?>/-</td>
                <td>
                    <a href="admin.php?delete=<?php echo $rows['id']; ?>" class="delete-btn" onclick="return confirm
                    ('Are you sure you want to delete this?');"><i class="fas fa-trash"></i> Delete </a>
                    <a href="admin.php?edit=<?php echo $rows['id'];?>" class="option-btn"><i class="fas fa-edit">
                </i>Update</a>
                </td>
                </tr>
                
                <?php
                };
            }else{
                echo "<div class='Empty'>No Product Added</div>";
            };
            ?>
            </tbody>
        </table>
        </section>
        </div>
</body>
</html>