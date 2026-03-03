<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>PanChITan ni Unchang - Register</title>
  <meta content="Restaurant Registration" name="description">
  <meta content="restaurant, registration, account" name="keywords">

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
    /* Additional styling to make the form smaller */
    .card {
      max-width: 400px; /* Limit the width of the registration card */
      margin: auto; /* Center the form on the page */
    }

    .form-floating {
      margin-bottom: 15px;
    }

    .form-control {
      height: 50px; /* Increase the height of the input fields */
      font-size: 16px; /* Adjust font size */
    }

    .btn-warning {
      padding: 12px; /* Adjust button size */
    }

    /* Optional: make the page look more compact */
    .container {
      padding: 20px;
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
            <img src="public/img/panchitan.png" alt="Image" class="img-fluid">
          </a>
        </div>

      <!-- Right side with registration form -->
<div class="col-lg-6 right-side">
  <div class="card mb-3 mx-auto" style="max-width: 500px; height: auto; padding: 20px;">
    <div class="card-body" style="padding: 20px;">
      <div class="pt-3 pb-2">
        <h5 class="card-title text-center pb-0 fs-4 text-danger"> <a href="/logout" class="nav-item nav-link">Create Account</a>
        </h5>
        <p class="text-center small text-muted">Enter your personal details to create an account</p>
      </div>

      <form class="row g-3 needs-validation" novalidate method="post" action="/create">
        <div class="col-12">
          <input type="text" name="fullname" class="form-control" id="yourFullname" placeholder="Full Name" required>
          <div class="invalid-feedback">Please enter your full name!</div>
        </div>

        <div class="col-12">
          <input type="text" name="compAdd" class="form-control" id="yourCompAdd" placeholder="Address">
          <div class="invalid-feedback">Please enter your address!</div>
        </div>

        <div class="col-12">
          <input type="text" name="number" class="form-control" id="yourNumber" placeholder="Phone Number" required>
          <div class="invalid-feedback">Please enter your phone number!</div>
        </div>

        <div class="col-12">
          <input type="email" name="email" class="form-control" id="yourEmail" placeholder="Your Email" required>
          <div class="invalid-feedback">Please enter a valid email address!</div>
        </div>

        <div class="col-12">
          <input type="password" name="password" class="form-control" id="yourPassword" placeholder="Password" required>
          <div class="invalid-feedback">Please enter your password!</div>
        </div>

        <div class="col-12">
          <button class="btn btn-warning w-100" type="submit">Create Account</button>
        </div>
        <div class="col-12">
          <p class="small mb-0 text-center">Already have an account? <a href="/login" class="footer-links">Log in</a></p>
        </div>
      </form>
    </div>
  </div>
</div>


    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="<?php echo BASE_URL . PUBLIC_DIR . '/assets/vendor/bootstrap/js/bootstrap.bundle.min.js' ?>"></script>
    <script src="<?php echo BASE_URL . PUBLIC_DIR . '/assets/js/main.js' ?>"></script>
  </main>
</body>

</html>
