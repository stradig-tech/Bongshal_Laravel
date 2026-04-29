@extends('layouts.website')

@section('title') My Addresses @endsection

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

    .address-card {
        background: #fff; border-radius: 16px; border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 2px 12px rgba(0,0,0,0.04); overflow: hidden; transition: all 0.3s; height: 100%;
    }
    .address-card:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
    .address-card-header {
        padding: 14px 20px; border-bottom: 1px solid #f0f0f0;
        display: flex; align-items: center; justify-content: space-between;
    }
    .address-card-header h6 { font-weight: 800; font-size: 0.9rem; color: #1a1a2e; margin: 0; }
    .address-badge-default {
        background: rgba(39,174,96,0.1); color: #27ae60;
        padding: 3px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 700;
    }
    .address-card-actions { display: flex; gap: 6px; }
    .addr-action-btn {
        width: 32px; height: 32px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        border: 1px solid #e0e0e0; background: #fff; color: #636e72;
        font-size: 0.78rem; cursor: pointer; transition: all 0.2s; text-decoration: none;
    }
    .addr-action-btn:hover { border-color: #fa4c06; color: #fa4c06; }
    .addr-action-btn.delete-btn:hover { border-color: #e74c3c; color: #e74c3c; background: #fff0ee; }
    .address-card-body { padding: 20px; }
    .address-card-body h5 { font-weight: 700; font-size: 0.95rem; color: #1a1a2e; margin-bottom: 8px; }
    .address-card-body p { font-size: 0.85rem; color: #636e72; line-height: 1.7; margin-bottom: 6px; }
    .address-card-body .addr-detail { display: flex; gap: 8px; align-items: center; margin-bottom: 4px; }
    .address-card-body .addr-detail i { color: #fa4c06; width: 16px; font-size: 0.8rem; }
    .address-card-body .addr-detail span { font-size: 0.85rem; color: #636e72; }

    .btn-add-address {
        display: flex; align-items: center; justify-content: center; gap: 8px;
        background: linear-gradient(135deg, #fa4c06, #ff6a2e);
        color: #fff; border: none; border-radius: 12px; padding: 12px 28px;
        font-size: 0.92rem; font-weight: 700; font-family: 'Outfit', sans-serif;
        text-decoration: none; transition: all 0.3s; box-shadow: 0 4px 15px rgba(250,76,6,0.25);
    }
    .btn-add-address:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(250,76,6,0.35); color: #fff; }
</style>
@endsection

@section('content')
@include('website.share.user-custom-feature')
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-map-marker-alt me-3" style="opacity:0.7;"></i>My Addresses</h1>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Addresses</li>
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
                    <div class="mb-4">
                        <a href="{{ route('web.user.user_addresses.create') }}" class="btn-add-address">
                            <i class="fas fa-plus"></i> Add New Address
                        </a>
                    </div>

                    <div class="row g-4">
                        @foreach($data as $datum)
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="address-card">
                                    <div class="address-card-header">
                                        <div>
                                            <h6>{{ ucfirst($datum->address_type) }} Address</h6>
                                            @if($datum->is_default)
                                                <span class="address-badge-default"><i class="fas fa-check me-1"></i> Primary</span>
                                            @endif
                                        </div>
                                        <div class="address-card-actions">
                                            <a href="{{ route('web.user.user_addresses.edit', $datum->id) }}" class="addr-action-btn" title="Edit">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <a href="javascript:void(0)" onclick="populateDeleteForm('{{ route('web.user.user_addresses.destroy', $datum->id) }}')"
                                               class="addr-action-btn delete-btn" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="address-card-body">
                                        <h5>{{ $datum->name }}</h5>
                                        <p>{!! $datum->address_line ? $datum->address_line : '' !!}</p>
                                        <div class="addr-detail">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <span>{{ $datum->district }}, {{ $datum->division }}</span>
                                        </div>
                                        <div class="addr-detail">
                                            <i class="fas fa-envelope"></i>
                                            <span>{{ $datum->email }}</span>
                                        </div>
                                        <div class="addr-detail">
                                            <i class="fas fa-phone"></i>
                                            <span>{{ $datum->phone }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
