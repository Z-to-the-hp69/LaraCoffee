<main class="customer-home">
  <section class="customer-hero">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <p class="customer-kicker mb-2">Freshly Roasted Daily</p>
          <h1 class="customer-hero-title mb-3">Professional Coffee Experience, Delivered to Your Door</h1>
          <p class="customer-hero-subtitle mb-4">
            Discover curated beans and signature drinks from Laracoffee. Order in minutes and enjoy cafe quality at home.
          </p>
          <div class="customer-hero-actions">
            <a href="/product" class="btn customer-btn customer-btn-primary">Shop Coffee</a>
            <a href="/order/order_history" class="btn customer-btn customer-btn-ghost">My Orders</a>
          </div>
          <div class="customer-hero-metrics mt-4">
            <div class="customer-metric-card">
              <span>Active Products</span>
              <strong>{{ number_format($customerInsights['active_products'] ?? 0) }}+</strong>
            </div>
            <div class="customer-metric-card">
              <span>Customer Rating</span>
              <strong>{{ number_format($customerInsights['avg_rating'] ?? 0, 1) }}/5</strong>
            </div>
            <div class="customer-metric-card">
              <span>Verified Reviews</span>
              <strong>{{ number_format($customerInsights['total_reviews'] ?? 0) }}+</strong>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="customer-hero-media">
            <img src="{{ asset('storage/home/hero.png') }}" alt="Cute coffee artwork" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="customer-trust">
    <div class="container">
      <div class="row g-3">
        <div class="col-12 col-md-6 col-xl-3">
          <article class="customer-trust-card">
            <i class="fas fa-seedling"></i>
            <h3>Fresh Roast Quality</h3>
            <p>Beans prepared with consistent quality standards and flavor profiles.</p>
          </article>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
          <article class="customer-trust-card">
            <i class="fas fa-truck-fast"></i>
            <h3>Reliable Delivery</h3>
            <p>Fast and trackable delivery with careful packaging for freshness.</p>
          </article>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
          <article class="customer-trust-card">
            <i class="fas fa-shield-heart"></i>
            <h3>Secure Checkout</h3>
            <p>Trusted payment process designed for smooth and safe transactions.</p>
          </article>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
          <article class="customer-trust-card">
            <i class="fas fa-headset"></i>
            <h3>Support Team</h3>
            <p>Quick assistance for product, order, and delivery related questions.</p>
          </article>
        </div>
      </div>
    </div>
  </section>

  <section class="customer-featured">
    <div class="container">
      <div class="customer-section-head">
        <div>
          <p class="customer-kicker mb-1">Customer Favorites</p>
          <h2 class="mb-1">Featured Products</h2>
          <p class="mb-0">Popular picks from customers this week.</p>
        </div>
        <a href="/product" class="btn customer-btn customer-btn-ghost">View All Products</a>
      </div>

      <div class="row g-3 mt-1">
        @forelse($featuredProducts ?? [] as $product)
        @php
        $finalPrice = $product->discount > 0 ? ((100 - $product->discount) / 100) * $product->price : $product->price;
        @endphp
        <div class="col-12 col-sm-6 col-xl-4">
          <article class="customer-product-card">
            <div class="customer-product-image-wrap">
              <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}" class="customer-product-image" />
            </div>
            <div class="customer-product-body">
              <h3>{{ $product->product_name }}</h3>
              <p>{{ \Illuminate\Support\Str::limit($product->orientation, 88) }}</p>
              <div class="customer-product-meta">
                <div class="customer-price-wrap">
                  <strong>Ks {{ number_format($finalPrice, 0) }}</strong>
                  @if($product->discount > 0)
                  <small>Ks {{ number_format($product->price, 0) }}</small>
                  @endif
                </div>
                <div class="customer-product-pills">
                  <span class="customer-stock">Stock {{ number_format($product->stock) }}</span>
                </div>
              </div>
              <div class="customer-product-actions">
                <a href="/review/product/{{ $product->id }}" class="btn customer-btn customer-btn-ghost">Review</a>
                <a href="/order/make_order/{{ $product->id }}" class="btn customer-btn customer-btn-primary">Order</a>
              </div>
            </div>
          </article>
        </div>
        @empty
        <div class="col-12">
          <div class="customer-empty-state">Featured products will appear here once items are available in stock.</div>
        </div>
        @endforelse
      </div>
    </div>
  </section>

  <section class="customer-story">
    <div class="container">
      <div class="row g-3">
        <div class="col-12 col-lg-4">
          <article class="customer-story-card">
            <h3>Crafted Selection</h3>
            <p>Every product is selected to give clear flavor and balanced quality in every cup.</p>
          </article>
        </div>
        <div class="col-12 col-lg-4">
          <article class="customer-story-card">
            <h3>Simple Ordering</h3>
            <p>Browse, choose, and confirm your order in a smooth and predictable checkout flow.</p>
          </article>
        </div>
        <div class="col-12 col-lg-4">
          <article class="customer-story-card">
            <h3>Rewarding Loyalty</h3>
            <p>Earn points with purchases and convert them into direct value on future orders.</p>
          </article>
        </div>
      </div>
    </div>
  </section>

  <section class="customer-reward-cta">
    <div class="container">
      <div class="customer-reward-box">
        <div>
          <p class="customer-kicker mb-1">Member Benefits</p>
          <h2 class="mb-2">Get More From Every Cup</h2>
          <p class="mb-0">Track your points and turn loyalty into savings on your next coffee order.</p>
        </div>
        <a href="/point/user_point" class="btn customer-btn customer-btn-primary">View My Points</a>
      </div>
    </div>
  </section>
</main>
