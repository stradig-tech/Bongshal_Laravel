@extends('layouts.website')

@section('title') My Orders @endsection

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

    .order-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        overflow: hidden;
        margin-bottom: 20px;
        transition: all 0.3s;
    }
    .order-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
    .order-card-head {
        background: #f8f7f4;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        border-bottom: 1px solid #f0f0f0;
    }
    .order-card-head .order-id {
        font-size: 0.78rem;
        color: #95a5a6;
    }
    .order-card-head .order-id strong {
        color: #1a1a2e;
        font-size: 0.9rem;
    }
    .status-badge {
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }
    .status-Pending { background: rgba(0,123,255,0.1); color: #007bff; }
    .status-InProgress { background: rgba(23,162,184,0.1); color: #17a2b8; }
    .status-ReadytoShip { background: rgba(255,193,7,0.1); color: #856404; }
    .status-Shipped { background: rgba(40,167,69,0.1); color: #28a745; }
    .status-Delivered { background: rgba(40,167,69,0.15); color: #155724; }
    .status-Returned, .status-Canceled, .status-Failed { background: rgba(220,53,69,0.1); color: #dc3545; }

    .order-product-row {
        display: flex;
        align-items: center;
        padding: 14px 20px;
        border-bottom: 1px solid #f8f8f8;
        gap: 16px;
        flex-wrap: wrap;
    }
    .order-product-row:last-child { border-bottom: none; }
    .order-product-img {
        width: 60px; height: 60px;
        border-radius: 10px;
        background: #f8f8f8;
        object-fit: contain;
        padding: 4px;
        flex-shrink: 0;
    }
    .order-product-info { flex: 1; min-width: 150px; }
    .order-product-info h6 { font-weight: 700; font-size: 0.88rem; color: #1a1a2e; margin-bottom: 3px; }
    .order-product-info p { font-size: 0.78rem; color: #95a5a6; margin: 0; }
    .order-product-meta {
        display: flex;
        gap: 20px;
        font-size: 0.82rem;
        color: #636e72;
        flex-wrap: wrap;
    }
    .order-product-meta span strong { color: #1a1a2e; }

    .order-card-footer {
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        border-top: 1px solid #f0f0f0;
        background: #fafafa;
    }
    .order-total-info {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        font-size: 0.82rem;
        color: #636e72;
    }
    .order-total-info .total-main {
        font-size: 1rem;
        font-weight: 800;
        color: #fa4c06;
    }
    .btn-cancel-order {
        background: none;
        border: 1.5px solid #e74c3c;
        color: #e74c3c;
        border-radius: 10px;
        padding: 6px 16px;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        font-family: 'Outfit', sans-serif;
    }
    .btn-cancel-order:hover { background: #e74c3c; color: #fff; }
</style>
@endsection

@section('content')
@include('website.share.user-custom-feature')
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fa-solid fa-bag-shopping me-3" style="opacity:0.7;"></i>My Orders</h1>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Orders</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section style="padding:40px 0 60px;background:#f8f7f4;">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-3 col-lg-4">
                    @include('website.share.user-menu')
                </div>

                <div class="col-xl-9 col-lg-8">
                    @forelse($orders as $order)
                        @php
                            $statusClass = str_replace(' ', '', $order->status);
                        @endphp
                        <div class="order-card">
                            <div class="order-card-head">
                                <div class="order-id">
                                    Order <strong>#{{ $order->id }}</strong>
                                    <span class="ms-2 text-muted" style="font-size:0.75rem;">
                                        {{ $order->created_at->format('d M Y') }}
                                    </span>
                                </div>
                                <span class="status-badge status-{{ $statusClass }}">{{ $order->status }}</span>
                            </div>

                            <div>
                                @foreach($order->orderDetails as $orderDetail)
                                    <div class="order-product-row">
                                        <img src="{{ asset('storage/products/'. ($orderDetail->product->image ?? '')) }}"
                                             alt="" class="order-product-img">
                                        <div class="order-product-info">
                                            <h6>{{ $orderDetail->product_name ?? '' }}</h6>
                                            <p>
                                                @if($orderDetail->product_size) Size: {{ $orderDetail->product_size }} @endif
                                                @if($orderDetail->product_color) 路 Color: {{ $orderDetail->product_color }} @endif
                                            </p>
                                        </div>
                                        <div class="order-product-meta">
                                            <span>Qty: <strong>{{ $orderDetail->final_quantity }}</strong></span>
                                            <span>Price: <strong>{{ $orderDetail->product_unit_price }}</strong></span>
                                            <span>Total: <strong>{{ $orderDetail->final_total }}</strong></span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="order-card-footer">
                                <div class="order-total-info">
                                    <span>Subtotal: <strong>{{ $order->sub_total }}</strong></span>
                                    <span>Discount: <strong style="color:#27ae60;">-{{ $order->discount }}</strong></span>
                                    <span>Shipping: <strong>{{ $order->total_shipping_charge }}</strong></span>
                                    <span class="total-main">Total: {{ $order->final_total }}</span>
                                </div>

                                @if(in_array($order->status, ['Pending', 'In Progress', 'Ready to Ship']))
                                    <a href="javascript:void(0);" class="btn-cancel-order"
                                       onclick="cancelOrder('{{ route('web.user.orders.cancel', $order->id) }}')">
                                        <i class="fa-solid fa-times me-1"></i> Cancel
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div style="background:#fff;border-radius:16px;padding:60px 20px;text-align:center;border:1px solid rgba(0,0,0,0.05);">
                            <i class="fa-solid fa-box-open fa-3x" style="color:#ddd;margin-bottom:16px;"></i>
                            <h5 style="font-weight:700;color:#2d3436;">No orders yet</h5>
                            <p class="text-muted mb-3">Start shopping to see your orders here</p>
                            <a href="{{ route('web.products.index') }}" style="background:#fa4c06;color:#fff;padding:10px 28px;border-radius:10px;text-decoration:none;font-weight:700;font-size:0.9rem;">
                                <i class="fa-solid fa-bag-shopping me-2"></i> Browse Products
                            </a>
                        </div>
                    @endforelse

                    <div class="mt-3">{{ $orders->links() }}</div>
                </div>
            </div>
        </div>
    </section>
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

