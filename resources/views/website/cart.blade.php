@extends('layouts.website')

@section('title') Cart @endsection

@section('_seo')
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="Bongshal | Shopping Cart" />
    <meta property="og:site_name" content="Bongshal.com" />
    <meta property="og:description" content="Review your cart and checkout at Bongshal" />
    <meta property="og:type" content="website" />
    <meta name="description" content="Shopping cart |Bongshal Motorcycle Parts Store">
@endsection

@section('_css')
<style>
    .page-hero-banner {
        background: linear-gradient(135deg, #0a0a0f 0%, #1a0a00 50%, #0a0a0f 100%);
        padding: 50px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .page-hero-banner::after { content: ''; position: absolute; top: -50%; right: -10%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(250,76,6,0.12), transparent 70%); border-radius: 50%; pointer-events: none; }
    .page-hero-banner h1 { font-size: 2.2rem; font-weight: 800; color: #fff; }
    .page-hero-banner .breadcrumb { background: none; padding: 0; margin: 0; }
    .page-hero-banner .breadcrumb-item a { color: rgba(255,255,255,0.6); text-decoration: none; }
    .page-hero-banner .breadcrumb-item.active { color: #fa4c06; }
    .page-hero-banner .breadcrumb-item+.breadcrumb-item::before { color: rgba(255,255,255,0.3); }

    .cart-table-wrap {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .cart-table-wrap table thead {
        background: #f8f7f4;
    }
    .cart-table-wrap table thead th {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #636e72;
        padding: 14px 16px;
        border: none;
    }
    .cart-table-wrap table tbody td {
        vertical-align: middle;
        padding: 16px;
        border-color: #f0f0f0;
        font-size: 0.9rem;
    }
    .cart-table-wrap .cart-product-img {
        width: 70px;
        height: 70px;
        object-fit: contain;
        border-radius: 10px;
        background: #f8f8f8;
        padding: 4px;
    }

    .qty-wrap {
        display: inline-flex;
        align-items: center;
        border: 1.5px solid #e0e0e0;
        border-radius: 10px;
        overflow: hidden;
    }
    .qty-btn {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        background: #fafafa;
        border: none;
        font-weight: 700;
        font-size: 1rem;
        color: #636e72;
        transition: all 0.2s;
    }
    .qty-btn:hover { background: #fa4c06; color: #fff; }
    .qty-val {
        width: 42px;
        text-align: center;
        font-weight: 700;
        font-size: 0.9rem;
        border-left: 1px solid #e0e0e0;
        border-right: 1px solid #e0e0e0;
        line-height: 36px;
    }
    .remove-btn {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        background: #fff0ee;
        color: #e74c3c;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 0.8rem;
    }
    .remove-btn:hover { background: #e74c3c; color: #fff; }

    .cart-summary-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.05);
        padding: 24px;
        position: sticky;
        top: 100px;
    }
    .cart-summary-card h5 {
        font-weight: 800;
        font-size: 1.1rem;
        color: #1a1a2e;
        margin-bottom: 20px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f0f0f0;
    }
    .cart-summary-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        font-size: 0.9rem;
    }
    .cart-summary-row .label { color: #636e72; }
    .cart-summary-row .value { font-weight: 700; color: #1a1a2e; }
    .cart-summary-row.total-row {
        border-top: 2px solid #1a1a2e;
        margin-top: 8px;
        padding-top: 14px;
    }
    .cart-summary-row.total-row .value { color: #fa4c06; font-size: 1.15rem; }

    .btn-checkout {
        width: 100%;
        background: linear-gradient(135deg, #fa4c06, #ff6a2e);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-size: 1rem;
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 6px 20px rgba(250,76,6,0.3);
        margin-top: 20px;
        text-decoration: none;
        display: block;
        text-align: center;
    }
    .btn-checkout:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(250,76,6,0.4); color: #fff; }

    .btn-continue-shop {
        display: block;
        text-align: center;
        color: #636e72;
        font-size: 0.88rem;
        font-weight: 600;
        margin-top: 14px;
        text-decoration: none;
        transition: color 0.2s;
    }
    .btn-continue-shop:hover { color: #fa4c06; }

    .empty-cart-wrap {
        text-align: center;
        padding: 60px 20px;
    }
    .empty-cart-wrap i { font-size: 4rem; color: #ddd; margin-bottom: 16px; }
</style>
@endsection

@section('content')
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fa-solid fa-cart-shopping me-3" style="opacity:0.7;"></i>Shopping Cart</h1>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Cart</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section style="padding:40px 0 60px;background:#f8f7f4;">
        <div class="container">
            <div class="row g-4">
                <!-- Cart Table -->
                <div class="col-lg-8">
                    <div class="cart-table-wrap">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Name</th>
                                        <th>Variant</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="cart_count_total > 0">
                                        <tr v-for="cart in cart_content">
                                            <td>
                                                <img :src="'/storage/products/'+cart.options.image" :alt="cart.name" class="cart-product-img">
                                            </td>
                                            <td><span style="font-weight:600;color:#1a1a2e;">@{{ cart.name }}</span></td>
                                            <td>
                                                <span class="text-muted" style="font-size:0.82rem;">
                                                    @{{ cart.options.product_size }} / @{{ cart.options.product_color }} / @{{ cart.options.product_fabrics }}
                                                </span>
                                            </td>
                                            <td><span style="font-weight:600;">৳@{{ cart.price }}</span></td>
                                            <td>
                                                <div class="qty-wrap">
                                                    <button class="qty-btn" @click="updateCart(cart.rowId, 'decrement')"><i class="fa-solid fa-minus"></i></button>
                                                    <div class="qty-val">@{{ cart.qty }}</div>
                                                    <button class="qty-btn" @click="updateCart(cart.rowId, 'increment')"><i class="fa-solid fa-plus"></i></button>
                                                </div>
                                            </td>
                                            <td><span style="font-weight:700;color:#fa4c06;">৳@{{ cart.subtotal }}</span></td>
                                            <td>
                                                <button @click="removeCart(cart.rowId)" class="remove-btn" title="Remove">
                                                    <i class="fa-solid fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                    <template v-else>
                                        <tr>
                                            <td colspan="7">
                                                <div class="empty-cart-wrap">
                                                    <i class="fa-solid fa-cart-shopping d-block"></i>
                                                    <h5 class="mb-2" style="font-weight:700;color:#2d3436;">Your cart is empty</h5>
                                                    <p class="text-muted mb-3" style="font-size:0.9rem;">Looks like you haven't added anything yet</p>
                                                    <a href="{{ route('web.products.index') }}" style="background:#fa4c06;color:#fff;padding:10px 28px;border-radius:10px;text-decoration:none;font-weight:700;font-size:0.9rem;">
                                                        <i class="fa-solid fa-motorcycle me-2"></i> Start Shopping
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div class="col-lg-4">
                    <div class="cart-summary-card">
                        <h5><i class="fa-solid fa-receipt me-2" style="color:#fa4c06;"></i> Order Summary</h5>

                        <div class="cart-summary-row">
                            <span class="label">Subtotal</span>
                            <span class="value">唰矦{{ subtotal_amount }}</span>
                        </div>
                        <div class="cart-summary-row">
                            <span class="label">Discount</span>
                            <span class="value" style="color:#27ae60;">鈭掄С@{{ total_discount_amount }}</span>
                        </div>
                        <div class="cart-summary-row" style="font-size:0.82rem;">
                            <span class="label"><i class="fa-solid fa-truck me-1"></i> Shipping</span>
                            <span class="value" style="color:#95a5a6;font-weight:500;">Calculated at checkout</span>
                        </div>
                        <div class="cart-summary-row total-row">
                            <span class="label" style="font-weight:700;color:#1a1a2e;">Total</span>
                            <span class="value">唰矦{{ total_amount }}</span>
                        </div>

                        <a href="{{ route('web.checkout.index') }}" class="btn-checkout">
                            <i class="fa-solid fa-lock me-2"></i> Proceed to Checkout
                        </a>

                        <a href="{{ route('web.products.index') }}" class="btn-continue-shop">
                            <i class="fa-solid fa-arrow-left me-1"></i> Continue Shopping
                        </a>

                        <!-- Trust -->
                        <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
                            <span style="font-size:0.75rem;color:#95a5a6;"><i class="fa-solid fa-shield-alt text-success me-1"></i>Secure</span>
                            <span style="font-size:0.75rem;color:#95a5a6;"><i class="fa-solid fa-undo text-primary me-1"></i>Easy Returns</span>
                            <span style="font-size:0.75rem;color:#95a5a6;"><i class="fa-solid fa-truck text-warning me-1"></i>Fast Delivery</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

