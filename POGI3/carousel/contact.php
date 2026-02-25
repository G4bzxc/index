<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>G4BShoe - Contact Us</title>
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

      .about-section{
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
        line-height: 2;
        font-size: 1.1rem;
        color: white;
      }

      /* Contact Section Styling */
      .contact-section {
        padding: 80px 0;
        background: linear-gradient(to bottom, #000, #111);
      }

      .contact-container {
        width: 90%;
        margin: auto;
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
        align-items: flex-start;
      }

      .contact-text {
        flex: 1;
        min-width: 300px;
      }

      .contact-text h2 {
        color: skyblue;
        font-size: 2.5rem;
        margin-bottom: 20px;
      }

      /* Form Card */
      .contact-form-card {
        flex: 1.5;
        min-width: 320px;
        background:white; 
        backdrop-filter: blur(10px);
        border: 1px solid rgba(135, 206, 235, 0.3);
        padding: 40px;
        border-radius: 15px;
      }

      .form-label {
        color: black;
        font-weight: bold;
      }

      .form-control {
        background: white;
        border: 1px solid  #4682B4;
        color: black;
      }

      .form-control:focus {
        background:  #4682B4;
        border-color: skyblue;
        color: black;
        box-shadow: none;
      }

      .info-item {
        margin-bottom: 25px;
        padding-left: 15px;
        border-left: 3px solid skyblue;
      }

      .info-item h4 {
        margin: 0;
        font-size: 1.2rem;
        color: white;
      }

      .info-item p {
        margin: 5px 0 0;
        color: white;
      }

      .buy-now {
        border: 1px solid black;
        background-color: skyblue;
        border-radius: 5px;
        color: black;
        padding: 12px;
        cursor: pointer;
        transition: 0.3s;
        width: 100%;
        font-weight: bold;
        text-transform: uppercase;
      }

      .buy-now:hover{
        background-color: white;
        color: black;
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
            <li><a class="dropdown-item" href="loc.php">Our Store Location</a></li>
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

<section class="contact-section">
    <div class="contact-container">
        <div class="contact-text">
            <h2>Get In The Game</h2>
            <p>Need sizing advice or tracking info? Our team is on the bench ready to assist you. Slide into our inbox or visit our local hub.</p>
            
            <div class="info-item mt-5">
                <h4>Player Support</h4>
                <p>G4BShoe@gmail.com</p>
            </div>

            <div class="info-item">
                <h4>The Arena (Location)</h4>
                <p>1237 UNIT 4 RIVERSIDE, Commonwealth </p>
            </div>

            <div class="info-item">
                <h4>Follow Our SocMed</h4>
                <p>Instagram: @G4BShoe</p>
                <p>Facebook: G4BShoe Official</p>
            </div>
        </div>

        <div class="contact-form-card">
            <form action="#" method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" placeholder="Enter your name">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-control" placeholder="Enter your email">
                </div>
                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <select class="form-control">
                        <option>General Inquiry</option>
                        <option>Size Exchange</option>
                        <option>Order Tracking</option>
                        <option>Bulk Team Orders</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label">Message</label>
                    <textarea class="form-control" rows="5" placeholder="How can we help your game?"></textarea>
                </div>
                <button type="submit" class="buy-now">Send Scouting Report</button>
            </form>
        </div>
    </div>
</section>

<footer>
    <p>© 2026 G4BShoe. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>