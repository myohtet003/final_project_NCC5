@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
       
           

             @if(session('del_info'))
            <div class="alert alert-danger">
                {{ session('del_info') }}
            </div>
            @endif

            @if(session('upd_info'))
            <div class="alert alert-warning">
                {{ session('upd_info') }}
            </div>
            @endif
       
        

        <div class="col-md-8">
            <div class="card">
                    <div class="card-header">Order List</div>
                    <div class="card-body">
                       <table class="table table-hover table-sm">
    <thead>
        <tr>
            <th>ID</th>
            <th>User_ID</th>
            <th>TotalPrice</th>
            <th>TotalQTY</th>
            <th>Status</th>
            <th>Remark</th>
            <th>Delete</th>
            <th>Update</th>
        </tr>
    </thead>
    <tbody>
        @php
            $sumQty = 0;
            $sumPrice = 0;
        @endphp

        @foreach($orders as $order)
            @php
                $sumQty += $order->totalQty;
                $sumPrice += $order->totalPrice;
            @endphp
            <tr>
                <td> {{ $order->id }}</td>
                <td> {{ $order->user_id }}</td>
                <td> {{ number_format($order->totalPrice) }} MMK</td>
                <td> {{ $order->totalQty }}</td>
                <td> {{ $order->status }}</td>
                <td> {{ $order->remark }}</td>
                <td>
                    <a class="btn btn-danger btn-sm" href="{{ url("/admin/order/del/{$order->id}") }}">
                        Delete
                    </a>
                </td>
                <td>
                    <a class="btn btn-warning btn-sm" href="{{ url("/admin/order/upd/{$order->id}") }}">
                        Update
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>

    <tfoot>
        <tr>
            <td colspan="2" class="text-end"><strong>Total:</strong></td>
            <td><strong>{{ number_format($sumPrice) }} MMK</strong></td>
            <td><strong>{{ $sumQty }}</strong></td>
            <td colspan="4"></td>
        </tr>
    </tfoot>
</table>

                    </div>
                </div>
        </div>

    </div>
</div>
@endsection
