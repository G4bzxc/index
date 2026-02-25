<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>G4BShoe - About Us</title>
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
        line-height: 2;
        font-size: 1.1rem;
        color: white;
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
        color: white;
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
        border: 1px solid black;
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

<section id="about-us" class="about-section">
    <div class="about-container">
        <div class="about-text">
            <h2>Who We Are</h2>
            <p>At <strong>G4BShoe</strong>, we know that on the court, your footwear is your engine. We don’t just sell shoes; we provide the edge you need to dominate. By fusing high-performance grip and stability with the freshest urban designs, we’re bringing pro-level quality to the Commonwealth hoops scene. Play hard. Look better.</p>
            <p>From the hardwood to the blacktop, <strong>G4BShoe</strong> is built for the grind. We’ve combined rugged durability with the latest street trends to make sure you’re breaking ankles, not your budget. We’re bringing premium basketball kicks to the Commonwealth community—because every player deserves to fly. Own the court.</p>
        </div>
        <div class="stats-grid">
            <div class="stat-box"><h3>10k+</h3><p>Pairs Sold</p></div>
            <div class="stat-box"><h3>100%</h3><p>Authentic</p></div>
            <div class="stat-box"><h3>24/7</h3><p>Support</p></div>
            <div class="stat-box"><h3>5★</h3><p>Rating</p></div>
        </div>
    </div>
</section>
<footer>
    <p>© 2026 G4BShoe. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>