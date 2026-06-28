<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fashion & Design</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
 <link rel="stylesheet" href="../style.css">
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
  <body >
    <nav class="navbar navbar-expand-lg bg-body-tertiary ">
  <div class="container-fluid">
  <a class="navbar-brand" href="{{ route('home') }}">ShoppyKart</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0" style="font-size: 15px; gap: 13px;">
        <li class="nav-item">
  <a class="nav-link {{ $activeCategory == 'all' ? 'active fw-bold' : '' }}" 
     href="{{ route('home') }}">All</a>
</li>
<li class="nav-item">
  <a class="nav-link {{ $activeCategory == 'Women' ? 'active fw-bold' : '' }}" 
     href="{{ route('category.filter', 'Women') }}">Women</a>
</li>
<li class="nav-item">
  <a class="nav-link {{ $activeCategory == 'Men' ? 'active fw-bold' : '' }}" 
     href="{{ route('category.filter', 'Men') }}">Men</a>
</li>
<li class="nav-item">
  <a class="nav-link {{ $activeCategory == 'Footwear' ? 'active fw-bold' : '' }}" 
     href="{{ route('category.filter', 'Footwear') }}">Footwear</a>
</li>
<li class="nav-item">
  <a class="nav-link {{ $activeCategory == 'Bags' ? 'active fw-bold' : '' }}" 
     href="{{ route('category.filter', 'Bags') }}">Bags</a>
</li>
<li class="nav-item">
  <a class="nav-link {{ $activeCategory == 'Jewellery' ? 'active fw-bold' : '' }}" 
     href="{{ route('category.filter', 'Jewellery') }}">Jewellery</a>
</li>
      </ul>
      <div class="a">
     <form class="d-flex navbar-icons" action="{{ route('search') }}" method="GET">
    <input type="text" name="q" placeholder="Search..." class="form-control me-2" style="width: 150px;">
   <button class="btn btn-outline-secondary" type="submit" style="border: 1px solid #dee2e6; border-radius: 6px;">
    <i class="fa-solid fa-magnifying-glass" style="color:rgb(161, 166, 175);"></i>
</button>
    <a href="{{ route('wishlist.show') }}" class="btn btn-outline-secondary">
    <i class="fa-regular fa-heart" style="color: rgb(161, 166, 175);"></i>
</a>
   <a href="{{ route('cart.page') }}" class="btn btn-outline-secondary position-relative">
    <i class="fa-solid fa-bag-shopping" style="color: rgb(161, 166, 175);"></i>
    <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark" style="font-size: 10px;">
        {{ count(session()->get('cart', [])) }}
    </span>
</a>

    @auth
    <a href="{{ route('profile') }}" class="btn btn-outline-secondary" type="button">
        <i class="fa-solid fa-user-check" style="color: rgb(161, 166, 175);"></i>
    </a>
@else
    <a href="{{ route('auth.login') }}" class="btn btn-outline-secondary" type="button">
        <i class="fa-regular fa-user" style="color: rgb(161, 166, 175);"></i>
    </a>
@endauth

   
  </form>
    </div>
    </div>
  </div>
</nav>
<div class="b">
<div class="row g-0 mx-0" style="height: 400px;">

  <!-- Left Side - Image with Overlay Text -->
  <div class="col-md-6 h-100">
    <div class="card border-0 h-100 overflow-hidden">
      <img src="https://img.magnific.com/premium-photo/watercolor-white-paper-texture_87555-17727.jpg?semt=ais_hybrid&w=740&q=80" 
           class="w-100 h-100 object-fit-cover" alt="Left Image">
      <div class="card-img-overlay ">
        <h6 > ✦NEW SEASON 2026</h6>
        <h1>Summer <br> Collection <br> Is Here</h1>
        <p>Discover the latest trends in fashion. <br>Free shipping on orders above $999</p>
       <div class="d-flex">
    <a href="#products-section" style="background-color: orangered; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">Shop Now</a>
    <a href="#products-section" class="btn btn-outline-secondary">View Lookbook</a>
</div>
        
      </div>
    </div>
  </div>

  <!-- Right Side - Image -->
  <div class="col-md-6 h-100 p-0 overflow-hidden">
    <img src="https://images.rawpixel.com/image_800/cHJpdmF0ZS9sci9pbWFnZXMvd2Vic2l0ZS8yMDI1LTA2L3NyLWltYWdlLTA3MDYyMDI1LXB1bTMtcy0yNDlfMi5qcGc.jpg" 
         class="w-100 h-100 object-fit-cover" alt="Right Image">
  </div>

</div>
</div>
<br>

<h3 style="font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif; margin-left: 30px;">Shop By Category</h3>
 
<br>
 <div class="c">
  <div class="container">
    <div class="row justify-content-center g-4">

      @foreach ($category as $i)
      <div class="col-6 col-sm-4 col-md-2 text-center">
        <p>{{ $i->emoji }}</p>
        <h6>{{ $i->name }}</h6>
      </div>
      @endforeach

    </div>
  </div>
</div>
 <br>

<h3 id="products-section" style="font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif; margin-left: 30px;">Trending Products</h3>
 <br>
 
<div class="d">
  <div class="container">
    <div class="row g-4">

      @foreach ($product as $i)

      <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="card border-0 h-100">

          <div
            style="height:220px;
            background-color:{{ $i->bg_color ?? '#d4df95' }};
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:60px;
            border-radius:8px;">
            {{ $i->emoji }}
          </div>

          <div class="card-body">

            <div class="d-flex justify-content-between align-items-start">
                <h5 style="font-size: 16px">{{ $i->name }}</h5>

                @auth
                <form action="{{ route('wishlist.toggle', $i->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm border-0 bg-transparent p-0">
                        <i class="fa-{{ in_array($i->id, $userWishlistIds ?? []) ? 'solid' : 'regular' }} fa-heart" style="color: red;"></i>
                    </button>
                </form>
                @else
                <a href="{{ route('auth.login') }}" class="btn btn-sm border-0 bg-transparent p-0">
                    <i class="fa-regular fa-heart" style="color: rgb(161,166,175);"></i>
                </a>
                @endauth
            </div>

            <p style="color:orangered;">
              ${{ $i->price }}
              <span style="text-decoration:line-through;color:black;">
                $5000
              </span>
            </p>

            <h6>★★★★½ ({{ $i->rate }})</h6>

            <p style="opacity: 2">{{ $i->description }}</p>

            <button
              type="button"
              class="btn btn-dark w-100 add-to-cart-btn"
              data-id="{{ $i->id }}"
              data-name="{{ $i->name }}"
              data-description="{{ $i->description }}"
              data-price="{{ $i->price }}"
              data-rate="{{ $i->rate }}"
              data-emoji="{{ $i->emoji }}"
              data-bgcolor="{{ $i->bg_color ?? '#d4df95' }}">
              Show Details
            </button>

          </div>

        </div>
      </div>

      @endforeach

    </div>
  </div>
</div>
 <div class="e">
  
  <div class="text">
  <h2>End Of Season Sale</h2>
  <p>Upto 70% off on selected styles. Limited time offer!</p>
  <a href="#products-section" class="btn btn-light fw-bold">Grab the Deal</a>
</div>
  <div class="pic">
🛍️
  </div>
 </div>
 <div class="container-fluid mt-2">
 <div class="f">
  <h4>ShoppyKart</h4>
  <p>© 2026 ShoppyKart · Free Returns · Secure Payments</p>
 </div>
 </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/js/all.min.js" integrity="sha512-6BTOlkauINO65nLhXhthZMtepgJSghyimIalb+crKRPhvhmsCdnIuGcVbR5/aQY2A+260iC1OPy1oCdB6pSSwQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ asset('js/script.js') }}"></script>
 <div class="modal fade" id="cartModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header" style="background-color: #969090; color: white;">
        <h5 class="modal-title">🛒 Added to Cart!</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center py-4">
        <div id="modalProductEmoji" style="font-size: 80px; background-color: #d4df95; 
             width: 120px; height: 120px; border-radius: 10px;
             display: flex; align-items: center; justify-content: center; margin: 0 auto;">
        </div>
        <h6 id="modalBrand" class="mt-3 fw-bold text-uppercase text-muted"></h6>
        <h5 id="modalProductName" class="fw-bold"></h5>
        <p id="modalProductPrice" class="text-danger fw-bold fs-5"></p>
        <p class="text-success fw-semibold">✅ Item successfully added to your cart!</p>
      </div>

      <div class="modal-footer justify-content-center gap-2">
        <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">
          Continue Shopping
        </button>
        <a href="{{ route('cart.page') }}" class="btn btn-dark">
          🛒 View Cart (<span id="modal-cart-count">0</span>)
        </a>
      </div>

    </div>
  </div>
</div>

</body>
</html>