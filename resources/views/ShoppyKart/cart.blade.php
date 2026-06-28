<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cart - ShoppyKart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('home') }}">ShoppyKart</a>
    <a href="{{ route('cart.page') }}" class="btn btn-outline-secondary position-relative">
      <i class="fa-solid fa-bag-shopping"></i>
      <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark" style="font-size:10px;">
        {{ count(session()->get('cart', [])) }}
      </span>
    </a>
  </div>
</nav>

<div class="container py-5">
  <h2 class="fw-bold mb-4">🛒 Your Cart</h2>

  @if(count($cart) == 0)
    <div class="text-center py-5">
      <p style="font-size:90px;">🛍️</p>
      <h4 class="text-muted">Your cart is empty!</h4>
      <a href="{{ route('home') }}" class="btn btn-dark mt-3 px-5">Continue Shopping</a>
    </div>
  @else
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    <div class="row g-4">
      <!-- ITEMS -->
      <div class="col-md-8">
        @foreach($cart as $id => $item)
        <div class="card border-0 shadow-sm mb-3">
          <div class="card-body d-flex align-items-center gap-4">
            <div style="width:80px; height:80px; background-color:{{ $item['bg_color'] ?? '#d4df95' }}; display:flex; align-items:center; justify-content:center; font-size:40px; border-radius:10px; flex-shrink:0;">
              {{ $item['emoji'] }}
            </div>
            <div class="flex-grow-1">
              <p class="text-muted text-uppercase mb-0" style="font-size:12px;">{{ $item['brand'] }}</p>
              <h5 class="fw-bold mb-1">{{ $item['name'] }}</h5>
              <p class="text-danger fw-bold mb-0">${{ $item['price'] }}</p>
            </div>
            
            <!-- ✅ Quantity Update Form -->
            <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex align-items-center gap-2">
              @csrf
              <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" style="width:60px;" class="form-control text-center">
              <button type="submit" class="btn btn-sm btn-outline-dark">✓</button>
            </form>

            <div class="text-end" style="min-width:110px;">
              <small class="text-muted d-block">Subtotal</small>
              <strong class="text-danger fs-5">${{ number_format($item['price'] * $item['quantity'], 2) }}</strong>
            </div>

            <!-- ✅ Delete Form -->
            <form action="{{ route('cart.delete', $id) }}" method="GET">
              <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove item?')">🗑️</button>
            </form>
          </div>
        </div>
        @endforeach
      </div>

      <!-- ORDER SUMMARY -->
      <div class="col-md-4">
        <div class="card border-0 shadow-sm">
          <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Order Summary</h5>
            @php $total = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']); @endphp
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted">Items ({{ count($cart) }})</span>
              <strong>${{ number_format($total, 2) }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted">Shipping</span>
              <span class="text-success fw-bold">FREE</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
              <span>Total</span>
              <span class="text-danger">${{ number_format($total, 2) }}</span>
            </div>
            <a href="{{ route('checkout.form') }}" class="btn btn-dark w-100 btn-lg mb-2">Proceed to Checkout</a>
            <a href="{{ route('home') }}" class="btn btn-outline-dark w-100">Continue Shopping</a>
          </div>
        </div>
      </div>
    </div>
  @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>