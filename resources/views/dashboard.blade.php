<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Shoppykart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  
    <link rel="stylesheet" href="../style2.css">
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
        <a href="{{ route('about') }}" class="nav-link">
           <i class="fa-solid fa-circle-info"></i> About
        </a>

      </li>
      <li class="nav-item">
        <a href="{{ route('dashboard') }}" class="nav-link active">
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
    </ul>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main-content">

    <nav class="navbar navbar-light bg-white border-bottom px-4">
      <span class="fw-bold">Dashboard Overview</span>
    </nav>

    <div class="container-fluid py-5 px-4">

      <div class="row g-4">

        <div class="col-md-3">
          <div class="card border-0 shadow-sm text-center p-4">
            <i class="fa-solid fa-box fa-2x text-primary mb-2"></i>
            <h6 class="text-muted">Total Products</h6>
            <h3 class="fw-bold">{{ $totalProducts }}</h3>
            <a href="{{ route('product.show') }}" class="btn btn-sm btn-outline-primary mt-2">Manage</a>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card border-0 shadow-sm text-center p-4">
            <i class="fa-solid fa-tags fa-2x text-success mb-2"></i>
            <h6 class="text-muted">Total Categories</h6>
            <h3 class="fw-bold">{{ $totalCategories }}</h3>
            <a href="{{ route('category.show') }}" class="btn btn-sm btn-outline-success mt-2">Manage</a>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card border-0 shadow-sm text-center p-4">
            <i class="fa-solid fa-receipt fa-2x text-warning mb-2"></i>
            <h6 class="text-muted">Total Orders</h6>
            <h3 class="fw-bold">{{ $totalOrders }}</h3>
            <a href="{{ route('checkout.show') }}" class="btn btn-sm btn-outline-warning mt-2">Manage</a>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card border-0 shadow-sm text-center p-4">
            <i class="fa-solid fa-dollar-sign fa-2x text-danger mb-2"></i>
            <h6 class="text-muted">Total Revenue</h6>
            <h3 class="fw-bold">${{ number_format($totalRevenue, 2) }}</h3>
          </div>
        </div>
        <div class="col-md-3">
  <div class="card border-0 shadow-sm text-center p-4">
    <i class="fa-solid fa-boxes-stacked fa-2x text-info mb-2"></i>
    <h6 class="text-muted">Order Products</h6>
    <h3 class="fw-bold">{{ $totalOrderProducts }}</h3>
    <a href="{{ route('order-products.show') }}" class="btn btn-sm btn-outline-info mt-2">Manage</a>
  </div>

      </div>

    </div>
  </div>

</div>


   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>