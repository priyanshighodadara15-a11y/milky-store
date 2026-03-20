<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Change Mobile Number</title>

  <!-- Bootstrap CSS -->
  <link href="AdditionalFiles/css/bootstrap.css" rel="stylesheet" />
  <link href="AdditionalFiles/fontawesome/css/all.css" rel="stylesheet" />
  <link rel="icon" href="images/grocery.png" />

  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .card {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      background: #fff;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .card-title {
      font-weight: 600;
      color: #d9534f;
    }

    .form-control {
      border-radius: 0.5rem;
      transition: all 0.2s;
    }

    .form-control:focus {
      border-color: #d9534f;
      box-shadow: 0 0 0 0.25rem rgba(217, 83, 79, 0.25);
    }

    .btn-danger {
      background-color: #d9534f;
      border-color: #d9534f;
      border-radius: 0.5rem;
      transition: all 0.2s;
    }

    .btn-danger:hover {
      background-color: #c9302c;
      border-color: #ac2925;
    }

    .container {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }

    .navbar {
      background-color: #d9534f !important;
    }

    .navbar-brand,
    .navbar-nav .nav-link {
      color: #fff !important;
    }

    .navbar-nav .nav-link:hover {
      color: #f8f9fa !important;
    }
  </style>
</head>
<body>
  <?php include_once 'usernavbar2.php'; ?>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title text-center mb-4">
              <i class="fas fa-mobile-alt"></i> Change Mobile Number
            </h5>
            <form action="user_signup_and_login_action.php" method="post">
              <input type="hidden" name="action" value="changemobile" />
              <div class="mb-3">
                <label for="newmobile" class="form-label">New Mobile Number</label>
                <input
                  type="text"
                  class="form-control"
                  id="newmobile"
                  name="newmobile"
                  placeholder="Enter new mobile number"
                  required
                />
              </div>
              <div class="d-grid">
                <button type="submit" class="btn btn-danger">
                  <i class="fas fa-save"></i> Update Mobile Number
                </button>
              </div>
            </form>
            <?php
            if (isset($_GET['msg'])) {
              $msg = $_GET['msg'];
              if ($msg == "mobilechanged") {
                echo '<div class="alert alert-success mt-3" role="alert">Mobile number changed successfully!</div>';
              } elseif ($msg == "mobileerror") {
                echo '<div class="alert alert-danger mt-3" role="alert">Failed to change mobile number. Please try again.</div>';
              }
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include_once 'footerfiles.php'; ?>
</body>
</html>