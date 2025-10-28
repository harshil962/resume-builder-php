<?php
include("config.php");
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create Account — Resume Builder</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #4b6cb7, #182848);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
      padding: 20px;
    }

    .register-container {
      background: #ffffff;
      padding: 40px 35px;
      border-radius: 18px;
      box-shadow: 0 8px 35px rgba(0, 0, 0, 0.25);
      width: 100%;
      max-width: 420px;
      animation: fadeIn 0.8s ease;
    }

    .logo {
      display: block;
      margin: 0 auto 10px;
      width: 70px;
      height: 70px;
      object-fit: contain;
    }

    h2 {
      text-align: center;
      color: #4b6cb7;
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
      border-color: #4b6cb7;
      box-shadow: 0 0 10px rgba(75, 108, 183, 0.3);
    }

    .btn-primary {
      background: linear-gradient(90deg, #4b6cb7, #182848);
      border: none;
      padding: 10px;
      border-radius: 10px;
      font-weight: 500;
      transition: 0.3s;
    }

    .btn-primary:hover {
      transform: scale(1.03);
      background: linear-gradient(90deg, #5f82d1, #203a6b);
    }

    .text-center a {
      color: #4b6cb7;
      text-decoration: none;
      font-weight: 500;
    }

    .text-center a:hover {
      text-decoration: underline;
    }

    .footer-note {
      font-size: 0.9rem;
      color: #777;
      text-align: center;
      margin-top: 15px;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    /* Responsive */
    @media (max-width: 576px) {
      .register-container {
        padding: 30px 25px;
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

  <div class="register-container">
    <img src="assets/images/register.png" alt="Logo" class="logo">
    <h2>Create Account ✨</h2>

    <form method="POST">
      <div class="mb-3">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
      </div>
      <div class="mb-3">
        <label>Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" placeholder="Create a strong password" required minlength="6">
      </div>
      <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
    </form>

    <div class="text-center mt-3">
      <p>Already have an account? <a href="index.php">Login here</a></p>
    </div>

    <div class="text-center mt-2">
      <?php
      if (isset($_POST['register'])) {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

        $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
          echo "<p class='text-danger mt-2'>❌ Email already registered!</p>";
        } else {
          $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
          $stmt->bind_param("sss", $name, $email, $password);

          if ($stmt->execute()) {
            echo "<p class='text-success mt-2'>✅ Registered successfully! <a href='index.php'>Login here</a></p>";
          } else {
            echo "<p class='text-danger mt-2'>⚠️ Error: Could not register user.</p>";
          }
          $stmt->close();
        }
      }
      ?>
    </div>

    <div class="footer-note">© <?php echo date('Y'); ?> Resume Builder</div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
