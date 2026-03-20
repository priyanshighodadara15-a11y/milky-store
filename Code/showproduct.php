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
  <script src="https://kit.fontawesome.com/1935d064dd.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="AdditionalFiles/css/style33.css">

  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    h3.section-title {
      font-weight: bold;
      position: relative;
      display: inline-block;
      padding-bottom: 5px;
    }

    h3.section-title::after {
      content: "";
      width: 60%;
      height: 3px;
      background: #28a745;
      position: absolute;
      left: 0;
      bottom: 0;
      border-radius: 2px;
    }

    .product-card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .product-img {
      width: 100%;
      height: 300px;
      object-fit: contain;
      padding: 20px;
      transition: transform 0.3s ease;
    }

    .product-card:hover .product-img {
      transform: scale(1.05);
    }

    .discount-badge {
      position: absolute;
      top: 15px;
      left: 15px;
      background: #e63946;
      color: #fff;
      padding: 5px 10px;
      font-size: 14px;
      font-weight: bold;
      border-radius: 20px;
    }

    .info-icon {
      position: absolute;
      top: 15px;
      right: 15px;
      font-size: 20px;
      color: #6c757d;
      cursor: pointer;
      transition: color 0.3s ease;
    }

    .info-icon:hover {
      color: #000;
    }

    .price del {
      color: #dc3545;
      font-size: 14px;
    }

    .price span {
      font-size: 18px;
      font-weight: bold;
      color: #28a745;
    }

    .btn-cart {
      background: linear-gradient(45deg, #28a745, #20c997);
      border: none;
      color: #fff;
      border-radius: 30px;
      padding: 10px 20px;
      transition: background 0.3s ease;
    }

    .btn-cart:hover {
      background: linear-gradient(45deg, #20c997, #28a745);
      color: #fff;
    }

    .out-stock {
      background: #dc3545;
      color: #fff;
      border-radius: 30px;
      padding: 10px 20px;
      border: none;
      cursor: not-allowed;
    }
  </style>
</head>
<body onload="getCartCount()">

<?php
session_start();
if (isset($_SESSION["email"])) {
    include "usernavbar2.php";
} else {
    include "usernavbar.php";
}
?>

<img src="banners/b6.jpg" alt="banner" style="width: 100%;margin-top: 10px;">
<hr>

<div class="container mt-4">
  <?php
    include_once "connection.php";
    $subcategory = $_GET['subcategory'];
  ?>

  <h3 class="section-title text-uppercase">Home / <?php echo $subcategory; ?></h3>
  <p class="text-muted">Products Linked To <b><?php echo $subcategory; ?></b></p>

  <div class="row mt-4">
    <?php
      $selectQuery = "select p.* from product p join subcategory s on p.subcategoryid = s.subcategoryid where s.subcategoryname = '$subcategory'";
      $data = mysqli_query($con, $selectQuery);
      while ($row = mysqli_fetch_array($data)) {
    ?>
      <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
        <form action="manage_cart.php" method="post" enctype="multipart/form-data">
          <div class="card product-card shadow-sm position-relative h-100 <?php if (isset($row['available']) && !$row['available']) echo 'border border-danger'; ?> <?php if ($row['stock'] <= 0) echo 'bg-light'; ?>">

            <?php if ($row['discount'] > 0) { ?>
              <span class="discount-badge"><?php echo $row['discount']; ?>% OFF</span>
            <?php } ?>

            <?php if (isset($row['available']) && !$row['available']) { ?>
              <span class="position-absolute px-3 py-1 bg-danger text-white" style="top: 10px; right: 10px;">
                UNAVAILABLE
              </span>
            <?php } ?>

            <a href="productdetail.php?productid=<?php echo $row["productid"]; ?>">
              <i class="fas fa-info-circle info-icon"></i>
              <?php
              $photo = $row['photo'];
              if (empty($photo)) {
                  $defaultPhoto = 'images/' . strtolower(str_replace(' ', '_', $row['productname'])) . '.jpg';
                  echo '<img src="' . $defaultPhoto . '" alt="No Image" class="product-img">';
              } else {
                  echo '<img src="' . $photo . '" alt="' . htmlspecialchars($row['productname']) . '" class="product-img">';
              }
              ?>
            </a>

            <div class="card-body text-center <?php if (isset($row['available']) && !$row['available']) echo 'text-muted'; ?>">
              <h5 class="card-title text-truncate <?php if (isset($row['available']) && !$row['available']) echo 'text-decoration-line-through'; ?>"><?php echo $row['productname']; ?></h5>
              <p class="card-subtitle text-muted small mb-2 text-truncate"><?php echo $row['description']; ?></p>

              <div class="price">
                <?php if ($row['discount'] > 0) { ?>
                  <del>&#x20b9;<?php echo $row['price']; ?></del><br>
                  <span>&#x20b9;<?php echo round($row['price'] - ($row['price'] * ($row['discount'] / 100)), 2); ?></span>
                <?php } else { ?>
                  <span>&#x20b9;<?php echo $row['price']; ?></span>
                <?php } ?>
              </div>

              <div class="mt-3">
                <?php if ((isset($row['available']) && $row['available']) && $row['stock'] > 0) { ?>
                  <button onclick="addToCart(<?php echo $row['productid'] ?>,1)" type="button" class="btn btn-cart w-100">
                    <i class="fas fa-shopping-cart"></i> Add To Cart
                  </button>
                <?php } elseif (isset($row['available']) && !$row['available']) { ?>
                  <button type="button" class="btn btn-secondary w-100" disabled>Unavailable</button>
                <?php } else { ?>
                  <button type="button" class="out-stock w-100">Out of Stock</button>
                <?php } ?>
              </div>

            </div>
          </div>
        </form>
      </div>
    <?php } ?>
  </div>
</div>

<?php include_once "adminfooter.php"; ?>

<script src="AdditionalFiles/js/jquery.min.js"></script>
<script src="AdditionalFiles/js/popper.min.js"></script>
<script src="AdditionalFiles/js/bootstrap.js"></script>
<script src="AdditionalFiles/js/script.js"></script>
<script src="AdditionalFiles/js/script3.js"></script>
<script src="AdditionalFiles/js/script4.js"></script>
</body>
</html>
