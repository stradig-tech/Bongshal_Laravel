@extends('layouts.website')

@section('title', 'Compare Products')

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

    .compare-table-wrap {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .compare-table-wrap table thead {
        background: #f8f7f4;
    }
    .compare-table-wrap table thead th {
        font-size: 0.85rem;
        font-weight: 700;
        color: #1a1a2e;
        padding: 14px 16px;
        border-color: #f0f0f0;
    }
    .compare-table-wrap table thead th a {
        color: #fa4c06;
        text-decoration: none;
        font-weight: 700;
    }
    .compare-table-wrap table thead th a:hover { text-decoration: underline; }
    .compare-table-wrap table tbody td {
        vertical-align: middle;
        padding: 14px 16px;
        border-color: #f0f0f0;
        font-size: 0.88rem;
        color: #636e72;
    }
    .compare-table-wrap table tbody td:first-child {
        font-weight: 700;
        color: #2d3436;
        background: #fafafa;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .compare-table-wrap table tbody img {
        max-width: 100px;
        border-radius: 10px;
        background: #f8f8f8;
        padding: 4px;
    }
    .btn-compare-remove {
        background: none;
        border: 1.5px solid #e74c3c;
        color: #e74c3c;
        border-radius: 10px;
        padding: 6px 16px;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        font-family: 'Outfit', sans-serif;
        width: 100%;
    }
    .btn-compare-remove:hover { background: #e74c3c; color: #fff; }
    .btn-compare-view {
        background: linear-gradient(135deg, #fa4c06, #ff6a2e);
        color: #fff;
        border: none; border-radius: 10px;
        padding: 6px 16px; font-size: 0.8rem; font-weight: 700;
        cursor: pointer; transition: all 0.3s;
        font-family: 'Outfit', sans-serif;
        width: 100%;
        text-decoration: none;
        text-align: center;
        display: block;
    }
    .btn-compare-view:hover { box-shadow: 0 4px 15px rgba(250,76,6,0.3); color: #fff; }
</style>
@endsection

@section('content')
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-columns me-3" style="opacity:0.7;"></i>Compare Products</h1>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Compare</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section style="padding:40px 0 60px;background:#f8f7f4;">
        <div class="container">
            @if($compareItems->isEmpty())
                <div style="background:#fff;border-radius:16px;padding:60px 20px;text-align:center;border:1px solid rgba(0,0,0,0.05);">
                    <i class="fas fa-columns fa-3x" style="color:#ddd;margin-bottom:16px;"></i>
                    <h5 style="font-weight:700;color:#2d3436;">No products to compare</h5>
                    <p class="text-muted mb-3">Add products to compare side by side</p>
                    <a href="{{ route('web.products.index') }}" style="background:#fa4c06;color:#fff;padding:10px 28px;border-radius:10px;text-decoration:none;font-weight:700;font-size:0.9rem;">
                        <i class="fas fa-bag-shopping me-2"></i> Browse Products
                    </a>
                </div>
            @else
                <div class="compare-table-wrap">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0 text-center align-middle">
                            <thead>
                                <tr>
                                    <th style="min-width:120px;">Feature</th>
                                    @foreach($compareItems as $item)
                                        <th>
                                            <a href="{{ route('web.products.details', $item->product->slug) }}" target="_blank">
                                                {{ $item->product->name }}
                                            </a>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Image</td>
                                    @foreach($compareItems as $item)
                                        <td>
                                            <img src="{{ asset('storage/products/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                                        </td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td>Price</td>
                                    @foreach($compareItems as $item)
                                        <td style="font-weight:700;color:#fa4c06;font-size:1rem;">৳{{ number_format($item->product->price, 0) }}</td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td>Old Price</td>
                                    @foreach($compareItems as $item)
                                        <td>
                                            @if($item->product->old_price)
                                                <del style="color:#b2bec3;">৳{{ number_format($item->product->old_price, 0) }}</del>
                                            @else
                                                <span class="text-muted">�?/span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td>Availability</td>
                                    @foreach($compareItems as $item)
                                        <td>
                                            @if($item->product->stock > 0)
                                                <span style="background:rgba(40,167,69,0.1);color:#28a745;padding:4px 12px;border-radius:20px;font-size:0.78rem;font-weight:700;">In Stock</span>
                                            @else
                                                <span style="background:rgba(220,53,69,0.1);color:#dc3545;padding:4px 12px;border-radius:20px;font-size:0.78rem;font-weight:700;">Out of Stock</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td>Description</td>
                                    @foreach($compareItems as $item)
                                        <td style="font-size:0.82rem;line-height:1.6;">{{ Str::limit($item->product->description, 100) }}</td>
                                    @endforeach
                                </tr>
                                <tr>
                                    <td>Actions</td>
                                    @foreach($compareItems as $item)
                                        <td>
                                            <div style="max-width:160px;margin:0 auto;display:flex;flex-direction:column;gap:8px;">
                                                <a href="{{ route('web.products.details', $item->product->slug) }}" class="btn-compare-view">
                                                    <i class="fas fa-eye me-1"></i> View Details
                                                </a>
                                                <form action="{{ route('web.user.compare.remove', $item->product->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn-compare-remove">
                                                        <i class="fas fa-trash-alt me-1"></i> Remove
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
