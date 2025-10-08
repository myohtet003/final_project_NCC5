<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>INNWA</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <!-- Inside <head> -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js', 'resources/css/search.css'])
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
            <div class="container">

                <!-- Brand -->
                <a class="navbar-brand fw-bold text-primary fs-4" href="{{ url('/home') }}">
                    <i class="fas fa-book-open me-1"></i> INNWA BOOK STORE
                </a>

                <!-- Hamburger -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navbar Items -->
                <div class="collapse navbar-collapse" id="navbarSupportedContent">

                    <!-- Left Links -->
                    <ul class="navbar-nav me-auto align-items-lg-center">
                        @if (!Auth::check() || Auth::user()->name != 'Admin')
                            <li class="nav-item"><a class="nav-link" href="{{ url('/home') }}">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('/categories') }}">Categories</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('book.index') }}">All Books</a></li>

                            <!-- Search -->
                            <form class="d-flex ms-lg-3 mt-2 mt-lg-0" action="{{ route('books.search') }}"
                                method="GET">
                                <input class="form-control search-input" type="search" name="search"
                                    placeholder="🔍 Search books..." value="{{ request('search') }}">
                            </form>
                        @endif

                        @if (Auth::check() && Auth::user()->name == 'Admin')
                            <li class="nav-item"><a class="nav-link"
                                    href="{{ url('/admin/category/list') }}">Category</a></li>
                            <li class="nav-item"><a class="nav-link"
                                    href="{{ url('/admin/publisher/list') }}">Publisher</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('/admin/author/list') }}">Author</a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('/admin/book/list') }}">Book</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('/admin/order/list') }}">Orders</a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('/admin/order_item/list') }}">Order
                                    Items</a></li>
                            <li class="nav-item"><a class="nav-link"
                                    href="{{ url('/admin/payment/list') }}">Payments</a></li>
                        @endif
                    </ul>

                    <!-- Right Side -->
                    <ul class="navbar-nav ms-auto align-items-lg-center">

                        <!-- Cart -->
                        <li class="nav-item me-2">
                            <a href="{{ url('/book/shoppingCart') }}" class="btn btn-cart position-relative">
                                <i class="fas fa-shopping-cart me-1"></i> Cart
                                @if (Session::has('cart') && Session::get('cart')->totalQty > 0)
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ Session::get('cart')->totalQty }}
                                    </span>
                                @endif
                            </a>
                        </li>

                        <!-- Authentication -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                            @endif
                            @if (Route::has('register'))
                                <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle fw-semibold" href="#"
                                    role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-end shadow-sm rounded"
                                    aria-labelledby="navbarDropdown">
                                    @if (Auth::check() && Auth::user()->name != 'Admin')
                                        <a class="dropdown-item" href="{{ url('/history/list') }}">
                                            <i class="fas fa-history me-2"></i> Order History
                                        </a>
                                        <a class="dropdown-item" href="{{ url('/paymenthistory/list') }}">
                                            <i class="fas fa-credit-card me-2"></i> Payment History
                                        </a>
                                    @endif

                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                        class="d-none">@csrf</form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>




        <main class="py-4">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-dark text-light pt-5 pb-3 mt-5">
            <div class="container">
                <div class="row gy-4">

                    <!-- About -->
                    <div class="col-md-4">
                        <h5 class="fw-bold text-uppercase mb-3">📚 INNWA Book Store</h5>
                        <p class="small text-muted">
                            Your trusted online bookstore since 2018. Discover, explore, and enjoy books
                            from various authors, publishers, and genres.
                        </p>
                        <!-- Social Icons -->
                        <div class="d-flex gap-3">
                            <a href="#" class="text-light fs-5"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="text-light fs-5"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-light fs-5"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="text-light fs-5"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-md-3">
                        <h6 class="fw-bold text-uppercase mb-3">Quick Links</h6>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="{{ url('/home') }}"
                                    class="text-decoration-none text-light">Home</a></li>
                            <li class="mb-2"><a href="{{ url('/categories') }}"
                                    class="text-decoration-none text-light">Categories</a></li>
                            <li class="mb-2"><a href="{{ route('book.index') }}"
                                    class="text-decoration-none text-light">All Books</a></li>
                            <li class="mb-2"><a href="{{ url('/book/shoppingCart') }}"
                                    class="text-decoration-none text-light">Shopping Cart</a></li>
                        </ul>
                    </div>

                    <!-- Contact -->
                    <div class="col-md-5">
                        <h6 class="fw-bold text-uppercase mb-3">Contact Us</h6>
                        <ul class="list-unstyled small">
                            {{-- <li class="mb-2">
                                <i class="fas fa-map-marker-alt me-2 text-warning"></i>
                                Mandalay, Myanmar
                            </li> --}}
                            <li class="mb-2">
                                <i class="fas fa-map-marker-alt me-2 text-warning"></i>
                                Yangon, Myanmar
                            </li>
                            {{-- <li class="mb-2">
                                <i class="fas fa-map-marker-alt me-2 text-warning"></i>
                                Naypyidaw, Myanmar
                            </li> --}}
                            <li class="mb-2">
                                <i class="fas fa-envelope me-2 text-warning"></i>
                                support@innwabookstore.com
                            </li>
                            <li>
                                <i class="fas fa-phone me-2 text-warning"></i>
                                +95 9 123 456 789
                            </li>
                        </ul>
                    </div>

                </div>

                <!-- Divider -->
                <hr class="border-secondary mt-4">

                <!-- Copyright -->
                <div class="text-center small">
                    &copy; {{ date('Y') }} <strong>INNWA Book Store</strong>. All rights reserved.
                </div>
            </div>
        </footer>



    </div>
</body>

</html>

<style>
    .navbar-brand {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .nav-link {
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .nav-link:hover {
        color: #ff6f61 !important;
    }

    .search-input {
        border-radius: 25px;
        padding: 0.5rem 1rem;
        border: 1px solid #ddd;
    }

    .search-input:focus {
        border-color: #ff6f61;
        box-shadow: 0 0 6px rgba(255, 111, 97, 0.4);
    }

    .btn-cart {
        background: #ff6f61;
        color: #fff !important;
        border-radius: 25px;
        padding: 0.45rem 1.2rem;
        transition: transform 0.2s ease;
    }

    .btn-cart:hover {
        background: #e74c3c;
        transform: scale(1.05);
    }
</style>
