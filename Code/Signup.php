<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp</title>
    <link rel="stylesheet" href="AdditionalFiles/css/bootstrap.css">
    <link rel="stylesheet" href="AdditionalFiles/fontawesome/css/all.css">
    <link rel="icon" href="dairy image set/logo.jpg">

    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .signup-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
            transition: 0.3s;
        }
        .signup-card:hover {
            transform: scale(1.02);
        }
        .signup-header {
            background: linear-gradient(90deg, #373b44, #4286f4);
            color: white;
            border-radius: 15px 15px 0 0;
            text-align: center;
            padding: 15px;
        }
        .form-control:focus {
            border-color: #4286f4;
            box-shadow: 0px 0px 8px rgba(66,134,244,0.5);
        }
        .btn-custom {
            background: linear-gradient(90deg, #4286f4, #373b44);
            border: none;
            color: white;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-custom:hover {
            background: linear-gradient(90deg, #373b44, #4286f4);
            transform: translateY(-2px);
        }
        .alert {
            border-radius: 10px;
        }
    </style>

    <script>
        function showpassword() {
            var x = document.getElementById("npass");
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

<div class="container">
    <div class="row justify-content-center" style="margin-top: 50px; margin-bottom: 50px;">
        <div class="col-md-6">
            <div class="card signup-card">
                <div class="signup-header">
                    <h3><i class="fas fa-user-plus"></i> SignUp</h3>
                </div>
                <div class="card-body p-4">
                    <!-- Alerts -->
                    <?php if (isset($_GET['msg']) && $_GET['msg'] == "notadded") { ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <strong>Sorry!</strong> Account is not created. Try again later.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php } ?>
                    <?php if (isset($_GET['msg']) && $_GET['msg'] == "emailexcist") { ?>
                        <div class="alert alert-warning alert-dismissible fade show">
                            <strong>Email already exists!</strong> Try another email.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php } ?>
                    <?php if (isset($_GET['msg']) && $_GET['msg'] == "numberexcist") { ?>
                        <div class="alert alert-warning alert-dismissible fade show">
                            <strong>Phone number already exists!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php } ?>
                    <?php if (isset($_GET['msg']) && $_GET['msg'] == "numberandemailexcist") { ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <strong>Email & Phone already exist for an account!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php } ?>

                    <!-- Signup Form -->
                    <form action="user_signup_and_login_action.php" method="post">
                        <div class="form-group mb-3">
                            <label for="nname"><i class="fas fa-user"></i> Full Name</label>
                            <input type="text" name="fname" id="nname" class="form-control" placeholder="Enter full name" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="email"><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter email" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="npass"><i class="fas fa-lock"></i> Password</label>
                            <input type="password" id="npass" name="password" class="form-control" placeholder="Enter password" required>
                            <div class="mt-1">
                                <input type="checkbox" onclick="showpassword()"> Show password
                            </div>
                            <small class="form-text text-muted">Password must contain 8–16 characters</small>
                        </div>
                        <div class="form-group mb-3">
                            <label for="cpass"><i class="fas fa-key"></i> Confirm Password</label>
                            <input type="password" id="cpass" class="form-control" placeholder="Confirm password" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="phonenumber"><i class="fas fa-phone"></i> Mobile Number</label>
                            <input type="tel" name="pno" id="phonenumber" class="form-control" placeholder="Enter phone number" required>
                        </div>
                        <div class="form-group mb-3">
                            <label><i class="fas fa-venus-mars"></i> Gender</label><br>
                            <div class="form-check form-check-inline">
                                <input type="radio" name="Gender" value="Male" id="male" class="form-check-input" checked>
                                <label for="male" class="form-check-label">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" name="Gender" value="Female" id="female" class="form-check-input">
                                <label for="female" class="form-check-label">Female</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input type="radio" name="Gender" value="Others" id="others" class="form-check-input">
                                <label for="others" class="form-check-label">Others</label>
                            </div>
                        </div>
                        <input type="hidden" name="action" value="add">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-custom"><i class="fas fa-paper-plane"></i> Submit</button>
                            <button type="reset" class="btn btn-secondary"><i class="fas fa-undo"></i> Reset</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once "adminfooter.php"; ?>

<script src="AdditionalFiles/js/jquery.min.js"></script>
<script src="AdditionalFiles/js/popper.min.js"></script>
<script src="AdditionalFiles/js/bootstrap.js"></script>
</body>
</html>
