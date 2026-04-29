@extends('layouts.website')

@section('_seo')
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="Bongshal | Create Account" />
    <meta property="og:site_name" content="Bongshal.com" />
    <meta property="og:description" content="Join Bongshal 鈥?Bangladesh's #1 motorcycle parts & accessories marketplace" />
    <meta property="og:type" content="website" />
    <meta name="description" content="Create your Bongshal account and get access to exclusive deals on motorcycle parts">
@endsection

@section('title') Register @endsection

@section('_css')
<style>
    .auth-page-wrapper {
        min-height: calc(100vh - 180px);
        display: flex;
        align-items: stretch;
        background: #f8f7f4;
    }

    /* Left branding panel */
    .auth-brand-panel {
        background: linear-gradient(145deg, #0a0a0f 0%, #001a00 40%, #002e00 100%);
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
        background: radial-gradient(ellipse at 30% 50%, rgba(34,193,80,0.12) 0%, transparent 65%);
    }

    .auth-brand-panel .brand-logo {
        height: 52px;
        
        margin-bottom: 36px;
        position: relative;
        z-index: 2;
    }

    .auth-brand-tagline {
        font-size: 2.2rem;
        font-weight: 800;
        color: #fff;
        line-height: 1.2;
        margin-bottom: 16px;
        position: relative;
        z-index: 2;
    }

    .auth-brand-tagline span {
        background: linear-gradient(90deg, #fa4c06, #ffb347);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .auth-brand-sub {
        font-size: 0.95rem;
        color: rgba(255,255,255,0.6);
        line-height: 1.7;
        margin-bottom: 36px;
        position: relative;
        z-index: 2;
    }

    .auth-perks {
        display: flex;
        flex-direction: column;
        gap: 14px;
        position: relative;
        z-index: 2;
    }

    .auth-perk-chip {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 50px;
        padding: 9px 16px;
        font-size: 0.87rem;
        color: rgba(255,255,255,0.75);
    }

    .auth-perk-chip i {
        color: #fa4c06;
        width: 16px;
    }

    .auth-bg-moto {
        position: absolute;
        bottom: -30px; right: -50px;
        font-size: 20rem;
        color: rgba(250,76,6,0.04);
        transform: rotate(-15deg);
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
        padding: 50px 50px;
        overflow-y: auto;
    }

    .auth-form-header {
        margin-bottom: 28px;
    }

    .auth-form-header h2 {
        font-size: 1.8rem;
        font-weight: 800;
        color: #1a1a2e;
        margin-bottom: 6px;
    }

    .auth-form-header p {
        color: #636e72;
        font-size: 0.92rem;
    }

    .field-wrap {
        margin-bottom: 18px;
    }

    .field-wrap label {
        display: block;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #2d3436;
        margin-bottom: 7px;
    }

    .field-wrap .form-control {
        border: 1.5px solid #e0e0e0;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 0.93rem;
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

    .password-field-wrap {
        position: relative;
    }

    .password-field-wrap .form-control {
        padding-right: 50px;
    }

    .password-toggle-btn {
        position: absolute;
        right: 14px;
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
        margin-top: 6px;
    }

    .btn-auth-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(250,76,6,0.4);
    }

    .auth-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 18px 0;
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
        font-size: 0.88rem;
        color: #636e72;
    }

    .auth-footer-link a {
        color: #fa4c06;
        font-weight: 700;
        text-decoration: none;
    }

    .auth-footer-link a:hover { text-decoration: underline; }

    .terms-note {
        font-size: 0.78rem;
        color: #95a5a6;
        text-align: center;
        margin-top: 14px;
        line-height: 1.6;
    }

    .terms-note a {
        color: #fa4c06;
        text-decoration: none;
    }

    @media (max-width: 991px) {
        .auth-brand-panel { padding: 40px 30px; }
        .auth-form-panel { padding: 40px 25px; }
        .auth-brand-tagline { font-size: 1.7rem; }
    }

    @media (max-width: 767px) {
        .auth-brand-panel { display: none; }
        .auth-form-panel { padding: 35px 20px; }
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
                    Join the<br>
                    <span>Rider Community</span>
                </h2>
                <p class="auth-brand-sub">
                    Create your free account today and get access to 10,000+ motorcycle parts, exclusive deals, and fast delivery across Bangladesh.
                </p>

                <div class="auth-perks">
                    <div class="auth-perk-chip">
                        <i class="fa-solid fa-gift"></i> Welcome bonus on first order
                    </div>
                    <div class="auth-perk-chip">
                        <i class="fa-solid fa-star"></i> Earn loyalty points on every purchase
                    </div>
                    <div class="auth-perk-chip">
                        <i class="fa-solid fa-bell"></i> Price drop & restock alerts
                    </div>
                    <div class="auth-perk-chip">
                        <i class="fa-solid fa-history"></i> Full order history & easy returns
                    </div>
                </div>

                <div class="auth-bg-moto">
                    <i class="fa-solid fa-motorcycle"></i>
                </div>
            </div>

            <!-- 鈹€鈹€鈹€ Right: Register Form 鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€鈹€ -->
            <div class="col-lg-7 auth-form-panel">
                <div style="max-width: 500px; margin: 0 auto; width: 100%;">

                    <div class="auth-form-header">
                        <h2>Create Your Account</h2>
                        <p>Fill in your details below to get started - it only takes 30 seconds!</p>
                    </div>

                    <form method="post" action="{{ route('register') }}">
                        @csrf

                        <div class="field-wrap">
                            <label for="name">Full Name</label>
                            <input id="name" type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Arif Hossain"
                                   required
                                   autocomplete="name"
                                   autofocus>
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="field-wrap">
                            <label for="email">Email Address</label>
                            <input id="email" type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="mail@example.com"
                                   autocomplete="email">
                            @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="field-wrap">
                            <label for="mobile">Mobile Number</label>
                            <input id="mobile" type="tel"
                                   class="form-control @error('mobile') is-invalid @enderror"
                                   name="mobile"
                                   value="{{ old('mobile') }}"
                                   placeholder="01700-000000"
                                   autocomplete="tel">
                            @error('mobile')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="field-wrap mb-0">
                                    <label for="password">Password</label>
                                    <div class="password-field-wrap">
                                        <input id="password" type="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               name="password"
                                               placeholder="Min. 8 characters"
                                               required
                                               autocomplete="new-password">
                                        <button type="button" class="password-toggle-btn" id="togglePassword" title="Show/Hide">
                                            <i class="fa-solid fa-eye" id="togglePasswordIcon"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="field-wrap mb-0">
                                    <label for="password_confirmation">Confirm Password</label>
                                    <div class="password-field-wrap">
                                        <input id="password_confirmation" type="password"
                                               class="form-control"
                                               name="password_confirmation"
                                               placeholder="Re-enter password"
                                               required
                                               autocomplete="new-password">
                                        <button type="button" class="password-toggle-btn" id="toggleConfirmPassword" title="Show/Hide">
                                            <i class="fa-solid fa-eye" id="toggleConfirmIcon"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-auth-submit mt-4">
                            <i class="fa-solid fa-user-plus me-2"></i> Create My Account
                        </button>
                    </form>

                    <div class="terms-note">
                        By registering you agree to Bongshal's
                        <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                    </div>

                    <div class="auth-divider mt-3">or</div>

                    <div class="auth-footer-link">
                        Already have an account?
                        <a href="{{ route('login') }}">Sign in <i class="fas fa-arrow-right ms-1"></i></a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('_js')
<script>
    // Password toggle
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

    document.getElementById('toggleConfirmPassword').addEventListener('click', function () {
        const pwd = document.getElementById('password_confirmation');
        const icon = document.getElementById('toggleConfirmIcon');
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


