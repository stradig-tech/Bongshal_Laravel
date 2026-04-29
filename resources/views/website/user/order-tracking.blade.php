@extends('layouts.website')

@section('title') Order Tracking @endsection

@section('_seo')
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="Bongshal | Order Tracking" />
    <meta property="og:site_name" content="Bongshal.com" />
    <meta property="og:description" content="Track your order #{{ $order->id }}" />
    <meta property="og:type" content="website" />
    <meta name="description" content="Order tracking �?Bongshal Motorcycle Parts">
@endsection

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

    .tracking-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        overflow: hidden;
    }
    .tracking-header {
        background: #f8f7f4;
        padding: 18px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        border-bottom: 1px solid #f0f0f0;
    }
    .tracking-header .order-id { font-size:0.8rem; color:#95a5a6; }
    .tracking-header .order-id strong { color:#1a1a2e; font-size:0.95rem; }

    .status-pill {
        padding: 5px 16px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }
    .status-Pending { background:rgba(0,123,255,0.1); color:#007bff; }
    .status-InProgress { background:rgba(23,162,184,0.1); color:#17a2b8; }
    .status-ReadytoShip { background:rgba(255,193,7,0.1); color:#856404; }
    .status-Shipped, .status-Delivered { background:rgba(40,167,69,0.1); color:#28a745; }
    .status-Returned, .status-Canceled, .status-Failed { background:rgba(220,53,69,0.1); color:#dc3545; }

    .tracking-product-row {
        display: flex;
        align-items: center;
        padding: 16px 24px;
        border-bottom: 1px solid #f8f8f8;
        gap: 16px;
        flex-wrap: wrap;
    }
    .tracking-product-row:last-child { border-bottom: none; }
    .tp-img { width:60px; height:60px; border-radius:10px; background:#f8f8f8; object-fit:contain; padding:4px; flex-shrink:0; }
    .tp-info { flex:1; min-width:140px; }
    .tp-info h6 { font-weight:700; font-size:0.88rem; color:#1a1a2e; margin-bottom:3px; }
    .tp-info p { font-size:0.78rem; color:#95a5a6; margin:0; }
    .tp-meta { display:flex; gap:20px; font-size:0.82rem; color:#636e72; flex-wrap:wrap; }
    .tp-meta span strong { color:#1a1a2e; }

    .tracking-footer {
        padding: 16px 24px;
        border-top: 1px solid #f0f0f0;
        background: #fafafa;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }
    .tracking-total-info { display:flex; gap:20px; flex-wrap:wrap; font-size:0.82rem; color:#636e72; }
    .tracking-total-info .total-main { font-size:1rem; font-weight:800; color:#fa4c06; }

    .btn-cancel-order {
        background:none; border:1.5px solid #e74c3c; color:#e74c3c; border-radius:10px;
        padding:6px 16px; font-size:0.8rem; font-weight:700; cursor:pointer;
        transition:all 0.3s; text-decoration:none; font-family:'Outfit',sans-serif;
    }
    .btn-cancel-order:hover { background:#e74c3c; color:#fff; }
</style>
@endsection

@section('content')
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-shipping-fast me-3" style="opacity:0.7;"></i>Order Tracking</h1>
                    <p class="mb-0" style="color:rgba(255,255,255,0.5);font-size:0.95rem;">Track the status of your order #{{ $order->id }}</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Order Tracking</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section style="padding:40px 0 60px;background:#f8f7f4;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    @php $statusClass = str_replace(' ', '', $order->status); @endphp

                    <div class="tracking-card">
                        <div class="tracking-header">
                            <div class="order-id">
                                Order <strong>#{{ $order->id }}</strong>
                                <span class="ms-2 text-muted" style="font-size:0.75rem;">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                            </div>
                            <span class="status-pill status-{{ $statusClass }}">
                                <i class="fas fa-circle me-1" style="font-size:0.5rem;vertical-align:middle;"></i> {{ $order->status }}
                            </span>
                        </div>

                        <div>
                            @foreach($order->orderDetails as $orderDetail)
                                <div class="tracking-product-row">
                                    <img src="{{ asset('storage/products/'. ($orderDetail->product->image ?? '')) }}" alt="" class="tp-img">
                                    <div class="tp-info">
                                        <h6>{{ $orderDetail->product_name ?? '' }}</h6>
                                        <p>
                                            {{ $orderDetail->product->category->name ?? '' }}
                                            @if($orderDetail->product_size) · Size: {{ $orderDetail->product_size }} @endif
                                            @if($orderDetail->product_color) · Color: {{ $orderDetail->product_color }} @endif
                                        </p>
                                    </div>
                                    <div class="tp-meta">
                                        <span>Qty: <strong>{{ $orderDetail->final_quantity }}</strong></span>
                                        <span>Price: <strong>৳{{ $orderDetail->product_unit_price }}</strong></span>
                                        <span>Subtotal: <strong>৳{{ $orderDetail->sub_total }}</strong></span>
                                        <span>Discount: <strong style="color:#27ae60;">-৳{{ $orderDetail->discount * $orderDetail->final_quantity }}</strong></span>
                                        <span>Total: <strong style="color:#fa4c06;">৳{{ $orderDetail->final_total }}</strong></span>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="tracking-footer">
                            <div class="tracking-total-info">
                                <span>Subtotal: <strong>৳{{ $order->sub_total }}</strong></span>
                                <span>Discount: <strong style="color:#27ae60;">-৳{{ $order->discount }}</strong></span>
                                <span>Shipping: <strong>৳{{ $order->total_shipping_charge }}</strong></span>
                                <span class="total-main">Total: ৳{{ $order->final_total }}</span>
                            </div>

                            @if(in_array($order->status, ['Pending', 'In Progress', 'Ready to Ship']))
                                <a href="javascript:void(0);" class="btn-cancel-order"
                                   onclick="cancelOrder('{{ route('web.user.orders.cancel', $order->id) }}')">
                                    <i class="fas fa-times me-1"></i> Cancel Order
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('website.share.user-custom-feature')
@endsection

@push('_js')
    <script>
        function cancelOrder(route) {
            const form = document.getElementById('cancel-order-form');
            form.action = route;
            Swal.fire({
                icon: "warning",
                title: "Cancel this order?",
                text: "This action cannot be undone",
                showCancelButton: true,
                confirmButtonColor: '#e74c3c',
                confirmButtonText: "Yes, Cancel",
            }).then((result) => {
                if (result.isConfirmed) { form.submit(); }
            });
        }
    </script>
@endpush
