

<!-- Top Announcement Bar -->
@if(!empty($welcome_text) && count($welcome_text) > 0)
    <div id="announcementCarousel" class="carousel slide top-announcement-bar" data-bs-ride="carousel" data-bs-interval="4000">
        <div class="carousel-inner text-center">
            @foreach($welcome_text as $index => $text)
                <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                    <div class="d-flex justify-content-center align-items-center gap-2">
                        <i class="fas fa-bolt" style="color:var(--color-brand);"></i>
                        <span>{{ $text->content }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<!-- Main Header -->
<header class="site-header" id="siteHeader">
    <div class="container pb-2 pt-3 py-lg-3">
        <!-- Native Grid Layout -->
        <div class="row align-items-center">
            
            <!-- Left: Mobile Menu & Logo -->
            <div class="col-5 col-lg-3 d-flex align-items-center gap-3 pe-0">
                <button class="btn-mobile-menu d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenuOffcanvas">
                    <i class="fas fa-bars"></i>
                </button>
                <a class="brand-logo" href="{{ route('web.home') }}">
                    <img src="{{ asset('Bongshal.jpeg') }}" alt="Bongshal Logo">
                </a>
            </div>

            <!-- Center: Search Bar -->
            <div class="col-12 col-lg-6 order-3 order-lg-2 mt-3 mt-lg-0">
                <form action="{{ route('web.products.index') }}" class="search-wrapper">
                    <select name="category_id" class="form-select category-select d-none d-md-block">
                        <option value="" selected>All Categories</option>
                        @foreach(getCategories() as $category)
                            <option value="{{ $category->id }}" {{ request()->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="text" class="form-control search-input" name="keyword" value="{{ request()->keyword }}" placeholder="Search helmets, parts, accessories...">
                    <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <!-- Right: Account, Wishlist, Cart -->
            <div class="col-7 col-lg-3 order-2 order-lg-3">
                <div class="header-icons-wrap">
                    
                    @if(auth('web')->check())
                        <div class="dropdown d-none d-lg-block">
                            <a class="header-icon-link dropdown-toggle" href="#" data-bs-toggle="dropdown" style="border:none;background:none;">
                                <i class="far fa-user"></i>
                                <span class="text-label">{{ explode(' ', auth('web')->user()->name)[0] }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow mt-3 p-2" style="border-radius: 12px; min-width: 200px;">
                                <li><a class="dropdown-item py-2 fw-semibold" href="{{ route('web.user.profile') }}">Dashboard</a></li>
                                <li><a class="dropdown-item py-2 fw-semibold" href="{{ route('web.user.orders') }}">My Orders</a></li>
                                <li><hr class="dropdown-divider my-2"></li>
                                <li>
                                    <a class="dropdown-item text-danger py-2 fw-semibold" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Log Out
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="header-icon-link d-none d-lg-flex">
                            <i class="far fa-user"></i>
                            <span class="text-label">Sign In</span>
                        </a>
                    @endif

                    <a href="{{ route('web.user.wishlist') }}" class="header-icon-link">
                        <i class="far fa-heart"></i>
                        <span class="counter-badge">{{ $wishlist_count_total - 0 }}</span>
                    </a>

                    <a href="#" onclick="openCart()" class="header-icon-link me-lg-2">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span class="counter-badge" id="cart-count-badge" v-text="cart_count_total" v-cloak>0</span>
                        <span class="text-label d-none d-lg-block">Cart</span>
                    </a>

                </div>
            </div>

        </div>
    </div>
</header>

<!-- Desktop Primary Nav Strip -->
<div class="primary-nav-strip d-none d-lg-block">
    <div class="container">
        <ul class="nav justify-content-center">
            <li class="nav-item"><a class="nav-link {{ Request::routeIs('web.home') ? 'active' : '' }}" href="{{ route('web.home') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link {{ Request::routeIs('web.categories') ? 'active' : '' }}" href="{{ route('web.categories') }}">Categories</a></li>
            <li class="nav-item"><a class="nav-link {{ Request::routeIs('web.products.*') ? 'active' : '' }}" href="{{ route('web.products.index') }}">Shop All Gears</a></li>
            <li class="nav-item"><a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#orderTrack">Track Order</a></li>
            <li class="nav-item"><a class="nav-link {{ Request::routeIs('web.contactUs') ? 'active' : '' }}" href="{{ route('web.contactUs') }}">Contact</a></li>
        </ul>
    </div>
</div>

<!-- Mobile Offcanvas Menu -->
<div class="offcanvas offcanvas-start offcanvas-custom" tabindex="-1" id="mobileMenuOffcanvas">
    <div class="offcanvas-header d-flex justify-content-between align-items-center">
        <img src="{{ asset('Bongshal.jpeg') }}" alt="Bongshal Logo" style="height: 35px;">
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas"></button>
    </div>
    
    <div class="offcanvas-body p-0">
        <!-- Auth Section -->
        <div class="bg-light p-4 mb-2">
            @if(auth('web')->check())
                <h6 class="fw-bold mb-1">Hello, {{ explode(' ', auth('web')->user()->name)[0] }}!</h6>
                <p class="small text-muted mb-3">Welcome to your dashboard.</p>
                <div class="d-flex gap-2">
                    <a href="{{ route('web.user.profile') }}" class="btn btn-dark btn-sm w-100 rounded-pill">Profile</a>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-outline-danger btn-sm w-100 rounded-pill">Log Out</a>
                </div>
            @else
                <h6 class="fw-bold mb-3">Welcome to Bongshal</h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-dark btn-sm w-100 rounded-pill">Log In</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-dark btn-sm w-100 rounded-pill">Register</a>
                </div>
            @endif
        </div>

        <!-- Menu Links -->
        <div class="d-flex flex-column">
            <a class="offcanvas-nav-link" href="{{ route('web.home') }}"><i class="fas fa-home"></i> Home</a>
            <a class="offcanvas-nav-link" href="{{ route('web.categories') }}"><i class="fas fa-layer-group"></i> Browse Categories</a>
            <a class="offcanvas-nav-link" href="{{ route('web.products.index') }}"><i class="fas fa-motorcycle"></i> Shop All Parts</a>
            <a class="offcanvas-nav-link" href="#" data-bs-toggle="modal" data-bs-target="#orderTrack" onclick="bootstrap.Offcanvas.getInstance(document.getElementById('mobileMenuOffcanvas')).hide();"><i class="fas fa-map-marker-alt"></i> Track Order</a>
            <a class="offcanvas-nav-link" href="{{ route('web.contactUs') }}"><i class="fas fa-headset"></i> Support & Contact</a>
        </div>
    </div>
</div>

<script>
    // Header shadow on scroll
    window.addEventListener('scroll', function() {
        if(window.scrollY > 10){
            document.getElementById('siteHeader').classList.add('scrolled');
        } else {
            document.getElementById('siteHeader').classList.remove('scrolled');
        }
    });

    // Unified cart badge updater
    function updateCartUI(count, total) {
        const badges = document.querySelectorAll('span[id^="cart-count-badge"]');
        badges.forEach(badge => badge.textContent = count);
    }
</script>