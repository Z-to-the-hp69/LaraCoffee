@extends('/layouts/main')

@push('css-dependencies')
<link rel="stylesheet" type="text/css" href="/css/order.css" />
@endpush

@push('scripts-dependencies')
<script src="/js/make_order.js"></script>
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
@endpush

@push('modals-dependencies')
@include('/partials/order/transfer_instructions_modal')
@endpush

@section('content')
<div class="container-fluid px-2 px-lg-4 make-order-page">
  <div class="make-order-hero">
    <h1 class="main-title mb-1">{{ $title }}</h1>
    <p class="make-order-subtitle mb-0">Fresh coffee, fast checkout, and delivery within Yangon.</p>
  </div>
  <div class="checkout-steps" aria-label="Checkout steps">
    <div class="step-chip step-chip-active"><span class="step-num">1</span> Delivery</div>
    <div class="step-chip"><span class="step-num">2</span> Payment</div>
    <div class="step-chip"><span class="step-num">3</span> Confirm</div>
  </div>
  <div class="row">

    <!-- Left -->
    <div class="col-12 col-lg-9 order-2 order-lg-1">
      <div class="accordion" id="accordionMain">

        <!-- top field -->
        <div class="accordion-item mb-3 px-4 py-3 order-form-card border-0">
          <form action="/order/make_order/{{ $product->id }}" method="post">
            @csrf

            <!-- hidden input -->
            <input type="hidden" name="product_id" value="{{ old('product_id', $product->id) }}">

            <div class="row mb-3">
              <div class="col-md-8">
                <div class="form-group">
                  <label for="product_name" class="form-label modern-label">Product Name</label>
                  <input id="product_name" name="product_name" value="{{ $product->product_name }}" type="text"
                    class="form-control modern-input" disabled>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label for="price" class="form-label modern-label">Price per piece</label>
                  @if ($product->discount == 0)
                  <input type="hidden" id="price" name="price" data-truePrice="{{ old('price', $product->price) }}"
                    value="Ks
                {{ old('price', $product->price) }}" type="text" class="form-control" disabled>
                  @else
                  <input type="hidden" id="price" name="price"
                    data-truePrice="{{ old('price', ((100 - $product->discount)/100) * $product->price) }}"
                    value="Ks {{ old('price', ((100 - $product->discount)/100) *$product->price) }}" type="text"
                    class="form-control" disabled>
                  @endif
                  <div class="input-group" style="display:unset;">
                    <div class="input-group-prepend">
                      @if ($product->discount == 0)
                      <span class="input-group-text">
                        {{ $product->price }}
                      </span>
                      @else
                      <span class="input-group-text">Ks {{ ((100 - $product->discount)/100) * $product->price }} <span
                          class="strikethrough ms-4">
                          {{ $product->price }}
                        </span><sup><sub class="mx-1">of</sub>
                          {{ $product->discount }}%
                        </sup>
                      </span>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group col-12 col-md-4 col-lg-3">
              <label for="quantity" class="form-label modern-label">Quantity</label>
              <input id="quantity" name="quantity" data-productId="{{ $product->id }}"
                value="{{ old('quantity', '0' ) }}" type="number" min="0"
                class="form-control modern-input @error('quantity') is-invalid @enderror" onchange="myCounter()">
            </div>
            <div class="mb-3 col-12">
              @error('quantity')
              <div class="text-danger">{{ $message }}</div>
              @enderror
            </div>
            <div class="row mb-3">
              <div class="col-12 destination-title mb-2">Delivery Area (Yangon)</div>
              <div class="form-group col-7">
                <select class="form-control modern-input  @error('province') is-invalid @enderror" id="province"
                  name="province">
                  <option value="0" selected="selected">Select State/Region</option>
                </select>
                @error('province')
                <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group col-5">
                <select class="form-control modern-input  @error('quantity') is-invalid @enderror" id="city"
                  name="city" disabled>
                  <option value="0" selected="selected">Select Township</option>
                </select>
                @error('city')
                <div class="text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>
            <div class="form-group mb-3">
              <label for="address" class="form-label modern-label">Address Detail</label>
              <input type="hidden" name="shipping_address" id="shipping_address">
              <input id="address" name="address" type="text"
                class="form-control modern-input @error('address') is-invalid @enderror"
                value="{{ old('address', auth()->user()->address) }}">
              @error('address')
              <div class="text-danger">{{ $message }}</div>
              @enderror
            </div>
        </div>

        <div class="payment-section-title-wrap">
          <div class="payment-section-title">Payment Method</div>
        </div>

        <!-- Online Banking -->
        <div class="accordion-item mb-3 payment-card border-0 {{ old('payment_method')=='1' ? 'payment-card-active' : '' }}"
          data-payment-card="online_bank">
          <h2 class="h5 px-4 py-3 accordion-header d-flex justify-content-between align-items-center">
            <div class="form-check w-100 collapsed">
              <input class="form-check-input" type="radio" name="payment_method" id="online_bank"
                data-bs-toggle="collapse" data-bs-target="#collapseCC" aria-expanded="false" value="1" {{
                old('payment_method')=='1' ? 'checked' : '' }} onclick="hideMessage('bank')">
              <label class="form-check-label pt-1" for="online_bank" data-bs-toggle="collapse"
                data-bs-target="#collapseCC" aria-expanded="false" onclick="hideMessage('bank')">
                Transfer Bank
              </label>
              @error('payment_method')
              <div class="text-danger" id="bank_alert">{{ $message }}</div>
              @enderror
            </div>
            <span class="payment-icon-wrap">
              <i class="bi bi-check-circle-fill payment-selected-icon"></i>
              <img src="{{ asset('storage/icons/online-banking.png') }}" height="50px" alt="logo online banking">
            </span>
          </h2>
          <div id="collapseCC" class="accordion-collapse collapse {{ old('payment_method')==1 ? 'show' : '' }}"
            data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <div>Select Bank:</div>
              <div id="mandiri" class="form-check w-100 collapsed">
                <span><img src="{{ asset('storage/icons/bank-kbz.svg') }}" alt="kbz logo" width="40px"></span>
                <input type="radio" id="bank_mandiri" class="bank" name="bank_id" value="1" {{ old('bank_id')=='1'
                  ? 'checked' : '' }} style="appearance: none;">
                <label for="bank_mandiri" class="colapse_pilih_bank" data-bs-toggle="collapse"
                  data-bs-target="#section_mandiri" aria-expanded="false" style="cursor: pointer;"
                  onclick="hideBankMessage()">KBZ Bank</label>
                <div id="section_mandiri" class="accordion-collapse collapse collapse-pilih-bank"
                  data-bs-parent="#collapseCC">
                  <!-- collapse pilih bank -->
                  <div class="divider"></div>
                  <div class="d-flex justify-content-between">
                    <small class="rek-title">Admin Account Number:</small>
                    <small class="rek-title">Account Name:</small>
                  </div>
                  <div class="d-flex justify-content-between mt-1">
                    <small class="no-rek">0090012345678901</small>
                    <small class="salin-rek">Laracoffee Co., Ltd.</small>
                  </div>
                  <div class="divider"></div>
                  <small class="note">Payment is usually verified within 10 minutes after successful transfer.</small>
                </div>
              </div>
              <div id="bri" class="form-check w-100 collapsed">
                <span><img src="{{ asset('storage/icons/bank-aya.svg') }}" alt="aya logo" width="40px"
                    height="20px"></span>
                <input type="radio" id="bank_bri" class="bank" name="bank_id" value="2" {{ old('bank_id')=='2'
                  ? 'checked' : '' }} style="appearance: none;">
                <label for="bank_bri" class="colapse_pilih_bank" data-bs-toggle="collapse" data-bs-target="#section_bri"
                  aria-expanded="false" style="cursor: pointer;" onclick="hideBankMessage()">AYA Bank</label>
                <div id="section_bri" class="accordion-collapse collapse fade collapse-pilih-bank"
                  data-bs-parent="#collapseCC">
                  <!-- collapse pilih bank -->
                  <div class="divider"></div>
                  <div class="d-flex justify-content-between">
                    <small class="rek-title">Admin Account Number:</small>
                    <small class="rek-title">Account Name:</small>
                  </div>
                  <div class="rek-content d-flex justify-content-between mt-1">
                    <small class="no-rek">0012345678901234</small>
                    <small class="salin-rek">Laracoffee Co., Ltd.</small>
                  </div>
                  <div class="divider"></div>
                  <small class="note">Payment is usually verified within 10 minutes after successful transfer.</small>
                </div>
              </div>
              <div id="bca" class="form-check w-100 collapsed">
                <span><img src="{{ asset('storage/icons/bank-cb.svg') }}" alt="cb logo" width="40px"></span>
                <input type="radio" id="bank_bca" class="bank" name="bank_id" value="3" {{ old('bank_id')=='3'
                  ? 'checked' : '' }} style="appearance: none;">
                <label for="bank_bca" class="colapse_pilih_bank" data-bs-toggle="collapse" data-bs-target="#section_bca"
                  aria-expanded="false" style="cursor: pointer;" onclick="hideBankMessage()">CB Bank</label>
                <div id="section_bca" class="accordion-collapse collapse fade collapse-pilih-bank"
                  data-bs-parent="#collapseCC">
                  <!-- collapse pilih bank -->
                  <div class="divider"></div>
                  <div class="d-flex justify-content-between">
                    <small class="rek-title">Admin Account Number:</small>
                    <small class="rek-title">Account Name:</small>
                  </div>
                  <div class="rek-content d-flex justify-content-between mt-1">
                    <small class="no-rek">0076543210987654</small>
                    <small class="salin-rek">Laracoffee Co., Ltd.</small>
                  </div>
                  <div class="divider"></div>
                  <small class="note">Payment is usually verified within 10 minutes after successful transfer.</small>
                </div>
              </div>
              <div id="bni" class="form-check w-100 collapsed">
                <span><img src="{{ asset('storage/icons/bank-uab.svg') }}" alt="uab logo" width="40px"></span>
                <input type="radio" id="bank_bni" class="bank" name="bank_id" value="4" {{ old('bank_id')=='4'
                  ? 'checked' : '' }} style="appearance: none;">
                <label for="bank_bni" class="colapse_pilih_bank" data-bs-toggle="collapse" data-bs-target="#section_bni"
                  aria-expanded="false" style="cursor: pointer;" onclick="hideBankMessage()">UAB Bank</label>
                <div id="section_bni" class="accordion-collapse collapse fade collapse-pilih-bank"
                  data-bs-parent="#collapseCC">
                  <!-- collapse pilih bank -->
                  <div class="divider"></div>
                  <div class="d-flex justify-content-between">
                    <small class="rek-title">Admin Account Number:</small>
                    <small class="rek-title">Account Name:</small>
                  </div>
                  <div class="rek-content d-flex justify-content-between mt-1">
                    <small class="no-rek">0045678901234567</small>
                    <small class="salin-rek">Laracoffee Co., Ltd.</small>
                  </div>
                  <div class="divider"></div>
                  <small class="note">Payment is usually verified within 10 minutes after successful transfer.</small>
                </div>
              </div>
              @error('bank_id')
              <div class="text-danger mt-3" id="bank_id_alert">{{ $message }}</div>
              @enderror

              <!-- petunjuk -->
              <div class="container mt-3" id="container-petunjuk">
                <div class="mt-4">
                  <h6>Transfer Instructions</h6>
                  <p class="text-muted">Use your selected Myanmar bank app or ATM and transfer to the account shown
                    above. Keep your transfer screenshot and upload it as payment proof.</p>
                </div>
                <div class="accordion" id="accordionPetunjuk">
                  <div class="item">
                    <div class="item-header" id="headingOne">
                      <h2 class="mb-0">
                        <button class="btn btn-link collapsed d-flex justify-content-between align-items-center"
                          type="button" data-bs-toggle="collapse" data-bs-target="#atm" aria-expanded="false"
                          aria-controls="atm">
                          <div class="title-accordion-petunjuk">ATM</div>
                          <img class="title-accordion-petunjuk" src="{{ asset('storage/icons/angle-down.svg') }}"
                            alt="angle down fas icon" width="18px">
                        </button>
                      </h2>
                    </div>
                    <div id="atm" class="collapse" aria-labelledby="headingOne" data-bs-parent="#accordionPetunjuk">
                      <div class="t-p">
                        <ol>
                          <li>Go to Transfer menu on the ATM.</li>
                          <li>Choose transfer to another account and enter the admin account number shown above.</li>
                          <li>Enter the exact payment amount and confirm the transaction.</li>
                        </ol>
                      </div>
                    </div>
                  </div>
                  <div class="item">
                    <div class="item-header" id="headingTwo">
                      <h2 class="mb-0">
                        <button class="btn btn-link collapsed d-flex justify-content-between align-items-center"
                          type="button" data-bs-toggle="collapse" data-bs-target="#e-banking" aria-expanded="false"
                          aria-controls="e-banking">
                          <div class="title-accordion-petunjuk">E-Banking</div>
                          <img class="title-accordion-petunjuk" src="{{ asset('storage/icons/angle-down.svg') }}"
                            alt="angle down fas icon" width="18px">
                        </button>
                      </h2>
                    </div>
                    <div id="e-banking" class="collapse" aria-labelledby="headingTwo"
                      data-bs-parent="#accordionPetunjuk">
                      <div class="t-p">
                        <ol>
                          <li>Open your bank internet banking portal.</li>
                          <li>Choose fund transfer and enter the selected admin account number.</li>
                          <li>Verify amount and reference, then submit the transfer.</li>
                        </ol>
                      </div>
                    </div>
                  </div>
                  <div class="item">
                    <div class="item-header" id="headingThree">
                      <h2 class="mb-0">
                        <button class="btn btn-link collapsed d-flex justify-content-between align-items-center"
                          type="button" data-bs-toggle="collapse" data-bs-target="#m-banking" aria-expanded="false"
                          aria-controls="m-banking">
                          <div class="title-accordion-petunjuk">M-Banking</div>
                          <img class="title-accordion-petunjuk" src="{{ asset('storage/icons/angle-down.svg') }}"
                            alt="angle down fas icon" width="18px">
                        </button>
                      </h2>
                    </div>
                    <div id="m-banking" class="collapse" aria-labelledby="headingThree"
                      data-bs-parent="#accordionPetunjuk">
                      <div class="t-p">
                        <ol>
                          <li>Open your mobile banking app (KBZPay/AYA iBanking/CBPay/UAB app).</li>
                          <li>Transfer to the selected admin account number and input the exact order amount.</li>
                          <li>Take a screenshot of the successful transfer and upload it on your order page.</li>
                        </ol>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="d-flex justify-content-end">
                  <a class="btn btn-info px-2 py-1 modern-link-btn" href="#TransferInstructionsModal"
                    data-bs-toggle="modal">See
                    More</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        {{-- COD --}}
        <div class="accordion-item mb-3 border payment-card {{ old('payment_method')=='2' ? 'payment-card-active' : '' }}"
          data-payment-card="cod">
          <h2 class="h5 px-4 py-3 accordion-header d-flex justify-content-between align-items-center">
            <div class="form-check w-100 collapsed">
              <input class="form-check-input" type="radio" name="payment_method" id="cod" data-bs-toggle="collapse"
                data-bs-target="#collapsePP" aria-expanded="false" value="2" {{ old('payment_method')=='2' ? 'checked'
                : '' }} onclick="hideMessage('cod')">
              <label class="form-check-label pt-1" for="cod" data-bs-toggle="collapse" data-bs-target="#collapsePP"
                aria-expanded="false" onclick="hideMessage('cod')">
                Cash on Delivery
              </label>
              @error('payment_method')
              <div class="text-danger" id="cod_alert">{{ $message }}</div>
              @enderror
            </div>
            <span class="payment-icon-wrap">
              <i class="bi bi-check-circle-fill payment-selected-icon"></i>
              <img src="{{ asset('storage/icons/cash-on-delivery.png') }}" height="50px" alt="logo COD" />
            </span>
          </h2>
          <div id="collapsePP" class="accordion-collapse collapse  {{ old('payment_method')==2 ? 'show' : '' }}"
            data-bs-parent="#accordionMain">
            <div class="accordion-body">
              <div class="content-cod">
                <div class="note-cod">Note: use this method if you want to do COD transactions</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Right -->
    <div class="col-12 col-lg-3 order-1 order-lg-2">
      <div class="card position-sticky top-0 summary-card">
        <div class="p-3 bg-light bg-opacity-10">
          <h6 class="card-title mb-3">Order Summary</h6>
          {{-- loading --}}
          <div id="loading_transaction" style="display: none">
            <lottie-player src="https://assets8.lottiefiles.com/packages/lf20_raiw2hpe.json" background="transparent"
              speed="1" style="width: auto; height: 125px;" loop autoplay>
            </lottie-player>
          </div>
          {{-- transaction resume --}}
          <div id="transaction">
            <div class="d-flex justify-content-between mb-1 small summary-row">
              <span>Subtotal</span> <span><span>Ks </span> <span id="sub-total">0</span></span>
            </div>
            <div class="d-flex justify-content-between mb-1 small summary-row">
              <span>Delivery</span><span>
                <span>Ks </span><span id="shipping" data-shippingCost="0">0</span>
              </span>
            </div>

            <input type="hidden" name="coupon_used" id="couponUsed" value="0">

            <div class="d-flex justify-content-between mb-1 small summary-row">
              <span>Coupon
                @if (auth()->user()->coupon == 0)
                (no coupon)
                @else
                <span class="align-items-center">
                  <label for="use_coupon" style="cursor:pointer">(use coupon</label>
                </span>
                <span>
                  <input id="use_coupon" type="checkbox" onchange="changeStatesCoupon()">
                </span>
                )
                @endif
              </span><span><span></span><span id="coupon" data-valueCoupon="{{ auth()->user()->coupon }}"
                  data-couponValue="{{ $couponValueMmk }}">
                  {{ auth()->user()->coupon }} Coupon
                </span></span>
            </div>
            <div class="d-flex justify-content-between mb-1 small summary-row text-muted">
              <span>Coupon value</span><span>Ks {{ number_format($couponValueMmk) }} each</span>
            </div>
            @if (auth()->user()->coupon != 0)
            <div class="d-flex justify-content-between mb-1 small text-danger summary-row">
              <span>Coupon used</span> <span><span id="couponUsedShow">0 coupon</span></span>
            </div>
            @endif
          </div>
          <hr>
          <div class="d-flex justify-content-between mb-3 summary-total">
            <span class="summary-total-label">TOTAL</span> <strong class="text-dark"><span>Ks </span><span
                id="total">0</span></strong>
            <input type="hidden" name="total_price" id="total_price" value="{{ old('total_price', '0') }}">
          </div>
          <div class="form-group small mb-3">
            Make sure you really understand the order you make. If you want to get more information please contact <a
              class="link-danger"
              href="https://wa.me/6281230451084?text=Saya%20ingin%20menanyakan%20detail%20terkait%20produk%20anda"
              target="_blank" style="text-decoration: none;">@admin</a>
          </div>
          <button type="submit" class="btn btn-primary w-100 mt-2 modern-submit-btn d-none d-lg-block">Submit
            Order</button>
          <div class="trust-row d-none d-lg-flex">
            <span><i class="bi bi-geo-alt"></i> Yangon only</span>
            <span><i class="bi bi-shield-lock"></i> Secure payment</span>
            <span><i class="bi bi-headset"></i> Support</span>
          </div>
        </div>
      </div>
      <div class="mobile-submit-bar d-lg-none">
        <button type="submit" class="btn btn-primary modern-submit-btn w-100">Submit Order</button>
        <div class="trust-row">
          <span><i class="bi bi-geo-alt"></i> Yangon only</span>
          <span><i class="bi bi-shield-lock"></i> Secure</span>
          <span><i class="bi bi-headset"></i> Support</span>
        </div>
      </div>
      </form>
    </div>
  </div>
</div>
@endsection
