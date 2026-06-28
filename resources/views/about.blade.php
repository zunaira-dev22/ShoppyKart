<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About - ShoppyKart Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
  <link rel="stylesheet" href="{{ asset('style2.css') }}">
</head>
<body>

<div class="wrapper">

  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="sidebar-brand">
      <i class="fa-solid fa-cart-shopping me-2"></i> ShoppyKart Admin
    </div>
    <ul class="nav flex-column mt-3">
      <li class="nav-item">
        <a href="{{ route('home') }}" class="nav-link">
          <i class="fa-solid fa-house"></i> Home
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route('dashboard') }}" class="nav-link">
          <i class="fa-solid fa-gauge"></i> Dashboard
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route('product.show') }}" class="nav-link">
          <i class="fa-solid fa-box"></i> Products
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route('category.show') }}" class="nav-link">
          <i class="fa-solid fa-tags"></i> Categories
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route('checkout.show') }}" class="nav-link">
          <i class="fa-solid fa-receipt"></i> Orders
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route('order-products.show') }}" class="nav-link">
          <i class="fa-solid fa-boxes-stacked"></i> Order Products
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route('about') }}" class="nav-link active">
          <i class="fa-solid fa-circle-info"></i> About
        </a>
      </li>
    </ul>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main-content">

    <nav class="navbar navbar-light bg-white border-bottom px-4">
      <span class="fw-bold">About ShoppyKart</span>
    </nav>

    <div class="container-fluid py-5 px-4">
      <div class="card border-0 shadow-sm p-4" style="max-width: 700px;">
        <h4 class="fw-bold mb-3">ShoppyKart E-Commerce Platform</h4>
        <p class="text-muted">
  ShoppyKart is a Laravel-based e-commerce project that demonstrates the complete flow of product browsing, cart management, checkout, and order tracking.
</p>
        <hr>
        <p class="mb-1"><strong>Built with:</strong> Laravel, Bootstrap 5, MySQL</p>
        <p class="mb-1"><strong>Developer:</strong> Zunaira Akhtar</p>
        <p class="mb-0"><strong>Version:</strong> 1.0</p>
      </div>
    </div>

  </div>
</div>

</body>
</html>