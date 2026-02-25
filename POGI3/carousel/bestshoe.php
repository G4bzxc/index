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
        margin:0;
        color: white;
        scroll-behavior: smooth;
      }

      nav {
        background-color: skyblue;
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 100;
      }

      nav a {
        color: white;
        text-decoration: none;
        margin-right: 1rem;
        font-size: 1.1rem;
        transition: 0.3s ease;
      }

      .nav-link {
        color: black !important;
        margin-right: 15px;
        font-weight: 500;
        transition: color 0.3s ease;
      }

      .dropdown-menu {
        background-color: whitesmoke;
        border: none;
      }

      .dropdown-item:hover {
        background-color: skyblue;
        color: black;
      }

      /* Product grid */
      .product-grid {
        display:grid;
        grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
        gap:20px;
        width:90%;
        margin: 40px auto;
        color:black;
      }

      .product-card {
        padding:20px;
        background:white;
        border-radius:12px;
        box-shadow:0 0 10px rgba(0, 0, 0, 0.1);
        font-family:Arial, sans-serif;
      }

      .product-img-holder {
        width:100%;
        height: 200px;
        overflow:hidden;
        margin-bottom:15px;
      }

      .product-img-holder img {
        width: 100%;
        height:100%;
        object-fit:cover;
      }

      .add-cart, .buy-now {
        border:1px solid black;
        background-color:skyblue;
        border-radius:5px;
        color:black;
        padding:9px;
        margin:5px;
        cursor:pointer;
      }

      .add-cart:hover, .buy-now:hover{
        background-color:black;
        color:white;
      }

      /* Store Location Section */
      .location-section {
        padding: 80px 0;
        background-color: #111;
        color: white;
      }

      .section-title {
        text-align: center;
        margin-bottom: 40px;
        color: skyblue;
        font-weight: bold;
      }

      .location-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        width: 90%;
        margin: auto;
      }

      .info-card {
        background: white;
        color: black;
        padding: 30px;
        border-radius: 12px;
        height: 100%;
      }

      .info-card h3 {
        color: #007bff;
        margin-bottom: 15px;
      }

      .hours-list {
        list-style: none;
        padding: 0;
        margin-top: 20px;
      }

      .hours-list li {
        display: flex;
        justify-content: space-between;
        border-bottom: 1px solid #eee;
        padding: 5px 0;
      }

      footer {
        background-color: skyblue;
        color: black;
        padding: 20px;
        text-align: center;
        border-top: 1px solid #fff;
      }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg ">
  <div class="container-fluid">
    <a class="navbar-brand" href="lala.php">Home</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        
        <li class="nav-item">
          <a class="nav-link" href="product2.php">Product</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            About Us
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="bestshoe.php">Our Store Location</li>
            <li><a class="dropdown-item" href="#">About us</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
         <a href="" class="nav-link">Contact</a>
      </ul>
      
    </div>
  </div>
</nav>
<section id="store-location" class="location-section">
    <div class="container">
        <h2 class="section-title">Visit Our Location</h2>
        <div class="location-grid">
            <div class="map-container">
                <iframe 
                    src="https://maps.google.com/?cid=18288112160262604733&g_mp=Cidnb29nbGUubWFwcy5wbGFjZXMudjEuUGxhY2VzLlNlYXJjaFRleHQ" 
                    width="100%" height="400" style="border:0; border-radius: 12px;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>

            <div class="location-details">
                <div class="info-card">
                    <h3>Unit 4 Store</h3>
                    <p><strong>Address:</strong> Unit 4 Riverside Ext, Commonwealth, Quezon City</p>
                    <p><strong>Contact:</strong> +63 9944-650029</p>
                    
                    <ul class="hours-list">
                        <li><span>Mon - Sat:</span> <span>9:00 AM - 10:00 PM</span></li>
                        <li><span>Sunday:</span> <span>11:00 AM - 5:00 PM</span></li>
                    </ul>
                    
                    <a href="https://maps.google.com/?cid=18288112160262604733&g_mp=Cidnb29nbGUubWFwcy5wbGFjZXMudjEuUGxhY2VzLlNlYXJjaFRleHQ" target="_blank">
                        <button class="buy-now" style="width: 100%; margin-top: 20px;">Get Directions</button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<footer>
    <p>© 2026 G4BShoe. All Rights Reserved.</p>
</footer>

<script src="../assets/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>