<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Eflyer - Login</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">

  <style>
    body {
      background: linear-gradient(135deg, #667eea, #764ba2);
      font-family: 'Segoe UI', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .login-card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 25px;
      box-shadow: 0 20px 50px rgba(0,0,0,0.2);
      padding: 50px 40px;
      width: 100%;
      max-width: 420px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .login-card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(60deg, #ff6ec4, #7873f5, #42e695);
      animation: gradientRotate 6s linear infinite;
      z-index: 0;
    }

    @keyframes gradientRotate {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    .login-card * {
      position: relative;
      z-index: 1;
    }

    .login-card h2 {
      font-weight: 700;
      margin-bottom: 35px;
      color: #333;
    }

    .form-control {
      border-radius: 50px;
      padding: 15px 20px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      transition: all 0.3s;
      box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
    }

    .form-control:focus {
      border-color: #764ba2;
      box-shadow: 0 0 10px rgba(118,75,162,0.4);
    }

    .btn-login {
      border-radius: 50px;
      padding: 14px 35px;
      font-weight: 600;
      background: linear-gradient(45deg, #ff6ec4, #7873f5);
      border: none;
      color: #fff;
      transition: all 0.3s;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .btn-login:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }

    .social-login {
      margin-top: 25px;
    }

    .social-login a {
      display: inline-block;
      margin: 0 10px;
      width: 50px;
      height: 50px;
      line-height: 50px;
      border-radius: 50%;
      background: #fff;
      color: #764ba2;
      font-size: 1.4rem;
      transition: all 0.3s;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .social-login a:hover {
      background: #764ba2;
      color: #fff;
      transform: translateY(-3px) scale(1.1);
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    .forgot-password {
      font-size: 0.9rem;
      display: block;
      margin-top: 15px;
      color: #555;
      text-decoration: none;
      transition: color 0.3s;
    }

    .forgot-password:hover {
      color: #ff6ec4;
    }

  </style>
</head>
<body>

  <div class="login-card">
    <h2>Welcome Back</h2>

    <form action="<?= base_url('auth/loginAuth') ?>" method="post">
      <input type="text" name="username" class="form-control" placeholder="Username" required>
      <input type="password" name="password" class="form-control" placeholder="Password" required>
      <button type="submit" class="btn btn-login btn-block">Login</button>
    </form>

    <a href="#" class="forgot-password">Forgot Password?</a>

    <div class="social-login">
      <a href="#"><i class="fab fa-facebook-f"></i></a>
      <a href="#"><i class="fab fa-google"></i></a>
      <a href="#"><i class="fab fa-twitter"></i></a>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
</body>
</html>
