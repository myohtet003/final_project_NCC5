@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0 rounded-4">
                <!-- Header -->
                <div class="card-header text-white text-center py-3" 
                     style="background: linear-gradient(90deg, #007bff, #00c6ff);">
                    <h4 class="mb-0 fw-bold">📄 Order Invoice</h4>
                </div>

                <div class="card-body">
                    <!-- Invoice & Order Details -->
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <h5 class="fw-bold">Invoice To:</h5>
                            <p class="mb-1"><strong>Name:</strong> {{ auth()->user()->name }}</p>
                            <p class="mb-1"><strong>Email:</strong> {{ auth()->user()->email }}</p>
                            <p class="mb-1"><strong>Phone:</strong> 09-762256122 </p>
                            <p class="mb-1"><strong>Address:</strong> Yangon, Hlaing Township, Than Street </p>
                            <!-- Add Address if available -->
                            {{-- @if($addresses && count($address) > 0)
                                @foreach($addresses as $address)
                                    <p class="mb-1"><strong>Address:</strong> {{ $address }}</p>
                                @endforeach
                            @endif --}}
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h5 class="fw-bold">Order Details:</h5>
                            <p class="mb-1 items-center"><strong>Order ID:</strong> <span class="">{{ $order->id }}</span></p>
                            <p class="mb-1"><strong>Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>
                        </div>
                    </div>

                    <!-- Order Items Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle shadow-sm">
                            <thead class="table-primary text-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Product Name</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orderitems as $index => $orderitem)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $orderitem->name }}</td>
                                        <td class="text-success fw-semibold">MMK {{ number_format($orderitem->price) }}</td>
                                        <td>{{ $orderitem->qty }}</td>
                                        <td class="text-end text-success fw-bold">MMK {{ number_format($orderitem->amount) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total Quantity:</td>
                                    <td>{{ $order->totalQty }}</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="text-end fw-bold">Total Amount:</td>
                                    <td class="text-end fw-bold text-primary">MMK {{ number_format($order->totalPrice) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Payment Button -->
                    <div class="text-center mt-4">
                        <a href="{{ url("/payment?order_id=$order->id") }}" 
                           class="btn btn-lg text-white" 
                           style="background: linear-gradient(90deg, #28a745, #20c997);">
                            <i class="fas fa-credit-card me-2"></i> Proceed to Payment
                        </a>
                    </div>
                </div>
            </div>

            <!-- Optional Empty State -->
            @if($orderitems->isEmpty())
                <div class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" alt="No items" style="width:120px;">
                    <h5 class="fw-bold text-muted mt-3">No Items in this Order</h5>
                    <p class="text-muted">You haven’t added any products to this order yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
