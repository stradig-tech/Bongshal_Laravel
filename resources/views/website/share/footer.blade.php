<!-- ============================================================
     Bongshal - Modern Structured Footer
     ============================================================ -->

<!-- Newsletter Section -->
<div class="newsletter-band">
    <div class="container">
        <h2>Join The Ride</h2>
        <p class="mb-4" style="font-size:1.1rem; opacity:0.9;">Sign up for exclusive gear drops, discounts, and news.</p>
        <form class="form-wrap" onsubmit="return false;">
            <input type="email" placeholder="Enter your email address..." required>
            <button type="submit">Subscribe</button>
        </form>
    </div>
</div>

<!-- Main Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="row gy-5 mb-5">
            
            <!-- Brand Column -->
            <div class="col-lg-4 col-md-12">
                <img src="{{ asset('Bongshal.jpeg') }}" alt="Bongshal" class="footer-logo">
                <p class="footer-description">
                    Premium motorcycle parts, riding gear, and accessories delivered fast across Bangladesh. Ride safe with authentic quality.
                </p>
                <div class="social-links">
                    @if(getSetting() && getSetting()->facebook)
                        <a href="{{ getSetting()->facebook }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if(getSetting() && getSetting()->instagram)
                        <a href="{{ getSetting()->instagram }}" target="_blank"><i class="fab fa-instagram"></i></a>
                    @endif
                    @if(getSetting() && getSetting()->youtube)
                        <a href="{{ getSetting()->youtube }}" target="_blank"><i class="fab fa-youtube"></i></a>
                    @endif
                    <a href="https://wa.me/8801700000000" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            
            <div class="col-lg-1 d-none d-lg-block"></div>

            <!-- Links Column 1 -->
            <div class="col-lg-2 col-md-4 col-6">
                <h4 class="footer-heading">Shop</h4>
                <ul class="footer-link-list">
                    <li><a href="{{ route('web.categories') }}">All Categories</a></li>
                    <li><a href="{{ route('web.products.index') }}">Helmets</a></li>
                    <li><a href="{{ route('web.products.index') }}">Riding Jackets</a></li>
                    <li><a href="{{ route('web.products.index') }}">Exhausts</a></li>
                    <li><a href="{{ route('web.products.index') }}">Accessories</a></li>
                </ul>
            </div>

            <!-- Links Column 2 -->
            <div class="col-lg-2 col-md-4 col-6">
                <h4 class="footer-heading">Support</h4>
                <ul class="footer-link-list">
                    <li><a href="{{ route('web.contactUs') }}">Contact Us</a></li>
                    <li><a href="#" data-bs-toggle="modal" data-bs-target="#orderTrack">Track Order</a></li>
                    <li><a href="#">Return Policy</a></li>
                    <li><a href="#">Shipping Info</a></li>
                    <li><a href="#">FAQs</a></li>
                </ul>
            </div>

            <!-- Contact Column -->
            <div class="col-lg-3 col-md-4 col-12">
                <h4 class="footer-heading">Get in Touch</h4>
                <ul class="footer-contact list-unstyled">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>{{ getSetting()->address ?? '123 Bongshal Road, Old Dhaka, 1100' }}</span>
                    </li>
                    <li>
                        <i class="fas fa-phone-alt"></i>
                        <span>{{ getSetting()->mobile ?? '+880 1711 000 000' }}<br>Support: 9 AM - 8 PM</span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>{{ getSetting()->email ?? 'support@bongshal.bd' }}</span>
                    </li>
                </ul>
            </div>

        </div>
    </div>

    <!-- Payment & Copyright Strip -->
    <div class="site-footer-bottom">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-6 text-center text-md-start">
                    <p class="copyright-text">&copy; {{ date('Y') }} Bongshal. All Rights Reserved. Built with <i class="fas fa-heart text-danger"></i> for Riders. | Developed by <a href="https://stradigtech.com/" target="_blank" style="color: blue; font-weight: bold; text-decoration: none;">StradigTech</a></p>
                </div>
                <div class="col-md-6">
                    <div class="payment-icons">
                        <div class="payment-icon"><span style="color:#e2136e;">bKash</span></div>
                        <div class="payment-icon"><span style="color:#f26522;">Nagad</span></div>
                        <div class="payment-icon"><span style="color:#8e44ad;">Rocket</span></div>
                        <div class="payment-icon"><span style="color:#1a1f71;">VISA</span></div>
                        <div class="payment-icon"><span style="color:#eb001b;">MasterCard</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Clean Mobile Nav Bottom -->
<nav class="mobile-app-nav d-lg-none">
    <a href="{{ route('web.home') }}" class="mob-nav-link {{ Request::routeIs('web.home') ? 'active' : '' }}">
        <i class="fas fa-home"></i> <span>Home</span>
    </a>
    <a href="{{ route('web.categories') }}" class="mob-nav-link {{ Request::routeIs('web.categories*') ? 'active' : '' }}">
        <i class="fas fa-layer-group"></i> <span>Categories</span>
    </a>
    <a href="#" onclick="openCart()" class="mob-nav-link">
        <i class="fa-solid fa-cart-shopping"></i> <span>Cart</span>
        <span class="mob-badge" id="cart-count-badge-mobile">@{{ cart_count_total || 0 }}</span>
    </a>
    <a href="{{ route('web.user.wishlist') }}" class="mob-nav-link {{ Request::routeIs('web.user.wishlist') ? 'active' : '' }}">
        <i class="far fa-heart"></i> <span>Wishlist</span>
        <span class="mob-badge">{{ $wishlist_count_total - 0 }}</span>
    </a>
    <a href="{{ auth('web')->check() ? route('web.user.profile') : route('login') }}" class="mob-nav-link {{ Request::routeIs('web.user*') && !Request::routeIs('web.user.wishlist') ? 'active' : '' }}">
        <i class="far fa-user"></i> <span>Account</span>
    </a>
</nav>

<!-- Clean Cart Sidebar -->
<div class="w3-ch-sideBar w3-bar-block w3-card-2 w3-animate-right" style="display:none; right:0; width: 340px; max-width: 100vw; background: #fff;" id="Cart">
    <div style="display:flex; flex-direction:column; height:100vh;">
        <!-- Header -->
        <div class="p-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid #f0f0f0;">
            <h5 class="mb-0 fw-bold d-flex align-items-center gap-2"><i class="fa-solid fa-cart-shopping" style="color:var(--color-brand)"></i> Your Cart</h5>
            <button onclick="closeCart()" style="background:none; border:none; border-radius:50%; width:30px; height:30px; display:flex; align-items:center; justify-content:center; background:#f5f5f5;">
                <i class="fas fa-times" style="font-size:12px;"></i>
            </button>
        </div>
        
        <!-- Cart Items List (Vue) -->
        <div style="flex:1; overflow-y:auto; overflow-x:hidden;">
            <template v-if="cart_count_total > 0">
                <div v-for="(cart, index) in cart_content" :key="index" class="d-flex position-relative border-bottom p-3">
                    <div style="width: 70px; height: 70px; background: #f8f8f8; border-radius: 8px; overflow: hidden; flex-shrink: 0;">
                        <img :src="'/storage/products/' + cart.options.image" style="width:100%; height:100%; object-fit:cover;" :alt="cart.name">
                    </div>
                    <div class="ps-3 flex-grow-1">
                        <h6 class="mb-1" style="font-size: 0.9rem; font-weight: 700; color: #111; line-height: 1.3;">@{{ cart.name }}</h6>
                        <div v-if="cart.options.product_color || cart.options.product_size" style="font-size: 0.75rem; color: #888; margin-bottom: 4px;">
                            <span v-if="cart.options.product_color">@{{ cart.options.product_color }}</span>
                            <span v-if="cart.options.product_size && cart.options.product_color"> | </span>
                            <span v-if="cart.options.product_size">@{{ cart.options.product_size }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span style="font-weight: 800; color: var(--color-brand); font-size: 0.9rem;">৳@{{ cart.price }} <small class="text-muted fw-normal">x @{{ cart.qty }}</small></span>
                        </div>
                    </div>
                    <button @click="removeCart(cart.rowId)" style="position: absolute; right: 15px; top: 15px; border:none; background:none; color: #dc3545; padding: 5px;">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </template>
            <template v-else>
                <div class="d-flex flex-column align-items-center justify-content-center h-100 p-4 text-center">
                    <div style="width: 80px; height: 80px; background: #f5f5f5; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                        <i class="fa-solid fa-cart-shopping" style="font-size: 2rem; color: #ccc;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Cart is Empty</h5>
                    <p class="text-muted" style="font-size: 0.9rem;">Looks like you haven't added any gear yet.</p>
                    <a href="{{ route('web.products.index') }}" class="btn btn-dark mt-3 px-4 rounded-pill">Start Shopping</a>
                </div>
            </template>
        </div>

        <!-- Checkout Bottom -->
        <template v-if="cart_count_total > 0">
            <div class="p-3" style="background:#f9f9f9; border-top:1px solid #eaeaea;">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted" style="font-size:0.9rem;">Subtotal</span>
                    <span class="fw-bold">৳@{{ subtotal_amount }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                    <span class="text-muted" style="font-size:0.9rem;">Discount</span>
                    <span class="text-success fw-bold">-৳@{{ total_discount_amount }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0 fw-bold">Total</h5>
                    <h4 class="mb-0 fw-bold" style="color:var(--color-brand)">৳@{{ total_amount }}</h4>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('web.checkout.index') }}" class="btn btn-dark w-100 rounded-pill" style="font-weight:700; background:var(--color-brand); border-color:var(--color-brand);">Checkout</a>
                </div>
            </div>
        </template>
    </div>
</div>

<!-- Quick View Modal wrapper -->
<div class="modal fade lg-modal" id="quickview" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius:12px;overflow:hidden;">
            <button type="button" class="btn-close position-absolute bg-white p-2" data-bs-dismiss="modal" aria-label="Close" style="right:15px;top:15px;z-index:9;border-radius:50%;box-shadow:0 2px 10px rgba(0,0,0,0.1);"></button>
            <div class="modal-body p-0">
                <div class="quick_view_wrap"></div>
            </div>
        </div>
    </div>
</div>

<a id="back2Top" class="top-scroll shadow" title="Back to top" href="#" style="background:var(--color-brand);border-radius:50%;color:#fff;bottom:80px;"><i class="fas fa-chevron-up"></i></a>

<form method="post" id="delete-form" class="d-none">@csrf @method('delete')</form>
<form method="post" id="cancel-order-form" class="d-none">@csrf</form>

<!-- Order Track Modal -->
<div class="modal fade" id="orderTrack" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px;border:none;">
            <div class="modal-body p-4 p-md-5">
                <button type="button" class="btn-close position-absolute" data-bs-dismiss="modal" style="right:20px;top:20px;"></button>
                <div class="text-center mb-4">
                    <div style="width:60px;height:60px;background:rgba(250,76,6,0.1);color:var(--color-brand);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 15px;font-size:1.5rem;">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h3 style="font-weight:800;color:#111;font-family:'Outfit',sans-serif;">Track Order</h3>
                    <p class="text-muted" style="font-size:0.9rem;">Enter your Order ID below to track its status.</p>
                </div>
                <form method="post" action="{{ route('web.orders.trackCheck') }}">
                    @csrf
                    <div class="mb-3">
                        <input type="text" class="form-control px-4 py-3 bg-light border-0" name="order_number" placeholder="Order ID (e.g. BNG-2024-00001)" required style="border-radius:8px;font-family:'Outfit',sans-serif;">
                    </div>
                    <button type="submit" class="btn w-100 py-3" style="background:#111;color:#fff;font-weight:700;border-radius:8px;letter-spacing:1px;">
                        Locate Package <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
