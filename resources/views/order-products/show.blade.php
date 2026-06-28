<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Order Products - ShoppyKart Admin</title>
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
        <a href="{{ route('order-products.show') }}" class="nav-link active">
          <i class="fa-solid fa-boxes-stacked"></i> Order Products
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route('about') }}" class="nav-link">
          <i class="fa-solid fa-circle-info"></i> About
        </a>
      </li>
    </ul>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main-content">

    <nav class="navbar navbar-light bg-white border-bottom px-4">
      <span class="fw-bold">Order Products</span>
    </nav>

    <div class="container-fluid py-5 px-4">
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <table class="table table-hover align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Brand</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @forelse($orderProducts as $item)
              <tr>
                <td>{{ $item->id }}</td>
                <td>#{{ $item->order_id }}</td>
                <td>{{ $item->order->name ?? 'N/A' }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->brand ?? '-' }}</td>
                <td>${{ number_format($item->price, 2) }}</td>
                <td>{{ $item->quantity }}</td>
                <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center text-muted py-4">Koi order product nahi mila.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>