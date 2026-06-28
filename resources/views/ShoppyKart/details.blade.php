<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $product->name }} - ShoppyKart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('home') }}">ShoppyKart</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0" style="font-size:15px; gap:13px;">
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">All</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('category.filter','Women') }}">Women</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('category.filter','Men') }}">Men</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('category.filter','Footwear') }}">Footwear</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('category.filter','Bags') }}">Bags</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('category.filter','Jewellery') }}">Jewellery</a></li>
      </ul>
      <a href="{{ route('cart.page') }}" class="btn btn-outline-secondary position-relative">
        <i class="fa-solid fa-bag-shopping"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark" style="font-size:10px;">
          {{ count(session()->get('cart', [])) }}
        </span>
      </a>
    </div>
  </div>
</nav>

<!-- PRODUCT DETAIL -->
<div class="container py-5">
  <a href="{{ route('home') }}" class="btn btn-outline-secondary mb-4">← Back</a>

  <div class="row align-items-center g-5">
    <!-- LEFT -->
    <div class="col-md-5 text-center">
      <div style="height:380px; background-color:{{ $product->bg_color ?? '#d4df95' }}; display:flex; align-items:center; justify-content:center; font-size:130px; border-radius:16px;">
        {{ $product->emoji }}
      </div>
    </div>

    <!-- RIGHT -->
    <div class="col-md-7">
      <p class="text-muted text-uppercase fw-bold mb-1">{{ $product->category }}</p>
      <h2 class="fw-bold mb-3">{{ $product->name }}</h2>

      <div class="mb-3">
        <span style="color:orange; font-size:20px;">★★★★½</span>
        <span class="text-muted ms-2">({{ $product->rate }} reviews)</span>
      </div>

      <h3 class="text-danger fw-bold mb-1">${{ $product->price }}</h3>
      <p class="text-muted">
        <s>$5000</s>
        <span class="badge bg-danger ms-2">sale {{ round((5000 - $product->price) / 5000 * 100) }}% OFF</span>
      </p>

      <p class="text-muted">{{ $product->description }}</p>

      <hr>

      <!-- ✅ NO JAVASCRIPT — Form Submit -->
      <form action="{{ route('cart.add') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <input type="hidden" name="name" value="{{ $product->name }}">
        <input type="hidden" name="brand" value="{{ $product->category }}">
        <input type="hidden" name="price" value="{{ $product->price }}">
        <input type="hidden" name="emoji" value="{{ $product->emoji }}">
        <input type="hidden" name="bg_color" value="{{ $product->bg_color ?? '#d4df95' }}">
        
        <button type="submit" class="btn btn-dark btn-lg px-5 mt-3">
          🛒 Add to Cart
        </button>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>