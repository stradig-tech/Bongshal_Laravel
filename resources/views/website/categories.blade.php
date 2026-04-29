@extends('layouts.website')

@section('_seo')
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="Bongshal | Categories" />
    <meta property="og:site_name" content="Bongshal.com" />
    <meta property="og:description" content="Browse all motorcycle parts categories at Bongshal" />
    <meta property="og:type" content="website" />
    <meta name="description" content="Browse all motorcycle parts categories â€?Helmets, Engine Parts, Tires, Lighting & more at Bongshal">
@endsection

@section('title') Categories @endsection

@section('_css')
<style>
    .page-hero-banner {
        background: linear-gradient(135deg, #0a0a0f 0%, #1a0a00 50%, #0a0a0f 100%);
        padding: 50px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .page-hero-banner::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(250,76,6,0.12), transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .page-hero-banner h1 {
        font-size: 2.2rem;
        font-weight: 800;
        color: #fff;
    }
    .page-hero-banner .breadcrumb {
        background: none;
        padding: 0;
        margin: 0;
    }
    .page-hero-banner .breadcrumb-item a {
        color: rgba(255,255,255,0.6);
        text-decoration: none;
    }
    .page-hero-banner .breadcrumb-item.active {
        color: #fa4c06;
    }
    .page-hero-banner .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255,255,255,0.3);
    }

    .category-grid-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px 20px;
        text-align: center;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        transition: all 0.4s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .category-grid-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 16px 40px rgba(250,76,6,0.12);
        border-color: rgba(250,76,6,0.2);
    }
    .category-grid-card .cat-icon-wrap {
        width: 80px;
        height: 80px;
        border-radius: 20px;
        background: linear-gradient(135deg, #fff5f0, #fff0ea);
        border: 1px solid rgba(250,76,6,0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 16px;
        transition: all 0.3s ease;
    }
    .category-grid-card:hover .cat-icon-wrap {
        background: linear-gradient(135deg, #fa4c06, #ff6a2e);
        border-color: transparent;
    }
    .category-grid-card:hover .cat-icon-wrap img {
        filter: brightness(0) invert(1);
    }
    .category-grid-card .cat-icon-wrap img {
        width: 40px;
        height: 40px;
        object-fit: contain;
        transition: all 0.3s;
    }
    .category-grid-card h6 {
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 4px;
        font-size: 0.95rem;
    }
    .category-grid-card p {
        font-size: 0.78rem;
        color: #95a5a6;
        margin: 0;
    }
    .category-grid-card a {
        text-decoration: none;
        color: inherit;
    }
</style>
@endsection

@section('content')
    <!-- Page Hero -->
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1>Shop by Category</h1>
                    <p class="mb-0" style="color:rgba(255,255,255,0.5);font-size:0.95rem;">
                        Find the perfect parts for your ride â€?browse our curated categories
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Categories</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Grid -->
    <section style="padding:50px 0;background:#f8f7f4;">
        <div class="container">
            @if(!empty($categories))
                <div class="row g-4">
                    @foreach($categories as $category)
                        <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-6">
                            <div class="category-grid-card">
                                <a href="{{ route('web.categories.products', $category->slug) }}">
                                    <div class="cat-icon-wrap">
                                        <img src="{{ asset('storage/categories/'. $category->image) }}" alt="{{ $category->name }}">
                                    </div>
                                    <h6>{{ $category->name }}</h6>
                                    <p>{{ $category->products->count() - 0 }} Products</p>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No categories available yet</h5>
                </div>
            @endif
        </div>
    </section>
@endsection
