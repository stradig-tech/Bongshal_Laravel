

<div class="user-sidebar">
    <div class="user-sidebar-header">
        <div class="user-avatar-wrap" style="width:80px; height:80px; border-radius:50%; overflow:hidden; border:3px solid rgba(250,76,6,0.4); margin: 0 auto 12px;">
            <img src="{{ asset(auth('web')->user()->image ? 'storage/' . auth('web')->user()->image : 'assets/website/img/team-1.jpg') }}"
                 alt="{{ auth('web')->user()->name }}"
                 style="width:100%; height:100%; object-fit:cover;">
        </div>
        <h5 style="color:#fff; font-weight:700; margin-bottom:4px;">{{ auth('web')->user()->name }}</h5>
        <p style="color:rgba(255,255,255,0.6); font-size:0.8rem; margin:0;"><i class="fa-solid fa-envelope me-1"></i> {{ auth('web')->user()->email }}</p>
        @if(auth('web')->user()->mobile)
            <p style="color:rgba(255,255,255,0.6); font-size:0.8rem; margin:4px 0 0;"><i class="fa-solid fa-phone me-1"></i> {{ auth('web')->user()->mobile }}</p>
        @endif
        @if(auth('web')->user()->role == 'Agent')
            <div class="mt-2 d-inline-block" style="background:rgba(250,76,6,0.2);color:#fa4c06;padding:3px 12px;border-radius:20px;font-size:0.75rem;font-weight:700;">
                <i class="fa-solid fa-star me-1"></i> Agent · {{ auth('web')->user()->point }} pts
            </div>
        @endif
    </div>

    <div class="user-sidebar-nav">
        <div class="nav-label" style="padding:10px 20px 6px; font-size:0.7rem; font-weight:700; color:#b2bec3; text-transform:uppercase;">Dashboard</div>
        <a href="{{ route('web.user.orders') }}" class="{{ Request::routeIs('web.user.orders*') ? 'active-link' : '' }}">
            <i class="fa-solid fa-cart-shopping"></i> My Orders
        </a>
        <a href="{{ route('web.user.wishlist') }}" class="{{ Request::routeIs('web.user.wishlist*') ? 'active-link' : '' }}">
            <i class="fa-solid fa-heart"></i> Wishlist
        </a>
        <a href="{{ route('web.user.profile') }}" class="{{ Request::routeIs('web.user.profile') ? 'active-link' : '' }}">
            <i class="fa-solid fa-user-gear"></i> Profile Info
        </a>
        <a href="{{ route('web.user.user_addresses.index') }}" class="{{ Request::routeIs('web.user.user_addresses*') ? 'active-link' : '' }}">
            <i class="fa-solid fa-location-dot"></i> Addresses
        </a>
        @if(auth('web')->user()->role == 'Agent')
            <a href="{{ route('web.user.pointHistory') }}" class="{{ Request::routeIs('web.user.pointHistory*') ? 'active-link' : '' }}">
                <i class="fa-solid fa-coins"></i> Point History
            </a>
        @endif

        <a href="javascript:void(0)" onclick="document.getElementById('logout-form').submit();" class="logout-link" style="border-top:1px solid #f0f0f0; color:#e74c3c;">
            <i class="fa-solid fa-right-from-bracket"></i> Log Out
        </a>
    </div>
</div>

<form method="post" action="{{ route('logout') }}" id="logout-form">
    @csrf
</form>
