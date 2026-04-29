@extends('layouts.website')

@section('title') Point History @endsection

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

    .points-table-wrap {
        background: #fff; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.05); overflow: hidden;
    }
    .points-table-wrap table thead { background: #f8f7f4; }
    .points-table-wrap table thead th {
        font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;
        color: #636e72; padding: 14px 16px; border: none;
    }
    .points-table-wrap table tbody td {
        vertical-align: middle; padding: 14px 16px; border-color: #f0f0f0; font-size: 0.88rem; color: #636e72;
    }
    .point-earn { color: #27ae60; font-weight: 700; }
    .point-spend { color: #e74c3c; font-weight: 700; }
    .btn-withdraw-req {
        background: linear-gradient(135deg, #fa4c06, #ff6a2e); color: #fff; border: none;
        border-radius: 12px; padding: 10px 24px; font-size: 0.88rem; font-weight: 700;
        font-family: 'Outfit', sans-serif; cursor: pointer; transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(250,76,6,0.25); text-decoration: none;
    }
    .btn-withdraw-req:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(250,76,6,0.35); color: #fff; }

    /* Modal styling */
    .modal-content { border-radius: 16px; border: none; box-shadow: 0 20px 50px rgba(0,0,0,0.15); }
    .modal-body { padding: 32px; }
    .modal-body h4 { font-weight: 800; color: #1a1a2e; margin-bottom: 4px; }
    .modal-body .form-label {
        font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #2d3436;
    }
    .modal-body .form-control {
        border: 1.5px solid #e0e0e0; border-radius: 12px; padding: 12px 16px;
        font-family: 'Outfit', sans-serif;
    }
    .modal-body .form-control:focus { border-color: #fa4c06; box-shadow: 0 0 0 3px rgba(250,76,6,0.1); }
    .modal-body .form-check-input { accent-color: #fa4c06; width: 18px; height: 18px; }
</style>
@endsection

@section('content')
    <div class="page-hero-banner">
        <div class="container position-relative" style="z-index:2;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-coins me-3" style="opacity:0.7;"></i>Point History</h1>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-md-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('web.home') }}">Home</a></li>
                            <li class="breadcrumb-item active">Points</li>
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
                    <div class="mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 style="font-weight:800;color:#1a1a2e;margin-bottom:2px;">Your Points</h5>
                            <p style="font-size:0.85rem;color:#95a5a6;margin:0;">Current balance: <strong style="color:#fa4c06;">{{ auth('web')->user()->point }}</strong> pts</p>
                        </div>
                        <button type="button" class="btn-withdraw-req" data-bs-toggle="modal" data-bs-target="#withdraw">
                            <i class="fas fa-wallet me-2"></i> Withdraw Request
                        </button>
                    </div>

                    <div class="points-table-wrap">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Product</th>
                                        <th>Points</th>
                                        <th>Type</th>
                                        <th>Note</th>
                                        <th>Payment</th>
                                        <th>Number</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($points) > 0)
                                        @foreach($points as $key => $point)
                                            <tr>
                                                <td>{{ ++$key }}</td>
                                                <td style="font-weight:600;color:#1a1a2e;">{{ $point->product ? $point->product->name : 'â€? }}</td>
                                                <td class="{{ $point->flag == 'Earn' ? 'point-earn' : 'point-spend' }}">
                                                    {{ ($point->flag == 'Earn' ? '+' : '-') . $point->point }}
                                                </td>
                                                <td>
                                                    <span style="background:{{ $point->flag == 'Earn' ? 'rgba(39,174,96,0.1)' : 'rgba(231,76,60,0.1)' }};color:{{ $point->flag == 'Earn' ? '#27ae60' : '#e74c3c' }};padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:700;">
                                                        {{ $point->flag }}
                                                    </span>
                                                </td>
                                                <td>{{ $point->notes }}</td>
                                                <td>{{ $point->type ?? 'â€? }}</td>
                                                <td>{{ $point->payment_number ?? 'â€? }}</td>
                                                <td>
                                                    <span style="padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:700;background:rgba(0,123,255,0.1);color:#007bff;">
                                                        {{ $point->status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <i class="fas fa-coins fa-2x text-muted mb-2 d-block"></i>
                                                <span class="text-muted">No point history yet</span>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if(isset($points) && $points->hasPages())
                        <div class="mt-3">{{ $points->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @include('website.share.user-custom-feature')

    <!-- Withdraw Modal -->
    <div class="modal fade" id="withdraw" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div style="width:60px;height:60px;border-radius:50%;background:linear-gradient(135deg,#fa4c06,#ff6a2e);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                            <i class="fas fa-wallet" style="color:#fff;font-size:1.3rem;"></i>
                        </div>
                        <h4>Withdraw Request</h4>
                        <p style="color:#95a5a6;font-size:0.85rem;">1% VAT will be deducted from your withdrawal</p>
                    </div>

                    <form action="{{ route('web.user.withdrawRequest') }}" method="post">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Withdraw Points <span style="color:#fa4c06;font-weight:800;">(Balance: {{ auth('web')->user()->point }})</span></label>
                            <input type="number" min="100" max="{{ auth('web')->user()->point }}" class="form-control" name="withdraw_point" placeholder="Min. 100 points" required>
                            @error('withdraw_point') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <div class="d-flex gap-3 flex-wrap">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="Bkash" value="Bkash" checked>
                                    <label class="form-check-label" for="Bkash" style="font-weight:600;">bKash</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="Nagad" value="Nagad">
                                    <label class="form-check-label" for="Nagad" style="font-weight:600;">Nagad</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type" id="Recharge" value="Recharge">
                                    <label class="form-check-label" for="Recharge" style="font-weight:600;">Recharge</label>
                                </div>
                            </div>
                            @error('type') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Payment Number</label>
                            <input type="text" class="form-control" name="payment_number" placeholder="01700-000000" required>
                            @error('payment_number') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <button type="submit" class="btn-withdraw-req w-100 text-center" style="display:block;padding:14px;">
                            <i class="fas fa-paper-plane me-2"></i> Submit Request
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('_js')
    <script>
        @error('withdraw_point')
        var modal = new bootstrap.Modal(document.getElementById('withdraw'));
        modal.show();
        @enderror
    </script>
@endpush
