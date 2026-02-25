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

    
     <?php include 'header.php';?>

     <div class="container">

     <section>
        <form ation="upload.php" method="post" class="add-product-form" enctype="multipart/form-data">
        <h3>Add a new product</h3>
        <input type="number" name="product_id" placeholder="enter the product id" class="box" required>
        <input type="text" name="product_name"  placeholder="enter the product name" class="box" required>
        <label for="file-upload" class="custom-file">
            Upload Image</label>
        <input id="file-upload" type="file" name="product_image" hidden/>

        <input type="number" name="price" placeholder="Price" class="box" required>
        <input type="stocks" name="stocks" placeholder="Stocks" class="box" required>
        <input type="submit" value="Add the Product" name="add_product" class="btn">
</section>
</form>
</body>
</html>