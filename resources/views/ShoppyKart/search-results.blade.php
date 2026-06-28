<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Search Results - ShoppyKart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('home') }}">ShoppyKart</a>
  </div>
</nav>

<div class="container py-5">
  <h3 class="mb-4">Search results for: "{{ $query }}"</h3>

  <div class="row g-4">
    @forelse($product as $i)
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <div class="card border-0 h-100">
        <div style="height:220px; background-color:{{ $i->bg_color ?? '#d4df95' }}; display:flex; align-items:center; justify-content:center; font-size:60px; border-radius:8px;">
          {{ $i->emoji }}
        </div>
        <div class="card-body">
          <h5 style="font-size: 16px">{{ $i->name }}</h5>
          <p style="color:orangered;">${{ $i->price }}</p>
        </div>
      </div>
    </div>
    @empty
    <p class="text-muted">Koi product nahi mila is search ke liye.</p>
    @endforelse
  </div>

  <a href="{{ route('home') }}" class="btn btn-dark mt-4">Back to Home</a>
</div>

</body>
</html>