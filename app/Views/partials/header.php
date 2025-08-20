<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Eflyer</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/responsive.css') ?>">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  

</head>
<body class="main-layout">

  <!-- Loader (optional) -->
  <div class="loader_bg">
    <!-- <div class="loader"><img src="<?= base_url('assets/images/loading.gif') ?>" alt="Loading..."></div> -->
  </div>

  <!-- Header -->
  <header class="modern-header">
    <div class="container d-flex align-items-center justify-content-between">
      <!-- Logo -->
      <a href="<?= base_url('/') ?>" class="logo d-flex align-items-center">
        <img src="<?= base_url('assets/images/logo.png') ?>" alt="Eflyer Logo">
        <span class="ml-2">ecommerce</span>
      </a>

      <!-- Navbar -->
      <nav class="navbar navbar-expand-md">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navMenu"
          aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
          <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
          <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="/products">Products</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
            <li class="nav-item ml-3">
              <a href="#" class="btn btn-primary btn-sm px-3">Shop Now</a>
            </li>
          </ul>
        </div>
      </nav>
    </div>
  </header>


<!-- Products/Services Section -->




  <!-- Example Content Section -->
  <section class="py-5">
    <div class="container text-center">
      <h1>Welcome to Eflyer</h1>
      <p class="lead">Your modern flyer and shopping solution.</p>
    </div>
  </section>

  <!-- Bootstrap JS (needs jQuery + Popper for Bootstrap 4) -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
</body>
</html>
