@extends('layouts.website')

@section('_seo')
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="Bongshal | Login" />
    <meta property="og:site_name" content="Bongshal.com" />
    <meta property="og:description" content="Login to your Bongshal account 鈥?Bangladesh's #1 Motorcycle Parts Store" />
    <meta property="og:type" content="website" />
    <meta name="description" content="Login to Bongshal 鈥?Bangladesh's trusted online motorcycle parts & accessories store">
@endsection

@section('title') Login @endsection

@section('_css')
<style>
    /* 鈹€鈹€ Auth Page Layout 鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€ */
    .auth-page-wrapper {
        min-height: calc(100vh - 180px);
        display: flex;
        align-items: stretch;
        background: #f8f7f4;
    }

    /* Left branding panel */
    .auth-brand-panel {
        background: linear-gradient(145deg, #0a0a0f 0%, #1a0a00 40%, #2d1200 100%);
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px 50px;
        min-height: 500px;
    }

    .auth-brand-panel::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 30% 50%, rgba(250,76,6,0.18) 0%, transparent 65%);
    }

    .auth-brand-panel .brand-logo {
        height: 52px;
        
        margin-bottom: 36px;
        position: relative;
        z-index: 2;
    }

    .auth-brand-tagline {
        font-size: 2.4rem;
        font-weight: 800;
        color: #fff;
        line-height: 1.2;
        margin-bottom: 18px;
        position: relative;
        z-index: 2;
    }

    .auth-brand-tagline span {
        background: linear-gradient(90deg, #fa4c06, #ffb347);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .auth-brand-sub {
        font-size: 1rem;
        color: rgba(255,255,255,0.6);
        line-height: 1.7;
        margin-bottom: 40px;
        position: relative;
        z-index: 2;
    }

    .auth-brand-features {
        display: flex;
        flex-direction: column;
        gap: 16px;
        position: relative;
        z-index: 2;
    }

    .auth-brand-feature-item {
        display: flex;
        align-items: center;
        gap: 14px;
        color: rgba(255,255,255,0.7);
        font-size: 0.9rem;
    }

    .auth-feature-icon {
        width: 38px; height: 38px;
        background: rgba(250,76,6,0.15);
        border: 1px solid rgba(250,76,6,0.25);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: #fa4c06;
        flex-shrink: 0;
        font-size: 0.85rem;
    }

    .auth-bg-moto {
        position: absolute;
        bottom: -20px; right: -40px;
        font-size: 18rem;
        color: rgba(250,76,6,0.05);
        transform: rotate(-20deg);
        z-index: 1;
        pointer-events: none;
        line-height: 1;
    }

    /* Right form panel */
    .auth-form-panel {
        background: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px 50px;
    }

    .auth-form-header {
        margin-bottom: 36px;
    }

    .auth-form-header h2 {
        font-size: 1.9rem;
        font-weight: 800;
        color: #1a1a2e;
        margin-bottom: 8px;
    }

    .auth-form-header p {
        color: #636e72;
        font-size: 0.95rem;
    }

    /* Form fields */
    .field-wrap {
        margin-bottom: 20px;
    }

    .field-wrap label {
        display: block;
        font-size: 0.82rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #2d3436;
        margin-bottom: 8px;
    }

    .field-wrap .form-control {
        border: 1.5px solid #e0e0e0;
        border-radius: 12px;
        padding: 13px 18px;
        font-size: 0.95rem;
        font-family: 'Outfit', sans-serif;
        color: #2d3436;
        transition: all 0.3s ease;
        background: #fafafa;
    }

    .field-wrap .form-control:focus {
        border-color: #fa4c06;
        box-shadow: 0 0 0 3px rgba(250,76,6,0.1);
        background: #fff;
        outline: none;
    }

    .field-wrap .form-control.is-invalid {
        border-color: #e74c3c;
    }

    /* Password toggle wrapper */
    .password-field-wrap {
        position: relative;
    }

    .password-field-wrap .form-control {
        padding-right: 50px;
    }

    .password-toggle-btn {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #b2bec3;
        cursor: pointer;
        padding: 0;
        font-size: 1rem;
        transition: color 0.2s;
        z-index: 10;
    }

    .password-toggle-btn:hover { color: #fa4c06; }

    /* Submit button */
    .btn-auth-submit {
        width: 100%;
        background: linear-gradient(135deg, #fa4c06, #ff6a2e);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-size: 1rem;
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(250,76,6,0.3);
        margin-bottom: 16px;
    }

    .btn-auth-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(250,76,6,0.4);
    }

    .btn-auth-submit:active {
        transform: translateY(0);
    }

    /* Divider */
    .auth-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 20px 0;
        color: #b2bec3;
        font-size: 0.82rem;
    }

    .auth-divider::before,
    .auth-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e0e0e0;
    }

    .auth-footer-link {
        text-align: center;
        font-size: 0.9rem;
        color: #636e72;
    }

    .auth-footer-link a {
        color: #fa4c06;
        font-weight: 700;
        text-decoration: none;
    }

    .auth-footer-link a:hover {
        text-decoration: underline;
    }

    /* Remember + forgot row */
    .auth-remember-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.88rem;
        color: #636e72;
        margin-bottom: 24px;
    }

    .auth-remember-row .forgot-link {
        color: #fa4c06;
        text-decoration: none;
        font-weight: 600;
    }

    .auth-remember-row .forgot-link:hover {
        text-decoration: underline;
    }

    .custom-checkbox-label {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    .custom-checkbox-label input[type="checkbox"] {
        accent-color: #fa4c06;
        width: 16px; height: 16px;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .auth-brand-panel {
            padding: 40px 30px;
        }
        .auth-form-panel {
            padding: 40px 25px;
        }
        .auth-brand-tagline {
            font-size: 1.8rem;
        }
    }

    @media (max-width: 767px) {
        .auth-brand-panel {
            display: none;
        }
        .auth-form-panel {
            padding: 40px 20px;
        }
    }
</style>
@endsection

@section('content')
<div class="auth-page-wrapper">
    <div class="container-fluid p-0">
        <div class="row g-0 h-100">

            <!-- 鈹€鈹€鈹€ Left: Brand Panel 鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€ -->
            <div class="col-lg-5 auth-brand-panel d-none d-lg-flex flex-column justify-content-center">
                <h2 class="auth-brand-tagline">
                    Ride Smarter,<br>
                    <span>Shop Better</span>
                </h2>
                <p class="auth-brand-sub">
                    Access your Bongshal account to track orders, manage wishlist, and get exclusive member deals on motorcycle parts.
                </p>

                <div class="auth-brand-features">
                    <div class="auth-brand-feature-item">
                        <div class="auth-feature-icon"><i class="fa-solid fa-box-open"></i></div>
                        <div>
                            <strong style="color:#fff;display:block;margin-bottom:2px;">Track Your Orders</strong>
                            Real-time delivery updates in your dashboard
                        </div>
                    </div>
                    <div class="auth-brand-feature-item">
                        <div class="auth-feature-icon"><i class="fa-solid fa-tags"></i></div>
                        <div>
                            <strong style="color:#fff;display:block;margin-bottom:2px;">Member-Only Deals</strong>
                            Save up to 25% with exclusive logged-in offers
                        </div>
                    </div>
                    <div class="auth-brand-feature-item">
                        <div class="auth-feature-icon"><i class="fa-solid fa-heart"></i></div>
                        <div>
                            <strong style="color:#fff;display:block;margin-bottom:2px;">Save Your Wishlist</strong>
                            Never lose track of items you love
                        </div>
                    </div>
                </div>

                <div class="auth-bg-moto">
                    <i class="fa-solid fa-motorcycle"></i>
                </div>
            </div>

            <!-- 鈹€鈹€鈹€ Right: Login Form 鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€ -->
            <div class="col-lg-7 auth-form-panel">
                <div style="max-width: 460px; margin: 0 auto; width: 100%;">

                    <div class="auth-form-header">
                        <h2>Welcome Back!</h2>
                        <p>Sign in to access your Bongshal account and exclusive deals</p>
                    </div>

                    <form method="post" action="{{ route('login') }}">
                        @csrf

                        <div class="field-wrap">
                            <label for="username">Email or Phone Number</label>
                            <input type="text"
                                   id="username"
                                   class="form-control @error('email') is-invalid @enderror @error('mobile') is-invalid @enderror"
                                   name="username"
                                   value="{{ old('username') }}"
                                   placeholder="mail@example.com or 01700-000000"
                                   required
                                   autocomplete="username"
                                   autofocus>
                            @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                            @error('mobile')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="field-wrap">
                            <label for="password">Password</label>
                            <div class="password-field-wrap">
                                <input id="password"
                                       type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password"
                                       placeholder="Enter your password"
                                       required
                                       autocomplete="current-password">
                                <button type="button" class="password-toggle-btn" id="togglePassword" title="Show/Hide Password">
                                    <i class="fa-solid fa-eye" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="auth-remember-row">
                            <label class="custom-checkbox-label">
                                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                Remember me
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
                            @endif
                        </div>

                        <button type="submit" class="btn-auth-submit">
                            <i class="fa-solid fa-sign-in-alt me-2"></i> Sign In to My Account
                        </button>
                    </form>

                    <div class="auth-divider">or</div>

                    <div class="auth-footer-link">
                        New to Bongshal?
                        <a href="{{ route('register') }}">Create a free account <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>

                    <!-- Trust Badges -->
                    <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
                        <div style="display:flex;align-items:center;gap:6px;font-size:0.78rem;color:#95a5a6;">
                            <i class="fa-solid fa-shield-alt text-success"></i> SSL Secured
                        </div>
                        <div style="display:flex;align-items:center;gap:6px;font-size:0.78rem;color:#95a5a6;">
                            <i class="fa-solid fa-lock text-primary"></i> Privacy Protected
                        </div>
                        <div style="display:flex;align-items:center;gap:6px;font-size:0.78rem;color:#95a5a6;">
                            <i class="fa-solid fa-user-shield text-warning"></i> Safe Login
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('_js')
<script>
    // Password visibility toggle
    document.getElementById('togglePassword').addEventListener('click', function () {
        const pwd = document.getElementById('password');
        const icon = document.getElementById('togglePasswordIcon');
        if (pwd.type === 'password') {
            pwd.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            pwd.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
</script>
@endpush


