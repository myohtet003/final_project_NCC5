@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="text-center mb-5">Book Categories</h2>

    <div class="row g-4">
        @foreach($categories as $category)
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <a href="{{ url("/category/{$category->id}/book/view") }}" class="text-decoration-none">
                        <img src="{{ asset('images/category/' . $category->photo) }}" class="card-img-top" style="height: 200px; object-fit: cover;" alt="{{ $category->name }}">
                    </a>
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $category->name }}</h5>
                        <p class="card-text text-muted">{{ $category->description ?? 'No description available' }}</p>
                        <a href="{{ url("/category/{$category->id}/book/view") }}" class="btn btn-primary">View Books</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
