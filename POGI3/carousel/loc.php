<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>G4BShoe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <style>
      body {
        background-color: black;
        padding: 0;
        margin:0;
        color: white;
        scroll-behavior: smooth;
      }

      nav {
        background-color: #4682B4;
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        z-index: 100;
      }

      .nav-link {
        color: white !important;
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

      /* About Us Section */
      .about-section {
        padding: 80px 0;
        background: linear-gradient(to bottom, #000, #111);
      }

      .about-container {
        width: 90%;
        margin: auto;
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
        align-items: center;
      }

      .about-text h2 {
        color: skyblue;
        font-size: 2.5rem;
        margin-bottom: 20px;
      }

      .about-text p {
        line-height: 1.8;
        font-size: 1.1rem;
        color: #ccc;
      }

      .stats-grid {
        flex: 1;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        min-width: 300px;
      }

      .stat-box {
        background: rgba(135, 206, 235, 0.1);
        border: 1px solid skyblue;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        transition: transform 0.3s ease;
      }

      .stat-box:hover {
        transform: translateY(-10px);
        background: rgba(135, 206, 235, 0.2);
      }

      .stat-box h3 {
        color: skyblue;
        font-size: 2.5rem;
      }

      /* Store Location Section */
      .location-section {
        padding: 80px 0;
        background-color: #111;
      }

      .section-title {
        text-align: center;
        margin-bottom: 40px;
        color: white;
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
        padding: 53px;
        border-radius: 20px;
      }

      .hours-list {
        list-style: none;
        padding: 0;
      }

      .hours-list li {
        display: flex;
        justify-content: space-between;
        border-bottom: 1px solid #eee;
        padding: 5px 0;
      }

      .buy-now {
        border: 1px solid skyblue;
        background-color: skyblue;
        border-radius: 5px;
        color: black;
        padding: 9px;
        cursor: pointer;
        transition: 0.3s;
      }

      .buy-now:hover{
        background-color: black;
        color: white;
      }

      footer {
        background-color: #4682B4;
        color: black;
        padding: 20px;
        text-align: center;
      }

      .navbar-brand {
        color:white;
      }
    </style>
</head>
<body>

 <nav class="navbar navbar-expand-lg ">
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
<section id="store-location" class="location-section">
    <div class="container">
        <h2 class="section-title">Visit Our Location</h2>
        <div class="location-grid">
            <div class="map-container">
               <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d809.0545552260073!2d121.08231363600248!3d14.69329904229983!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397ba0978a72f77%3A0xc7e30fcb876ef5f7!2sUnit%204%20Plaza!5e1!3m2!1sen!2sus!4v1770637764278!5m2!1sen!2sus" width="100%" height="400" style="border:0;" border-radius="12px" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="location-details">
                <div class="info-card">
                    <h3 style="color: black;">Unit 4 Store</h3>
                    <p><strong>Address:</strong> Unit 4 Riverside Ext, Commonwealth, Quezon City</p>
                    <p><strong>Contact:</strong> (+63) 994-4650-029</p>
                    <ul class="hours-list">
                        <li><span>Mon - Sat:</span> <span>9:00 AM - 10:00 PM</span></li>
                        <li><span>Sunday:</span> <span>11:00 AM - 5:00 PM</span></li>
                    </ul>
                    <a href="https://maps.google.com" target="_blank">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>