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
  <script src="AdditionalFiles/js/owl.carousel.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #e0f7fa, #b2ebf2, #80deea);
      min-height: 100vh;
      color: #222;
    }

    /* Section Titles */
    h2 {
      font-weight: 700;
      color: #007b83;
      text-align: center;
      margin-bottom: 40px;
      position: relative;
    }
    h2::after {
      content: "";
      display: block;
      width: 80px;
      height: 4px;
      margin: 10px auto 0;
      background: linear-gradient(90deg, #00acc1, #0097a7);
      border-radius: 2px;
    }

    /* Product & Category Cards */
    .card, .category-card {
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.9);
      transition: all 0.4s ease;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }

    .card:hover, .category-card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 12px 28px rgba(0,0,0,0.15);
    }

    .card img, .category-card img {
      object-fit: cover;
      width: 100%;
      border-radius: 12px 12px 0 0;
    }
    .card img {
      height: 200px;
    }
    .category-card img {
      height: 160px;
    }

    .card-body h5, .card-body h4 {
      color: #004d40;
      font-weight: 600;
    }

    /* Price */
    h4 {
      font-weight: 700 !important;
      color: #00695c;
    }
    h6 del {
      color: #888;
    }

    /* Discount Tag */
    #offer {
      top: 15px;
      left: 15px;
      font-size: 14px;
      border-radius: 8px;
      background: linear-gradient(45deg, #ff6f61, #e53935);
    }

    /* Info icon */
    #info {
      top: 15px;
      right: 15px;
      font-size: 20px;
      color: #555;
      transition: color 0.3s;
    }
    #info:hover {
      color: #00acc1;
      cursor: pointer;
    }

    /* Buttons */
    .btn-info {
      background: linear-gradient(45deg, #00bcd4, #0097a7);
      border: none;
      border-radius: 10px;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    .btn-info:hover {
      background: linear-gradient(45deg, #0097a7, #00bcd4);
      transform: scale(1.05);
    }
    .btn-danger {
      border-radius: 10px;
      font-weight: 600;
    }

    /* Carousel */
    .carousel-inner img {
      border-radius: 20px;
      max-height: 480px;
      object-fit: cover;
    }
    .carousel-indicators li {
      background-color: #00acc1 !important;
    }
  </style>
</head>

<body onload="getCartCount()">
  <?php 
    include_once 'usernavbar.php'; 
  ?>

  <!-- Carousel -->
  <div class="container">
    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner">
      <div class="carousel-item active">
        <a href="#"><img class="d-block w-100" src="banners/banner image.webp" alt="First slide"></a>
      </div>
      <div class="carousel-item">
        <a href="#"><img class="d-block w-100" src="banners/banner 2.webp" alt="Second slide"></a>
      </div>
      <div class="carousel-item">
        <a href="#"><img class="d-block w-100" src="banners/Bulk-order-banner-3.webp" alt="Third slide"></a>
      </div>
    </div>
    <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
      <span class="carousel-control-next-icon"></span>
    </a>
  </div>
  </div>

  <!-- Featured Products -->
  <div class="container mt-5">
    <h2>🌟 Featured Products</h2>
    <div class="row">
      <?php
      include_once "connection.php";
      $selectQuery = "select * from `product` LIMIT 8";
      $data = mysqli_query($con, $selectQuery);
      while ($row = mysqli_fetch_array($data)) {
      ?>
      <div class="col-lg-3 col-md-4 col-sm-6 mb-4 d-flex">
        <div class="card flex-fill shadow-sm position-relative <?php if (isset($row['available']) && !$row['available']) echo 'border border-danger'; ?> <?php if ($row['stock'] <= 0) echo 'bg-light'; ?>">
          <a href="productdetail.php?productid=<?php echo $row['productid']; ?>">
            <?php if ($row['discount'] > 0) { ?>
              <span id="offer" class="position-absolute px-3 py-1 text-white">
                <?php echo $row['discount']; ?>% OFF
              </span>
            <?php } ?>
            <?php if (isset($row['available']) && !$row['available']) { ?>
              <span class="position-absolute px-3 py-1 bg-danger text-white" style="top: 10px; right: 10px;">
                UNAVAILABLE
              </span>
            <?php } ?>
            <span id="info" class="position-absolute"><i class="fas fa-info-circle"></i></span>
            <img src="<?php echo htmlspecialchars($row['photo']); ?>" >
          </a>
          <div class="card-body text-center <?php if (isset($row['available']) && !$row['available']) echo 'text-muted'; ?>">
            <h5 <?php if (isset($row['available']) && !$row['available']) echo 'style="text-decoration: line-through;"'; ?>><?php echo $row['productname']; ?></h5>
            <p class="card-subtitle text-muted small"><?php echo $row['description']; ?></p>
            <?php if ($row['discount'] > 0) { ?>
              <h6><del>&#x20b9;<?php echo $row['price']; ?></del></h6>
              <h4>&#x20b9;<?php echo round($row['price'] - ($row['price'] * ($row['discount'] / 100)), 2); ?></h4>
            <?php } else { ?>
              <h4>&#x20b9;<?php echo $row['price']; ?></h4>
            <?php } ?>
            <div class="mt-3">
              <?php if ((isset($row['available']) && $row['available']) && $row['stock'] > 0) { ?>
                <button onclick="addToCart(<?php echo $row['productid'] ?>,1)" class="btn btn-info btn-block">Add To Cart</button>
              <?php } elseif (isset($row['available']) && !$row['available']) { ?>
                <button class="btn btn-secondary btn-block" disabled>Unavailable</button>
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
    <h2>🛒 Shop By Categories</h2>
    <div class="row">
      <?php
      $selectQuery = "select * from `categories`";
      $data = mysqli_query($con, $selectQuery);
      while ($row = mysqli_fetch_array($data)) {
      ?>
      <div class="col-lg-3 col-md-4 col-sm-6 mb-4 d-flex">
        <div class="category-card card flex-fill shadow-sm text-center">
          <a href="showproduct.php?categories=<?php echo $row['categories']; ?>">
            <img src="<?php echo $row['catphoto']; ?>" alt="Category">
            <div class="card-body">
              <h5><?php echo $row['categories']; ?></h5>
            </div>
          </a>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>

  <?php include_once "adminfooter.php"; ?>

  <script src="AdditionalFiles/js/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
  <script src="AdditionalFiles/js/popper.min.js"></script>
  <script src="AdditionalFiles/js/bootstrap.js"></script>
  <script src="AdditionalFiles/js/script.js"></script>
</body>
</html>


