<form action="{{ route('web.cart.quickAddCart', $product->slug) }}" method="post">
    @csrf
    <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold" style="font-family: \'Outfit\', sans-serif;">{{ $product->name }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body pt-3">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="qv-img-container p-3 bg-light rounded-4" style="height: 350px; display: flex; align-items: center; justify-content: center;">
                    <img src="{{ asset(\'storage/products/\' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}" style="max-height: 100%; object-fit: contain;">
                </div>
            </div>
            <div class="col-md-6">
                <div class="prt_03 mb-3">
                    @if($product->discount_value > 0)
                        <h3 class="fw-800 text-primary mb-1">৳{{ discountCal($product->price, $product->discount_type, $product->discount_value) }}</h3>
                        <span class="text-muted text-decoration-line-through">৳{{ $product->price }}</span>
                        <span class="badge bg-danger ms-2">
                            @if($product->discount_type == \'Taka\') -৳{{ $product->discount_value }} @else -{{ $product->discount_value }}% @endif
                        </span>
                    @else
                        <h3 class="fw-800 text-dark">৳{{ $product->price }}</h3>
                    @endif
                </div>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="prt_04">
                            <p class="mb-1 small text-muted">Category: <strong class="text-dark">{{ $product->category->name ?? \'N/A\' }}</strong></p>
                            @if($product->brand) <p class="mb-0 small text-muted">Brand: <strong class="text-dark">{{ $product->brand->name }}</strong></p> @endif
                        </div>
                    </div>
                </div>

                @if($product->size)
                    @php($sizes = json_decode($product->size))
                    <div class="prt_04 mb-4">
                        <p class="mb-2 text-dark fw-bold small uppercase letter-spacing-1">Select Size:</p>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($sizes as $key => $size)
                                <div class="form-check p-0 mb-0">
                                    <input class="btn-check" type="radio" name="product_size" value="{{ $size }}" id="size{{ $key }}" {{ $key == 0 ? \'checked\' : \'\' }} required>
                                    <label class="btn btn-outline-dark btn-sm rounded px-3 py-2" for="size{{ $key }}" style="min-width: 45px;">{{ $size }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($product->color)
                    @php($colors = json_decode($product->color))
                    <div class="prt_04 mb-4">
                        <p class="mb-2 text-dark fw-bold small uppercase letter-spacing-1">Select Color:</p>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($colors as $key => $color)
                                <div class="form-check p-0 mb-0">
                                    <input class="btn-check" type="radio" name="product_color" value="{{ $color }}" id="color{{ $key }}" {{ $key == 0 ? \'checked\' : \'\' }} required>
                                    <label class="btn btn-outline-dark btn-sm rounded px-3 py-2" for="color{{ $key }}">{{ $color }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="prt_05 mt-5 pt-3 border-top">
                    <div class="row align-items-end g-3">
                        <div class="col-lg-4 col-md-12">
                            <label class="small fw-bold mb-2 d-block">Quantity</label>
                            <input class="form-control text-center py-2" min="1" value="1" max="{{ $product->stock }}" type="number" name="qty" style="border-radius: 8px;">
                        </div>
                        <div class="col-lg-8 col-md-12">
                            @if(auth(\'web\')->check())
                                <button type="submit" class="btn btn-dark w-100 py-2 fw-bold d-flex align-items-center justify-content-center" style="border-radius: 8px; height: 46px; background: #111;">
                                    <i class="fa-solid fa-cart-shopping me-2"></i> Add to Cart
                                </button>
                            @else
                                <a href="{{ route(\'login\') }}" class="btn btn-dark w-100 py-2 fw-bold text-white d-flex align-items-center justify-content-center" style="border-radius: 8px; height: 46px; background: #111;">
                                    <i class="fa-solid fa-right-to-bracket me-2"></i> Login to Add
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
