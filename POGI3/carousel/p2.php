<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>G4BShoe - Shop</title>
    <link href="../assets/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="carousel.css" rel="stylesheet"/>
    <style>
        body {
            background-color: black;
            padding: 0;
            color: white;
        }
        nav {
            background-color: #4682B4;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin-right: 1rem;
            font-size: 1.1rem;
            transition: 0.3s ease;
        }
        .nav-link:hover { color: black !important; }
        .navbar-brand { color: white !important; font-weight: bold; }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            width: 90%;
            margin: auto;
            padding: 20px 10px;
        }
        .product-card {
            padding: 20px;
            background: rgba(135, 206, 235, 0.1);
            transition: transform 0.3s ease;
            border-radius: 25px;
            border: 2px solid skyblue;
            text-align: center;
        }
        .product-card:hover { transform: translateY(-10px); background: rgba(135, 206, 235, 0.2); }
        .product-image-holder img {
            width: 100%;
            height: 200px;
            object-fit: contain;
            border-radius: 15px;
            margin-bottom: 15px;
        }
        .label-box { margin-bottom: 8px; font-size: 0.9rem; }
        .label-box strong { color: skyblue; }

        /* Buttons */
        .btn-group { display: flex; gap: 10px; margin-top: 15px; }
        .add-cart, .buy-now {
            flex: 1;
            border-radius: 8px;
            padding: 10px;
            font-size: 0.85rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .add-cart { background: transparent; color: white; border: 1px solid skyblue; }
        .buy-now { background: skyblue; color: black; border: 1px solid skyblue; }
        .add-cart:hover { background: skyblue; color: black; }

        /* Modal Overhaul */
        .modal {
            margin:auto;
            width: 30%;
            height: 84%;
            background: rgba(255, 255, 255, 0.5);
            text-align:center;
            top:0;
            left:35%;
        }
        .modal.active { display: flex; }
        .modal-box {
            background: rgba(255, 255, 255, 0.2);
            height:100%;
            color: black;
            width: 100%;
            max-width: 450px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 25px;
            border-radius: 20px;
            border: 5px solid skyblue;
            position: relative;
        }
        .modal-box input, .modal-box select {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        /* Size Chart Table */
        .size-chart {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
            font-size: 0.8rem;
        }
        .size-chart th, .size-chart td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: center;
        }
        .size-chart th { background-color: skyblue; color: black; }

        footer {
            background-color: #4682B4;
            color: white;
            padding: 20px;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">G4BShoe</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="lala.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="product2.php">Product</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">About Us</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="loc.php">Our Store Location</a></li>
            <li><a class="dropdown-item" href="aboutus.php">Who We are</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="size.php">Size Guide</a></li>
          </ul>
        </li>
        <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<section>
    <?php
    include 'pogii.php';
    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);
    ?>

    <div class="product-grid">
    <?php
    if ($result->num_rows > 0) {
        while($product = $result->fetch_assoc()) { 
    ?>           
        <div class="product-card">
             <div class="product-image-holder">
                <img src="shop.php?id=<?php echo $product['product_id']; ?>" alt="Product Image">
             </div>
              <div class="label-box"><strong>Product:</strong> <?php echo $product['product_name'];?></div>
               <div class="label-box"><strong>Price:</strong> ₱<?php echo number_format($product['price'], 2) ?></div>
                <div class="label-box"><strong>Stocks:</strong> <?php echo $product['stocks'];?></div>

                 <div class="btn-group">
                    <button class="add-cart" onclick="addToCart(<?php echo $product['product_id']; ?>)">Add to Cart</button>
                    <button class="buy-now" onclick="openModal('<?php echo $product['product_id'] ?>', '<?php echo $product['product_name']?>', '<?php echo $product['price']?>')">Buy Now</button>
                 </div>
        </div>
    <?php 
        }
    } else {
        echo "<p>No products available.</p>";
    }
    $conn->close();
    ?>
    </div>

    <div class="modal" id="modal">
        <div class="modal-box">
            <h4 style="text-align:center;"><strong>Confirm Order</strong></h4>
            <hr>
            <form action="laler.php" method="POST">
                <input type="hidden" name="product_id" id="product_id">
                
                <div style="text-align:center;">
                    <img src="" id="img_id" alt="Product Preview" style="max-height: 120px; margin-bottom: 10px;">
                </div>

                <label><b>Product Name:</b></label>
                <input type="text" name="product_name" id="product_name" readonly>

                <label><b>Price (PHP):</b></label>
                <input type="number" name="price" id="price" readonly>

                <p style="margin-bottom: 5px; color: #4682B4;"><b>Size Reference (US Men's):</b></p>
                
                <table class="size-chart">
                    <thead>
                        <tr><th>US</th><th>UK</th><th>EU</th><th>CM</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>8</td><td>7</td><td>41</td><td>26</td></tr>
                        <tr><td>9</td><td>8</td><td>42</td><td>27</td></tr>
                        <tr><td>10</td><td>9</td><td>43</td><td>28</td></tr>
                        <tr><td>11</td><td>10</td><td>44</td><td>29</td></tr>
                    </tbody>
                </table>

                <label><b>Select Size:</b></label>
                <select name="selected_size" required>
                    <option value="">-- Choose Size --</option>
                    <option value="8">US 8</option>
                    <option value="9">US 9</option>
                    <option value="10">US 10</option>
                    <option value="11">US 11</option>
                </select>
                <label><b>Quantity:</b></label>
                <input type="number" name="total_order" id="total_order" oninput="computeTotal()" required min="1">

                <label><b>Total Price:</b></label>
                <input type="number" name="total_price" id="total_price" readonly>

                <div style="display:flex; gap: 10px;">
                    <button type="submit" class="buy-now" style="flex:2;">Place Order</button>
                    <button type="button" class="add-cart" style="color:black; border-color:black;" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</section>

<footer>
    <p>&copy; 2026 G4BShoe. All Rights Reserved.</p>
</footer>

<script>
  function openModal(id, name, price) {
    document.getElementById("modal").classList.add("active");
    document.getElementById("product_id").value = id;
    document.getElementById("product_name").value = name;
    document.getElementById("price").value = price;
    document.getElementById("total_order").value = "";
    document.getElementById("total_price").value = "";
    document.getElementById("img_id").src = "shop.php?id=" + id;
  }

  function closeModal(){
    document.getElementById("modal").classList.remove("active");
  }

  function computeTotal() {
    let price = document.getElementById("price").value;
    let qty = document.getElementById("total_order").value;
    document.getElementById("total_price").value = price * qty;
  }
</script>

<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>