@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #DDC3C3;
    }

    .checkout-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        min-height: 100vh;
    }

    .checkout-header {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        text-align: center;
    }

    .checkout-header h2 {
        margin: 0;
        font-size: 2.5rem;
        color: #6B3F69;
        font-weight: 700;
    }

    .checkout-content {
        background: #fff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
    }

    .checkout-form-section {
        flex: 1;
    }

    .checkout-summary-section {
        flex: 1;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
        font-size: 1rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 16px;
        font-family: 'Poppins', sans-serif;
        transition: border-color 0.3s;
        box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #6B3F69;
        box-shadow: 0 0 0 3px rgba(107, 63, 105, 0.1);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .card-fields {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        margin-top: 15px;
        display: none;
    }

    .card-fields.show {
        display: block;
    }

    .info-box {
        background: #e7f3ff;
        border: 1px solid #b3d9ff;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 25px;
    }

    .info-box strong {
        color: #0066cc;
        display: block;
        margin-bottom: 10px;
        font-size: 1.1rem;
    }

    .info-box ul {
        margin: 10px 0 0 0;
        padding-left: 20px;
        color: #333;
    }

    .info-box li {
        margin-bottom: 8px;
    }

    .btn-submit {
        width: 100%;
        background: #6B3F69;
        color: #fff;
        border: none;
        padding: 15px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 1.1rem;
        font-weight: 600;
        transition: background 0.3s;
        font-family: 'Poppins', sans-serif;
    }

    .btn-submit:hover {
        background: #8D5F8C;
    }

    .cart-summary {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 12px;
        margin-top: 30px;
    }

    .cart-summary h3 {
        margin-top: 0;
        margin-bottom: 20px;
        color: #333;
        font-size: 1.5rem;
        font-weight: 600;
    }

    .summary-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .summary-table thead {
        background: #fff;
    }

    .summary-table th {
        padding: 12px;
        text-align: left;
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #dee2e6;
        font-size: 0.95rem;
    }

    .summary-table td {
        padding: 12px;
        border-bottom: 1px solid #dee2e6;
    }

    .summary-table tbody tr:hover {
        background: #f8f9fa;
    }

    .summary-table .total-row {
        background: #fff;
        font-weight: 600;
    }

    .summary-table .total-row td {
        padding: 15px 12px;
        border-top: 2px solid #6B3F69;
        border-bottom: none;
    }

    .summary-table .total-amount {
        color: #6B3F69;
        font-size: 1.3rem;
    }

    @media (max-width: 968px) {
        .checkout-content {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="checkout-container">
    <div class="checkout-header">
        <h2>Checkout</h2>
    </div>

    <div class="checkout-content">
        <div class="checkout-form-section">
            <form method="POST" action="{{ route('checkout.complete') }}">
                @csrf

                <div class="form-group">
                    <label for="name">Name *</label>
                    <input type="text" id="name" name="name" value="{{ $userInfo['name'] ?? '' }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="{{ $userInfo['email'] ?? '' }}" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone *</label>
                    <input type="text" id="phone" name="phone" value="{{ $userInfo['phone'] ?? '' }}" required>
                </div>

                <div class="form-group">
                    <label for="address">Address *</label>
                    <input type="text" id="address" name="address" value="{{ $userInfo['address'] ?? '' }}" required>
                </div>

                <div class="form-group">
                    <label for="paymentMethod">Payment Method *</label>
                    <select id="paymentMethod" name="payment" required onchange="toggleCardFields()">
                        <option value="COD" {{ ($userInfo['payment'] ?? '') == 'COD' ? 'selected' : '' }}>Cash on Delivery</option>
                        <option value="Card" {{ ($userInfo['payment'] ?? '') == 'Card' ? 'selected' : '' }}>Credit/Debit Card</option>
                        <option value="Online Banking" {{ ($userInfo['payment'] ?? '') == 'Online Banking' ? 'selected' : '' }}>Online Banking</option>
                    </select>
                </div>

                <!-- Card Payment Fields -->
                <div id="cardFields" class="card-fields">
                    <div class="form-group">
                        <label for="card_number">Card Number</label>
                        <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" pattern="[0-9\s]{13,19}">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="card_expiry">Expiry Date</label>
                            <input type="text" id="card_expiry" name="card_expiry" placeholder="MM/YY" maxlength="5" pattern="[0-9]{2}/[0-9]{2}">
                        </div>
                        <div class="form-group">
                            <label for="card_cvv">CVV</label>
                            <input type="text" id="card_cvv" name="card_cvv" placeholder="123" maxlength="3" pattern="[0-9]{3}">
                        </div>
                    </div>
                </div>

                <div class="info-box">
                    <strong>Payment Information:</strong>
                    <ul>
                        <li><strong>Cash on Delivery:</strong> Pay when you receive your order</li>
                        <li><strong>Card Payment:</strong> Secure payment via credit/debit card</li>
                        <li><strong>Online Banking:</strong> Direct bank transfer</li>
                    </ul>
                </div>

                <button type="submit" class="btn-submit">Place Order</button>
            </form>
        </div>

        <div class="checkout-summary-section">
            <div class="cart-summary">
                <h3>Your Cart</h3>
                <table class="summary-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart as $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['qty'] }}</td>
                                <td>{{ $item['price'] }}</td>
                                <td>Rs. {{ number_format((int)filter_var($item['price'], FILTER_SANITIZE_NUMBER_INT) * $item['qty'], 0) }}</td>
                            </tr>
                        @endforeach
                        <tr class="total-row">
                            <td colspan="3" style="text-align: right;">Grand Total</td>
                            <td class="total-amount">Rs. {{ number_format($total, 0) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleCardFields() {
        const paymentMethod = document.getElementById('paymentMethod').value;
        const cardFields = document.getElementById('cardFields');
        const cardInputs = cardFields.querySelectorAll('input');
        
        if (paymentMethod === 'Card') {
            cardFields.classList.add('show');
            cardInputs.forEach(input => input.required = true);
        } else {
            cardFields.classList.remove('show');
            cardInputs.forEach(input => {
                input.required = false;
                input.value = '';
            });
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        toggleCardFields();
    });
</script>
@endsection
