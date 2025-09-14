@extends('Layouts.app')

@section('title', 'Cart Details')

<style>
    .cart-page {
        padding: 60px 0;
    }

    .cart-table {
        overflow-x: auto;
        margin-bottom: 40px;
    }

    .cart-table table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
    }

    .cart-table thead {
        background: #f7f7f7;
    }

    .cart-table th,
    .cart-table td {
        padding: 15px;
        border: 1px solid #eee;
        font-size: 15px;
    }

    .cart-table img {
        width: 60px;
        border-radius: 8px;
    }

    .quantity-box {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .qty-btn {
        width: 32px;
        height: 32px;
        background: #f0f0f0;
        border: none;
        cursor: pointer;
        font-weight: bold;
        font-size: 16px;
        border-radius: 5px;
    }

    .qty-input {
        width: 40px;
        text-align: center;
        border: 1px solid #ddd;
        margin: 0 5px;
        border-radius: 5px;
    }

    .remove-btn {
        background: none;
        border: none;
        cursor: pointer;
        color: #e74c3c;
        font-size: 18px;
    }

    .cart-summary {
        max-width: 350px;
        margin-left: auto;
        background: #fafafa;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    }

    .cart-summary h4 {
        margin-bottom: 20px;
    }

    .summary-details p {
        display: flex;
        justify-content: space-between;
        margin: 8px 0;
    }

    .summary-details .total {
        font-weight: bold;
        font-size: 18px;
    }

    .btn {
        display: block;
        width: 100%;
        background: #f15a29;
        color: #fff;
        padding: 12px;
        text-align: center;
        border-radius: 8px;
        margin-top: 15px;
        text-decoration: none;
        font-weight: 500;
    }

    .btn:hover {
        background: #d94a20;
    }
</style>

@section('main')
    <main>
        <!-- Hero Area Start -->
        <div class="slider-area2 slider-height2 d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap text-center pt-50">
                            <h2>Shopping Cart</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <main class="cart-page section-padding20">
            <div class="container">
                <div class="cart-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php 
                                $total = 0;
                                $grandtotal = 0;
                            @endphp
                            @foreach ($items as $item)
                                <tr>
                                    <td>
                                        <img src="{{ asset($item->image) }} " alt="Product">
                                    </td>
                                    <td>{{ $item->name }}</td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>
                                        <div class="quantity-box">
                                            <button class="qty-btn minus">
                                                <a href="{{ url('removeqty', $item->id) }}">-</a>
                                            </button>
                                            <input type="text" value="{{ $item->qty }}" class="qty-input">
                                            <button class="qty-btn plus">
                                                <a href="{{ url('addqty', $item->id) }}">+</a>
                                            </button>
                                        </div>
                                    </td>
                                    <td>${{ number_format($total = ($item->price * $item->qty), 2) }}</td>
                                    <td>
                                        <a href="{{ url('deletecart', $item->id) }}" class="remove-btn">
                                            <i class="fa fa-times"></i>
                                        </a>
                                    </td>
                                </tr>
                                @php
                                    $grandtotal += $total;
                                @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="cart-summary">
                    <h4>Cart Totals</h4>
                    <div class="summary-details">
                        <p>Subtotal: <span>${{ number_format($grandtotal,2) }}</span></p>
                        <p>Shipping: <span>$5</span></p>
                        <p class="total">Total: <span>${{ number_format($grandtotal+5,2) }}</span></p>
                    </div>
                    <a href="{{ url('/checkout') }}" class="btn">Proceed to Checkout</a>
                </div>
            </div>
        </main>
    </main>
@endsection