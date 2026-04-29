@extends('layouts.website')

@section('title') Verify Email @endsection

@section('_css')
<style>
    .verify-wrap {
        min-height: 60vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(180deg, #f8f7f4 0%, #fff 100%);
        padding: 60px 0;
    }
    .verify-card {
        background: #fff;
        border-radius: 20px;
        padding: 50px 40px;
        box-shadow: 0 8px 40px rgba(0,0,0,0.06);
        border: 1px solid rgba(0,0,0,0.04);
        text-align: center;
        max-width: 520px;
        margin: 0 auto;
    }
    .verify-icon-wrap {
        width: 80px; height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fa4c06, #ff6a2e);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 24px;
        box-shadow: 0 8px 25px rgba(250,76,6,0.3);
    }
    .verify-icon-wrap i { color: #fff; font-size: 2rem; }
    .verify-card h2 { font-weight: 800; color: #1a1a2e; font-size: 1.6rem; margin-bottom: 12px; }
    .verify-card p { color: #636e72; font-size: 0.92rem; line-height: 1.7; }
    .btn-resend {
        background: linear-gradient(135deg, #fa4c06, #ff6a2e);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 12px 28px;
        font-size: 0.95rem;
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(250,76,6,0.3);
        margin-top: 16px;
    }
    .btn-resend:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(250,76,6,0.4); }
</style>
@endsection

@section('content')
    <div class="verify-wrap">
        <div class="container">
            <div class="verify-card">
                <div class="verify-icon-wrap">
                    <i class="fas fa-envelope-open-text"></i>
                </div>

                <h2>Verify Your Email</h2>

                @if (session('resent'))
                    <div style="background:rgba(39,174,96,0.1);border:1px solid rgba(39,174,96,0.2);border-radius:12px;padding:12px;color:#27ae60;font-size:0.88rem;margin-bottom:16px;">
                        <i class="fas fa-check-circle me-1"></i> A fresh verification link has been sent to your email address.
                    </div>
                @endif

                <p>
                    Before proceeding, please check your email for a verification link.
                    If you did not receive the email, click the button below.
                </p>

                <form method="POST" action="{{ route('verification.resend') }}">
                    @csrf
                    <button type="submit" class="btn-resend">
                        <i class="fas fa-paper-plane me-2"></i> Resend Verification Email
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
