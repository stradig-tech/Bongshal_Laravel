@extends('layouts.website')

@section('title')
    Home
@endsection

@section('_seo')
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="Hajjshops | Home" />
    <meta property="og:site_name" content="Hajjshops.com" />
    <meta property="og:description" content="{{ getSetting()->title ?? 'à¦¬à¦¾à¦‚à¦²à¦¾à¦¦à§‡à¦¶à§‡à¦° à¦¬à¦¿à¦¶à§�à¦¬à¦¸à§�à¦¤ à¦…à¦¨à¦²à¦¾à¦‡à¦¨ à¦¶à¦ª à¥?à¦¸à¦¾à¦°à¦¾à¦¦à§‡à¦¶à§‡ à¦•à§�à¦¯à¦¾à¦?à¦…à¦¨ à¦¡à§‡à¦²à¦¿à¦­à¦¾à¦°à¦¿ (à§ªà§® à¦¥à§‡à¦•à§‡ à§­à§¨ à¦˜à¦£à§�à¦Ÿà¦¾à¦° à¦®à¦§à§�à¦¯à§?à¦¨à¦¿à¦¶à§�à¦šà¦¿à¦?à¦¡à§‡à¦²à¦¿à¦­à¦¾à¦°à¦¿)' }}" />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="{{ asset('logo.png') }}" />
    <meta name="author" content="Rashiqul Rony">
    <meta name="description" content="{{ getSetting()->title ?? 'à¦¬à¦¾à¦‚à¦²à¦¾à¦¦à§‡à¦¶à§‡à¦° à¦¬à¦¿à¦¶à§�à¦¬à¦¸à§�à¦¤ à¦…à¦¨à¦²à¦¾à¦‡à¦¨ à¦¶à¦ª à¥?à¦¸à¦¾à¦°à¦¾à¦¦à§‡à¦¶à§‡ à¦•à§�à¦¯à¦¾à¦?à¦…à¦¨ à¦¡à§‡à¦²à¦¿à¦­à¦¾à¦°à¦¿ (à§ªà§® à¦¥à§‡à¦•à§‡ à§­à§¨ à¦˜à¦£à§�à¦Ÿà¦¾à¦° à¦®à¦§à§�à¦¯à§?à¦¨à¦¿à¦¶à§�à¦šà¦¿à¦?à¦¡à§‡à¦²à¦¿à¦­à¦¾à¦°à¦¿)' }}">
    <meta name="keywords" content="Hajj, Shops, HajjShop.Com, à¦¬à¦¾à¦‚à¦²à¦¾à¦¦à§‡à¦¶à§‡à¦° à¦¬à¦¿à¦¶à§�à¦¬à¦¸à§�à¦¤ à¦…à¦¨à¦²à¦¾à¦‡à¦¨ à¦¶à¦ª, à¦¸à¦¾à¦°à¦¾à¦¦à§‡à¦¶à§‡ à¦•à§�à¦¯à¦¾à¦?à¦…à¦¨ à¦¡à§‡à¦²à¦¿à¦­à¦¾à¦°à¦¿ (à§ªà§® à¦¥à§‡à¦•à§‡ à§­à§¨ à¦˜à¦£à§�à¦Ÿà¦¾à¦° à¦®à¦§à§�à¦¯à§?à¦¨à¦¿à¦¶à§�à¦šà¦¿à¦?à¦¡à§‡à¦²à¦¿à¦­à¦¾à¦°à¦¿), à¦¸à¦ à¦¿à¦• à¦®à§‚à¦²à§�à¦? à¦¨à¦¿à¦°à¦¾à¦ªà¦¦ à¦ªà§‡à¦®à§‡à¦¨à§�à¦? à¦¡à§‡à¦²à¦¿à¦­à¦¾à¦°à§€, à§¨à§ª/à§?à¦•à¦¾à¦¸à§�à¦Ÿà¦®à¦¾à¦° à¦•à§‡à§Ÿà¦¾à¦? à¦¹à¦œà§�à¦œ à¦¸à¦¾à¦®à¦—à§�à¦°à§€">
@endsection

@section('_css')
    <style>
        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #2d3436 0%, #000000 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 2rem;
            letter-spacing: -1px;
        }

        .product-card-premium {
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.05);
            transition: var(--transition-smooth);
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card-premium:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .product-image-wrap {
            position: relative;
            overflow: hidden;
            height: 240px;
            background: #f8f9fa;
        }

        .product-card-premium:hover .card-img-top {
            transform: scale(1.1);
        }

        .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: var(--transition-smooth);
        }

        .premium-actions {
            position: absolute;
            right: 15px;
            top: 15px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            opacity: 0;
            transform: translateX(20px);
            transition: var(--transition-smooth);
            z-index: 10;
        }

        .product-card-premium:hover .premium-actions {
            opacity: 1;
            transform: translateX(0);
        }

        .action-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            color: #2d3436;
            transition: var(--transition-smooth);
            border: none;
        }

        .action-btn:hover {
            background: var(--primary);
            color: white;
            transform: scale(1.1);
        }

        .premium-badge {
            position: absolute;
            left: 15px;
            top: 15px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            z-index: 5;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .badge-hot { background: linear-gradient(135deg, #ff416c, #ff4b2b); color: white; }
        .badge-new { background: linear-gradient(135deg, #2193b0, #6dd5ed); color: white; }

        .product-info-premium {
            padding: 20px;
            text-align: center;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-name-premium {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d3436;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .price-premium {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--primary);
        }

        .old-price-premium {
            font-size: 0.9rem;
            color: #b2bec3;
            text-decoration: line-through;
            margin-left: 8px;
        }

        .btn-add-cart-premium {
            margin-top: 15px;
            width: 100%;
            border-radius: 12px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
    </style>
@endsection



@section('content')

@include('website.share.user-custom-feature')
<!-- Title-slider -->
@if(!empty($sliders))
    <div class="home-slider margin-bottom-0 shadow-lg">
        @foreach($sliders as $slider)
            <a href="{{ $slider->link ?? 'categories' }}">
                <div data-background-image="{{ asset('storage/sliders/' . $slider->image) }}" 
                     class="item" 
                     style="cursor: pointer; position: relative; background-image: url('{{ asset('storage/sliders/' . $slider->image) }}'); background-size: cover; background-position: center;">
                    <div class="overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(90deg, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.4) 60%, rgba(0,0,0,0) 100%); z-index: 1;"></div>
                    <div class="container" style="position: relative; z-index: 2;">
                        <div class="row">
                            <div class="col-md-7 col-lg-6">
                                <div class="home-slider-container py-5">
                                    <div class="home-slider-desc">
                                        <div class="home-slider-title mb-4">
                                            <h1 class="display-3 fw-bold mb-3" style="color: #ffffff; line-height: 1.1;">{{ $slider->title }}</h1>
                                            <p class="lead mb-4" style="color: #e2e8f0; font-size: 1.25rem;">{{ $slider->sub_title }}</p>
                                            <div class="glass-card d-inline-block px-4 py-2 mb-4">
                                                <span class="text-uppercase fw-bold small text-primary tracking-wider">{{ $slider->description }}</span>
                                            </div>
                                            <div class="mt-2">
                                                <span class="btn btn-premium px-5 py-3">Shop Now</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endif



<!-- Featured Categories Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Shop by Category</h2>
            <p class="text-muted">Find exactly what you're looking for</p>
        </div>
        <div class="row g-4 justify-content-center">
            @if(!empty($top_categories))
                @foreach($top_categories as $category)
                    <div class="col-xl-2 col-lg-3 col-md-4 col-6">
                        <a href="{{ route('web.categories.products', $category->slug) }}" class="text-decoration-none">
                            <div class="glass-card p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                                <div class="category-icon-wrap mb-3" style="transition: var(--transition-smooth);">
                                    <img src="{{ asset('storage/categories/' . $category->image) }}" 
                                         class="img-fluid rounded-circle shadow-sm" 
                                         alt="{{ $category->name }}"
                                         style="width: 70px; height: 70px; object-fit: cover; border: 2px solid white;">
                                </div>
                                <h6 class="fw-bold text-dark mb-1 small">{{ $category->name }}</h6>
                                <span class="badge bg-light text-muted fw-normal">View All</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>
<!-- Featured Categories Section End -->





   
    <!-- New Arrival Section -->
    @if(!empty($new_arrival_products))
<section >
    <div class="container">
        <div class="row justify-content-center">
            @foreach($new_arrival_products->take(4) as $product)
                <div class="col-6 col-md-3 mb-4">
                    <div class="product-card-premium">
                        <!-- Badge -->
                        @if($product->stock > 0)
                            <div class="premium-badge badge-new shadow-sm">New</div>
                        @else
                            <div class="premium-badge bg-secondary shadow-sm text-white">Out of Stock</div>
                        @endif

                        <!-- Image Section -->
                        <div class="product-image-wrap">
                            @if(!empty($product->slug))
                                <a href="{{ route('web.products.details', $product->slug) }}">
                                    <img class="card-img-top"
                                        src="{{ asset('storage/products/' . $product->image) }}"
                                        alt="{{ $product->name }}">
                                </a>
                            @else
                                <img class="card-img-top"
                                    src="{{ asset('storage/products/' . $product->image) }}"
                                    alt="{{ $product->name }}">
                            @endif

                            <!-- Floating Actions -->
                            <div class="premium-actions">
                                <form id="wishlist-form-{{ $product->id }}-new" action="{{ route('web.user.wishlist.add', $product->id) }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                                <button type="button" onclick="document.getElementById('wishlist-form-{{ $product->id }}-new').submit();" class="action-btn" title="Add to Wishlist">
                                    <i class="fas fa-heart text-danger"></i>
                                </button>
                                
                                @if (!empty($product->slug))
                                    <button type="button" onclick="productQuckView('{{ route('web.products.quickView', $product->slug) }}')" class="action-btn" title="Quick View">
                                        <i class="fas fa-eye text-primary"></i>
                                    </button>
                                @endif

                                <form action="{{ route('web.user.compare.add', $product->id) }}" method="POST" class="m-0 p-0">
                                    @csrf
                                    <button type="submit" class="action-btn" title="Compare">
                                        <i class="fas fa-exchange-alt text-info"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Info Section -->
                        <div class="product-info-premium">
                            <div>
                                <h6 class="product-name-premium">{{ $product->name }}</h6>
                                <div class="price-wrap">
                                    @if($product->discount_value > 0)
                                        <span class="price-premium">Tk. {{ discountCal($product->price, $product->discount_type, $product->discount_value) }}</span>
                                        <span class="old-price-premium">Tk. {{ $product->price }}</span>
                                    @else
                                        <span class="price-premium">Tk. {{ $product->price }}</span>
                                    @endif
                                </div>
                            </div>

                            @if (!empty($product->slug) && $product->stock > 0)
                                @if(auth('web')->check())
                                    <button type="button" @click="addToCart('{{ route('web.cart.add', $product->slug) }}')" class="btn btn-premium btn-add-cart-premium">
                                        <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-premium btn-add-cart-premium">
                                        <i class="fas fa-sign-in-alt me-2"></i> Login to Buy
                                    </a>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Hot Deals Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Hot Deals</h2>
            <p class="text-muted">Limited time offers you don't want to miss</p>
        </div>

        <!-- Carousel -->
        <div id="hotDealsCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @if(!empty($new_arrival_products))
                    @php
                        $hotChunks = $new_arrival_products->shuffle()->chunk(4);
                    @endphp
                    @foreach($hotChunks as $index => $chunk)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <div class="row g-4">
                                @foreach($chunk as $product)
                                    <div class="col-xl-3 col-lg-4 col-md-6 col-6">
                                        <div class="product-card-premium">
                                            <div class="premium-badge badge-hot shadow-sm">Hot Deal</div>
                                            
                                            <div class="product-image-wrap">
                                                @if(!empty($product->slug))
                                                    <a href="{{ route('web.products.details', $product->slug) }}">
                                                        <img src="{{ asset('storage/products/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                                                    </a>
                                                @else
                                                    <img src="{{ asset('storage/products/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                                                @endif

                                                <div class="premium-actions">
                                                    <form id="wishlist-form-{{ $product->id }}-hot-{{ $index }}" action="{{ route('web.user.wishlist.add', $product->id) }}" method="POST" style="display: none;">
                                                        @csrf
                                                    </form>
                                                    <button type="button" onclick="document.getElementById('wishlist-form-{{ $product->id }}-hot-{{ $index }}').submit();" class="action-btn">
                                                        <i class="fas fa-heart text-danger"></i>
                                                    </button>
                                                    
                                                    @if (!empty($product->slug))
                                                        <button type="button" onclick="productQuckView('{{ route('web.products.quickView', $product->slug) }}')" class="action-btn">
                                                            <i class="fas fa-eye text-primary"></i>
                                                        </button>
                                                    @endif

                                                    <form action="{{ route('web.user.compare.add', $product->id) }}" method="POST" class="m-0 p-0">
                                                        @csrf
                                                        <button type="submit" class="action-btn">
                                                            <i class="fas fa-exchange-alt text-info"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="product-info-premium">
                                                <div>
                                                    <h6 class="product-name-premium text-truncate">{{ $product->name }}</h6>
                                                    <div class="price-wrap">
                                                        @if($product->discount_value > 0)
                                                            <span class="price-premium">Tk. {{ discountCal($product->price, $product->discount_type, $product->discount_value) }}</span>
                                                            <span class="old-price-premium">Tk. {{ $product->price }}</span>
                                                        @else
                                                            <span class="price-premium">Tk. {{ $product->price }}</span>
                                                        @endif
                                                    </div>
                                                </div>

                                                @if (!empty($product->slug) && $product->stock > 0)
                                                    @if(auth('web')->check())
                                                        <button type="button" @click="addToCart('{{ route('web.cart.add', $product->slug) }}')" class="btn btn-premium btn-add-cart-premium">
                                                            <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                                                        </button>
                                                    @else
                                                        <a href="{{ route('login') }}" class="btn btn-premium btn-add-cart-premium">
                                                            Login to Buy
                                                        </a>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <!-- Carousel Controls -->
            @if(isset($hotChunks) && $hotChunks->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#hotDealsCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#hotDealsCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            @endif
        </div>
        
        <div class="text-center mt-5">
            <a href="{{ route('web.products.index') }}" class="btn btn-premium px-5 py-3 shadow-lg">
                Explore All Deals <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>
<!-- Hot Deals Section End -->

<!-- Hot Deals Section End -->

<!--card visually section -->


@if(!empty($new_arrival_products) && !empty($feature_categories))
    <div class="container my-5 d-none">
        <div class="row align-items-start">

            {{-- LEFT: New Product --}}
            <div class="col-md-6">
                
                @foreach($new_arrival_products->take(1) as $product)
                    <div class="card border-0 shadow-sm position-relative"
                        style="transition: 0.3s ease;">
                        <div class="position-absolute top-0 start-0 ms-2 mt-2 bg-info text-white px-2 py-1 rounded z-1">
                            <small class="fw-bold text-uppercase">
                                {{ $product->stock > 0 ? 'Staff Pick' : 'Out of Stock' }}
                            </small>
                        </div>

                        <a href="{{ route('web.products.details', $product->slug) }}">
                            <img class="card-img-top"
                                src="{{ asset('storage/products/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                style="height: 300px; object-fit: cover;">
                        </a>

                        <div class="card-body">
                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
                                <h6 class="fw-semibold mb-0">{{ $product->name }}</h6>
                                <a href="{{ route('web.products.details', $product->slug) }}" class="btn px-4 py-2 fw-semibold w-100 text-center" style="background-color:#fa4c06; color:white; white-space: nowrap; max-width: 150px;">
                                    SHOP NOW
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

            {{-- RIGHT: Featured Products --}}
            <div class="col-md-6">
                
                @foreach($feature_categories->take(1) as $category)
                    <div class="row">
                        @foreach($category->products->take(2) as $product)

                            <div class="col-md-6 mb-4">
                                <div class="card border-0 shadow-sm position-relative"
                                    style="height: 100%; transition: 0.3s ease;">
                                    <div class="position-absolute top-0 start-0 ms-2 mt-2 bg-info text-white px-2 py-1 rounded z-1">
                                        <small class="fw-bold text-uppercase">
                                            {{ $product->stock > 0 ? 'Staff Pick' : 'Out of Stock' }}
                                        </small>
                                    </div>

                                    @if (!empty($product->slug))
                                        <a href="{{ route('web.products.details', $product->slug) }}">
                                            <img class="card-img-top"
                                                src="{{ asset('storage/products/' . $product->image) }}"
                                                alt="{{ $product->name }}"
                                                style="height: 200px; object-fit: cover;">
                                        </a>
                                    @endif

                                    <div class="card-body text-center">
                                        {{-- Product Name --}}
                                        <h6 class="fw-semibold mb-2 text-truncate" title="{{ $product->name }}">
                                            <a href="{{ route('web.products.details', $product->slug) }}" class="text-dark text-decoration-none">
                                                {{ $product->name }}
                                            </a>
                                        </h6>

                                        {{-- Price Section --}}
                                        <div>
                                            @if($product->discount_value > 0)
                                                <div class="mb-1">
                                                    <span class="fw-bold fs-5 text-danger">
                                                        Tk. {{ discountCal($product->price, $product->discount_type, $product->discount_value) }}
                                                    </span>
                                                    <span class="text-muted text-decoration-line-through small">
                                                        Tk. {{ $product->price }}
                                                    </span>
                                                </div>
                                                <span class="badge bg-danger">
                                                    Save {{ $product->discount_type === 'Taka' ? $product->discount_value . ' Tk' : $product->discount_value . '%' }}
                                                </span>
                                            @else
                                                <div class="mb-2 fw-bold fs-5 text-dark">Tk. {{ $product->price }}</div>
                                            @endif
                                        </div>

                                        {{-- Shipping --}}
                                        <div class="d-flex align-items-center justify-content-center small mt-2">
                                            <i class="fas fa-shipping-fast text-dark me-1"></i> Free Shipping
                                        </div>

                                        {{-- Rating --}}
                                        <div class="mt-1">
                                            @php $rating = $product->rating - 4; @endphp
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if($i <= $rating)
                                                    <i class="fas fa-star text-warning"></i>
                                                @else
                                                    <i class="far fa-star text-muted"></i>
                                                @endif
                                            @endfor
                                            <span class="small text-muted">({{ number_format($rating, 1) }}/5)</span>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        @endforeach
                    </div>
                @endforeach

            </div>
        </div>
    </div>
@endif

<!-- Brand Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Trusted Brands</h2>
            <p class="text-muted">Quality products from names you know</p>
        </div>
        
        <div id="brandCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @if(!empty($brands))
                    @php
                        $brandChunks = $brands->chunk(6);
                    @endphp
                    @foreach($brandChunks as $index => $chunk)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <div class="d-flex justify-content-center align-items-center gap-5 flex-wrap py-4">
                                @foreach($chunk as $brand)
                                    <div class="brand-item" style="transition: var(--transition-smooth);">
                                        <div class="glass-card p-3 d-flex align-items-center justify-content-center" style="width: 140px; height: 80px;">
                                            <img src="{{ asset('storage/brands/' . $brand->image) }}" 
                                                 alt="{{ $brand->name }}" 
                                                 class="img-fluid" 
                                                 style="max-height: 50px; opacity: 0.7; transition: var(--transition-smooth);"
                                                 onmouseover="this.style.opacity='1'"
                                                 onmouseout="this.style.opacity='0.7'">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <!-- Controls -->
            @if(isset($brandChunks) && $brandChunks->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#brandCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#brandCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            @endif
        </div>
    </div>
</section>


    <!-- Categories Section -->
    @if(!empty($feature_categories))
        @foreach($feature_categories as $key => $category)
            <section class="{{ $key % 2 == 0 ? 'middle' : 'gray' }} py-5">
                <div class="container">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h2 class="section-title mb-0">{{ $category->name }}</h2>
                        <a href="{{ route('web.categories.products', $category->slug) }}" class="btn btn-premium btn-sm">
                            View All <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>

                    <!-- Carousel for Category Products -->
                    <div id="carouselCategory{{ $key }}" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @php
                                $chunks = $category->products->chunk(4);
                            @endphp
                            @foreach($chunks as $chunkIndex => $productChunk)
                                <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                                    <div class="row g-4">
                                        @foreach($productChunk as $product)
                                            <div class="col-xl-3 col-lg-3 col-md-6 col-6">
                                                <div class="product-card-premium">
                                                    <!-- Badge -->
                                                    @if($product->stock > 0)
                                                        <div class="premium-badge badge-new shadow-sm">Hot</div>
                                                    @else
                                                        <div class="premium-badge bg-secondary shadow-sm text-white">Out</div>
                                                    @endif

                                                    <!-- Image Section -->
                                                    <div class="product-image-wrap">
                                                        @if(!empty($product->slug))
                                                            <a href="{{ route('web.products.details', $product->slug) }}">
                                                                <img class="card-img-top" src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}">
                                                            </a>
                                                        @else
                                                            <img class="card-img-top" src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}">
                                                        @endif

                                                        <!-- Floating Actions -->
                                                        <div class="premium-actions">
                                                            <form id="wishlist-form-{{ $product->id }}-cat-{{ $key }}" action="{{ route('web.user.wishlist.add', $product->id) }}" method="POST" style="display: none;">
                                                                @csrf
                                                            </form>
                                                            <button type="button" onclick="document.getElementById('wishlist-form-{{ $product->id }}-cat-{{ $key }}').submit();" class="action-btn">
                                                                <i class="fas fa-heart text-danger"></i>
                                                            </button>
                                                            
                                                            @if (!empty($product->slug))
                                                                <button type="button" onclick="productQuckView('{{ route('web.products.quickView', $product->slug) }}')" class="action-btn">
                                                                    <i class="fas fa-eye text-primary"></i>
                                                                </button>
                                                            @endif

                                                            <form action="{{ route('web.user.compare.add', $product->id) }}" method="POST" class="m-0 p-0">
                                                                @csrf
                                                                <button type="submit" class="action-btn">
                                                                    <i class="fas fa-exchange-alt text-info"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>

                                                    <!-- Info Section -->
                                                    <div class="product-info-premium">
                                                        <div>
                                                            <h6 class="product-name-premium">{{ $product->name }}</h6>
                                                            <div class="price-wrap">
                                                                @if($product->discount_value > 0)
                                                                    <span class="price-premium">Tk. {{ discountCal($product->price, $product->discount_type, $product->discount_value) }}</span>
                                                                    <span class="old-price-premium">Tk. {{ $product->price }}</span>
                                                                @else
                                                                    <span class="price-premium">Tk. {{ $product->price }}</span>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        @if (!empty($product->slug) && $product->stock > 0)
                                                            @if(auth('web')->check())
                                                                <button type="button" @click="addToCart('{{ route('web.cart.add', $product->slug) }}')" class="btn btn-premium btn-add-cart-premium">
                                                                    <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                                                                </button>
                                                            @else
                                                                <a href="{{ route('login') }}" class="btn btn-premium btn-add-cart-premium">
                                                                    Login
                                                                </a>
                                                            @endif
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!-- Carousel Controls -->
                        @if($chunks->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselCategory{{ $key }}" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselCategory{{ $key }}" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        @endif
                    </div>
                </div>
            </section>
        @endforeach
    @endif

    @if(!empty($all_products))
    <section class="gray py-5">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h2 class="section-title mb-0">All Products</h2>
                <a href="{{ route('web.products.index') }}" class="btn btn-premium btn-sm">
                    View All <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>

            <!-- Carousel for All Products -->
            <div id="carouselAllProducts" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @php
                        $chunks = $all_products->chunk(4);
                    @endphp
                    @foreach($chunks as $chunkIndex => $productChunk)
                        <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                            <div class="row g-4">
                                @foreach($productChunk as $product)
                                    <div class="col-xl-3 col-lg-3 col-md-6 col-6">
                                        <div class="product-card-premium">
                                            <!-- Badge -->
                                            @if($product->stock > 0)
                                                <div class="premium-badge badge-new shadow-sm">Hot</div>
                                            @else
                                                <div class="premium-badge bg-secondary shadow-sm text-white">Out</div>
                                            @endif

                                            <!-- Image Section -->
                                            <div class="product-image-wrap">
                                                @if(!empty($product->slug))
                                                    <a href="{{ route('web.products.details', $product->slug) }}">
                                                        <img class="card-img-top" src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}">
                                                    </a>
                                                @else
                                                    <img class="card-img-top" src="{{ asset('storage/products/' . $product->image) }}" alt="{{ $product->name }}">
                                                @endif

                                                <!-- Floating Actions -->
                                                <div class="premium-actions">
                                                    <form id="wishlist-form-{{ $product->id }}-all" action="{{ route('web.user.wishlist.add', $product->id) }}" method="POST" style="display: none;">
                                                        @csrf
                                                    </form>
                                                    <button type="button" onclick="document.getElementById('wishlist-form-{{ $product->id }}-all').submit();" class="action-btn">
                                                        <i class="fas fa-heart text-danger"></i>
                                                    </button>
                                                    
                                                    @if (!empty($product->slug))
                                                        <button type="button" onclick="productQuckView('{{ route('web.products.quickView', $product->slug) }}')" class="action-btn">
                                                            <i class="fas fa-eye text-primary"></i>
                                                        </button>
                                                    @endif

                                                    <form action="{{ route('web.user.compare.add', $product->id) }}" method="POST" class="m-0 p-0">
                                                        @csrf
                                                        <button type="submit" class="action-btn">
                                                            <i class="fas fa-exchange-alt text-info"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                            <!-- Info Section -->
                                            <div class="product-info-premium">
                                                <div>
                                                    <h6 class="product-name-premium text-truncate">{{ $product->name }}</h6>
                                                    <div class="price-wrap">
                                                        @if($product->discount_value > 0)
                                                            <span class="price-premium">Tk. {{ discountCal($product->price, $product->discount_type, $product->discount_value) }}</span>
                                                            <span class="old-price-premium">Tk. {{ $product->price }}</span>
                                                        @else
                                                            <span class="price-premium">Tk. {{ $product->price }}</span>
                                                        @endif
                                                    </div>
                                                </div>

                                                @if (!empty($product->slug) && $product->stock > 0)
                                                    @if(auth('web')->check())
                                                        <button type="button" @click="addToCart('{{ route('web.cart.add', $product->slug) }}')" class="btn btn-premium btn-add-cart-premium">
                                                            <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                                                        </button>
                                                    @else
                                                        <a href="{{ route('login') }}" class="btn btn-premium btn-add-cart-premium">
                                                            Login
                                                        </a>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                <!-- Carousel Controls -->
                @if($chunks->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselAllProducts" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselAllProducts" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                @endif
            </div>
        </div>
    </section>
    @endif

{{-- â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•?     WHY CHOOSE US â€?Feature Highlights
â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•?--}}
<section class="py-5" style="background: linear-gradient(135deg, #0a0a0f 0%, #1a0a00 50%, #0a0a0f 100%); position: relative; overflow: hidden;">
    <!-- Decorative background circles -->
    <div style="position:absolute;top:-80px;left:-80px;width:300px;height:300px;background:radial-gradient(circle,rgba(250,76,6,0.1),transparent);border-radius:50%;pointer-events:none;"></div>
    <div style="position:absolute;bottom:-80px;right:-40px;width:350px;height:350px;background:radial-gradient(circle,rgba(250,76,6,0.08),transparent);border-radius:50%;pointer-events:none;"></div>

    <div class="container" style="position:relative;z-index:2;">
        <div class="text-center mb-5">
            <span style="background:rgba(250,76,6,0.15);border:1px solid rgba(250,76,6,0.3);color:#fa4c06;font-size:0.78rem;font-weight:700;text-transform:uppercase;letter-spacing:2px;padding:6px 18px;border-radius:50px;">Why Bongshal?</span>
            <h2 class="mt-3 fw-800 text-white" style="font-size:2.2rem;font-weight:800;">
                Bangladesh's Most Trusted <br>Motorcycle Parts Store
            </h2>
            <p class="text-white" style="opacity:0.55;max-width:560px;margin:0 auto;font-size:0.95rem;">We're built for riders, by riders. Everything we do is to make your riding experience better.</p>
        </div>

        <div class="row g-4">
            <!-- Feature 1 -->
            <div class="col-lg-3 col-md-6">
                <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:32px 24px;text-align:center;transition:all 0.4s ease;cursor:default;" class="feature-card-why">
                    <div style="width:68px;height:68px;background:linear-gradient(135deg,#fa4c06,#ff6a2e);border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 8px 20px rgba(250,76,6,0.3);">
                        <i class="fas fa-certificate text-white" style="font-size:1.6rem;"></i>
                    </div>
                    <h5 class="text-white fw-700" style="font-weight:700;margin-bottom:10px;">100% Genuine Parts</h5>
                    <p style="color:rgba(255,255,255,0.5);font-size:0.87rem;line-height:1.7;margin:0;">Every product is sourced directly from manufacturers. No counterfeits, ever.</p>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="col-lg-3 col-md-6">
                <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:32px 24px;text-align:center;transition:all 0.4s ease;cursor:default;" class="feature-card-why">
                    <div style="width:68px;height:68px;background:linear-gradient(135deg,#2193b0,#6dd5ed);border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 8px 20px rgba(33,147,176,0.3);">
                        <i class="fas fa-shipping-fast text-white" style="font-size:1.6rem;"></i>
                    </div>
                    <h5 class="text-white fw-700" style="font-weight:700;margin-bottom:10px;">Express Delivery</h5>
                    <p style="color:rgba(255,255,255,0.5);font-size:0.87rem;line-height:1.7;margin:0;">Same-day dispatch in Dhaka. 2-3 days delivery to all 64 districts.</p>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="col-lg-3 col-md-6">
                <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:32px 24px;text-align:center;transition:all 0.4s ease;cursor:default;" class="feature-card-why">
                    <div style="width:68px;height:68px;background:linear-gradient(135deg,#56ab2f,#a8e063);border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 8px 20px rgba(86,171,47,0.3);">
                        <i class="fas fa-shield-alt text-white" style="font-size:1.6rem;"></i>
                    </div>
                    <h5 class="text-white fw-700" style="font-weight:700;margin-bottom:10px;">Secure Payments</h5>
                    <p style="color:rgba(255,255,255,0.5);font-size:0.87rem;line-height:1.7;margin:0;">bKash, Nagad, Rocket, card payments + Cash on Delivery â€?all secured.</p>
                </div>
            </div>

            <!-- Feature 4 -->
            <div class="col-lg-3 col-md-6">
                <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:32px 24px;text-align:center;transition:all 0.4s ease;cursor:default;" class="feature-card-why">
                    <div style="width:68px;height:68px;background:linear-gradient(135deg,#f7971e,#ffd200);border-radius:18px;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 8px 20px rgba(247,151,30,0.3);">
                        <i class="fas fa-headset text-white" style="font-size:1.6rem;"></i>
                    </div>
                    <h5 class="text-white fw-700" style="font-weight:700;margin-bottom:10px;">24/7 Support</h5>
                    <p style="color:rgba(255,255,255,0.5);font-size:0.87rem;line-height:1.7;margin:0;">Our expert team is always ready to help with any product or order queries.</p>
                </div>
            </div>
        </div>
    </div>

    <style>
        .feature-card-why:hover {
            background: rgba(250,76,6,0.06) !important;
            border-color: rgba(250,76,6,0.3) !important;
            transform: translateY(-8px);
        }
    </style>
</section>

{{-- â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•?     STATS COUNTER
â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•?--}}
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3">
                <div class="p-3">
                    <div class="stat-number" style="font-size:3rem;font-weight:900;color:#fa4c06;line-height:1;" data-target="50000">0</div>
                    <div class="mt-1" style="font-size:1.5rem;font-weight:900;color:#fa4c06;line-height:1;">+</div>
                    <p class="mt-2 mb-0 fw-600" style="font-size:0.9rem;color:#636e72;font-weight:600;">Happy Customers</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3">
                    <div class="stat-number" style="font-size:3rem;font-weight:900;color:#2193b0;line-height:1;" data-target="10000">0</div>
                    <div class="mt-1" style="font-size:1.5rem;font-weight:900;color:#2193b0;line-height:1;">+</div>
                    <p class="mt-2 mb-0 fw-600" style="font-size:0.9rem;color:#636e72;font-weight:600;">Products Listed</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3">
                    <div class="stat-number" style="font-size:3rem;font-weight:900;color:#56ab2f;line-height:1;" data-target="64">0</div>
                    <div class="mt-1" style="font-size:1.5rem;font-weight:900;color:#56ab2f;line-height:1;">Districts</div>
                    <p class="mt-2 mb-0 fw-600" style="font-size:0.9rem;color:#636e72;font-weight:600;">We Deliver To</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3">
                    <div class="stat-number" style="font-size:3rem;font-weight:900;color:#f7971e;line-height:1;" data-target="98">0</div>
                    <div class="mt-1" style="font-size:1.5rem;font-weight:900;color:#f7971e;line-height:1;">%</div>
                    <p class="mt-2 mb-0 fw-600" style="font-size:0.9rem;color:#636e72;font-weight:600;">Satisfaction Rate</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•?     TESTIMONIALS
â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•�â•?--}}
<section class="py-5" style="background:#f8f7f4;">
    <div class="container">
        <div class="text-center mb-5">
            <span style="background:rgba(250,76,6,0.1);border:1px solid rgba(250,76,6,0.25);color:#fa4c06;font-size:0.78rem;font-weight:700;text-transform:uppercase;letter-spacing:2px;padding:6px 18px;border-radius:50px;">Customer Reviews</span>
            <h2 class="mt-3 fw-800" style="font-size:2rem;font-weight:800;color:#1a1a2e;">
                What Our Riders Say
            </h2>
            <p class="text-muted" style="font-size:0.92rem;">Real feedback from real riders across Bangladesh</p>
        </div>

        <div class="row g-4">
            <!-- Testimonial 1 -->
            <div class="col-lg-4 col-md-6">
                <div style="background:#fff;border-radius:20px;padding:28px;box-shadow:0 4px 20px rgba(0,0,0,0.06);border:1px solid rgba(0,0,0,0.04);height:100%;transition:all 0.3s ease;" class="testi-card">
                    <div class="mb-3">
                        @for($s=1;$s<=5;$s++)
                            <i class="fas fa-star text-warning" style="font-size:0.85rem;"></i>
                        @endfor
                    </div>
                    <p style="color:#555;font-size:0.92rem;line-height:1.8;margin-bottom:20px;">"I've been buying bike parts from Bongshal for over a year. Their helmet selection is amazing and delivery is always on time. Highly recommend!"</p>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:44px;height:44px;background:linear-gradient(135deg,#fa4c06,#ff6a2e);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1rem;flex-shrink:0;">R</div>
                        <div>
                            <div style="font-weight:700;font-size:0.9rem;color:#1a1a2e;">Rafiq Islam</div>
                            <div style="font-size:0.78rem;color:#95a5a6;">Yamaha FZ Rider, Dhaka</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="col-lg-4 col-md-6">
                <div style="background:#fff;border-radius:20px;padding:28px;box-shadow:0 4px 20px rgba(0,0,0,0.06);border:1px solid rgba(0,0,0,0.04);height:100%;transition:all 0.3s ease;" class="testi-card">
                    <div class="mb-3">
                        @for($s=1;$s<=5;$s++)
                            <i class="fas fa-star text-warning" style="font-size:0.85rem;"></i>
                        @endfor
                    </div>
                    <p style="color:#555;font-size:0.92rem;line-height:1.8;margin-bottom:20px;">"Ordered engine oil filter and piston rings for my CB Shine. Got them in 2 days and the quality is 100% genuine. Price is really competitive too."</p>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:44px;height:44px;background:linear-gradient(135deg,#2193b0,#6dd5ed);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1rem;flex-shrink:0;">K</div>
                        <div>
                            <div style="font-weight:700;font-size:0.9rem;color:#1a1a2e;">Karim Uddin</div>
                            <div style="font-size:0.78rem;color:#95a5a6;">Honda CB Rider, Chittagong</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="col-lg-4 col-md-6">
                <div style="background:#fff;border-radius:20px;padding:28px;box-shadow:0 4px 20px rgba(0,0,0,0.06);border:1px solid rgba(0,0,0,0.04);height:100%;transition:all 0.3s ease;" class="testi-card">
                    <div class="mb-3">
                        @for($s=1;$s<=4;$s++)
                            <i class="fas fa-star text-warning" style="font-size:0.85rem;"></i>
                        @endfor
                        <i class="fas fa-star-half-alt text-warning" style="font-size:0.85rem;"></i>
                    </div>
                    <p style="color:#555;font-size:0.92rem;line-height:1.8;margin-bottom:20px;">"Best motorcycle accessories platform in Bangladesh. Customer support helped me find the exact tyre size for my bike. Will definitely order again!"</p>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:44px;height:44px;background:linear-gradient(135deg,#56ab2f,#a8e063);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1rem;flex-shrink:0;">S</div>
                        <div>
                            <div style="font-weight:700;font-size:0.9rem;color:#1a1a2e;">Shafiqul Hassan</div>
                            <div style="font-size:0.78rem;color:#95a5a6;">KTM Duke Rider, Sylhet</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Strip -->
        <div class="text-center mt-5">
            <div style="background:linear-gradient(135deg,#fa4c06,#ff6a2e);border-radius:20px;padding:40px;max-width:700px;margin:0 auto;">
                <h3 class="text-white fw-800 mb-2" style="font-weight:800;">Ready to Gear Up?</h3>
                <p class="text-white mb-4" style="opacity:0.85;font-size:0.95rem;">Join 50,000+ riders who trust Bongshal for their motorcycle needs</p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="{{ route('web.products.index') }}" style="background:#fff;color:#fa4c06;font-weight:700;border-radius:50px;padding:12px 32px;text-decoration:none;font-size:0.92rem;transition:all 0.3s;">
                        <i class="fas fa-bag-shopping me-2"></i> Shop Now
                    </a>
                    <a href="{{ route('register') }}" style="background:rgba(255,255,255,0.15);color:#fff;font-weight:700;border-radius:50px;padding:12px 32px;text-decoration:none;font-size:0.92rem;border:1px solid rgba(255,255,255,0.3);transition:all 0.3s;">
                        <i class="fas fa-user-plus me-2"></i> Create Account
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .testi-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.1) !important;
        }
    </style>
</section>

@push('_js')
<script>
// â”€â”€ Animated Counter â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
(function() {
    const counters = document.querySelectorAll('.stat-number');
    if (!counters.length) return;

    const animateCounter = (el) => {
        const target = parseInt(el.getAttribute('data-target'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;

        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            el.textContent = Math.floor(current).toLocaleString();
        }, 16);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => observer.observe(counter));
})();
</script>
@endpush

@endsection
