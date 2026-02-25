<?php 
include 'pogii.php';
if ($_SERVER["REQUEST_METHOD"]=== "POST") {
    $product_id = $_POST["product_id"];
    $product_name = $_POST["product_name"];
    $price = $_POST["price"];
    $stocks = $_POST["stocks"]


    if (!isset($_FILES['product_image']) || $_FILES['product_image']['error']!==0){
      die("Image Upload Failed.")
    }
    $imagedata = file_get_contents($_FILES['product_image']['tmp_name']);

    $sql = "INSERT INTO products
            (product_id, product_name, price, stocks, product_image)
            VALUES (?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isdib", $product_id, $product_name, $price, $stocks, $null);

            // blob data
            $stmt->send_long_data(4, $imagedata);

            if ($stmt->execute()) {
              echo "<script>alert('Successful');window.location.href='admin.php'</script>";
            } else {
              echo "Error:" . $stmt->error;
            }
             $stmt->close();
             $stmt->close();
}
?> 