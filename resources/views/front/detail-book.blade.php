@extends('layouts.app')

@section('content')

<style>
    /* ===== Book Detail Modern Style ===== */
    .book-detail-container {
        background: #f9f9f9;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }

    .book-image-box {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        padding: 1rem;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .book-image-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    .book-image {
        max-height: 400px;
        object-fit: contain;
    }

    .book-title {
        font-weight: 700;
        font-size: 1.5rem;
        margin-top: 1rem;
        color: #333;
    }

    .book-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 6px 16px rgba(0,0,0,0.07);
    }
    .book-card .card-header {
        background: linear-gradient(45deg, #007bff, #0056b3);
        border-radius: 12px 12px 0 0;
        font-size: 1.1rem;
        letter-spacing: 0.5px;
    }
    .book-card .card-body p {
        margin-bottom: 0.7rem;
        font-size: 0.95rem;
        color: #555;
    }

    /* Quantity + Button */
    .quantity-input {
        width: 90px;
        text-align: center;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 5px 10px;
    }
    .btn-add-to-cart {
        background: linear-gradient(135deg, #28a745, #218838);
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 10px 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
    }
    .btn-add-to-cart:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
    }
    .btn-out-of-stock {
        border-radius: 50px;
        padding: 10px 25px;
        font-weight: 600;
    }
</style>

<div class="container py-5">

    @if(session('info'))
        <div class="alert alert-success text-center">
            {{ session('info') }}
        </div>
    @endif

    <div class="row g-5 justify-content-center book-detail-container">

        <!-- Book Image + Zoom -->
        <div class="col-lg-4 col-md-6 text-center">
            <div class="book-image-box">
                <div id="exzoom" class="hidden">
                    <div class="exzoom_img_box">
                        <ul class="exzoom_img_ul list-unstyled">
                            <li>
                                <img src="{{ asset("images/book/$book->photo") }}" class="img-fluid book-image rounded"/>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <h4 class="book-title">{{ $book->name }}</h4>
        </div>

        <!-- Book Details + Add to Cart -->
        <div class="col-lg-6 col-md-8">
            <div class="card book-card mb-4">
                <div class="card-header text-white fw-bold">📖 Book Details</div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $book->name }}</p>
                    <p><strong>Description:</strong> {{ $book->description }}</p>
                    <p><strong>Price:</strong> <span class="text-danger fw-bold">MMK {{ number_format($book->price) }}</span></p>
                    <p><strong>Available Quantity:</strong> {{ $book->qty }}</p>
                </div>
            </div>

            <!-- Add to Cart -->
            <div class="card text-center book-card">
                <div class="card-body">
                    <form method="get" action="{{ url("/book/addToCartQty/{$book->id}") }}">
                        {{ csrf_field() }} 
                        <div class="d-flex justify-content-center align-items-center mb-3">
                            <label for="pqty" class="fw-bold me-2">Quantity:</label>
                            <input id="pqty" type="number" name="pqty" 
                                   class="form-control form-control-sm quantity-input"
                                   min="1" max="{{ $book->qty }}" value="1">
                        </div>

                        @if($book->qty > 0)            
                            <button type="submit" class="btn btn-add-to-cart">
                                🛒 Add to Cart
                            </button>
                        @else
                            <button type="button" class="btn btn-danger btn-out-of-stock" disabled>
                                Out of Stock
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Zoom Script -->
<script type="text/javascript">
    $('.container').imagesLoaded(function () {
        $("#exzoom").exzoom({ autoPlay: false });
        $("#exzoom").removeClass('hidden');
    });
</script>

@endsection
