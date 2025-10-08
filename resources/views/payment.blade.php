@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                
                <!-- Header -->
                <div class="card-header text-white text-center py-4" 
                     style="background: linear-gradient(90deg, #007bff, #00c6ff);">
                    <h3 class="mb-0 fw-bold"><i class="fas fa-credit-card"></i> Complete Your Payment</h3>
                    <small class=" text-gray-500">Secure and fast checkout</small>
                </div>

                <!-- Body -->
                <div class="card-body p-4 p-md-5">

                    <!-- Error Messages -->
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="post" enctype="multipart/form-data" id="payment-form">
                        @csrf

                        <!-- Order & Amount -->
                        <div class="row text-center mb-4">
                            <div class="col-md-6 mb-3">
                                <div class="border rounded-3 p-3 bg-light shadow-sm h-100">
                                    <h6 class="fw-bold text-primary">Order ID</h6>
                                    <p class="mb-0">{{ $order_id }}</p>
                                    <input type="hidden" name="order_id" value="{{ $order_id }}">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="border rounded-3 p-3 bg-light shadow-sm h-100">
                                    <h6 class="fw-bold text-primary">Amount</h6>
                                    <p class="mb-0">MMK {{ number_format($payment_amount) }}</p>
                                    <input type="hidden" name="payment_amount" value="{{ $payment_amount }}">
                                </div>
                            </div>
                        </div>

                        <!-- Payment Section -->
                        <div class="row align-items-center">
                            <!-- QR -->
                            <div class="col-md-6 mb-4 text-center">
                                <div class="border rounded-3 p-3 shadow-sm bg-light">
                                    <img src="{{ asset('images/kbzpay.jpg') }}" alt="KBZPay" 
                                         class="img-fluid rounded-3 mb-2" style="max-height: 220px;">
                                    <p class="text-muted mb-0">Scan to pay with <strong>KBZPay</strong></p>
                                </div>
                            </div>

                            <!-- Form -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label fw-semibold">
                                        <i class="fas fa-phone-alt me-2 text-primary"></i>Phone Number
                                    </label>
                                    <input type="text" name="phone" id="phone" 
                                           class="form-control form-control-lg rounded-3 shadow-sm" 
                                           placeholder="09xxxxxxxxx" required>
                                </div>

                                <div class="mb-4">
                                    <label for="transaction" class="form-label fw-semibold">
                                        <i class="fas fa-receipt me-2 text-success"></i>Transaction Last 4 Digits
                                    </label>
                                    <input type="text" name="transaction" id="transaction" 
                                           class="form-control form-control-lg rounded-3 shadow-sm" 
                                           placeholder="1234" maxlength="4" required>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-success btn-lg rounded-3 shadow">
                                        ✅ Confirm Payment
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>

                <!-- Footer -->
                <div class="card-footer bg-light text-center py-3">
                    <small class="text-muted">
                        🔒 Your payment details are kept secure and encrypted.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Validation -->
<script>
  document.getElementById("payment-form").addEventListener("submit", function(e) {
    const phone = document.getElementById("phone").value.trim();
    const transaction = document.getElementById("transaction").value.trim();

    if (!phone || !transaction) {
        alert("⚠️ Please fill in both Phone Number and Transaction fields.");
        e.preventDefault();
    }
  });
</script>
@endsection
