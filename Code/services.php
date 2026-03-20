<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Our Services - MilkyStore</title>
  <link rel="stylesheet" href="AdditionalFiles/css/bootstrap.css">
  <style>
      body {
          background: #f9f9f9;
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      }
      .services-section {
          background: #fff;
          border-radius: 12px;
          padding: 40px;
          margin: 50px auto;
          box-shadow: 0 8px 25px rgba(0,0,0,0.1);
          max-width: 900px;
      }
      .services-section h2 {
          text-align: center;
          font-size: 2rem;
          font-weight: 600;
          margin-bottom: 20px;
          color: #2b2b2b;
      }
      .services-section p {
          font-size: 1.1rem;
          line-height: 1.8;
          color: #444;
          text-align: justify;
      }
      .services-section ul {
          list-style-type: disc;
          margin-left: 20px;
      }
      .services-section li {
          margin-bottom: 10px;
      }
      .services-section a {
          color: #007bff;
          text-decoration: none;
          font-weight: 600;
      }
      .services-section a:hover {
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
    <div class="services-section">
        <h2>Our Services</h2>
        <p>
            At MilkyStore, we provide a wide range of services to make your shopping experience seamless:
        </p>
        <ul>
            <li><strong>Online Ordering:</strong> Easy and quick online ordering from our website.</li>
            <li><strong>Fast Delivery:</strong> Prompt delivery to your doorstep.</li>
            <li><strong>Quality Assurance:</strong> Fresh and high-quality dairy products.</li>
            <li><strong>Customer Support:</strong> 24/7 support for any queries.</li>
        </ul>
        <hr>
        <p class="text-center">
            Visit <a href="userhome.php">www.MilkyStore.com</a> for more details.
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