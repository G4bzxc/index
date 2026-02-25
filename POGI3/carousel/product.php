<?php
$conn = mysqli_connect("localhost", "root", "", "ecommerce2");

$result = mysqli_query($conn, "SELECT * FROM prodcuts");
?>

<!DOCTYPE html>
<html>
<body>

<h2>Product</h2>

<?php
while($row = mysqli_fetch_assoc($result)) {
?>
    <div style="border:1px solid black; padding:10px; margin:10px;">
        <img src="/jdvp/<?php echo $row['image'];?>" width="150"><br>
        Name: <?php echo $row['name'];?><br>
        Price: <?php echo $row['price'];?>
</div>
<?php
}
?>

</body>
</html>
