<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" style="font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:#2d3436;">Name *</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $userAddress->name ?? '') }}" placeholder="Full name" required
               style="border:1.5px solid #e0e0e0;border-radius:12px;padding:12px 16px;font-family:'Outfit',sans-serif;">
        @error('name') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" style="font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:#2d3436;">Mobile *</label>
        <input type="number" name="phone" class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone', $userAddress->phone ?? '') }}" placeholder="01700-000000"
               style="border:1.5px solid #e0e0e0;border-radius:12px;padding:12px 16px;font-family:'Outfit',sans-serif;">
        @error('phone') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" style="font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:#2d3436;">Email</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
               autocomplete="email" value="{{ old('email', $userAddress->email ?? '') }}" placeholder="your@email.com"
               style="border:1.5px solid #e0e0e0;border-radius:12px;padding:12px 16px;font-family:'Outfit',sans-serif;">
        @error('email') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" style="font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:#2d3436;">Address Type *</label>
        <select name="address_type" class="form-select @error('address_type') is-invalid @enderror" required
                style="border:1.5px solid #e0e0e0;border-radius:12px;padding:12px 16px;font-family:'Outfit',sans-serif;">
            <option value="primary" {{ old('address_type', $userAddress->address_type ?? '') == 'primary' ? 'selected' : '' }}>Primary</option>
            <option value="shipping" {{ old('address_type', $userAddress->address_type ?? '') == 'shipping' ? 'selected' : '' }}>Shipping</option>
            <option value="billing" {{ old('address_type', $userAddress->address_type ?? '') == 'billing' ? 'selected' : '' }}>Billing</option>
        </select>
        @error('address_type') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
    </div>

    <div class="col-12">
        <label class="form-label" style="font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:#2d3436;">Address *</label>
        <input type="text" name="address_line" class="form-control @error('address_line') is-invalid @enderror"
               placeholder="Street address, area, landmark" value="{{ old('address_line', $userAddress->address_line ?? '') }}" required
               style="border:1.5px solid #e0e0e0;border-radius:12px;padding:12px 16px;font-family:'Outfit',sans-serif;">
        @error('address_line') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" style="font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:#2d3436;">District</label>
        <input type="text" name="district" class="form-control @error('district') is-invalid @enderror"
               placeholder="City / Town" value="{{ old('district', $userAddress->district ?? '') }}"
               style="border:1.5px solid #e0e0e0;border-radius:12px;padding:12px 16px;font-family:'Outfit',sans-serif;">
        @error('district') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check" style="padding:12px 0;">
            <input type="checkbox" class="form-check-input" id="delivery" name="is_default" value="1"
                   {{ old('is_default', $userAddress->is_default - 1) ? 'checked' : '' }}
                   style="accent-color:#fa4c06;width:18px;height:18px;">
            <label class="form-check-label ms-2" for="delivery" style="font-weight:600;font-size:0.9rem;color:#2d3436;">
                Set as default address
            </label>
        </div>
    </div>

    <div class="col-12 mt-3">
        <button type="submit"
                style="background:linear-gradient(135deg,#fa4c06,#ff6a2e);color:#fff;border:none;border-radius:12px;padding:13px 32px;font-size:0.95rem;font-weight:700;font-family:'Outfit',sans-serif;cursor:pointer;transition:all 0.3s;box-shadow:0 4px 15px rgba(250,76,6,0.25);">
            <i class="fas fa-save me-2"></i> Save Address
        </button>
    </div>
</div>
