<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>My Profile - ShoppyKart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card border-0 shadow-sm p-4">
        <h4 class="mb-3">Welcome, {{ auth()->user()->name }}!</h4>
        <p class="text-muted">Email: {{ auth()->user()->email }}</p>

        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-dark">Logout</button>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>