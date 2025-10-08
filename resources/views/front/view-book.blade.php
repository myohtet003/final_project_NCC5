@extends('layouts.app')

@section('content')

    <style>
        .book-card {
            transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94),
                box-shadow 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            border: 1px solid #e8e8e8;
            border-radius: 15px;
            overflow: hidden;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .book-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 18px 30px rgba(0, 0, 0, 0.12);
        }

        .book-img {
            height: 250px;
            object-fit: contain;

        }

        .card-body {
            padding: 1rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .card-text {
            color: #555;
            font-size: 0.9rem;
            flex-grow: 1;
        }

        .quantity-input {
            width: 70px !important;
            text-align: center;
            border-radius: 5px;
            border: 1px solid #ddd;
            margin-right: 10px;
        }

        .btn-add-to-cart {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 10px 20px;
            transition: all 0.3s ease;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.2);
            width: 100%;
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
    </style>

    <div class="container">
        <h2 class="mb-4">All Books</h2>

        @if ($books->isEmpty())
            <div class="d-flex flex-column align-items-center justify-content-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" alt="Not Found" width="120"
                    class="mb-3 opacity-75">
                <h5 class="fw-bold text-muted">Oops! No books found</h5>
                <p class="text-secondary">Try adjusting your search or explore our categories.</p>
                <a href="{{ url('/categories') }}" class="btn btn-outline-primary mt-2">
                    <i class="fas fa-book-open me-1"></i> Browse Categories
                </a>
            </div>
        @else
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                @foreach ($books as $book)
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 rounded-3 book-card">
                            <!-- Book Image -->
                            <a href="{{ url("/book/{$book->id}/detail") }}" class="text-decoration-none">
                                <img src="{{ asset('images/book/' . $book->photo) }}"
                                    class="card-img-top book-img rounded-top" alt="{{ $book->name }}">
                            </a>

                            <div class="card-body d-flex flex-column">
                                <!-- Title & Price -->
                                {{-- <div class="d-flex justify-content-between align-items-center mb-2"> --}}
                                    <h6 class="card-title text-truncate mb-1">{{ $book->name }}</h6>
                                    <span class="text-primary fw-bold">{{ number_format($book->price) }} MMK</span>
                                {{-- </div> --}}

                                <!-- Description -->
                                <p class="card-text text-muted small mb-0">
                                    {{ Str::limit($book->description, 80) }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
