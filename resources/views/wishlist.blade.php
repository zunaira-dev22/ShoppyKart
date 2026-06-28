<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>My Wishlist - ShoppyKart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('home') }}">ShoppyKart</a>
  </div>
</nav>

<div class="container py-5">
  <h2 class="fw-bold mb-4">❤️ My Wishlist</h2>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($wishlist->count() == 0)
    <div class="text-center py-5">
      <p style="font-size:80px;">💔</p>
      <h5 class="text-muted">Your wishlist is empty!</h5>
      <a href="{{ route('home') }}" class="btn btn-dark mt-3">Continue Shopping</a>
    </div>
  @else
    <div class="row g-4">
      @foreach($wishlist as $item)
      <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="card border-0 h-100">
          <div style="height:180px; background-color:{{ $item->product->bg_color ?? '#d4df95' }}; display:flex; align-items:center; justify-content:center; font-size:50px; border-radius:8px;">
            {{ $item->product->emoji }}
          </div>
          <div class="card-body">
            <h6>{{ $item->product->name }}</h6>
            <p style="color:orangered;">${{ $item->product->price }}</p>

            <form action="{{ route('wishlist.toggle', $item->product_id) }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-sm btn-outline-danger w-100">Remove</button>
            </form>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  @endif
</div>

</body>
</html>