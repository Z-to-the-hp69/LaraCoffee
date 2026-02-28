@extends('/layouts/main')

@push('css-dependencies')
<link href="/css/review.css" rel="stylesheet" />
@endpush

@push('scripts-dependencies')
<script src="/js/review.js"></script>
@endpush

@push('modals-dependencies')
@include('/partials/review/edit_review_modal')
@endpush

@section('content')
<div class="container-xl review-page">

  <!-- flasher -->
  @if(session()->has('message'))
  {!! session("message") !!}
  @endif

  <div class="review-hero">
    <h1 class="review-title">Product Reviews</h1>
    <p class="review-subtitle mb-0">See what customers think before you order.</p>
  </div>

  <div class="col-md-12">
    <div class="offer-dedicated-body-left">
      <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade active show" id="pills-reviews" role="tabpanel" aria-labelledby="pills-reviews-tab">
          <!-- overview produk -->
          <div id="overview-product"
            class="bg-white rounded shadow-sm p-4 mb-4 clearfix restaurant-detailed-star-rating mt-3 review-card">
            <div class="row">
              <div class="col-12 col-sm-auto mb-3">
                <div class="review-product-visual">
                  <img class="img-account-profile mb-2 review-product-image" src="{{ asset('storage/' . $product->image) }}"
                    width="200"
                    alt="" />
                  <span class="coffee-steam steam-1"></span>
                  <span class="coffee-steam steam-2"></span>
                  <span class="coffee-steam steam-3"></span>
                </div>
              </div>
              <div class="col d-flex flex-column flex-sm-row justify-content-between mb-3">
                <div class="text-sm-left mb-2 mb-sm-0">
                  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <h4 class="pt-sm-2 pb-1 mb-0 text-nowrap review-product-title">
                      {{ $product->product_name }}
                    </h4>
                    <div class="product-rating-snapshot">
                      <i class="fa fa-star"></i>
                      <span>{{ round($rate, 1) }}</span>
                      <small>({{ count($reviews) }} reviews)</small>
                    </div>
                  </div>

                  <div class="product-chip-row mt-2">
                    <span class="product-chip product-chip-type">
                      <i class="bi bi-cup-hot"></i>
                      <span>Coffee</span>
                    </span>
                    <span class="product-chip product-chip-profile">
                      <i class="bi bi-compass"></i>
                      <span>Profile: {{ $product->orientation }}</span>
                    </span>
                    <span class="product-chip product-chip-delivery">
                      <i class="bi bi-geo-alt"></i>
                      <span>Yangon Delivery</span>
                    </span>
                  </div>

                  <div class="text-muted review-product-desc mt-3">
                    <p class="mb-2 description-text description-collapsed" id="productDescriptionText">
                      {{ $product->description }}
                    </p>
                    <button type="button" class="description-toggle-btn" id="descriptionToggleBtn"
                      data-expanded="0">Read more</button>
                  </div>

                  <div class="product-meta-badges mt-3">
                    <span class="product-meta-badge badge-price">Price: Ks {{ $product->price }}</span>
                    <span class="product-meta-badge badge-stock">In stock: {{ $product->stock }}</span>
                  </div>

                  <div class="mt-3">
                    <a href="/order/make_order/{{ $product->id }}" class="btn btn-dark modern-review-submit me-2">Order
                      Now</a>
                    @if ($isPurchased && !$isReviewed)
                    <a href="#createReviewCard" class="btn btn-outline-secondary modern-review-btn">Write Review</a>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- grafik rating dan review -->
          <div class="bg-white rounded shadow-sm p-4 mb-4 clearfix graph-star-rating review-card">
            <h5 class="mb-0 mb-4">Ratings and Reviews</h5>
            <div class="graph-star-rating-header d-flex align-items-center justify-content-between flex-wrap gap-2">
              <div class="ratings">
                <?php
                $rating_sum = round($rate, 2);
                for ($i = 1; $i <= 5; $i++) {
                  if ($rating_sum >= $i) {
                    echo '<i class="fa fa-star rating-color"></i>';
                  } else if ($rating_sum >= $i - 0.5) {
                    echo '<i class="fa fa-star-half-stroke rating-color"></i>';
                  } else {
                    echo '<i class="fa fa-star"></i>';
                  }
                }
                ?>
              </div>
              <p class="text-black mb-4 mt-2 review-rate-text">Rated
                {{ round($rate, 2) }} out of 5
              </p>
            </div>
            <div class="graph-star-rating-body">
              @for ($star = 4; 0 <= $star; $star--) <div class="rating-list">
                <div class="rating-list-left text-black">
                  {{ $star + 1 }} Star
                </div>
                <div class="rating-list-center">
                  <div class="progress">
                    <div style="width: {{ ($sum == 0) ? 0 : $starCounter[$star] / $sum * 100 }}%"
                      aria-valuemax="{{ $star }}" aria-valuemin="0" aria-valuenow="<?= $star; ?>" role="progressbar"
                      class="progress-bar bg-warning">
                    </div>
                  </div>
                </div>
                <div class="rating-list-right text-black">
                  {{ ($sum == 0) ? 0 : round($starCounter[$star] / $sum * 100) }}%
                </div>
            </div>
            @endfor
          </div>
        </div>

        <!-- Reply rating dan review dari user -->
          <div class="bg-white rounded shadow-sm p-4 mb-4 restaurant-detailed-ratings-and-reviews review-card">
            <div class="d-flex justify-content-between">
              <h5 class="mb-1">All Ratings and Reviews</h5>
            <a href="#overview-product" class="btn btn-outline-secondary btn-sm float-end modern-review-btn">Scroll to Product</a>
          </div>
          <div class="reviews-members pt-4 pb-4">

            @if ($reviews != "[]")
            <!-- content review -->
            <?php foreach ($reviews as $review) : ?>
            <div class="media d-flex review-item">
              <a href="#"><img alt="Generic placeholder image" src="{{ asset('storage/' . $review->user->image) }}"
                  class="mr-3 mt-3 rounded-pill"></a>
              <div class="media-body w-100">
                <div class="d-flex justify-content-between align-items center">
                  <div class="reviews-members-header">
                    <!-- star reviews -->
                    <div class="ratings">
                      <?php
                      $rating_sum = $review["rating"];
                      for ($i = 0; $i < 5; $i++) {
                        if ($i < $rating_sum) {
                          echo '<i class="fa fa-star rating-color" style="font-size:  0.75rem;"></i>';
                        } else {
                          echo '<i class="fa fa-star" style="font-size: 0.75rem;"></i>';
                        }
                      }
                      ?>
                    </div>
                    <h6 class="my-1"><a class="text-black" href="#">@
                        {{ $review->user->username }}
                      </a></h6>
                    <small>
                      <p class="text-muted">
                        {{ $review->created_at }}
                      </p>
                    </small>
                  </div>
                  @if (auth()->user()->id == $review->user_id)
                  <div class="col-2 d-flex justify-content-evenly review-actions">
                    <a class="link_edit_review" title="edit review" data-idReview="{{ $review->id }}">
                      <button class="btn btn-primary p-1 modern-action-btn"><i
                          class="fas fa-fw fa-solid fa-pen-nib m-0 "></i></button>
                    </a>
                    <form action="/review/delete_review/{{ $review->id }}" method="post" id="form_delete_review">
                      @csrf
                      <button class="btn btn-danger p-1 modern-action-btn" id="button_delete_review"><i
                          class="fas fa-fw fa-solid fa-trash-can m-0 "></i></button>
                    </form>
                  </div>
                  @endif
                </div>
                <div class="reviews-members-body">
                  <p>
                    {{ $review->review }}
                  </p>
                </div>
                <?php if ($review->is_edit == 1) : ?>
                <div class="w-100 d-flex justify-content-end">
                  <small class="text-muted">Review has been edited at {{ $review->updated_at }}</small>
                </div>
                <?php endif; ?>
              </div>
            </div>
            <?php endforeach; ?>
            @else
            <p class="link-grey">Oops, this product has no reviews for now.</p>
            @endif
          </div>
        </div>

        @if ($isPurchased && !$isReviewed)
        <!-- Form inputan ulasan -->
        <form action="/review/add_review" method="post">
          @csrf
          <div class="bg-white rounded shadow-sm p-4 mb-5 rating-review-select-page review-card" id="createReviewCard">
            <h5 class="mb-4">Create your review</h5>

            <p style="margin-bottom: 0 !important;">Choose star</p>

            <!-- star rating -->
            <div class="rating-wrapperr">

              <!-- star 5 -->
              <input type="radio" id="5-star-rating" name="rating" value="5" {{ old("rating")=="5" ? 'checked' : '' }}>
              <label for="5-star-rating" class="star-rating">
                <i class="fas fa-star d-inline-block"></i>
              </label>

              <!-- star 4 -->
              <input type="radio" id="4-star-rating" name="rating" value="4" {{ old("rating")=="4" ? 'checked' : '' }}>
              <label for="4-star-rating" class="star-rating star">
                <i class="fas fa-star d-inline-block"></i>
              </label>

              <!-- star 3 -->
              <input type="radio" id="3-star-rating" name="rating" value="3" {{ old("rating")=="3" ? 'checked' : '' }}>
              <label for="3-star-rating" class="star-rating star">
                <i class="fas fa-star d-inline-block"></i>
              </label>

              <!-- star 2 -->
              <input type="radio" id="2-star-rating" name="rating" value="2" {{ old("rating")=="2" ? 'checked' : '' }}>
              <label for="2-star-rating" class="star-rating star">
                <i class="fas fa-star d-inline-block"></i>
              </label>

              <!-- star 1 -->
              <input type="radio" id="1-star-rating" name="rating" value="1" {{ old("rating")=="1" ? 'checked' : '' }}>
              <label for="1-star-rating" class="star-rating star">
                <i class="fas fa-star d-inline-block"></i>
              </label>
            </div>
            @error('rating')
            <div class="text-danger">{{ $message }}</div>
            @enderror

            <input type="hidden" id="product_id" name="product_id" value="{{ $product->id }}">
            <div class="form-group">
              <label>your review</label>
              <input class="form-control modern-review-input" name="review" id="review" value="{{ old(" review") }}">
              @error('review')
              <div class="text-danger">{{ $message }}</div>
              @enderror
            </div>
            <div class="form-group mt-3">
              <button class="btn btn-dark btn-sm modern-review-submit" type="submit"> Submit Review </button>
            </div>
          </div>
        </form>
        @endif
      </div>
    </div>
  </div>
</div>
</div>
@endsection
