<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Access - ShoppyKart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card border-0 shadow-lg p-4">
        <h4 class="text-center mb-4">🔒 Admin Access</h4>

        @if (session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.password.verify') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label class="form-label">Enter Admin Password</label>
            <input type="password" name="password" class="form-control" required autofocus>
          </div>
          <button type="submit" class="btn btn-dark w-100">Unlock Dashboard</button>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>