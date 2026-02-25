<?php
$conn = mysqli_connect("localhost", "root", "", "ecommerce2");

if(!$conn) {
    die("Not Connected");
}

$name = $_POST['name'];
$price = $_POST['price'];

$image_name = $_FILES['image']['name'];
$image_tmp = $_FILES['image']['tmp_name'];

move_uploaded_file($image_tmp, $image_name);

$sql = "INSERT INTO products(name, price, image)
VALUES('$name', '$price', '$image_name')";

mysqli_query($conn, $sql);

echo"Added"

?>