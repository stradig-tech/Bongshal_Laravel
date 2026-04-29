@extends('layouts.website')

@section('_seo')
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="Bongshal | {{ $product->name }}" />
    <meta property="og:site_name" content="Bongshal.com" />
    <meta property="og:description" content="{{ Str::limit(strip_tags($product->description), 150) }}" />
    <meta property="og:type" content="product" />
    <meta property="og:image" content="{{ asset('storage/products/' . $product->image) }}" />
    <meta name="description" content="{{ Str::limit(strip_tags($product->description), 150) }}">
    <meta name="keywords" content="{{ $product->name }}, Bongshal, Motorcycle Parts, Bikes">
@endsection

@section('title') {{ $product->name }} @endsection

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

    .product-detail-wrap {
        background: #f8f7f4;
        padding: 60px 0;
    }
    .product-gallery {
        background: #fff; border-radius: 16px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        padding: 24px; position: sticky; top: 20px; text-align: center;
    }
    .main-image { width: 100%; max-height: 400px; object-fit: contain; border-radius: 12px; margin-bottom: 20px; transition: transform 0.3s ease; }
    .main-image:hover { transform: scale(1.05); }
    .thumb-gallery { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }
    .thumb-btn { 
        width: 60px; height: 60px; border: 1.5px solid #e0e0e0; border-radius: 8px; cursor: pointer; padding: 4px;
        background: #fafafa; transition: all 0.3s;
    }
    .thumb-btn:hover, .thumb-btn.active { border-color: #fa4c06; box-shadow: 0 0 0 2px rgba(250,76,6,0.1); }
    .thumb-btn img { width: 100%; height: 100%; object-fit: contain; }

    .product-info-wrap {
        background: #fff; border-radius: 16px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        padding: 40px;
    }
    .stock-badge { 
        display: inline-block; padding: 6px 16px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; margin-bottom: 15px;
    }
    .stock-in { background: rgba(39,174,96,0.1); color: #27ae60; }
    .stock-out { background: rgba(231,76,60,0.1); color: #e74c3c; }

    .product-title { font-weight: 800; font-size: 2rem; color: #1a1a2e; margin-bottom: 10px; line-height: 1.2; }
    .product-meta { display: flex; gap: 20px; font-size: 0.9rem; color: #636e72; margin-bottom: 25px; align-items: center; }
    .product-price-wrap { border-top: 1px solid #f0f0f0; border-bottom: 1px solid #f0f0f0; padding: 20px 0; margin-bottom: 25px; display: flex; align-items: center; gap: 15px; }
    .price-main { font-size: 2.2rem; font-weight: 800; color: #fa4c06; line-height: 1; }
    .price-old { font-size: 1.2rem; color: #b2bec3; text-decoration: line-through; font-weight: 600; }
    .discount-badge { background: #e74c3c; color: #fff; padding: 4px 10px; border-radius: 8px; font-size: 0.8rem; font-weight: 700; }

    .option-group { margin-bottom: 20px; }
    .option-label { font-weight: 700; font-size: 0.95rem; color: #1a1a2e; margin-bottom: 10px; display: block; }
    .option-btns { display: flex; gap: 10px; flex-wrap: wrap; }
    .opt-radio { display: none; }
    .opt-label { 
        border: 1.5px solid #e0e0e0; padding: 8px 16px; border-radius: 8px; font-size: 0.9rem; font-weight: 600;
        cursor: pointer; transition: all 0.2s; color: #636e72; background: #fafafa;
    }
    .opt-radio:checked + .opt-label { border-color: #fa4c06; background: rgba(250,76,6,0.05); color: #fa4c06; }

    .action-group { display: flex; gap: 15px; align-items: center; margin-top: 30px; }
    .qty-wrap { display: flex; border: 1.5px solid #e0e0e0; border-radius: 12px; overflow: hidden; background: #fff; height: 50px; }
    .qty-btn { width: 45px; background: #fafafa; border: none; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; color: #2d3436; }
    .qty-btn:hover { background: #e0e0e0; }
    .qty-input { width: 50px; border: none; text-align: center; font-weight: 700; font-size: 1rem; color: #1a1a2e; pointer-events: none; }
    
    .btn-add-cart { 
        flex: 1; background: linear-gradient(135deg, #fa4c06, #ff6a2e); color: #fff; border: none; border-radius: 12px;
        height: 50px; font-size: 1.05rem; font-weight: 700; font-family: 'Outfit', sans-serif; cursor: pointer;
        transition: all 0.3s; box-shadow: 0 6px 20px rgba(250,76,6,0.3); display: flex; align-items: center; justify-content: center; gap: 10px;
    }
    .btn-add-cart:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(250,76,6,0.4); }

    .btn-icon-action { width: 50px; height: 50px; border-radius: 12px; border: 1.5px solid #e0e0e0; background: #fff; color: #636e72; font-size: 1.2rem; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s; }
    .btn-icon-action:hover { border-color: #fa4c06; color: #fa4c06; background: rgba(250,76,6,0.05); }

    .tabs-wrap { margin-top: 40px; background: #fff; border-radius: 16px; border: 1px solid rgba(0,0,0,0.05); overflow: hidden; }
    .nav-tabs { border-bottom: 1px solid #f0f0f0; background: #fafafa; padding: 0 20px; }
    .nav-tabs .nav-item { margin-bottom: -1px; }
    .nav-tabs .nav-link { border: none; font-weight: 700; font-family: 'Outfit', sans-serif; padding: 20px 24px; color: #636e72; position: relative; background: transparent; }
    .nav-tabs .nav-link.active { color: #fa4c06; }
    .nav-tabs .nav-link.active::after { content:''; position:absolute; bottom:0; left:0; width:100%; height:3px; background:#fa4c06; border-radius: 3px 3px 0 0; }
    .tab-content { padding: 40px; color: #4a4a4a; line-height: 1.8; font-size: 0.95rem; }
    
    .related-products { margin-top: 60px; }
    .sec-title { font-weight: 800; font-size: 1.8rem; color: #1a1a2e; margin-bottom: 30px; text-align: center; position: relative; }
    .sec-title::after { content:''; width: 60px; height: 3px; background: #fa4c06; display: block; margin: 15px auto 0; border-radius: 3px; }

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
</style>
@endsection

@section('content')
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-box-open me-3" style="opacity:0.7;"></i>Product Details</h1>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('web.products.index') }}">Products</a></li>
                            <li class="breadcrumb-item active">{{ Str::limit($product->name, 20) }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="product-detail-wrap">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5">
                    <div class="product-gallery">
                        <img src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}" class="main-image" id="mainImage">
                        
                        <div class="thumb-gallery">
                            <div class="thumb-btn active" onclick="document.getElementById('mainImage').src = '{{ asset('storage/products/' . $product->image) }}'; updateThumbnails(this);">
                                <img src="{{ asset('storage/products/' . $product->image) }}" alt="thumb">
                            </div>
                            @if(count($product->images))
                                @foreach($product->images as $image)
                                    <div class="thumb-btn" onclick="document.getElementById('mainImage').src = '{{ $image->url }}'; updateThumbnails(this);">
                                        <img src="{{ $image->url }}" alt="thumb">
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="product-info-wrap">
                        @if($product->stock > 0)
                            <span class="stock-badge stock-in"><i class="fas fa-check-circle me-1"></i> In Stock</span>
                        @else
                            <span class="stock-badge stock-out"><i class="fas fa-times-circle me-1"></i> Out of Stock</span>
                        @endif

                        <h2 class="product-title">{{ $product->name }}</h2>
                        
                        <div class="product-meta">
                            <span><i class="fas fa-barcode me-1 text-muted"></i> Code: <strong>{{ $product->code }}</strong></span>
                            @if($product->category)
                                <span><i class="fas fa-folder me-1 text-muted"></i> Category: <strong>{{ $product->category->name }}</strong></span>
                            @endif
                            @if($product->brand)
                                <span><i class="fas fa-tag me-1 text-muted"></i> Brand: <strong>{{ $product->brand->name }}</strong></span>
                            @endif
                        </div>

                        <div class="product-price-wrap">
                            @if($product->discount_value > 0 && $product->discount_type)
                                <span class="price-main">৳{{ discountCal($product->price, $product->discount_type, $product->discount_value) }}</span>
                                <span class="price-old">৳{{ $product->price }}</span>
                                <span class="discount-badge">
                                    @if($product->discount_type == 'Taka') -৳{{ $product->discount_value }} @else -{{ $product->discount_value }}% @endif OFF
                                </span>
                            @else
                                <span class="price-main">৳{{ $product->price }}</span>
                            @endif
                        </div>

                        <div class="mb-4 text-muted" style="font-size:0.95rem; line-height:1.7;">
                            {{ Str::limit(strip_tags($product->description), 200) }}
                        </div>

                        <!-- Product Options Form -->
                        <form id="add-to-cart-form">
                            <!-- Size Options -->
                            @if($product->size)
                                @php $sizes = is_string($product->size) ? json_decode($product->size) : $product->size; @endphp
                                @if(is_array($sizes) && count($sizes) > 0)
                                    <div class="option-group">
                                        <span class="option-label">Select Size</span>
                                        <div class="option-btns">
                                            @foreach($sizes as $key => $size)
                                                <input type="radio" name="size" id="size_{{ $key }}" value="{{ $size }}" class="opt-radio" {{ $key == 0 ? 'checked' : '' }}>
                                                <label for="size_{{ $key }}" class="opt-label">{{ $size }}</label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endif

                            <!-- Color Options -->
                            @if($product->color)
                                @php $colors = is_string($product->color) ? json_decode($product->color) : $product->color; @endphp
                                @if(is_array($colors) && count($colors) > 0)
                                    <div class="option-group">
                                        <span class="option-label">Select Color</span>
                                        <div class="option-btns">
                                            @foreach($colors as $key => $color)
                                                <input type="radio" name="color" id="color_{{ $key }}" value="{{ $color }}" class="opt-radio" {{ $key == 0 ? 'checked' : '' }}>
                                                <label for="color_{{ $key }}" class="opt-label">{{ $color }}</label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endif

                            <div class="action-group">
                                <div class="qty-wrap">
                                    <button type="button" class="qty-btn" @click="decrement()">-</button>
                                    <input type="text" class="qty-input" :value="qty" readonly>
                                    <button type="button" class="qty-btn" @click="increment('{{ $product->stock }}')">+</button>
                                </div>
                                
                                <button type="button" @if(auth('web')->check()) @click="addToCart('{{ route('web.cart.add', $product->slug) }}')" @else onclick="window.location.href='{{ route('login') }}'" @endif class="btn-add-cart" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                    <i class="fas fa-shopping-cart"></i> 
                                    {{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                                </button>
                            </div>
                        </form>

                        <div class="d-flex gap-3 mt-4 pt-4 border-top">
                            <form action="{{ route('web.user.wishlist.add', $product->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-light rounded-pill border shadow-sm px-4 fw-bold" style="color:#e74c3c; font-size:0.9rem;">
                                    <i class="fas fa-heart me-2"></i> Add to Wishlist
                                </button>
                            </form>
                            <form action="{{ route('web.user.compare.add', $product->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-light rounded-pill border shadow-sm px-4 fw-bold" style="color:#3498db; font-size:0.9rem;">
                                    <i class="fas fa-exchange-alt me-2"></i> Compare
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Tabs Section -->
            <div class="tabs-wrap">
                <ul class="nav nav-tabs" id="productTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="desc-tab" data-bs-toggle="tab" data-bs-target="#desc" type="button" role="tab">Description</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="spec-tab" data-bs-toggle="tab" data-bs-target="#spec" type="button" role="tab">Specifications</button>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="desc" role="tabpanel">
                        {!! $product->description !!}
                    </div>
                    <div class="tab-pane fade" id="spec" role="tabpanel">
                        {!! $product->specification ?? '<p class="text-muted"><i class="fas fa-info-circle me-2"></i> No specific specifications provided for this product.</p>' !!}
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            @if(count($relatedProducts) > 0)
            <div class="related-products">
                <h3 class="sec-title">Riders Also Bought</h3>
                <div class="row g-4 justify-content-center">
                    @foreach($relatedProducts->take(4) as $related)
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
                                <div class="product-card-v2">
                                    <div class="pc-img-wrap">
                                        @if($related->stock > 0)
                                            <div class="pc-badge pc-badge-sale">In Stock</div>
                                        @else
                                            <div class="pc-badge pc-badge-stock">Sold Out</div>
                                        @endif

                                        @if($related->discount_value > 0)
                                            <div class="pc-discount-badge">
                                                @if($related->discount_type == 'Taka')
                                                    -৳{{ $related->discount_value }}
                                                @else
                                                    -{{ $related->discount_value }}%
                                                @endif
                                            </div>
                                        @endif

                                        @if(!empty($related->slug))
                                            <a href="{{ route('web.products.details', $related->slug) }}">
                                                <img src="{{ asset('storage/products/' . $related->image) }}" alt="{{ $related->name }}">
                                            </a>
                                        @else
                                            <img src="{{ asset('storage/products/' . $related->image) }}" alt="{{ $related->name }}">
                                        @endif
                                    </div>

                                    <div class="pc-body">
                                        <div class="pc-title">
                                            @if(!empty($related->slug))
                                                <a href="{{ route('web.products.details', $related->slug) }}">{{ $related->name }}</a>
                                            @else
                                                {{ $related->name }}
                                            @endif
                                        </div>

                                        <div class="pc-price">
                                            @if($related->discount_value > 0)
                                                <span class="current">৳{{ discountCal($related->price, $related->discount_type, $related->discount_value) }}</span>
                                                <span class="original">৳{{ $related->price }}</span>
                                            @else
                                                <span class="no-discount">৳{{ $related->price }}</span>
                                            @endif
                                        </div>

                                        <div class="pc-actions">
                                            <form action="{{ route('web.user.wishlist.add', $related->id) }}" method="POST" style="flex:1;">
                                                @csrf
                                                <button type="submit" class="btn-pc btn-pc-primary w-100" title="Add to Wishlist">
                                                    <i class="fas fa-heart"></i> Wishlist
                                                </button>
                                            </form>

                                            @if(!empty($related->slug))
                                                <a href="{{ route('web.products.details', $related->slug) }}" class="btn-pc btn-pc-outline">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </section>
@endsection

@push('_js')
<script>
    function updateThumbnails(element) {
        document.querySelectorAll('.thumb-btn').forEach(btn => btn.classList.remove('active'));
        element.classList.add('active');
    }
</script>
@endpush