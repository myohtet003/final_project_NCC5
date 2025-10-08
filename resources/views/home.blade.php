@extends('layouts.app')
@section('content')
    @if (session('info'))
        <div class="alert alert-success text-center">
            {{ session('info') }}
        </div>
    @endif

    <style>
        body {
            background-color: #eef4f8;
        }

        .book-card {
            transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94),
                box-shadow 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            border: 1px solid #e8e8e8;
            border-radius: 15px;
            overflow: hidden;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        .book-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 18px 30px rgba(0, 0, 0, 0.12);
        }

        .book-img {
            height: 250px;
            object-fit: contain;
        }

        .discount-badge {
            position: absolute;
            top: 15px;
            right: -30px;
            background-color: #ffc107;
            color: #000;
            font-weight: bold;
            padding: 5px 30px;
            transform: rotate(45deg);
        }

        .card-body {
            /* padding: 1.5rem; */
        }

        .card-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.1rem;
        }

        .card-text {
            color: #555;
            font-size: 1rem;
            margin: 0.1rem;
        }

        .author {
            color: red;
        }

        .btn-add-to-cart {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 12px 20px;
            transition: all 0.3s ease;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.2);
        }

        .btn-add-to-cart:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(0, 123, 255, 0.3);
        }

        .btn-out-of-stock {
            width: 100%;
            border-radius: 50px;
            padding: 10px 20px;
        }

        .section-title {
            border-left: 5px solid #007bff;
            padding-left: 15px;
            margin-top: 40px;
            margin-bottom: 30px;
        }

        .carousel-item img {
            height: 600px;
            object-fit: cover;
        }

        .fade-in-section {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }

        .fade-in-section.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>

    <!-- Slideshow / Carousel -->
    <!-- Modern Book Carousel -->
    <div id="bookCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
        <div class="carousel-inner rounded-4 shadow-lg">

            <!-- Slide 1 -->
            <div class="carousel-item active position-relative">
                <img src="{{ asset('images/slide1.jpg') }}" class="d-block w-100 carousel-img" alt="Slide 1">
                <div class="carousel-overlay"></div>
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <h2 class="fw-bold text-white display-5">Discover Your Next Favorite Book</h2>
                    <p class="text-white-50 mb-4">Browse our huge collection of bestsellers & new arrivals</p>
                    <a href="{{ url('/books') }}" class="btn btn-lg btn-light rounded-pill shadow-sm px-4">
                        Shop Now <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item position-relative">
                <img src="{{ asset('images/slide2.jpg') }}" class="d-block w-100 carousel-img" alt="Slide 2">
                <div class="carousel-overlay"></div>
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <h2 class="fw-bold text-white display-5">Up to 20% OFF on Best Sellers</h2>
                    <p class="text-white-50 mb-4">Limited time offer. Don’t miss out!</p>
                    <a href="{{ url('/discounts') }}" class="btn btn-lg btn-warning rounded-pill shadow px-4">
                        Grab Deal <i class="fas fa-tag ms-2"></i>
                    </a>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item position-relative">
                <img src="{{ asset('images/slide3.jpg') }}" class="d-block w-100 carousel-img" alt="Slide 3">
                <div class="carousel-overlay"></div>
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <h2 class="fw-bold text-white display-5">Fresh Stories Every Week</h2>
                    <p class="text-white-50 mb-4">Explore the newest releases from top authors</p>
                    <a href="{{ url('/new-arrivals') }}" class="btn btn-lg btn-primary rounded-pill shadow-sm px-4">
                        Explore Now <i class="fas fa-book-open ms-2"></i>
                    </a>
                </div>
            </div>

        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#bookCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bookCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
        </button>
    </div>




    <!-- Search Bar -->
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="search-container">
                    <form action="{{ route('books.search') }}" method="GET">
                        <input type="text" name="search" class="form-control search-input"
                            placeholder="Search for books, authors, or categories...">
                        <button type="submit" class="search-btn">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Categories -->
    <div class="container mt-5 fade-in-section">
        <h3 class="section-title">Featured Categories</h3>
        <div class="row g-4">
            @foreach ($categories as $category)
                <div class="col-6 col-md-3">
                    <div class="card book-card">
                        <a href="{{ url('/category/' . $category->id . '/book/view') }}">
                            <img src="{{ asset('images/category/' . $category->photo) }}" class="card-img-top book-img"
                                alt="{{ $category->name }}">
                        </a>
                        <div class="card-body text-center">
                            <h6 class="card-title text-truncate">{{ $category->name }}</h6>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Best Sellers -->
    <div class="container mt-5 fade-in-section">
        <h3 class="section-title">Best Sellers</h3>
        <div class="row g-4">
            @foreach ($books as $book)
                <div class="col-6 col-md-3 mb-4">
                    <div class="card book-card h-100 shadow-sm border-0">
                        <!-- Book Image -->
                        <img src="{{ asset('images/book/' . $book->photo) }}" class="card-img-top book-img"
                            alt="{{ $book->name }}">

                        <div class="card-body d-flex flex-column">
                            <!-- Author -->
                            <p class="text-start mb-1 text-muted small">{{ $book->author->name ?? 'Unknown Author' }}</p>

                            <!-- Book Name + Price -->
                            {{-- <div class="d-flex justify-content-between align-items-center mb-2"> --}}
                            <h6 class="card-title text-truncate mb-1">{{ $book->name }}</h6>
                            <span class="text-primary fw-bold">MMK {{ number_format($book->price) }}</span>
                            {{-- </div> --}}

                            <!-- Add to Cart Button -->
                            <div class="mt-auto">
                                <form method="get" action="{{ url("/book/addToCartQty/{$book->id}") }}">
                                    @csrf
                                    @if ($book->qty > 0)
                                        <button type="submit" class="btn btn-add-to-cart w-100">Add to Cart</button>
                                    @else
                                        <button type="button" class="btn btn-danger btn-out-of-stock w-100" disabled>Out of
                                            Stock</button>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            <!-- Add more cards as needed -->
        </div>
    </div>

    <!-- New Arrivals -->
    <div class="container mt-5 fade-in-section">
        <h3 class="section-title">New Arrivals</h3>
        <div class="row g-4">
            {{-- @foreach ($books as $book) --}}
                <div class="col-6 col-md-3 mb-4">
                    <div class="card book-card h-100 shadow-sm border-0">
                        <!-- Book Image -->
                        <img src="{{ asset('images/book/' . $book->photo) }}" class="card-img-top book-img"
                            alt="{{ $book->name }}">

                        <div class="card-body d-flex flex-column">
                            <!-- Author -->
                            <p class="text-start mb-1 text-muted small">{{ $book->author->name ?? 'Unknown Author' }}</p>

                            <!-- Book Name + Price -->
                            {{-- <div class="d-flex justify-content-between align-items-center mb-2"> --}}
                            <h6 class="card-title text-truncate mb-1">{{ $book->name }}</h6>
                            <span class="text-primary fw-bold">MMK {{ number_format($book->price) }}</span>
                            {{-- </div> --}}

                            <!-- Add to Cart Button -->
                            <div class="mt-auto">
                                <form method="get" action="{{ url("/book/addToCartQty/{$book->id}") }}">
                                    @csrf
                                    @if ($book->qty > 0)
                                        <button type="submit" class="btn btn-add-to-cart w-100">Add to Cart</button>
                                    @else
                                        <button type="button" class="btn btn-danger btn-out-of-stock w-100" disabled>Out
                                            of
                                            Stock</button>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            {{-- @endforeach --}}

            <!-- Add more cards as needed -->
        </div>
    </div>

    <!-- Discount Items -->
    <div class="container mt-5 fade-in-section">
        <h3 class="section-title">Up To 15% OFF Books</h3>
        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="card book-card">
                    <img src="{{ asset('images/book/The_Catcher_In_the_Rye.jpg') }}" class="card-img-top book-img"
                        alt="Book">
                    <span class="badge discount-badge">15% OFF</span>
                    <div class="card-body">
                        <h5 class="card-title text-truncate">လေလွင့်သူ</h5>
                        <p class=" mb-1 text-primary"><s class="text-muted">MMK 15,000</s> MMK 12,750</p>
                        <a href="#" class="btn btn-add-to-cart w-100">Add to Cart</a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card book-card">
                    <img src="{{ asset('images/book/pyar_yay_eai.jpg') }}" class="card-img-top book-img" alt="Book">
                    <span class="badge discount-badge">10% OFF</span>
                    <div class="card-body">
                        <h5 class="card-title text-truncate">ပျားရည်အိုင်</h5>
                        <p class=" mb-1 text-primary"><s class="text-muted">MMK 15,000</s> MMK 13,500 </p>
                        <a href="#" class="btn btn-add-to-cart w-100">Add to Cart</a>
                    </div>
                </div>
            </div>
            <!-- Add more cards as needed -->
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const sections = document.querySelectorAll('.fade-in-section');

            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    }
                });
            }, {
                threshold: 0.1
            });

            sections.forEach(section => {
                observer.observe(section);
            });
        });
    </script>

    <style>
        .carousel-img {
            height: 600px;
            object-fit: cover;
            filter: brightness(80%);
        }

        .carousel-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.3));
            z-index: 1;
        }

        .carousel-caption {
            position: absolute;
            top: 0;
            bottom: 0;
            z-index: 2;
            text-align: center;
            padding: 2rem;
        }

        .carousel-caption h2,
        .carousel-caption p,
        .carousel-caption a {
            animation: fadeUp 1s ease forwards;
        }

        .carousel-caption h2 {
            animation-delay: 0.3s;
        }

        .carousel-caption p {
            animation-delay: 0.6s;
        }

        .carousel-caption a {
            animation-delay: 0.9s;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endsection
