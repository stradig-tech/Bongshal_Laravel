@extends('layouts.website')

@section('title') Edit Address @endsection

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
</style>
@endsection

@section('content')
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-pen me-3" style="opacity:0.7;"></i>Edit Address</h1>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('web.user.user_addresses.index') }}">Addresses</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section style="padding:40px 0 60px;background:#f8f7f4;">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-3 col-lg-4">
                    @include('website.share.user-menu')
                </div>

                <div class="col-xl-9 col-lg-8">
                    <div style="background:#fff;border-radius:16px;border:1px solid rgba(0,0,0,0.05);box-shadow:0 2px 12px rgba(0,0,0,0.04);overflow:hidden;">
                        <div style="padding:18px 24px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:10px;">
                            <i class="fas fa-map-marker-alt" style="color:#fa4c06;"></i>
                            <h5 style="font-weight:800;font-size:1.05rem;color:#1a1a2e;margin:0;">Update Address</h5>
                        </div>
                        <div style="padding:24px;">
                            <form method="post" action="{{ route('web.user.user_addresses.update', $userAddress->id) }}">
                                @csrf
                                @method('put')
                                @include('website.user.address.fields')
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('website.share.user-custom-feature')
@endsection
