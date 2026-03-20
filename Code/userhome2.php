<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Milky Store</title>

  <link rel="icon" href="dairy image set/logo.jpg">
  <link rel="stylesheet" href="AdditionalFiles/css/bootstrap.css">
  <link rel="stylesheet" href="AdditionalFiles/fontawesome/css/all.css">
  <link rel="stylesheet" href="AdditionalFiles/css/userhome.css">

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to bottom, #f8f9fa, #e6f7ff);
    }

    /* Hero Carousel */
    .carousel-inner img {
      max-height: 450px;
      object-fit: cover;
      border-radius: 18px;
      transition: transform 0.8s ease;
    }
    .carousel-item.active img {
      transform: scale(1.05);
    }

    /* Product Cards */
    .card {
      border-radius: 18px;
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 25px rgba(0,0,0,0.2);
    }
    .card img {
      height: 220px;
      object-fit: contain;
      background: #fff;
      padding: 12px;
    }
    .card-title {
      font-size: 1.2rem;
      font-weight: 600;
      margin-top: 8px;
    }
    .card-subtitle {
      font-size: 0.9rem;
      color: #666;
    }

    /* Price Styling */
    .price {
      font-size: 1.3rem;
      font-weight: bold;
      color: #28a745;
    }
    .old-price {
      text-decoration: line-through;
      color: #999;
      margin-right: 8px;
    }

    /* Offer Badge */
    .offer-badge {
      position: absolute;
      top: 12px;
      left: 12px;
      background: #ff4757;
      color: #fff;
      padding: 6px 12px;
      border-radius: 30px;
      font-size: 0.85rem;
      font-weight: bold;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    /* Add to Cart Button */
    .btn-cart {
      background: linear-gradient(45deg, #00c6ff, #0072ff);
      color: #fff;
      border-radius: 30px;
      transition: all 0.3s ease;
    }
    .btn-cart:hover {
      transform: scale(1.05);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }

    /* Category Cards */
    .category-card {
      border-radius: 18px;
      overflow: hidden;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .category-card img {
      height: 170px;
      object-fit: cover;
      border-bottom: 3px solid #f1f1f1;
    }
    .category-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    .category-card h4 {
      text-align: center;
      padding: 12px;
      font-size: 1.1rem;
      font-weight: 600;
    }
  </style>
</head>
<body onload="getCartCount()">

<?php include_once 'usernavbar2.php'; ?>

<!-- Alerts -->
<div class="container mt-3">
  <?php
    if(isset($_GET['msg'])) {
      if($_GET['msg'] == "query answer sent") {
        echo '<div class="alert alert-success">Your query has been answered successfully!</div>';
      } elseif($_GET['msg'] == "added") {
        echo '<div class="alert alert-success">Your problem has been registered successfully.</div>';
      } elseif($_GET['msg'] == "notadded") {
        echo '<div class="alert alert-danger">There was an error registering your problem. Try again later.</div>';
      }
    }
  ?>
</div>

<!-- Hero Carousel -->
<div id="heroCarousel" class="carousel slide container mt-3" data-ride="carousel">
  <div class="carousel-inner shadow-lg rounded">
    <div class="carousel-item active">
      <img src="banners/banner image.webp" class="d-block w-100" alt="Banner 1">
    </div>
    <div class="carousel-item">
      <img src="banners/banner 2.webp" class="d-block w-100" alt="Banner 2">
    </div>
    <div class="carousel-item">
      <img src="banners/Bulk-order-banner-3.webp" class="d-block w-100" alt="Banner 3">
    </div>
  </div>
  <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </a>
  <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
    <span class="carousel-control-next-icon"></span>
  </a>
</div>

<!-- Featured Products -->
<div class="container mt-5">
  <h2 class="mb-4"><strong>✨ Featured Products</strong></h2>
  <div class="row">
    <?php
      include_once "connection.php";
      $selectQuery = "SELECT * FROM `product` LIMIT 8";
      $data = mysqli_query($con, $selectQuery);
      while ($row = mysqli_fetch_array($data)) {
        $discounted = ($row['discount'] > 0) ? round($row['price'] - ($row['price'] * $row['discount'] / 100), 2) : $row['price'];
    ?>
    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
      <div class="card shadow-sm position-relative <?php if ($row['stock'] <= 0) echo 'bg-light'; ?>">
        <?php if($row['discount'] > 0) { ?>
          <span class="offer-badge"><?php echo $row['discount']; ?>% OFF</span>
        <?php } ?>
        <a href="productdetail.php?productid=<?php echo $row['productid']; ?>">
          <img src="<?php echo $row['photo']; ?>" class="card-img-top" alt="<?php echo $row['productname']; ?>">
        </a>
        <div class="card-body text-center">
          <h5 class="card-title"><?php echo $row['productname']; ?></h5>
          <p class="card-subtitle text-truncate"><?php echo $row['description']; ?></p>
          <div class="mt-2">
            <?php if($row['discount'] > 0) { ?>
              <span class="old-price">₹<?php echo $row['price']; ?></span>
            <?php } ?>
            <span class="price">₹<?php echo $discounted; ?></span>
          </div>
          <div class="mt-3">
            <?php if($row['stock'] > 0) { ?>
              <button onclick="addToCart(<?php echo $row['productid']; ?>,1)" class="btn btn-cart btn-block">
                <i class="fas fa-cart-plus"></i> Add to Cart
              </button>
            <?php } else { ?>
              <button class="btn btn-danger btn-block" disabled>Out of Stock</button>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
    <?php } ?>
  </div>
</div>

<!-- Categories -->
<div class="container mt-5">
  <h2 class="mb-4"><strong>🛒 Shop by Categories</strong></h2>
  <div class="row">
    <?php
      $selectQuery = "SELECT * FROM `categories`";
      $data = mysqli_query($con, $selectQuery);
      while ($row = mysqli_fetch_array($data)) {
    ?>
    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
      <a href="showproduct.php?categories=<?php echo $row['categories']; ?>" class="card category-card shadow-sm">
        <img src="<?php echo $row['catphoto']; ?>" alt="<?php echo $row['categories']; ?>">
        <h4><?php echo $row['categories']; ?></h4>
      </a>
    </div>
    <?php } ?>
  </div>
</div>

<!-- Scripts -->
<script src="AdditionalFiles/js/jquery.min.js"></script>
<script src="AdditionalFiles/js/popper.min.js"></script>
<script src="AdditionalFiles/js/bootstrap.js"></script>
<script src="AdditionalFiles/js/script.js"></script>

<?php include_once "adminfooter.php"; ?>
</body>
</html>
