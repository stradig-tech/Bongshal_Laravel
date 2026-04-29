@extends('layouts.website')

@section('title') Checkout @endsection

@section('_css')
<style>
    .page-hero-banner {
        background: linear-gradient(135deg, #0a0a0f 0%, #1a0a00 50%, #0a0a0f 100%);
        padding: 50px 0 40px; position: relative; overflow: hidden;
    }
    .page-hero-banner::after { content:''; position:absolute; top:-50%; right:-10%; width:400px; height:400px; background:radial-gradient(circle,rgba(250,76,6,0.12),transparent 70%); border-radius:50%; pointer-events:none; }
    .page-hero-banner h1 { font-size:2.2rem; font-weight:800; color:#fff; }
    .page-hero-banner .breadcrumb { background:none; padding:0; margin:0; }
    .page-hero-banner .breadcrumb-item a { color:rgba(255,255,255,0.6); text-decoration:none; }
    .page-hero-banner .breadcrumb-item.active { color:#fa4c06; }
    .page-hero-banner .breadcrumb-item+.breadcrumb-item::before { color:rgba(255,255,255,0.3); }

    .checkout-section {
        padding: 40px 0 60px;
        background: #f8f7f4;
    }

    .checkout-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        padding: 30px;
        margin-bottom: 24px;
    }

    .checkout-card-header {
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .checkout-card-header h5 {
        font-weight: 800;
        color: #1a1a2e;
        margin: 0;
        font-size: 1.1rem;
    }

    .form-group label {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #2d3436;
        margin-bottom: 8px;
    }

    .form-control {
        border: 1.5px solid #e0e0e0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 0.92rem;
        font-family: 'Outfit', sans-serif;
        transition: all 0.3s;
        background: #fafafa;
    }
    .form-control:focus {
        border-color: #fa4c06;
        box-shadow: 0 0 0 3px rgba(250,76,6,0.1);
        background: #fff;
    }

    .shipping-option {
        display: flex;
        align-items: center;
        background: #fafafa;
        border: 1.5px solid #e0e0e0;
        border-radius: 12px;
        padding: 15px 20px;
        margin-bottom: 15px;
        cursor: pointer;
        transition: all 0.3s;
    }
    .shipping-option:hover {
        border-color: rgba(250,76,6,0.5);
    }
    .shipping-option.selected {
        border-color: #fa4c06;
        background: rgba(250,76,6,0.05);
    }
    .shipping-option input[type="radio"] {
        accent-color: #fa4c06;
        width: 18px;
        height: 18px;
        margin-right: 15px;
    }
    .shipping-option .title {
        font-weight: 700;
        color: #1a1a2e;
        display: block;
    }
    .shipping-option .cost {
        font-weight: 800;
        color: #fa4c06;
        margin-left: auto;
    }

    .order-summary-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.05);
        padding: 24px;
        position: sticky;
        top: 20px;
    }

    .order-item {
        display: flex;
        align-items: center;
        padding: 15px 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .order-item img {
        width: 60px;
        height: 60px;
        object-fit: contain;
        background: #f8f8f8;
        border-radius: 10px;
        padding: 5px;
        margin-right: 15px;
    }
    .order-item-info h6 {
        font-weight: 700;
        font-size: 0.9rem;
        color: #1a1a2e;
        margin-bottom: 5px;
        line-height: 1.2;
    }
    .order-item-info p {
        font-size: 0.8rem;
        color: #95a5a6;
        margin: 0;
    }
    .order-item-price {
        margin-left: auto;
        text-align: right;
    }
    .order-item-price .price {
        font-weight: 800;
        color: #fa4c06;
        font-size: 0.9rem;
        display: block;
    }
    .order-item-price .qty {
        font-size: 0.8rem;
        color: #95a5a6;
    }
    .order-item-remove {
        color: #e74c3c;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 0.8rem;
        padding: 5px;
        margin-left: 10px;
        opacity: 0.7;
        transition: opacity 0.3s;
    }
    .order-item-remove:hover {
        opacity: 1;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        font-size: 0.9rem;
    }
    .summary-row .label { color: #636e72; }
    .summary-row .value { font-weight: 700; color: #1a1a2e; }
    .summary-row.total-row {
        border-top: 2px solid #1a1a2e;
        margin-top: 10px;
        padding-top: 15px;
    }
    .summary-row.total-row .value {
        color: #fa4c06;
        font-size: 1.2rem;
    }

    .payment-option-card {
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    .payment-option-card:hover { border-color: rgba(250,76,6,0.5); }
    .payment-option-card.selected {
        border-color: #fa4c06;
        background: rgba(250,76,6,0.02);
    }
    .payment-option-card input[type="radio"] {
        accent-color: #fa4c06;
        width: 18px;
        height: 18px;
        margin-right: 15px;
    }
    .payment-option-card label {
        margin: 0;
        font-weight: 700;
        cursor: pointer;
        flex: 1;
    }

    .btn-place-order {
        width: 100%;
        background: linear-gradient(135deg, #fa4c06, #ff6a2e);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 15px;
        font-size: 1.05rem;
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 6px 20px rgba(250,76,6,0.3);
        margin-top: 20px;
    }
    .btn-place-order:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(250,76,6,0.4);
    }
    
    .gateway-btn {
        background: #fff;
        border: 1.5px solid #e0e0e0;
        border-radius: 12px;
        padding: 10px;
        text-align: center;
        transition: all 0.3s;
        display: block;
        width: 100%;
    }
    .gateway-btn:hover {
        border-color: #fa4c06;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .gateway-btn img {
        max-height: 40px;
        object-fit: contain;
    }
</style>
@endsection

@section('content')
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-lock me-3" style="opacity:0.7;"></i>Secure Checkout</h1>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('web.cart.view') }}">Cart</a></li>
                            <li class="breadcrumb-item active">Checkout</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="checkout-section">
        <div class="container">
            <form method="post" action="{{ route('web.checkout.store') }}" id="checkout-form" novalidate>
                @csrf
                <div class="row g-4">
                    <div class="col-lg-8">
                        <!-- Shipping Options -->
                        <div class="checkout-card">
                            <div class="checkout-card-header">
                                <h5><i class="fas fa-truck text-primary me-2"></i> Delivery Options</h5>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="shipping-option" id="label-shipping-inside">
                                        <input type="radio" name="shipping" value="Inside dhaka" checked onchange="updateShippingClass()">
                                        <span class="title">Inside Dhaka</span>
                                        <span class="cost">৳{{ $insideDhakaShipping }}</span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="shipping-option" id="label-shipping-outside">
                                        <input type="radio" name="shipping" value="Outside dhaka" onchange="updateShippingClass()">
                                        <span class="title">Outside Dhaka</span>
                                        <span class="cost">৳{{ $outsideDhakaShipping }}</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Shipping Address -->
                        <div class="checkout-card">
                            <div class="checkout-card-header">
                                <h5><i class="fas fa-map-marker-alt text-danger me-2"></i> Shipping Details</h5>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Full Name *</label>
                                        <input type="text" name="shipping_name" class="form-control @error('shipping_name') is-invalid @enderror" value="{{ old('shipping_name', $shippingAddress->name ?? '') }}" placeholder="Enter full name" required>
                                        @error('shipping_name') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Mobile Number *</label>
                                        <input type="text" name="shipping_phone" class="form-control @error('shipping_phone') is-invalid @enderror" value="{{ old('shipping_phone', $shippingAddress->phone ?? '') }}" placeholder="01700-000000" required>
                                        @error('shipping_phone') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email Address</label>
                                        <input type="email" name="shipping_email" class="form-control @error('shipping_email') is-invalid @enderror" value="{{ old('shipping_email', $shippingAddress->email ?? '') }}" placeholder="mail@example.com">
                                        @error('shipping_email') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>District</label>
                                        <input type="text" name="shipping_district" class="form-control @error('shipping_district') is-invalid @enderror" value="{{ old('shipping_district', $shippingAddress->district ?? '') }}" placeholder="City / Town">
                                        @error('shipping_district') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Full Address *</label>
                                        <input type="text" name="shipping_address_line" class="form-control @error('shipping_address_line') is-invalid @enderror" value="{{ old('shipping_address_line', $shippingAddress->address_line ?? '') }}" placeholder="Street address, area, landmark" required>
                                        @error('shipping_address_line') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Billing Address -->
                        <div class="checkout-card">
                            <div class="checkout-card-header d-flex justify-content-between align-items-center">
                                <h5><i class="fas fa-file-invoice text-success me-2"></i> Billing Details</h5>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="same_as_shipping" name="same_as_shipping" value="1" checked onchange="toggleBilling()" style="accent-color:#fa4c06;">
                                    <label class="form-check-label" for="same_as_shipping" style="font-size:0.85rem;font-weight:600;text-transform:none;color:#636e72;">Same as shipping</label>
                                </div>
                            </div>

                            <div id="billing-details" class="d-none">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Full Name *</label>
                                            <input type="text" name="billing_name" class="form-control @error('billing_name') is-invalid @enderror" value="{{ old('billing_name', $billingAddress->name ?? '') }}" placeholder="Enter full name">
                                            @error('billing_name') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Mobile Number *</label>
                                            <input type="text" name="billing_phone" class="form-control @error('billing_phone') is-invalid @enderror" value="{{ old('billing_phone', $billingAddress->phone ?? '') }}" placeholder="01700-000000">
                                            @error('billing_phone') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Email Address</label>
                                            <input type="email" name="billing_email" class="form-control @error('billing_email') is-invalid @enderror" value="{{ old('billing_email', $billingAddress->email ?? '') }}" placeholder="mail@example.com">
                                            @error('billing_email') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>District</label>
                                            <input type="text" name="billing_district" class="form-control @error('billing_district') is-invalid @enderror" value="{{ old('billing_district', $billingAddress->district ?? '') }}" placeholder="City / Town">
                                            @error('billing_district') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label>Full Address *</label>
                                            <input type="text" name="billing_address_line" class="form-control @error('billing_address_line') is-invalid @enderror" value="{{ old('billing_address_line', $billingAddress->address_line ?? '') }}" placeholder="Street address, area, landmark">
                                            @error('billing_address_line') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="order-summary-card">
                            <h5 style="font-weight:800;color:#1a1a2e;margin-bottom:20px;border-bottom:1px solid #f0f0f0;padding-bottom:15px;">
                                <i class="fas fa-bag-shopping text-warning me-2"></i> Order Summary (<span v-text="cart_count_total"></span>)
                            </h5>

                            <!-- Cart Items -->
                            <div style="max-height: 300px; overflow-y: auto; margin-bottom: 20px;">
                                <template v-if="cart_count_total > 0">
                                    <div class="order-item" v-for="(cart, index) in cart_content" :key="index">
                                        <img :src="'/storage/products/' + cart.options.image" :alt="cart.name">
                                        <div class="order-item-info">
                                            <h6>@{{ cart.name }}</h6>
                                            <p v-if="cart.options.product_size || cart.options.product_color || cart.options.product_fabrics">
                                                <span v-if="cart.options.product_size">@{{ cart.options.product_size }}</span>
                                                <span v-if="cart.options.product_size && cart.options.product_color"> | </span>
                                                <span v-if="cart.options.product_color">@{{ cart.options.product_color }}</span>
                                                <span v-if="(cart.options.product_size || cart.options.product_color) && cart.options.product_fabrics"> | </span>
                                                <span v-if="cart.options.product_fabrics">@{{ cart.options.product_fabrics }}</span>
                                            </p>
                                        </div>
                                        <div class="order-item-price">
                                            <span class="price">৳@{{ cart.price }}</span>
                                            <span class="qty">Qty: @{{ cart.qty }}</span>
                                        </div>
                                        <button type="button" @click="removeCart(cart.rowId)" class="order-item-remove" title="Remove"><i class="fas fa-times"></i></button>
                                    </div>
                                </template>
                                <template v-else>
                                    <div class="text-center py-4 text-muted">
                                        <i class="fas fa-shopping-cart fa-2x mb-2" style="opacity:0.3;"></i>
                                        <p class="mb-0">Your cart is empty</p>
                                    </div>
                                </template>
                            </div>

                            <div class="summary-row">
                                <span class="label">Subtotal</span>
                                <span class="value">৳@{{ subtotal_amount }}</span>
                            </div>
                            <div class="summary-row" v-if="total_discount_amount > 0">
                                <span class="label">Discount</span>
                                <span class="value text-success">-৳@{{ total_discount_amount }}</span>
                            </div>
                            <div class="summary-row">
                                <span class="label">Shipping</span>
                                <span class="value" style="font-weight:500; font-size:0.85rem; color:#95a5a6;">Calculated based on selection</span>
                            </div>
                            
                            <div class="summary-row total-row">
                                <span class="label" style="font-weight:800; color:#1a1a2e; margin-top:2px;">Total</span>
                                <span class="value">৳@{{ total_amount }}</span>
                            </div>

                            <div class="form-group mt-4 mb-4">
                                <label>Reference Code (Optional)</label>
                                <input type="text" v-model="reference_code" @keyup="checkReference" name="reference_code" class="form-control" placeholder="Enter code">
                                <template>
                                    <small class="text-success fw-bold mt-1 d-block" v-if="reference_status === true"><i class="fas fa-check-circle"></i> @{{ reference_message }}</small>
                                    <small class="text-danger fw-bold mt-1 d-block" v-else-if="reference_status === false"><i class="fas fa-times-circle"></i> @{{ reference_message }}</small>
                                </template>
                            </div>

                            <div class="payment-methods mt-4 border-top pt-4">
                                <h6 style="font-weight:700; margin-bottom:15px; color:#1a1a2e;">Payment Method</h6>
                                
                                <label class="payment-option-card" id="label-payment-cod">
                                    <input type="radio" name="payment_method" value="cod" checked onchange="updatePaymentClass(this)">
                                    <div class="d-flex align-items-center w-100">
                                        <div>
                                            <span style="display:block; font-weight:700; color:#1a1a2e;">Cash on Delivery</span>
                                            <span style="font-size:0.75rem; color:#95a5a6; font-weight:normal;">Pay when you receive the product</span>
                                        </div>
                                        <i class="fas fa-money-bill-wave ms-auto" style="color:#27ae60; font-size:1.5rem;"></i>
                                    </div>
                                </label>

                                <label class="payment-option-card" id="label-payment-online">
                                    <input type="radio" name="payment_method" value="online" onchange="updatePaymentClass(this)">
                                    <div class="d-flex align-items-center w-100">
                                        <div>
                                            <span style="display:block; font-weight:700; color:#1a1a2e;">Online Payment</span>
                                            <span style="font-size:0.75rem; color:#95a5a6; font-weight:normal;">bKash, Nagad, Cards</span>
                                        </div>
                                        <i class="fas fa-credit-card ms-auto" style="color:#fa4c06; font-size:1.5rem;"></i>
                                    </div>
                                </label>
                            </div>

                            <div id="codSection">
                                <button type="submit" class="btn-place-order">
                                    Place Order
                                </button>
                            </div>
                        </div>
                        
                        <div id="onlinePaymentSection" class="d-none mt-4">
                            <div class="checkout-card mb-0">
                                <h6 style="font-weight:700; margin-bottom:15px; text-align:center;">Select Gateway</h6>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <button type="submit" formaction="{{ route('web.bkashPayment.create') }}" class="gateway-btn">
                                            <img src="{{ asset('Bkash.png') }}" alt="bKash" class="img-fluid">
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <a href="/checkout1" class="gateway-btn">
                                            <img src="{{ asset('SSL.png') }}" alt="SSL Commerz" class="img-fluid">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('_js')
    <script>
        function toggleBilling() {
            const element = document.getElementById('billing-details');
            const sameAsShippingElement = document.getElementById('same_as_shipping');
            if (sameAsShippingElement.checked) {
                element.classList.add('d-none');
            } else {
                element.classList.remove('d-none');
            }
        }

        function updateShippingClass() {
            const options = document.querySelectorAll('input[name="shipping"]');
            options.forEach(opt => {
                const label = opt.closest('label.shipping-option');
                if(opt.checked) {
                    label.classList.add('selected');
                } else {
                    label.classList.remove('selected');
                }
            });
        }

        function updatePaymentClass(radio) {
            const options = document.querySelectorAll('input[name="payment_method"]');
            options.forEach(opt => {
                const label = opt.closest('label.payment-option-card');
                if(opt.checked) {
                    label.classList.add('selected');
                } else {
                    label.classList.remove('selected');
                }
            });

            const codSection = document.getElementById('codSection');
            const onlineSection = document.getElementById('onlinePaymentSection');

            if (radio.value === 'cod') {
                codSection.classList.remove('d-none');
                onlineSection.classList.add('d-none');
            } else if (radio.value === 'online') {
                codSection.classList.add('d-none');
                onlineSection.classList.remove('d-none');
            }
        }
        
        // Initialize highlights on load
        document.addEventListener('DOMContentLoaded', function() {
            updateShippingClass();
            const checkedPayment = document.querySelector('input[name="payment_method"]:checked');
            if(checkedPayment) updatePaymentClass(checkedPayment);
        });
    </script>
@endpush
