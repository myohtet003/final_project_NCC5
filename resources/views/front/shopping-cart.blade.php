@extends('layouts.app')
@section('content')

    <style>
        .cart-container {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cart-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 15px;
        }

        .cart-table th {
            font-weight: 600;
            color: #555;
            padding: 10px 15px;
            border-bottom: 2px solid #eee;
        }

        .cart-table td {
            background-color: #f8f9fa;
            padding: 15px;
            vertical-align: middle;
            transition: background-color 0.3s ease;
        }

        .cart-table tr:hover td {
            background-color: #f1f3f5;
        }

        .cart-table td:first-child {
            border-radius: 10px 0 0 10px;
        }

        .cart-table td:last-child {
            border-radius: 0 10px 10px 0;
        }

        .qty-input {
            width: 60px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-weight: 500;
        }

        .btn-action {
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .total-row {
            font-size: 1.2rem;
            font-weight: bold;
        }

        .cart-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 2rem;
            animation: slideInUp 0.7s ease-out;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-custom {
            border-radius: 50px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(0, 0, 0, 0.15);
        }

        .btn-continue {
            background: linear-gradient(45deg, #17a2b8, #138496);
            color: #fff;
        }

        .btn-clear {
            background: linear-gradient(45deg, #dc3545, #c82333);
            color: #fff;
        }

        .btn-order {
            background: linear-gradient(45deg, #28a745, #218838);
            color: #fff;
        }

        .empty-cart {
            text-align: center;
            padding: 3rem;
            animation: fadeIn 0.8s ease-out;
        }

        .empty-cart img {
            max-width: 250px;
            margin-bottom: 1.5rem;
        }

        .empty-cart h4 {
            font-weight: 600;
            color: #555;
        }
    </style>

    <!-- Shopping Cart -->
    <div class="container">

        @if (Session::has('cart') && count($books) > 0)
            <div class="cart-container">
                <h3 class="mb-4 text-center">Your Shopping Cart</h3>
                <div class="table-responsive">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Book ID</th>
                                <th>Book Name</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-center" colspan="3">Quantity</th>
                                <th class="text-end">Amount</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($books as $book)
                                @php $b_id = $book['item']['id']; @endphp
                                <tr>
                                    <td>{{ $b_id }}</td>
                                    <td>{{ $book['item']['name'] }}</td>
                                    <td class="text-end">MMK {{ number_format($book['item']['price']) }}</td>
                                    <td class="text-center">
                                        <a href="{{ url("/book/subToCart/{$b_id}") }}"
                                            class="btn btn-outline-primary btn-action">-</a>
                                    </td>
                                    <td class="text-center">
                                        <input type="text" name="qty" disabled value="{{ $book['qty'] }}"
                                            class="form-control qty-input mx-auto">
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ url("/book/addToCart/{$b_id}") }}"
                                            class="btn btn-outline-primary btn-action">+</a>
                                    </td>
                                    <td class="text-end">MMK {{ number_format($book['item']['price'] * $book['qty']) }}</td>
                                    <td class="text-center">
                                        <a href="{{ url("/book/removeFromCart/{$b_id}") }}"
                                            class="btn btn-outline-danger btn-sm">Remove</a>
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="total-row">
                                <td colspan="3" class="text-end"><strong>TOTAL</strong></td>
                                <td colspan="3" class="text-center">
                                    <strong>{{ $totalQty }}</strong>
                                </td>
                                <td class="text-end">
                                    <strong>{{ number_format($totalPrice) }} MMK</strong>
                                </td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="cart-actions">
                    <a href="{{ url('/') }}" class="btn btn-custom btn-continue">Continue Shopping</a>
                    <div>
                        <a href="{{ url('/product/clearCart') }}" class="btn btn-custom btn-clear me-2">Clear Cart</a>
                        <a href="{{ url('/order') }}" class="btn btn-custom btn-order">Proceed to Order</a>
                        {{-- <a href="{{ url('/checkout') }}" class="btn btn-custom btn-order">Proceed to Checkout</a> --}}
                    </div>
                </div>
            </div>
        @else
            <div class="empty-cart">
                <img src="{{ asset('/images/emptycart.jpg') }}" alt="Empty Cart">
                <h4>Your cart is currently empty!</h4>
                <a href="{{ url('/') }}" class="btn btn-custom btn-continue mt-3">Start Shopping</a>
            </div>
        @endif

    </div>
    <!-- Shopping Cart -->

@endsection
