@extends('layouts.website')

@section('title') Reset Password @endsection

@section('_css')
<style>
    .reset-wrap {
        min-height: 60vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(180deg, #f8f7f4 0%, #fff 100%);
        padding: 60px 0;
    }
    .reset-card {
        background: #fff;
        border-radius: 20px;
        padding: 50px 40px;
        box-shadow: 0 8px 40px rgba(0,0,0,0.06);
        border: 1px solid rgba(0,0,0,0.04);
        max-width: 480px;
        margin: 0 auto;
    }
    .reset-icon-wrap {
        width: 70px; height: 70px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fa4c06, #ff6a2e);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px;
        box-shadow: 0 6px 20px rgba(250,76,6,0.3);
    }
    .reset-icon-wrap i { color: #fff; font-size: 1.5rem; }
    .reset-card h2 { font-weight: 800; color: #1a1a2e; font-size: 1.5rem; margin-bottom: 6px; text-align: center; }
    .reset-card .subtitle { color: #95a5a6; font-size: 0.88rem; text-align: center; margin-bottom: 28px; }
    .reset-card .form-label {
        font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #2d3436;
    }
    .reset-card .form-control {
        border: 1.5px solid #e0e0e0; border-radius: 12px; padding: 12px 16px;
        font-size: 0.92rem; font-family: 'Outfit', sans-serif; transition: all 0.3s; background: #fafafa;
    }
    .reset-card .form-control:focus { border-color: #fa4c06; box-shadow: 0 0 0 3px rgba(250,76,6,0.1); background: #fff; }
    .btn-reset {
        width: 100%; background: linear-gradient(135deg, #fa4c06, #ff6a2e); color: #fff; border: none;
        border-radius: 12px; padding: 14px; font-size: 1rem; font-weight: 700; font-family: 'Outfit', sans-serif;
        cursor: pointer; transition: all 0.3s; box-shadow: 0 6px 20px rgba(250,76,6,0.3); margin-top: 8px;
    }
    .btn-reset:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(250,76,6,0.4); }
    .back-link { display: block; text-align: center; margin-top: 16px; color: #636e72; font-size: 0.85rem; text-decoration: none; }
    .back-link:hover { color: #fa4c06; }
</style>
@endsection

@section('content')
    <div class="reset-wrap">
        <div class="container">
            <div class="reset-card">
                <div class="reset-icon-wrap">
                    <i class="fas fa-key"></i>
                </div>
                <h2>Forgot Password?</h2>
                <p class="subtitle">Enter your email and we'll send you a reset link</p>

                @if (session('status'))
                    <div style="background:rgba(39,174,96,0.1);border:1px solid rgba(39,174,96,0.2);border-radius:12px;padding:12px;color:#27ae60;font-size:0.88rem;margin-bottom:16px;text-align:center;">
                        <i class="fas fa-check-circle me-1"></i> {{ session('status') }}
                    </div>
                @endif

                <form method="post" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email Address *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}" placeholder="your@email.com" required autofocus>
                        @error('email') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                    </div>

                    <button type="submit" class="btn-reset">
                        <i class="fas fa-paper-plane me-2"></i> Send Reset Link
                    </button>
                </form>

                <a href="{{ route('login') }}" class="back-link">
                    <i class="fas fa-arrow-left me-1"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
@endsection
