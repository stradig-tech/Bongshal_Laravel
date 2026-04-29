@extends('layouts.website')

@section('_seo')
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="Bongshal | Order Completed" />
    <meta property="og:site_name" content="Bongshal.com" />
    <meta property="og:description" content="Your order has been placed successfully!" />
    <meta property="og:type" content="website" />
    <meta name="description" content="Order confirmation â€?Bongshal Motorcycle Parts Store">
@endsection

@section('title') Order Completed @endsection

@section('_css')
<style>
    .order-success-wrap {
        min-height: 60vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(180deg, #f8f7f4 0%, #fff 100%);
        padding: 60px 0;
    }
    .order-success-card {
        background: #fff;
        border-radius: 20px;
        padding: 50px 40px;
        box-shadow: 0 8px 40px rgba(0,0,0,0.06);
        border: 1px solid rgba(0,0,0,0.04);
        text-align: center;
        max-width: 550px;
        margin: 0 auto;
    }
    .success-icon-wrap {
        width: 90px; height: 90px;
        border-radius: 50%;
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 24px;
        box-shadow: 0 8px 25px rgba(39,174,96,0.3);
        animation: pulse-success 2s ease infinite;
    }
    @keyframes pulse-success {
        0%, 100% { box-shadow: 0 8px 25px rgba(39,174,96,0.3); }
        50% { box-shadow: 0 8px 40px rgba(39,174,96,0.5); }
    }
    .success-icon-wrap i {
        color: #fff;
        font-size: 2.2rem;
    }
    .order-success-card h2 {
        font-weight: 800;
        color: #1a1a2e;
        font-size: 1.8rem;
        margin-bottom: 10px;
    }
    .order-success-card .order-number {
        display: inline-block;
        background: #f8f7f4;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 8px 20px;
        font-size: 0.95rem;
        color: #636e72;
        margin: 16px 0 24px;
    }
    .order-success-card .order-number strong {
        color: #fa4c06;
        font-weight: 800;
    }
    .btn-track-order {
        background: linear-gradient(135deg, #fa4c06, #ff6a2e);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 13px 32px;
        font-size: 0.95rem;
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 6px 20px rgba(250,76,6,0.3);
        text-decoration: none;
        display: inline-block;
    }
    .btn-track-order:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(250,76,6,0.4); color: #fff; }
    .btn-continue-link {
        display: block;
        margin-top: 14px;
        color: #636e72;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none;
    }
    .btn-continue-link:hover { color: #fa4c06; }
</style>
@endsection

@section('content')
    <div class="order-success-wrap">
        <div class="container">
            <div class="order-success-card">
                <div class="success-icon-wrap">
                    <i class="fas fa-check"></i>
                </div>

                <h2>Order Placed Successfully!</h2>
                <p style="color:#636e72;font-size:0.95rem;line-height:1.7;">
                    Thank you for your order! We're preparing your motorcycle parts for dispatch.
                </p>

                <div class="order-number">
                    Order Number: <strong>#{{ $order->id }}</strong>
                </div>

                <p style="color:#95a5a6;font-size:0.85rem;margin-bottom:28px;">
                    You can track your order status from your account dashboard
                </p>

                <form method="post" action="{{ route('web.orders.trackCheck') }}">
                    @csrf
                    <input type="hidden" name="order_number" value="{{ $order->id }}">
                    <button type="submit" class="btn-track-order">
                        <i class="fas fa-shipping-fast me-2"></i> Track Your Order
                    </button>
                </form>

                <a href="{{ route('web.products.index') }}" class="btn-continue-link">
                    <i class="fas fa-arrow-left me-1"></i> Continue Shopping
                </a>

                <!-- Trust strip -->
                <div class="d-flex justify-content-center gap-4 mt-4 pt-3 flex-wrap" style="border-top:1px solid #f0f0f0;">
                    <span style="font-size:0.78rem;color:#95a5a6;"><i class="fas fa-truck text-success me-1"></i> Fast Delivery</span>
                    <span style="font-size:0.78rem;color:#95a5a6;"><i class="fas fa-shield-alt text-primary me-1"></i> Genuine Parts</span>
                    <span style="font-size:0.78rem;color:#95a5a6;"><i class="fas fa-undo text-warning me-1"></i> Easy Returns</span>
                </div>
            </div>
        </div>
    </div>
@endsection
