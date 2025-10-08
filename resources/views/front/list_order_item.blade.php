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
                            <tr>
                                <th>ID</th>
                                <th>Order_ID</th>
                                <th>User_ID</th>
                                <th>Product_ID</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>QTY</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Remark</th>
                                <th>Delete</th>
                                <th>Update</th>
                            </tr>

                            @php
                                $totalQty = 0;
                                $totalAmount = 0;
                            @endphp

                            @foreach($order_items as $order_item)
                                @php
                                    $totalQty += $order_item->qty;
                                    $totalAmount += $order_item->amount;
                                @endphp
                                <tr>
                                    <td>{{ $order_item->id }}</td>
                                    <td>{{ $order_item->order_id }}</td>
                                    <td>{{ $order_item->user_id }}</td>
                                    <td>{{ $order_item->product_id }}</td>
                                    <td>{{ $order_item->name }}</td>
                                    <td>{{ number_format($order_item->price) }}</td>
                                    <td>{{ $order_item->qty }}</td>
                                    <td>{{ number_format($order_item->amount) }}</td>
                                    <td>{{ $order_item->status }}</td>
                                    <td>{{ $order_item->remark }}</td>
                                    <td>
                                        <a class="btn btn-danger btn-sm" href="{{ url("/admin/order_item/del/{$order_item->id}") }}">
                                            Delete
                                        </a>
                                    </td>
                                    <td>
                                        <a class="btn btn-warning btn-sm" href="{{ url("/admin/order_item/upd/{$order_item->id}") }}">
                                            Update
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                            <tfoot>
                                <tr>
                                    <td colspan="6" class="text-end"><strong>Total</strong></td>
                                    <td><strong>{{ $totalQty }}</strong></td>
                                    <td><strong>{{ number_format($totalAmount) }}</strong></td>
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
