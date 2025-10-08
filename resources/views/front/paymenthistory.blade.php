@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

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

            <!-- Payment History -->
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header text-white text-center py-3"
                     style="background: linear-gradient(90deg, #007bff, #00c6ff);">
                    <h4 class="mb-0 fw-bold">📜 Payment History</h4>
                </div>

                <div class="card-body p-4">
                    @if($payments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#Order ID</th>
                                        <th>Amount</th>
                                        <th>Phone</th>
                                        <th>Transaction</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($payments as $payment)
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary rounded-pill">
                                                    {{ $payment->order_id }}
                                                </span>
                                            </td>
                                            <td class="fw-semibold text-success">
                                                MMK {{ number_format($payment->amount) }}
                                            </td>
                                            <td>{{ $payment->phone }}</td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    {{ $payment->transaction }}
                                                </span>
                                            </td>
                                            <td>{{ $payment->created_at->format('d M Y, h:i A') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <!-- Empty State -->
                        <div class="text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/4076/4076507.png" 
                                 alt="No history" class="mb-3" style="width: 120px;">
                            <h5 class="fw-bold text-muted">No Payment History Found</h5>
                            <p class="text-muted mb-0">You haven’t made any payments yet.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
