@extends('layouts.website')

@section('_seo')
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="Bongshal | {{ $category->name }}" />
    <meta property="og:site_name" content="Bongshal.com" />
    <meta property="og:description" content="Shop {{ $category->name }} - Genuine motorcycle parts at Bongshal" />
    <meta property="og:type" content="website" />
    <meta name="description" content="Browse {{ $category->name }} �?genuine motorcycle parts at Bongshal Bangladesh">
@endsection

@section('title') {{ $category->name }} @endsection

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

    .product-card-v2 {
        background: #fff; border-radius: 16px; overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        transition: all 0.35s ease; height: 100%; display: flex; flex-direction: column;
    }
    .product-card-v2:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,0.1); }
    .product-card-v2 .pc-img-wrap {
        position: relative; overflow: hidden; background: #f8f8f8; height: 220px;
    }
    .product-card-v2 .pc-img-wrap img {
        width:100%; height:100%; object-fit:contain; transition:transform 0.4s ease; padding:10px;
    }
    .product-card-v2:hover .pc-img-wrap img { transform: scale(1.05); }
    .product-card-v2 .pc-badge {
        position:absolute; top:12px; left:12px; padding:4px 10px; border-radius:8px;
        font-size:0.72rem; font-weight:700; text-transform:uppercase; z-index:2;
    }
    .pc-badge-sale { background:linear-gradient(135deg,#27ae60,#2ecc71); color:#fff; }
    .pc-badge-stock { background:#636e72; color:#fff; }
    .pc-discount-badge {
        position:absolute; top:12px; right:12px; padding:4px 10px; border-radius:8px;
        font-size:0.72rem; font-weight:700; background:#e74c3c; color:#fff; z-index:2;
    }
    .product-card-v2 .pc-body { padding:16px; flex:1; display:flex; flex-direction:column; }
    .product-card-v2 .pc-title {
        font-size:0.92rem; font-weight:700; color:#1a1a2e; margin-bottom:8px; line-height:1.3;
        display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
    }
    .product-card-v2 .pc-title a { color:inherit; text-decoration:none; }
    .product-card-v2 .pc-title a:hover { color:#fa4c06; }
    .pc-price .current { font-size:1.15rem; font-weight:800; color:#fa4c06; }
    .pc-price .original { font-size:0.82rem; color:#b2bec3; text-decoration:line-through; margin-left:6px; }
    .pc-price .no-disc { font-size:1.15rem; font-weight:800; color:#1a1a2e; }
    .product-card-v2 .pc-actions { margin-top:auto; display:flex; gap:8px; padding-top:12px; }
    .btn-pc { flex:1; padding:8px 0; border-radius:10px; font-size:0.8rem; font-weight:600; text-align:center; border:none; cursor:pointer; text-decoration:none; display:flex; align-items:center; justify-content:center; gap:5px; transition:all 0.3s; font-family:'Outfit',sans-serif; }
    .btn-pc-primary { background:linear-gradient(135deg,#fa4c06,#ff6a2e); color:#fff !important; }
    .btn-pc-primary:hover { box-shadow:0 4px 15px rgba(250,76,6,0.3); }
    .btn-pc-outline { background:transparent; border:1.5px solid #e0e0e0 !important; color:#636e72 !important; }
    .btn-pc-outline:hover { border-color:#fa4c06 !important; color:#fa4c06 !important; }
</style>
@endsection

@section('content')
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1>{{ $category->name }}</h1>
                    @if($category->description)
                        <p class="mb-0" style="color:rgba(255,255,255,0.5);font-size:0.95rem;">{{ $category->description }}</p>
                    @endif
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('web.categories') }}">Categories</a></li>
                            <li class="breadcrumb-item active">{{ $category->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section style="padding:40px 0 60px;background:#f8f7f4;">
        <div class="container">
            @if(count($products) > 0)
                <div class="infinite-scroll">
                    <div class="row g-4 rows-products">
                        @foreach($products as $product)
                            <div class="col-xl-3 col-lg-4 col-md-4 col-6">
                                <div class="product-card-v2">
                                    <div class="pc-img-wrap">
                                        @if($product->stock > 0)
                                            <div class="pc-badge pc-badge-sale">In Stock</div>
                                        @else
                                            <div class="pc-badge pc-badge-stock">Sold Out</div>
                                        @endif

                                        @if($product->discount_value > 0)
                                            <div class="pc-discount-badge">
                                                @if($product->discount_type == 'Taka') -৳{{ $product->discount_value }}
                                                @else -{{ $product->discount_value }}%
                                                @endif
                                            </div>
                                        @endif

                                        @if(!empty($product->slug))
                                            <a href="{{ route('web.products.details', $product->slug) }}">
                                                <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}">
                                            </a>
                                        @endif
                                    </div>

                                    <div class="pc-body">
                                        <div class="pc-title">
                                            @if(!empty($product->slug))
                                                <a href="{{ route('web.products.details', $product->slug) }}">{{ $product->name }}</a>
                                            @else
                                                {{ $product->name }}
                                            @endif
                                        </div>

                                        <div class="pc-price mb-2">
                                            @if($product->discount_value > 0)
                                                <span class="current">৳{{ discountCal($product->price, $product->discount_type, $product->discount_value) }}</span>
                                                <span class="original">৳{{ $product->price }}</span>
                                            @else
                                                <span class="no-disc">৳{{ $product->price }}</span>
                                            @endif
                                        </div>

                                        <div class="pc-actions">
                                            @if(!empty($product->slug) && $product->stock > 0)
                                                @if($product->size || $product->color)
                                                    <a href="javascript:void(0)" onclick="productQuckView('{{ route('web.products.quickView', $product->slug) }}')" class="btn-pc btn-pc-primary">
                                                        <i class="fas fa-shopping-cart"></i> Add
                                                    </a>
                                                @elseif($product->is_add_to_cart == 1)
                                                    @if(auth('web')->check())
                                                        <form action="{{ route('web.cart.quickAddCart', $product->slug) }}" method="post" style="flex:1;">
                                                            @csrf
                                                            <button type="submit" class="btn-pc btn-pc-primary w-100">
                                                                <i class="fas fa-shopping-cart"></i> Add
                                                            </button>
                                                        </form>
                                                    @else
                                                        <a href="{{ route('login') }}" class="btn-pc btn-pc-primary">
                                                            <i class="fas fa-sign-in-alt"></i> Login
                                                        </a>
                                                    @endif
                                                @endif
                                            @endif

                                            @if(!empty($product->slug))
                                                <a href="{{ route('web.products.details', $product->slug) }}" class="btn-pc btn-pc-outline">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{ $products->appends(request()->input())->links('website.share.pagination') }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3 d-block"></i>
                    <h5 class="text-muted">No products in this category yet</h5>
                    <a href="{{ route('web.products.index') }}" class="mt-2 d-inline-block" style="background:#fa4c06;color:#fff;padding:10px 24px;border-radius:10px;text-decoration:none;font-weight:700;font-size:0.9rem;">View All Products</a>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('_js')
    <script src="{{ asset('assets/website/js/jquery.jscroll.js') }}"></script>
    <script>
        $('ul.pagination').hide();
        $(function () {
            $('.infinite-scroll').jscroll({
                autoTrigger: true,
                loadingHtml: '<div class="text-center py-3"><div class="spinner-border text-warning" role="status"></div></div>',
                padding: 0,
                nextSelector: '.pagination li.active + li a',
                contentSelector: 'div.infinite-scroll',
                callback: function () { $('ul.pagination').remove(); }
            });
        });
    </script>
@endpush
