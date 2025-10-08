@extends('layouts.app')

@section('content')
<style>
    .checkout-container {
        background: #fff;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        max-width: 700px;
        margin: 2rem auto;
        animation: fadeIn 0.8s ease-out;
    }
    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(20px);}
        to {opacity: 1; transform: translateY(0);}
    }
    .form-label {
        font-weight: 600;
    }
    .btn-custom {
        background: linear-gradient(45deg, #28a745, #218838);
        color: #fff;
        padding: 12px 25px;
        border: none;
        border-radius: 50px;
        font-weight: 600;
        transition: 0.3s ease;
    }
    .btn-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    }
</style>

<div class="checkout-container">
    <h3 class="mb-4 text-center">Shipping Address</h3>
    <form action="" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email (optional)</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="3" required></textarea>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ url('/cart') }}" class="btn btn-secondary">← Back to Cart</a>
            <button type="submit" class="btn btn-custom">Proceed to Payment</button>
        </div>
    </form>
</div>
@endsection
