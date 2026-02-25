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

      nav a:hover {
        color: #ccc;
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
        padding:20px;
        background:white;
        border-radius:12px;
        box-shadow:0 0 10px rgba(0, 0, 0, 0.1);
        font-family:Arial, sans-serif;
      }

      .product-img-holder {
        width:100%;
        height:250px;
        overflow:hidden;
        margin-bottom:15px;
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
        object-fit:cover;
      }

      /* For btn */
      .btn-group{
        padding:10px;
        gap:15px;
      }

      .add-cart, .buy-now {
        border:1px solid black;
        background-color:skyblue;
        border-radius:5px;
        font-family:Arial, Helvetica, sans-serif;
        color:black;
        padding:9px;
        margin:5px;
        cursor:pointer;
      }

      .add-cart:hover, .buy-now:hover{
        background-color:black;
        color:white;
        font-weight:400;
      }

      .active {
        display: block;
      }


      .modal {
        width: 30%;
        height:84%;
        color:black;
        background:skyblue;
        border-radius:12px;
        text-align:center;
        margin:auto;
        top:0%;
        left:35%;
      }

      .modal-box {
        width:100%;
        height:100%;
        overflow:hidden;
        margin-bottom:15px;
        margin:auto;
      }

      footer {
        background-color: #4682B4;
        color: black;
        padding: 5px 5px;
        text-align: center;
        border-top: 1px solid #fff;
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
</nav>
         <div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
          <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2"aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="shoe2.jpg" width="100%" height="100%" alt="Carousel Image 1">
              <rect width="100%" height="100%" fill="var(--bs-secondary-color)"></rect>
            <div class="container">
              <div class="carousel-caption text-start">
              </div>
            </div>
          </div>


          <div class="carousel-item">
            <img src="Court.jpg" width="100%" height="100%" alt="Carousel-Image 1">
              <rect width="100%" height="100%" fill="var(--bs-secondary-color)"></rect>
            <div class="container">
              <div class="carousel-caption">
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <img src="bball.jpg" width="100%" height="100%" alt="Carousel Image 1">
              <rect width="100%" height="100%" fill="var(--bs-secondary-color)"></rect>
            <div class="container">
              <div class="carousel-caption text-end">
              </div>
            </div>
          </div>
        </div>


        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden"></span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden"></span>
        </button>
      </div>
<footer>
    <p>&copy; 2026 G4BShoe. All Rights Reserved.</p>
</footer>
<script
      src="../assets/dist/js/bootstrap.bundle.min.js"
      class="astro-vvvwv3sm"
    ></script>
</html>