@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-11">

            <!-- Alerts -->
            @if(session('del_info'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-3" role="alert">
                    {{ session('del_info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('upd_info'))
                <div class="alert alert-warning alert-dismissible fade show shadow-sm rounded-3" role="alert">
                    {{ session('upd_info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Order History Card -->
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header text-white text-center py-3"
                     style="background: linear-gradient(90deg, #007bff, #00c6ff);">
                    <h4 class="mb-0 fw-bold"><i class="fas fa-shopping-cart"></i> Order History</h4>
                </div>

                <div class="card-body p-4">
                    @if($order_items->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Product ID</th>
                                        <th>Product Name</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order_items as $item)
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary rounded-pill">{{ $item->order_id }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary rounded-pill">{{ $item->product_id }}</span>
                                            </td>
                                            <td>{{ $item->name }}</td>
                                            <td class="text-success fw-semibold">MMK {{ number_format($item->price) }}</td>
                                            <td>{{ $item->qty }}</td>
                                            <td class="text-success fw-bold">MMK {{ number_format($item->amount) }}</td>
                                            <td>{{ $item->created_at->format('d M Y, h:i A') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" 
                                 alt="No orders" class="mb-3" style="width: 120px;">
                            <h5 class="fw-bold text-muted">No Orders Found</h5>
                            <p class="text-muted mb-0">You haven’t purchased any products yet.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
