@extends('layouts.website')

@section('title') Wishlist @endsection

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

    .wishlist-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        transition: all 0.35s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
    }
    .wishlist-card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,0.1); }
    .wishlist-card .wl-img { height: 200px; background: #f8f8f8; overflow: hidden; }
    .wishlist-card .wl-img img { width:100%; height:100%; object-fit:contain; padding:10px; transition: transform 0.4s; }
    .wishlist-card:hover .wl-img img { transform: scale(1.05); }
    .wishlist-card .wl-body { padding: 16px; flex:1; display:flex; flex-direction:column; }
    .wishlist-card .wl-title { font-size:0.9rem; font-weight:700; color:#1a1a2e; margin-bottom:8px; line-height:1.3; }
    .wishlist-card .wl-title a { color:inherit; text-decoration:none; }
    .wishlist-card .wl-title a:hover { color:#fa4c06; }
    .wishlist-card .wl-price .current { font-size:1.1rem; font-weight:800; color:#fa4c06; }
    .wishlist-card .wl-price .original { font-size:0.8rem; color:#b2bec3; text-decoration:line-through; margin-left:6px; }
    .wishlist-card .wl-actions { margin-top:auto; display:flex; gap:8px; padding-top:12px; }
    .wishlist-card .wl-actions .btn-wl {
        flex:1; padding:8px 0; border-radius:10px; font-size:0.78rem; font-weight:600;
        text-align:center; border:none; cursor:pointer; text-decoration:none;
        display:flex; align-items:center; justify-content:center; gap:5px; transition:all 0.3s;
        font-family:'Outfit',sans-serif;
    }
    .btn-wl-cart { background:linear-gradient(135deg,#fa4c06,#ff6a2e); color:#fff !important; }
    .btn-wl-cart:hover { box-shadow:0 4px 15px rgba(250,76,6,0.3); }
    .btn-wl-view { background:transparent; border:1.5px solid #e0e0e0 !important; color:#636e72 !important; }
    .btn-wl-view:hover { border-color:#fa4c06 !important; color:#fa4c06 !important; }

    .btn-remove-wish {
        position:absolute; top:12px; right:12px; z-index:5;
        width:32px; height:32px; border-radius:50%;
        background:#fff; border:1px solid #eee;
        display:flex; align-items:center; justify-content:center;
        color:#e74c3c; font-size:0.8rem;
        cursor:pointer; transition:all 0.3s;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .btn-remove-wish:hover { background:#e74c3c; color:#fff; border-color:#e74c3c; }
</style>
@endsection

@section('content')
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fa-solid fa-heart me-3" style="opacity:0.7;"></i>My Wishlist</h1>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Wishlist</li>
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
                    <div class="row g-4">
                        @forelse($wishlistItems as $item)
                            @php $product = $item->product; @endphp
                            @if($product)
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
                                    <div class="wishlist-card">
                                        <!-- Remove Button -->
                                        <form action="{{ route('web.user.wishlist.remove', $product->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn-remove-wish" title="Remove">
                                                <i class="fa-solid fa-times"></i>
                                            </button>
                                        </form>

                                        <div class="wl-img">
                                            @if(!empty($product->slug))
                                                <a href="{{ route('web.products.details', $product->slug) }}">
                                                    <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}">
                                                </a>
                                            @else
                                                <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}">
                                            @endif
                                        </div>

                                        <div class="wl-body">
                                            <div class="wl-title">
                                                <a href="{{ route('web.products.details', $product->slug) }}">{{ $product->name }}</a>
                                            </div>
                                            <div class="wl-price mb-2">
                                                @if($product->discount_value > 0)
                                                    <span class="current">{{ discountCal($product->price, $product->discount_type, $product->discount_value) }}</span>
                                                    <span class="original">{{ $product->price }}</span>
                                                @else
                                                    <span class="current" style="color:#1a1a2e;">{{ $product->price }}</span>
                                                @endif
                                            </div>

                                            <div class="wl-actions">
                                                @if($product->size || $product->color)
                                                    <a href="javascript:void(0)" onclick="productQuckView('{{ route('web.products.quickView', $product->slug) }}')" class="btn-wl btn-wl-cart">
                                                        <i class="fa-solid fa-cart-plus"></i> Add
                                                    </a>
                                                @else
                                                    <a href="javascript:void(0)" @click="addToCart('{{ route('web.cart.add', $product->slug) }}')" class="btn-wl btn-wl-cart">
                                                        <i class="fa-solid fa-cart-plus"></i> Add
                                                    </a>
                                                @endif
                                                <a href="{{ route('web.products.details', $product->slug) }}" class="btn-wl btn-wl-view">
                                                    <i class="fa-solid fa-eye"></i> View
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="col-12">
                                    <div style="background:#fff3f0;border-radius:12px;padding:14px 20px;color:#e74c3c;font-size:0.88rem;">
                                        <i class="fa-solid fa-exclamation-circle me-2"></i> A product in your wishlist is no longer available.
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="col-12">
                                <div style="background:#fff;border-radius:16px;padding:60px 20px;text-align:center;border:1px solid rgba(0,0,0,0.05);">
                                    <i class="fa-solid fa-heart fa-3x" style="color:#ddd;margin-bottom:16px;"></i>
                                    <h5 style="font-weight:700;color:#2d3436;">Your wishlist is empty</h5>
                                    <p class="text-muted mb-3">Save items you love for later</p>
                                    <a href="{{ route('web.products.index') }}" style="background:#fa4c06;color:#fff;padding:10px 28px;border-radius:10px;text-decoration:none;font-weight:700;font-size:0.9rem;">
                                        <i class="fa-solid fa-motorcycle me-2"></i> Explore Products
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

