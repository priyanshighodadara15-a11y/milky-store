<?php
@session_start();
$username = $password = $usernameError = $passwordError ="";

if (isset($_POST['loginadmin'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    include_once "connection.php";
    $selectcmd = "select * from admin_login where username='$username'";
    $data = mysqli_query($con, $selectcmd);
    if (mysqli_num_rows($data) == 0) {
        $usernameError = "Invalid Username";
    } else {
        $row = mysqli_fetch_assoc($data);
        if ($row['password'] == $password) {
            $_SESSION['username'] = $username;
            header("Location: adminhome.php");
            exit;
        } else {
            $passwordError = "Incorrect Password";
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <title>Admin Login</title>
   <meta name="viewport" content="width=device-width, initial-scale=1">

   <!-- Bootstrap & Icons -->
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

   <style>
      body {
         min-height: 100vh;
         background: linear-gradient(135deg, #667eea, #764ba2);
         display: flex;
         justify-content: center;
         align-items: center;
         font-family: 'Segoe UI', sans-serif;
      }
      .login-card {
         background: rgba(255, 255, 255, 0.15);
         backdrop-filter: blur(10px);
         border-radius: 20px;
         padding: 40px;
         box-shadow: 0px 8px 20px rgba(0,0,0,0.2);
         color: white;
         width: 100%;
         max-width: 400px;
      }
      .login-card h3 {
         font-weight: bold;
         text-align: center;
         margin-bottom: 20px;
      }
      .form-control {
         border-radius: 30px;
         padding: 12px 20px;
      }
      .form-control:focus {
         border-color: #00c6ff;
         box-shadow: 0 0 10px rgba(0,198,255,0.5);
      }
      .btn-custom {
         background: linear-gradient(to right, #00c6ff, #0072ff);
         border: none;
         border-radius: 30px;
         padding: 12px;
         font-weight: bold;
         transition: 0.3s;
      }
      .btn-custom:hover {
         background: linear-gradient(to right, #0072ff, #00c6ff);
         transform: scale(1.05);
      }
      .error-msg {
         margin-top: 10px;
      }
   </style>
</head>
<body>

   <div class="login-card">
      <h3><i class="fa-solid fa-user-shield"></i> Admin Login</h3>
      <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
         <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" value="<?php echo $username; ?>" class="form-control" placeholder="Enter username" required>
            <?php if ($usernameError): ?>
               <div class="alert alert-danger error-msg"><?php echo $usernameError; ?></div>
            <?php endif; ?>
         </div>

         <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" value="<?php echo $password; ?>" class="form-control" placeholder="Enter password" required>
            <?php if ($passwordError): ?>
               <div class="alert alert-danger error-msg"><?php echo $passwordError; ?></div>
            <?php endif; ?>
         </div>

         <button type="submit" name="loginadmin" class="btn btn-custom w-100">Sign In</button>
      </form>
   </div>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
