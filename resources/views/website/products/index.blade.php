@extends('layouts.website')

@section('_seo')
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="Bongshal | Products" />
    <meta property="og:site_name" content="Bongshal.com" />
    <meta property="og:description" content="Browse all motorcycle parts & accessories at Bongshal" />
    <meta property="og:type" content="website" />
    <meta name="description" content="Shop genuine motorcycle parts & accessories – Bongshal Bangladesh">
@endsection

@section('title') Products @endsection

@section('_css')
<style>
    .page-hero-banner {
        background: linear-gradient(135deg, #0a0a0f 0%, #1a0a00 50%, #0a0a0f 100%);
        padding: 50px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .page-hero-banner::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(250,76,6,0.12), transparent 70%);
        pointer-events: none;
    }
    .page-hero-banner h1 { font-size: 2.2rem; font-weight: 800; color: #fff; }
    .page-hero-banner .breadcrumb { background: none; padding: 0; margin: 0; }
    .page-hero-banner .breadcrumb-item a { color: rgba(255,255,255,0.6); text-decoration: none; }
    .page-hero-banner .breadcrumb-item.active { color: #fa4c06; }
    .page-hero-banner .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.3); }

    /* Filter bar */
    .filter-toolbar {
        background: #fff;
        border-bottom: 1px solid #eee;
        padding: 14px 0;
    }
    .filter-toolbar .form-select {
        border: 1.5px solid #e0e0e0;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 0.88rem;
        font-family: 'Outfit', sans-serif;
        color: #2d3436;
        background-color: #fafafa;
    }
    .filter-toolbar .form-select:focus {
        border-color: #fa4c06;
        box-shadow: 0 0 0 3px rgba(250,76,6,0.1);
    }
    .filter-toggle-btn {
        background: none;
        border: 1.5px solid #e0e0e0;
        border-radius: 10px;
        padding: 8px 16px;
        font-size: 0.88rem;
        color: #2d3436;
        cursor: pointer;
        transition: all 0.3s;
        font-family: 'Outfit', sans-serif;
    }
    .filter-toggle-btn:hover, .filter-toggle-btn:focus {
        border-color: #fa4c06;
        color: #fa4c06;
    }

    /* Product card v2 */
    .product-card-v2 {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        transition: all 0.35s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .product-card-v2:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    }
    .product-card-v2 .pc-img-wrap {
        position: relative;
        overflow: hidden;
        background: #f8f8f8;
        height: 220px;
    }
    .product-card-v2 .pc-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.4s ease;
        padding: 10px;
    }
    .product-card-v2:hover .pc-img-wrap img { transform: scale(1.05); }
    .product-card-v2 .pc-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        z-index: 2;
    }
    .pc-badge-sale { background: linear-gradient(135deg, #27ae60, #2ecc71); color: #fff; }
    .pc-badge-stock { background: #636e72; color: #fff; }
    .pc-discount-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.72rem;
        font-weight: 700;
        background: #e74c3c;
        color: #fff;
        z-index: 2;
    }

    .product-card-v2 .pc-body {
        padding: 16px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .product-card-v2 .pc-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 8px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 2.6rem;
    }
    .product-card-v2 .pc-title a { color: inherit; text-decoration: none; }
    .product-card-v2 .pc-title a:hover { color: #fa4c06; }

    .pc-price { margin-bottom: 15px; }
    .pc-price .current { font-size: 1.15rem; font-weight: 800; color: #fa4c06; }
    .pc-price .original { font-size: 0.82rem; color: #b2bec3; text-decoration: line-through; margin-left: 6px; }
    .pc-price .no-discount { font-size: 1.15rem; font-weight: 800; color: #1a1a2e; }

    .product-card-v2 .pc-actions {
        margin-top: auto;
        display: flex;
        gap: 8px;
        padding-top: 12px;
        border-top: 1px solid #f1f1f1;
    }
    .btn-pc {
        flex: 1;
        padding: 8px 5px;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }
    .btn-pc-primary { background: #1a1a2e; color: #fff; border: 1px solid #1a1a2e; }
    .btn-pc-primary:hover { background: #fa4c06; border-color: #fa4c06; color: #fff; }
    .btn-pc-outline { background: transparent; color: #1a1a2e; border: 1px solid #e0e0e0; }
    .btn-pc-outline:hover { border-color: #1a1a2e; background: #f8f8f8; }

    .infinite-scroll { width: 100%; }
    .products-grid-section { padding: 60px 0 80px; background: #fff; }
</style>
@endsection

@section('content')
    <!-- Hero Banner -->
    <div class="page-hero-banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12 text-center">
                    <h1 class="mb-3">Explore Our Products</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Products</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="filter-toolbar">
        <div class="container">
            <div class="row align-items-center justify-content-between g-3">
                <div class="col-auto">
                    <button class="filter-toggle-btn" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                        <i class="fas fa-filter me-2"></i> Filter Products
                    </button>
                </div>
                <div class="col-auto">
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-muted small d-none d-sm-block">Sort by:</span>
                        <form id="form_filter" action="{{ route('web.products.index') }}" method="GET">
                            <input type="hidden" name="category_id" value="{{ request()->category_id }}">
                            <input type="hidden" name="filter_by" id="filter_by" value="{{ request()->filter_by }}">
                            <select class="form-select" id="filter_sort">
                                <option value="default" {{ request()->filter_by == 'default' ? 'selected' : '' }}>Newest</option>
                                <option value="price_low" {{ request()->filter_by == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                <option value="price_high" {{ request()->filter_by == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Expanded Filters -->
            <div class="collapse" id="filterCollapse">
                <div class="pt-4 mt-3 border-top">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <h6>Categories</h6>
                            <ul class="list-unstyled">
                                @foreach(getCategories() as $category)
                                    <li class="mb-2"><a href="{{ route('web.products.index') }}?category_id={{ $category->id }}" class="text-decoration-none text-muted small">{{ $category->name }} ({{ $category->products->count() }})</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <section class="products-grid-section">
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
                                                @if($product->discount_type == 'Taka')
                                                    -৳{{ $product->discount_value }}
                                                @else
                                                    -{{ $product->discount_value }}%
                                                @endif
                                            </div>
                                        @endif

                                        @if(!empty($product->slug))
                                            <a href="{{ route('web.products.details', $product->slug) }}">
                                                <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}">
                                            </a>
                                        @else
                                            <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}">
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

                                        <div class="pc-price">
                                            @if($product->discount_value > 0)
                                                <span class="current">৳{{ discountCal($product->price, $product->discount_type, $product->discount_value) }}</span>
                                                <span class="original">৳{{ $product->price }}</span>
                                            @else
                                                <span class="no-discount">৳{{ $product->price }}</span>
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
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No products found</h5>
                    <a href="{{ route('web.products.index') }}" class="btn btn-sm mt-2" style="background:#fa4c06;color:#fff;border-radius:10px;padding:8px 24px;">View All Products</a>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('_js')
    <script src="{{ asset('assets/website/js/jquery.jscroll.js') }}"></script>
    <script>
        $('#filter_sort').on('change', function() {
            $("#filter_by").val(this.value)
            $('#form_filter').submit()
        });

        $('ul.pagination').hide();
        $(function () {
            $('.infinite-scroll').jscroll({
                autoTrigger: true,
                loadingHtml: '<div class="text-center py-3"><div class="spinner-border text-warning" role="status"></div><p class="mt-2 text-muted small">Loading more products...</p></div>',
                padding: 0,
                nextSelector: '.pagination li.active + li a',
                contentSelector: 'div.infinite-scroll',
                callback: function () {
                    $('ul.pagination').remove();
                }
            });
        });
    </script>
@endpush
