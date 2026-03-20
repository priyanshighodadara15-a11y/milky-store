<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Change Password</title>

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
      border-radius: 0.5rem;
      font-weight: 500;
      letter-spacing: 0.5px;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-danger:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(217, 83, 79, 0.3);
    }

    .alert {
      border-radius: 0.75rem;
    }

    footer {
      margin-top: auto;
    }
  </style>
</head>
<body onload="getCartCount()">

  <?php include_once 'usernavbar2.php'; ?>

  <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="col-md-6 col-lg-5">
      <div class="card p-4">
        <div class="card-body">
          <h3 class="card-title text-center mb-4">
            <i class="fas fa-lock me-2"></i> Change Password
          </h3>
          <hr>

          <!-- Alerts -->
          <?php if (isset($_GET['msg']) && $_GET['msg'] == "not changed"): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <i class="fas fa-times-circle me-2"></i> <strong>Password Not Changed!</strong>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>

          <?php if (isset($_GET['msg']) && $_GET['msg'] == "Password Changed Successfully"): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <i class="fas fa-check-circle me-2"></i> <strong>Password Changed Successfully!</strong>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>

          <?php if (isset($_GET['msg']) && $_GET['msg'] == "password Not Changed"): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <i class="fas fa-user-slash me-2"></i> <strong>No User Found!</strong>
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          <?php endif; ?>

          <!-- Change Password Form -->
          <form action="user_signup_and_login_action.php" method="post" novalidate>
            <div class="mb-3">
              <label for="oldpassword" class="form-label">Enter Old Password</label>
              <div class="input-group">
                <input type="password" name="oldpassword" id="oldpassword"
                       placeholder="Enter old password" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('oldpassword')">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>

            <div class="mb-3">
              <label for="newpassword" class="form-label">Enter New Password</label>
              <div class="input-group">
                <input type="password" name="newpassword" id="newpassword"
                       placeholder="Enter new password" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('newpassword')">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>

            <div class="mb-3">
              <label for="newconpassword" class="form-label">Confirm New Password</label>
              <div class="input-group">
                <input type="password" name="newconpassword" id="newconpassword"
                       placeholder="Confirm new password" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('newconpassword')">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>

            <input type="hidden" name="action" value="changepassword">
            <button type="submit" class="btn btn-danger w-100">
              <i class="fas fa-save me-2"></i> Change Password
            </button>
          </form>

        </div>
      </div>
    </div>
  </div>

  <?php include_once "adminfooter.php"; ?>

  <!-- Scripts -->
  <script src="AdditionalFiles/js/jquery.min.js"></script>
  <script src="AdditionalFiles/js/bootstrap.js"></script>

  <script>
    function togglePassword(id) {
      const input = document.getElementById(id);
      input.type = input.type === "password" ? "text" : "password";
    }
  </script>
</body>
</html>
