<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>About Us - MilkyStore</title>
  <link rel="stylesheet" href="AdditionalFiles/css/bootstrap.css">
  <style>
      body {
          background: #f9f9f9;
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      }
      .about-section {
          background: #fff;
          border-radius: 12px;
          padding: 40px;
          margin: 50px auto;
          box-shadow: 0 8px 25px rgba(0,0,0,0.1);
          max-width: 900px;
      }
      .about-section h2 {
          text-align: center;
          font-size: 2rem;
          font-weight: 600;
          margin-bottom: 20px;
          color: #2b2b2b;
      }
      .about-section p {
          font-size: 1.1rem;
          line-height: 1.8;
          color: #444;
          text-align: justify;
      }
      .about-section a {
          color: #007bff;
          text-decoration: none;
          font-weight: 600;
      }
      .about-section a:hover {
          text-decoration: underline;
      }
      hr {
          margin: 30px 0;
      }
  </style>
</head>
<body onload="getCartCount()">

<?php
include_once "usernavbar3.php";
?>

<div class="container">
    <div class="about-section">
        <h2>About Us</h2>
        <p>
            India's most convenient online <strong>Dairy Shopping</strong> channel!
            <br><br>
            MilkyStore makes your Dairy Shopping even simpler. No more hassles of sweating it out in crowded markets,
            Dairy shops & supermarkets - now shop from the comfort of your home, office or on the move.
            <br><br>
            We offer you convenience of shopping everything that you need for your home - be it 
            <strong>Paneer, Milk, Desserts, Cakes</strong> and many more.
            <br>Also enjoy our range of frozen veg and non-veg grocery items — all from a single virtual store.
        </p>
        <hr>
        <p class="text-center">
            MilkyStore is an online selling channel (format) of <strong>AGC Limited</strong>. 
            Visit <a href="userhome.php">www.MilkyStore.com</a> for details.
        </p>
    </div>
</div>

<?php
include_once "adminfooter.php";
?>

<script src="AdditionalFiles/js/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
<script src="AdditionalFiles/js/popper.min.js"></script>
<script src="AdditionalFiles/js/bootstrap.js"></script>
<script src="AdditionalFiles/js/script.js"></script>

</body>
</html>
