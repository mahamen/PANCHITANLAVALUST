<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>PanChITan ni Unchang - Login</title>
  <meta content="Restaurant Login" name="description">
  <meta content="restaurant, login, account" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Poppins:300,400,500,600" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?php echo BASE_URL . PUBLIC_DIR . '/assets/vendor/bootstrap/css/bootstrap.min.css' ?>" rel="stylesheet">
  <link href="<?php echo BASE_URL . PUBLIC_DIR . '/assets/vendor/bootstrap-icons/bootstrap-icons.css' ?>" rel="stylesheet">
  <link href="<?php echo BASE_URL . PUBLIC_DIR . '/assets/vendor/boxicons/css/boxicons.min.css' ?>" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="<?php echo BASE_URL . PUBLIC_DIR . '/assets/css/style.css' ?>" rel="stylesheet">

  <!-- Custom Styles -->
  <style>
    body {
      background-color: #ffffff;
      color: #333;
    }

    .container {
      display: flex;
      height: 100vh;
    }

    .left-side {
      flex: 1;
      background-image: url('assets/img/login-image.jpg'); /* Add your background image here */
      background-size: cover;
      background-position: center;
    }

    .right-side {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .logo img {
      width: 50px;
      height: 50px;
    }

    .section.login {
      background-color: white;
      padding: 80px 0;
      width: 100%;
    }

    .card {
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .card-body {
      background-color: white;
      padding: 40px;
      border-radius: 15px;
    }

    .card-title {
      color: #ff4500;
      font-size: 1.5rem;
      font-weight: bold;
    }

    .form-label {
      color: #ff4500;
      font-weight: bold;
    }

    .form-control {
      border-radius: 8px;
      border: 1px solid #ffcc00;
      background-color: #fff8e1;
    }

    .btn-primary {
      background-color: #ff4500;
      border-color: #ff4500;
      border-radius: 8px;
      padding: 10px;
    }

    .btn-primary:hover {
      background-color: #e63600;
    }

    .footer-links {
      color: #ff4500;
    }

    .footer-links a {
      color: #ffcc00;
    }

    .footer-links a:hover {
      color: #ff4500;
    }
  </style>
</head>

<body>

  <main>
    <div class="container">
      <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
        <!-- Left side with image -->
        <div class="col-lg-6 left-side">
        <a href="/">
          <img src="public/img/panchitan1.png" alt="Image" class="img-fluid">
        </a>
        </div>

      <!-- Right side with login form -->
<div class="col-lg-6 right-side">
  <div class="card mb-3 mx-auto" style="max-width: 500px; height: auto; padding: 20px;">
    <div class="card-body" style="padding: 20px;">
      <div class="pt-3 pb-2">
        <h5 class="card-title text-center pb-0 fs-4 text-danger">Login to Your Account</h5>
        <p class="text-center small text-muted">Enter your email & password to login</p>
      </div>

      <form class="row g-3 needs-validation" novalidate method="post" action="/auth">
        <div class="col-12">
          <input type="text" name="email" class="form-control" id="yourEmail" placeholder="Email" required>
          <div class="invalid-feedback">Please enter your email address!</div>
        </div>

        <div class="col-12">
          <input type="password" name="password" class="form-control" id="yourPassword" placeholder="Password" required>
          <div class="invalid-feedback">Please enter your password!</div>
        </div>

        <div class="col-12">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" value="true" id="rememberMe">
            <label class="form-check-label" for="rememberMe">Remember me</label>
          </div>
        </div>

        <div class="col-12">
          <button class="btn btn-warning w-100" type="submit">Login</button>
        </div>
        <div class="col-12">
          <p class="small mb-0 text-center">Don't have an account? <a href="/register" class="footer-links">Create an account</a></p>
        </div>
      </form>
    </div>
  </div>
</div>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  </main>

  <!-- Vendor JS Files -->
  <script src="<?php echo BASE_URL . PUBLIC_DIR . '/assets/vendor/bootstrap/js/bootstrap.bundle.min.js' ?>"></script>
  <script src="<?php echo BASE_URL . PUBLIC_DIR . '/assets/js/main.js' ?>"></script>

</body>

</html>
