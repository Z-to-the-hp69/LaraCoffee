@extends('/layouts/main')

@section('content')
<div class="container-fluid px-4 mt-4">
  @include('/partials/breadcumb')

  @if(session()->has('message'))
  {!! session('message') !!}
  @endif

  <div class="card mb-4">
    <div class="card-header"><i class="fas fa-ticket-alt me-1"></i>Coupon Settings</div>
    <div class="card-body">
      <form action="/admin/coupon-settings" method="post" class="row g-3">
        @csrf
        <div class="col-12 col-md-6">
          <label class="form-label" for="coupon_value_mmk">Fixed Coupon Discount (MMK)</label>
          <input
            id="coupon_value_mmk"
            type="number"
            min="0"
            step="1"
            name="coupon_value_mmk"
            value="{{ old('coupon_value_mmk', $couponValueMmk) }}"
            class="form-control @error('coupon_value_mmk') is-invalid @enderror">
          @error('coupon_value_mmk')
          <div class="invalid-feedback">{{ $message }}</div>
          @enderror
          <small class="text-muted d-block mt-2">Each coupon subtracts this exact amount from order subtotal.</small>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-dark">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

