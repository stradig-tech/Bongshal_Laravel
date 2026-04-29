@extends('layouts.website')

@section('title') Profile @endsection

@section('_css')
<style>
    .page-hero-banner {
        background: linear-gradient(135deg, #0a0a0f 0%, #1a0a00 50%, #0a0a0f 100%);
        padding: 50px 0 40px;
        position: relative; overflow: hidden;
    }
    .page-hero-banner::after { content:''; position:absolute; top:-50%; right:-10%; width:400px; height:400px; background:radial-gradient(circle,rgba(250,76,6,0.12),transparent 70%); border-radius:50%; pointer-events:none; }
    .page-hero-banner h1 { font-size:2.2rem; font-weight:800; color:#fff; }
    .page-hero-banner .breadcrumb { background:none; padding:0; margin:0; }
    .page-hero-banner .breadcrumb-item a { color:rgba(255,255,255,0.6); text-decoration:none; }
    .page-hero-banner .breadcrumb-item.active { color:#fa4c06; }
    .page-hero-banner .breadcrumb-item+.breadcrumb-item::before { color:rgba(255,255,255,0.3); }

    .dash-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        overflow: hidden;
        margin-bottom: 24px;
    }
    .dash-card-header {
        padding: 18px 24px;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .dash-card-header h5 {
        font-weight: 800;
        font-size: 1.05rem;
        color: #1a1a2e;
        margin: 0;
    }
    .dash-card-header i { color: #fa4c06; }
    .dash-card-body { padding: 24px; }

    .dash-card-body .form-label {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #2d3436;
    }
    .dash-card-body .form-control {
        border: 1.5px solid #e0e0e0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 0.92rem;
        font-family: 'Outfit', sans-serif;
        transition: all 0.3s;
        background: #fafafa;
    }
    .dash-card-body .form-control:focus {
        border-color: #fa4c06;
        box-shadow: 0 0 0 3px rgba(250,76,6,0.1);
        background: #fff;
    }
    .btn-save-profile {
        background: linear-gradient(135deg, #fa4c06, #ff6a2e);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 12px 32px;
        font-size: 0.92rem;
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(250,76,6,0.2);
    }
    .btn-save-profile:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(250,76,6,0.35); }
</style>
@endsection

@section('content')
@include('website.share.user-custom-feature')
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fa-solid fa-user-circle me-3" style="opacity:0.7;"></i>My Profile</h1>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Profile</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section style="padding:40px 0 60px;background:#f8f7f4;">
        <div class="container">
            <div class="row g-4">
                <!-- Sidebar -->
                <div class="col-xl-3 col-lg-4">
                    @include('website.share.user-menu')
                </div>

                <!-- Main Content -->
                <div class="col-xl-9 col-lg-8">
                    <!-- Profile Info Card -->
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <i class="fa-solid fa-user-edit"></i>
                            <h5>Profile Information</h5>
                        </div>
                        <div class="dash-card-body">
                            <form method="post" enctype="multipart/form-data" action="{{ route('web.user.profile.update') }}">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">Full Name *</label>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                               value="{{ old('name', auth('web')->user()->name) }}" required>
                                        @error('name') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Mobile Number</label>
                                        <input type="number" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                                               value="{{ old('mobile', auth('web')->user()->mobile) }}">
                                        @error('mobile') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Profile Photo</label>
                                        <input type="file" accept="image/*" name="image" class="form-control @error('image') is-invalid @enderror">
                                        @error('image') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn-save-profile">
                                            <i class="fa-solid fa-check me-2"></i> Save Changes
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Password Update Card -->
                    <div class="dash-card">
                        <div class="dash-card-header">
                            <i class="fa-solid fa-lock"></i>
                            <h5>Change Password</h5>
                        </div>
                        <div class="dash-card-body">
                            <form method="post" action="{{ route('web.user.password.update') }}">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label">Current Password *</label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" required>
                                        @error('password') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">New Password *</label>
                                        <input type="password" class="form-control @error('new_password') is-invalid @enderror" name="new_password" required>
                                        @error('new_password') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Confirm New Password *</label>
                                        <input type="password" class="form-control" name="new_password_confirmation" required>
                                    </div>
                                    <div class="col-md-12">
                                        <button type="submit" class="btn-save-profile" style="background:linear-gradient(135deg,#2d3436,#636e72);box-shadow:0 4px 15px rgba(0,0,0,0.15);">
                                            <i class="fa-solid fa-key me-2"></i> Update Password
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

