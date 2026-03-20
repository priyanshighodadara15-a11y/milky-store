<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="AdditionalFiles/css/bootstrap.css">
  <link rel="stylesheet" href="AdditionalFiles/fontawesome/css/all.css">
  <link rel="icon" href="dairy image set/logo.jpg">

  <title>Login</title>

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(-45deg, #ff9a9e, #fad0c4, #a1c4fd, #c2e9fb);
      background-size: 400% 400%;
      animation: gradientBG 12s ease infinite;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
    }

    @keyframes gradientBG {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .login-card {
      border-radius: 20px;
      background: rgba(255, 255, 255, 0.12);
      backdrop-filter: blur(14px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
      transition: all 0.3s ease;
      animation: fadeUp 1s ease;
    }

    .login-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 40px rgba(0,0,0,0.4);
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* 🔵 Changed Login Title Color */
    .card-body h3 {
      font-weight: bold;
      color: #00c6ff; /* Change to your preferred color */
      letter-spacing: 1px;
      text-transform: uppercase;
    }

    .form-control {
      border-radius: 12px;
      padding: 12px;
      background: rgba(255,255,255,0.9);
    }

    .form-control:focus {
      border-color: #00c6ff;
      box-shadow: 0 0 10px rgba(0,198,255,0.6);
    }

    .btn-login {
      border-radius: 14px;
      padding: 12px;
      font-size: 1rem;
      font-weight: bold;
      color: #fff;
      background: linear-gradient(45deg, #36d1dc, #5b86e5);
      border: none;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-login:hover {
      transform: scale(1.07);
      box-shadow: 0 6px 25px rgba(54,209,220,0.6);
    }

    label {
      color: #fff;
      font-weight: 500;
    }

    /* 🔵 Changed Password Eye Icon Color */
    .input-group .btn i {
      color: #00c6ff; /* Change to your preferred color */
    }

    .alert {
      border-radius: 12px;
      animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.9); }
      to { opacity: 1; transform: scale(1); }
    }
  </style>

  <script>
    function clickpassword() {
      var x = document.getElementById("pass");
      if (x.type === "password") {
        x.type = "text";
      } else {
        x.type = "password";
      }
    }
  </script>
</head>
<body onload="getCartCount()">

<?php include_once 'usernavbar.php'; ?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
  <div class="col-md-6">
    <div class="card login-card">
      <div class="card-body p-4">
        <h3 class="text-center mb-3"><i class="fas fa-sign-in-alt"></i> Login</h3>
        <hr class="text-light">

        <!-- Alerts Section -->
        <?php if (isset($_GET['msg']) && $_GET['msg'] == "added"): ?>
          <div class="alert alert-success alert-dismissible fade show">
            <strong>Account Created!</strong> Please login with your email & password.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == "invalid Username"): ?>
          <div class="alert alert-danger alert-dismissible fade show">
            <strong>Invalid Email!</strong> Please try again.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == "Incorrect password"): ?>
          <div class="alert alert-danger alert-dismissible fade show">
            <strong>Incorrect Password!</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == "Password Changed Successfully"): ?>
          <div class="alert alert-success alert-dismissible fade show">
            <strong>Password Changed Successfully!</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <form action="user_signup_and_login_action.php" method="post">
          <div class="mb-3">
            <label for="email">Enter Email</label>
            <input name="email" type="email" id="email" placeholder="Email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label for="pass">Enter Password</label>
            <div class="input-group">
              <input name="password" type="password" id="pass" placeholder="Password" class="form-control" required>
              <button class="btn btn-outline-light" type="button" onclick="clickpassword()">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>

          <input type="hidden" name="action" value="Login">
          <button type="submit" class="btn btn-login w-100 mt-2">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>



<script src="AdditionalFiles/js/jquery.min.js"></script>
<script src="AdditionalFiles/js/bootstrap.js"></script>

</body>
</html>
