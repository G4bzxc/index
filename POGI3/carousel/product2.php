<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
        z-index: 100;
      }

      nav a {
        color: white;
        text-decoration: none;
        margin-right: 1rem;
        font-size: 1.1rem;
        transition: 0.3s ease;
      }

      nav a:hover {
        color: #ccc;
      }

/* Nav links */
     .nav-link {
        color: white;
        margin-right: 15px;
        font-weight: 500;
        transition: color 0.3s ease;
        display: flex; 
        gap: 20px; 
        align-items: center;
      }

     .nav-link:hover {
        color: black ;
      }


     .nav-link.disabled {
        color: black ;
      }

     .dropdown-menu {
        background-color: whitesmoke;
        border: none;
      }

     .dropdown-item {
        color: black;
        transition: background-color 0.3s ease;
      }

     .dropdown-item:hover {
        background-color: skyblue;
        color: black;
     }


     .form-control {
        border-radius: 20px;
        padding: 0.4rem 1rem;
     }

     .btn-outline-success {
        color: black;
        border-color: black;
        border-radius: 20px;
     }

     .btn-outline-success:hover {
        background-color: black;
        color: white;
     }


     .navbar-toggler {
        border-color: black;
     }

     .navbar-toggler-icon {
        filter: invert(1);
     }

      .search-box {
        padding: 0.5rem;
        border: 1px solid white;
        border-radius: 6px;
        background-color: white;
        color: black;
        width: 200px;
      }

      .profile, .cart {
        color: white;
        text-decoration: none;
      }

      .profile:hover, .cart:hover {
        color: white;
      }

      .right-section {
        display: flex;
        gap: 1rem;
      }

      .right-section a {
        color: white;
        text-decoration: none;
      }

      .right-section a:hover {
        color: white;
      }
      /*product holder*/
      .product-grid {
        display:grid;
        grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
        gap:20px;
        width:90%;
        margin:auto;
        padding:10px;
        color:black;
      }

      .product-card {
        width:100%;
        margin:auto;
        padding:30px;
        color:white;
        background: rgba(135, 206, 235, 0.1);
        transition: transform 0.5s ease, background 0.5s ease;
        border-radius:25px;
        box-shadow:0 0 10px rgba(0, 0, 0, 0.1);
        font-family:Arial, sans-serif;
        border: 3px solid skyblue;
      }

      .product-card:hover {
        transform: translateY(-10px);       
        background: rgba(135, 206, 235, 0.2);
      }

      .product-img-holder {
        width:100%;
        height:250%;
        overflow:hidden;
        margin-bottom:15px;
        border-radius:25px;
      }

      .product-img-holder {
        height:200%;
      }

      @media(max-width:500px) {
        .product-img-holder {
            height:160%; 
        }
      }

      .product-img-holder img {
        width: 100%;
        height:100%;
        object-fit:contain;
      }

      .label-box {
        margin-bottom: 8px;
        font-size: 0.9rem;
        color: #ccc;
      }

      .label-box strong {
      color: skyblue; 
      }

      /* For btn */
      .btn-group{
        display: flex;
        gap: 10px;
        margin-top: 15px;
        justify-content: center;
      }

      .add-cart, .buy-now {
        flex: 1;
        color:black;
        border-radius: 8px;
        padding: 10px 5px;
        font-size: 0.85rem;
        font-weight: bold;
        text-transform: uppercase;
        cursor: pointer;
        transition: 0.3s;
      }

      .add-cart {
        background-color: transparent;
        color: black;
        border: 1px solid skyblue;
      }
      
      .add-cart:hover {
        background-color: skyblue;
        color: black;
      }

      .buy-now {
        background-color: transparent;
        color: black;
        border: 1px solid skyblue;
      }

      .buy-now:hover {
        background-color: skyblue;
        color: white;
        border-color: white;
      }

      .active {
        display: block;
      }


      .modal {
        width: 30%;
        height:84%;
        color:black;
        background:rgb(255, 255, 255);
        border-radius:5px;
        text-align:center;
        margin:auto;
        top:0%;
        left:35%;
      }

      .modal-box {
        width:100%;
        height:100%;
        overflow-y:auto;
        margin-bottom:15px;
        margin:auto;
        border: 5px solid skyblue;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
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
        color: black;
        padding: 30px 20px;
        text-align: center;
        border-top: 1px solid #fff;
      }

      .navbar-brand {
        color:white;
      }
     </style>
     </head>
     <body>
    <nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand">G4BShoe</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="lala.php">Home</a></li>
        <li class="nav-item">
          <a class="nav-link" href="product2.php">Product</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            About Us
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="loc.php">Our Store Location</li>
            <li><a class="dropdown-item" href="aboutus.php">Who We are</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="size.php">Size Guide</a></li>
          </ul>
        </li>
         <a href="contact.php" class="nav-link">Contact</a>
      </ul>
      
    </div>
  </div>
</nav>
<br>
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
            <!-- FOR IMAGE HOLDER -->
             <div class="product-image-holder">
                <img src="shop.php?id=<?php echo $product['product_id']; ?>" alt="Product Image">
             </div>

             <!-- Name LABEL -->
              <div class="label-box">
                <strong>Product Name:</strong> <?php echo $product['product_name'];?>
              </div>

              <!-- Price LABEL -->    
               <div class="label-box">
                <strong>Price:</strong> ₱<?php echo number_format($product['price'], 2) ?>
               </div>

               <!-- STOCK LABEL -->
                <div class="label-box">
                    <strong>Stocks Available:</strong> <?php echo $product['stocks'];?>
                </div>

                <!-- BUTTONS-->
                 <div class="btn-group">
                    <button class="add-cart" onclick="addToCart(<?php echo $product['product_id']; ?>)">
                        Add to Cart
                    </button>

                    <button class="buy-now" onclick="openModal(
                    '<?php echo $product['product_id'] ?>',
                    '<?php echo $product['product_name']?>',
                    '<?php echo $product['price']?>')">Buy Now</button>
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

                <p style="margin-bottom: 5px; color: black;"><b>Size Reference (US Men's):</b></p>
                
                <table class="size-chart">
                    <thead>
                        <tr><th>US</th><th>UK</th><th>EU</th><th>CM</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>8</td><td>7.5</td><td>41</td><td>25.4</td></tr>
                        <tr><td>9</td><td>8.5</td><td>42</td><td>26</td></tr>
                        <tr><td>10</td><td>9.5</td><td>43</td><td>27</td></tr>
                        <tr><td>11</td><td>10.5</td><td>44</td><td>27.9</td></tr>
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
                    <button type="button" class="add-cart" style="color:black; border-color:1px solid skylue;" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>
      </section>
</body>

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
<footer>
    <p>&copy; 2026 G4BShoe. All Rights Reserved.</p>
</footer>
<script
      src="../assets/dist/js/bootstrap.bundle.min.js"
      class="astro-vvvwv3sm"
    ></script>