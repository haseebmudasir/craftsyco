@extends('layouts.app')

@section('content')
<div class="bg-light py-5" style="min-height: 100vh;">
    <div class="container">
        <div class="card shadow">
            <div class="card-body text-center">
                <div class="mb-4">
                    <div class="display-1 text-success">✓</div>
                </div>
                
                <h1 class="text-success mb-3">Order Confirmed!</h1>
                <p class="text-muted fs-5 mb-4">Thank you for your purchase</p>

                <div class="alert alert-light mb-4">
                    <strong class="fs-5" style="color: #6B3F69;">Order ID: {{ $order['order_id'] }}</strong>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-light">
                                <h3 class="mb-0" style="color: #6B3F69;">Customer Information</h3>
                            </div>
                            <div class="card-body">
                                <p class="mb-2"><strong>Name:</strong> {{ $order['customer']['name'] }}</p>
                                <p class="mb-2"><strong>Email:</strong> {{ $order['customer']['email'] }}</p>
                                <p class="mb-2"><strong>Phone:</strong> {{ $order['customer']['phone'] }}</p>
                                <p class="mb-0"><strong>Address:</strong> {{ $order['customer']['address'] }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-light">
                                <h3 class="mb-0" style="color: #6B3F69;">Order Information</h3>
                            </div>
                            <div class="card-body">
                                <p class="mb-2"><strong>Order Date:</strong> {{ $order['date'] }}</p>
                                <p class="mb-2"><strong>Payment Method:</strong> {{ $order['customer']['payment'] }}</p>
                                <p class="mb-0"><strong>Status:</strong> <span class="text-success">Confirmed</span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h3 class="mb-3" style="color: #6B3F69;">Order Items</h3>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order['items'] as $item)
                                    <tr>
                                        <td>{{ $item['name'] }}</td>
                                        <td>{{ $item['qty'] }}</td>
                                        <td>{{ $item['price'] }}</td>
                                        <td>Rs. {{ (int)filter_var($item['price'], FILTER_SANITIZE_NUMBER_INT) * $item['qty'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="alert alert-light text-end mb-4">
                    <h4 class="mb-0" style="color: #6B3F69;">Grand Total: Rs. {{ number_format($order['total'], 0) }}</h4>
                </div>

                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg">Continue Shopping</a>
                    <a href="{{ route('gifts') }}" class="btn btn-secondary btn-lg">View Gifts</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
