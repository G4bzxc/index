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
            <li><a class="dropdown-item" href="#">Size Guide</a></li>
          </ul>
        </li>
         <a href="contact.php" class="nav-link">Contact</a>
      </ul>
      
    </div>
  </div>
</nav>
<section id="size-guide" class="about-section" style="background: #111; border-top: 1px solid #333;">
    <div class="container">
        <h2 class="section-title">Size Comparison Guide</h2>
        <p class="text-center mb-4" style="color: white;">Find your perfect fit with our international conversion chart.</p>
        <div class="table-responsive" style="max-width: 800px; margin: auto;">
            <table class="table table-dark table-hover text-center" style="border: 1px solid skyblue;">
                <thead>
                    <tr style="background-color: skyblue; color: black;">
                        <th>US - Men's</th>
                        <th>UK Size</th>
                        <th>EU Size</th>
                        <th>INCHES</th>
                        <th>CM</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>6</td><td>5.5</td><td>39</td><td>9.3</td><td>23.5</td>
                    <tr><td>7</td><td>6.5</td><td>40</td><td>9.6</td><td>24.4</td>
                    <tr><td>8</td><td>7.5</td><td>41</td><td>9.9</td><td>25.4</td>
                    <tr><td>9</td><td>8.5</td><td>42</td><td>10.3</td><td>26</td>
                    <tr><td>10</td><td>9.5</td><td>43</td><td>10.6</td><td>27</td>
                    <tr><td>11</td><td>10.5</td><td>44</td><td>10.9</td><td>27.9</td>
                    <tr><td>12</td><td>11.5</td><td>45</td><td>11.3</td><td>28.6</td>
                </tbody>
            </table>
        </div>
    </div>
</section>
<footer>
    <p>© 2026 G4BShoe. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>