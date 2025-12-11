@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #DDC3C3;
    }

    .cart-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        min-height: 100vh;
    }

    .cart-header {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        text-align: center;
    }

    .cart-header h1 {
        margin: 0;
        font-size: 2.5rem;
        color: #333;
        font-weight: 700;
    }

    .cart-content {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .empty-cart {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-cart p {
        font-size: 1.3rem;
        color: #666;
        margin-bottom: 25px;
    }

    .btn-continue {
        background: #6B3F69;
        color: #fff;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        transition: background 0.3s;
        text-decoration: none;
        display: inline-block;
        font-family: 'Poppins', sans-serif;
    }

    .btn-continue:hover {
        background: #8D5F8C;
        color: #fff;
    }

    .cart-item {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .cart-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .cart-item-image {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 8px;
        flex-shrink: 0;
    }

    .cart-item-info {
        flex: 1;
    }

    .cart-item-name {
        font-size: 1.2rem;
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
    }

    .cart-item-price {
        font-size: 1rem;
        color: #666;
        font-weight: 500;
    }

    .cart-item-actions {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .quantity-controls {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid #ddd;
    }

    .quantity-btn {
        background: #6B3F69;
        color: #fff;
        border: none;
        width: 30px;
        height: 30px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 1.2rem;
        font-weight: 600;
        transition: background 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Poppins', sans-serif;
    }

    .quantity-btn:hover {
        background: #8D5F8C;
    }

    .quantity-value {
        font-size: 1.1rem;
        font-weight: 600;
        color: #333;
        min-width: 30px;
        text-align: center;
    }

    .btn-remove {
        background: #dc3545;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.95rem;
        font-weight: 600;
        transition: background 0.3s;
        font-family: 'Poppins', sans-serif;
    }

    .btn-remove:hover {
        background: #c82333;
    }

    .cart-summary {
        border-top: 2px solid #eee;
        padding-top: 30px;
        margin-top: 30px;
    }

    .cart-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .cart-total-label {
        font-size: 1.3rem;
        font-weight: 600;
        color: #333;
    }

    .cart-total-amount {
        font-size: 2rem;
        font-weight: 700;
        color: #6B3F69;
    }

    .cart-actions {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .btn {
        padding: 12px 30px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
        border: none;
        font-family: 'Poppins', sans-serif;
    }

    .btn-primary {
        background: #6B3F69;
        color: #fff;
    }

    .btn-primary:hover {
        background: #8D5F8C;
        color: #fff;
    }

    .btn-warning {
        background: #ffc107;
        color: #333;
    }

    .btn-warning:hover {
        background: #e0a800;
        color: #333;
    }

    .btn-success {
        background: #28a745;
        color: #fff;
    }

    .btn-success:hover {
        background: #218838;
        color: #fff;
    }

    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    @media (max-width: 768px) {
        .cart-item {
            flex-direction: column;
            text-align: center;
        }

        .cart-item-actions {
            width: 100%;
            justify-content: center;
        }

        .cart-actions {
            flex-direction: column;
        }

        .cart-actions .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="cart-container">
    <div class="cart-header">
        <h1>Your Shopping Cart</h1>
    </div>

    <div class="cart-content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(empty($cart))
            <div class="empty-cart">
                <p>Your cart is empty.</p>
                <a href="{{ route('home') }}" class="btn-continue">Continue Shopping</a>
            </div>
        @else
            @foreach($cart as $item)
                <div class="cart-item">
                    <img src="{{ asset($item['image']) }}" 
                         alt="{{ $item['name'] }}" 
                         class="cart-item-image"
                         onerror="this.src='{{ asset('images/default-product.jpg') }}'">
                    
                    <div class="cart-item-info">
                        <div class="cart-item-name">{{ $item['name'] }}</div>
                        <div class="cart-item-price">{{ $item['price'] }}</div>
                    </div>

                    <div class="cart-item-actions">
                        <form action="{{ route('cart.update') }}" method="POST" style="display: inline;">
                            @csrf
                            <input type="hidden" name="name" value="{{ $item['name'] }}">
                            <div class="quantity-controls">
                                <button type="submit" name="action" value="decrement" class="quantity-btn">−</button>
                                <span class="quantity-value">{{ $item['qty'] }}</span>
                                <button type="submit" name="action" value="increment" class="quantity-btn">+</button>
                            </div>
                        </form>

                        <form action="{{ route('cart.remove') }}" method="POST" style="display: inline;">
                            @csrf
                            <input type="hidden" name="name" value="{{ $item['name'] }}">
                            <button type="submit" class="btn-remove">Remove</button>
                        </form>
                    </div>
                </div>
            @endforeach

            <div class="cart-summary">
                <div class="cart-total">
                    <span class="cart-total-label">Total:</span>
                    <span class="cart-total-amount">Rs. {{ number_format($total, 0) }}</span>
                </div>

                <div class="cart-actions">
                    <a href="{{ route('home') }}" class="btn btn-primary">Back to Shopping</a>
                    <form action="{{ route('cart.clear') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-warning">Clear Cart</button>
                    </form>
                    <a href="{{ route('checkout') }}" class="btn btn-success">Proceed to Checkout</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
