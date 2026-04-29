@extends('layouts.website')

@section('_seo')
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="Bongshal | Contact Us" />
    <meta property="og:site_name" content="Bongshal.com" />
    <meta property="og:description" content="Get in touch with Bongshal â€?Bangladesh's trusted motorcycle parts store" />
    <meta property="og:type" content="website" />
    <meta name="description" content="Contact Bongshal for any queries about motorcycle parts, orders, or returns">
@endsection

@section('title') Contact Us @endsection

@section('_css')
<style>
    .page-hero-banner {
        background: linear-gradient(135deg, #0a0a0f 0%, #1a0a00 50%, #0a0a0f 100%);
        padding: 50px 0 40px;
        position: relative;
        overflow: hidden;
    }
    .page-hero-banner::after { content: ''; position: absolute; top: -50%; right: -10%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(250,76,6,0.12), transparent 70%); border-radius: 50%; pointer-events: none; }
    .page-hero-banner h1 { font-size: 2.2rem; font-weight: 800; color: #fff; }
    .page-hero-banner .breadcrumb { background: none; padding: 0; margin: 0; }
    .page-hero-banner .breadcrumb-item a { color: rgba(255,255,255,0.6); text-decoration: none; }
    .page-hero-banner .breadcrumb-item.active { color: #fa4c06; }
    .page-hero-banner .breadcrumb-item+.breadcrumb-item::before { color: rgba(255,255,255,0.3); }

    .contact-info-card {
        background: #fff;
        border-radius: 16px;
        padding: 28px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        height: 100%;
    }
    .contact-info-item {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 24px;
    }
    .contact-info-item:last-child { margin-bottom: 0; }
    .contact-info-icon {
        width: 50px; height: 50px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        font-size: 1.1rem;
    }
    .contact-info-item h6 {
        font-weight: 700;
        font-size: 0.88rem;
        color: #1a1a2e;
        margin-bottom: 4px;
    }
    .contact-info-item p {
        color: #636e72;
        font-size: 0.88rem;
        margin: 0;
        line-height: 1.6;
    }

    .contact-form-card {
        background: #fff;
        border-radius: 16px;
        padding: 32px;
        border: 1px solid rgba(0,0,0,0.05);
        box-shadow: 0 2px 12px rgba(0,0,0,0.04);
    }
    .contact-form-card h3 {
        font-weight: 800;
        font-size: 1.4rem;
        color: #1a1a2e;
        margin-bottom: 6px;
    }
    .contact-form-card .subtitle {
        color: #95a5a6;
        font-size: 0.9rem;
        margin-bottom: 24px;
    }
    .contact-form-card .form-label {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #2d3436;
        margin-bottom: 6px;
    }
    .contact-form-card .form-control {
        border: 1.5px solid #e0e0e0;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 0.92rem;
        font-family: 'Outfit', sans-serif;
        transition: all 0.3s;
        background: #fafafa;
    }
    .contact-form-card .form-control:focus {
        border-color: #fa4c06;
        box-shadow: 0 0 0 3px rgba(250,76,6,0.1);
        background: #fff;
    }
    .contact-form-card textarea.form-control {
        min-height: 130px;
        resize: vertical;
    }
    .btn-send-msg {
        background: linear-gradient(135deg, #fa4c06, #ff6a2e);
        color: #fff;
        border: none;
        border-radius: 12px;
        padding: 14px 32px;
        font-size: 1rem;
        font-weight: 700;
        font-family: 'Outfit', sans-serif;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 6px 20px rgba(250,76,6,0.3);
    }
    .btn-send-msg:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(250,76,6,0.4);
    }

    .social-link-item {
        width: 42px; height: 42px;
        border-radius: 50%;
        border: 1.5px solid #e0e0e0;
        display: flex; align-items: center; justify-content: center;
        color: #636e72;
        text-decoration: none;
        transition: all 0.3s;
        font-size: 1rem;
    }
    .social-link-item:hover {
        background: #fa4c06;
        border-color: #fa4c06;
        color: #fff;
        transform: translateY(-2px);
    }
</style>
@endsection

@section('content')
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1>Get in Touch</h1>
                    <p class="mb-0" style="color:rgba(255,255,255,0.5);font-size:0.95rem;">We'd love to hear from you â€?our team is always here to help</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Contact</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section style="padding:50px 0 60px;background:#f8f7f4;">
        <div class="container">
            <div class="row g-4">
                <!-- Contact Info -->
                <div class="col-lg-4">
                    <div class="contact-info-card">
                        <h5 style="font-weight:800;color:#1a1a2e;margin-bottom:24px;">Contact Information</h5>

                        <div class="contact-info-item">
                            <div class="contact-info-icon" style="background:rgba(250,76,6,0.1);color:#fa4c06;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h6>Our Location</h6>
                                <p>@if(getSetting() && getSetting()->address) {{ getSetting()->address }} @else Bongshal, Dhaka-1100, Bangladesh @endif</p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon" style="background:rgba(33,147,176,0.1);color:#2193b0;">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div>
                                <h6>Phone</h6>
                                @if(getSetting() && getSetting()->mobile)
                                    <p>{{ getSetting()->mobile }}</p>
                                @endif
                                @if(getSetting() && getSetting()->mobile_2)
                                    <p>{{ getSetting()->mobile_2 }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon" style="background:rgba(86,171,47,0.1);color:#56ab2f;">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h6>Email</h6>
                                @if(getSetting() && getSetting()->email)
                                    <p>{{ getSetting()->email }}</p>
                                @endif
                                @if(getSetting() && getSetting()->email_2)
                                    <p>{{ getSetting()->email_2 }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-info-icon" style="background:rgba(247,151,30,0.1);color:#f7971e;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <h6>Business Hours</h6>
                                <p>Sat - Thu: 9:00 AM - 10:00 PM<br>Friday: 3:00 PM - 10:00 PM</p>
                            </div>
                        </div>

                        <!-- Social Links -->
                        <div class="d-flex gap-2 mt-4 pt-3" style="border-top:1px solid #f0f0f0;">
                            @if(getSetting() && getSetting()->facebook)
                                <a href="{{ getSetting()->facebook }}" target="_blank" class="social-link-item"><i class="fab fa-facebook-f"></i></a>
                            @endif
                            @if(getSetting() && getSetting()->instagram)
                                <a href="{{ getSetting()->instagram }}" target="_blank" class="social-link-item"><i class="fab fa-instagram"></i></a>
                            @endif
                            @if(getSetting() && getSetting()->youtube)
                                <a href="{{ getSetting()->youtube }}" target="_blank" class="social-link-item"><i class="fab fa-youtube"></i></a>
                            @endif
                            <a href="#" class="social-link-item"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="col-lg-8">
                    <div class="contact-form-card">
                        <h3>Send us a Message</h3>
                        <p class="subtitle">Fill out the form and our team will get back to you within 24 hours</p>

                        <form action="{{ route('web.contactMessage') }}" method="post">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Your Name *</label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="Arif Hossain" required>
                                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Mobile Number *</label>
                                    <input type="text" class="form-control" name="mobile" value="{{ old('mobile') }}" placeholder="01700-000000" required>
                                    @error('mobile') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="mail@example.com">
                                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Subject</label>
                                    <input type="text" class="form-control" name="subject" value="{{ old('subject') }}" placeholder="Order inquiry, Product question...">
                                    @error('subject') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Message</label>
                                    <textarea class="form-control" name="message" placeholder="Write your message here...">{{ old('message') }}</textarea>
                                    @error('message') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn-send-msg">
                                        <i class="fas fa-paper-plane me-2"></i> Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
