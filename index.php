<?php 
include("config.php"); 
session_start(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Login — Resume Builder</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #667eea, #764ba2);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
      padding: 20px;
    }

    .login-card {
      background: #ffffff;
      padding: 45px 35px;
      border-radius: 18px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
      width: 100%;
      max-width: 420px;
      text-align: center;
      animation: fadeIn 0.8s ease-in-out;
    }

    .login-card img {
      width: 75px;
      margin-bottom: 10px;
      border-radius: 50%;
    }

    h2 {
      color: #5a67d8;
      font-weight: 700;
      margin-bottom: 25px;
    }

    label {
      font-weight: 500;
      color: #333;
    }

    .form-control {
      border-radius: 10px;
      padding: 10px 12px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: #5a67d8;
      box-shadow: 0 0 10px rgba(90, 103, 216, 0.3);
    }

    .btn-primary {
      background: linear-gradient(90deg, #5a67d8, #764ba2);
      border: none;
      padding: 10px;
      border-radius: 10px;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      transform: scale(1.05);
      background: linear-gradient(90deg, #6b77e9, #8756b8);
      box-shadow: 0 5px 15px rgba(90, 103, 216, 0.3);
    }

    .text-center a {
      color: #5a67d8;
      text-decoration: none;
      font-weight: 500;
    }

    .text-center a:hover {
      text-decoration: underline;
    }

    .alert-message {
      font-size: 0.95rem;
      font-weight: 500;
      color: #e53e3e;
    }

    .footer-note {
      font-size: 0.85rem;
      color: #777;
      margin-top: 15px;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(25px);}
      to {opacity: 1; transform: translateY(0);}
    }

    /* ✅ Responsive Design */
    @media (max-width: 576px) {
      .login-card {
        padding: 35px 25px;
      }
      h2 {
        font-size: 1.5rem;
      }
      .btn-primary {
        font-size: 0.95rem;
      }
    }
  </style>
</head>

<body>
  <div class="login-card">
    <img src="assets/images/logo.png" alt="Logo">
    <h2>Welcome Back 👋</h2>

    <form method="POST">
      <div class="mb-3 text-start">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>
      <div class="mb-3 text-start">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
      </div>
      <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
    </form>

    <div class="text-center mt-3">
      <p>Don’t have an account? <a href="register.php">Create one</a></p>
    </div>

    <div class="text-center mt-2 alert-message">
      <?php
      if (isset($_POST['login'])) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = $_POST['password'];

        $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if (!$result) {
    die("❌ Query failed: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);


        if ($row && password_verify($password, $row['password'])) {
          $_SESSION['user_id'] = $row['id'];
          header("Location: dashboard.php");
          exit();
        } else {
          echo "❌ Invalid email or password!";
        }
      }
      ?>
    </div>

    <div class="footer-note">© <?php echo date('Y'); ?> Resume Builder | Designed by Harshil Prajapati</div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
