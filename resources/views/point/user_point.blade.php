@extends('/layouts/main')

@push('css-dependencies')
<link rel="stylesheet" type="text/css" href="/css/point.css" />
@endpush

@push('scripts')
<script>
(function () {
  document.addEventListener('DOMContentLoaded', function () {
    var fill = document.querySelector('.cup-fill');
    if (fill) {
      var target = parseInt(fill.dataset.target || '0', 10);
      if (isNaN(target)) target = 0;
      target = Math.max(0, Math.min(100, target));
      var visualTarget = target;

      var last = parseInt(localStorage.getItem('laracoffee_cup_progress') || '0', 10);
      if (isNaN(last)) last = 0;
      last = Math.max(0, Math.min(100, last));
      var visualLast = last;

      fill.classList.add('no-transition');
      fill.style.height = visualLast + '%';

      requestAnimationFrame(function () {
        setTimeout(function () {
          fill.classList.remove('no-transition');
          fill.style.height = visualTarget + '%';
          localStorage.setItem('laracoffee_cup_progress', String(target));
        }, 30);
      });
    }

    var scrollBtn = document.querySelector('.js-smooth-scroll');
    if (scrollBtn) {
      scrollBtn.addEventListener('click', function (e) {
        var targetId = this.getAttribute('href');
        var target = targetId ? document.querySelector(targetId) : null;
        if (!target) return;
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    }

    var coupons = {{ (int) auth()->user()->coupon }};
    if (coupons > 0) {
      var layer = document.getElementById('confetti-layer');
      if (!layer) return;

      var colors = ['#8b5a2b', '#c88b47', '#f3d4a2', '#5da66f'];
      for (var i = 0; i < 24; i++) {
        var dot = document.createElement('span');
        dot.className = 'confetti-dot';
        dot.style.left = (Math.random() * 100) + '%';
        dot.style.top = '-10px';
        dot.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
        dot.style.animationDelay = (Math.random() * 0.8) + 's';
        dot.style.animationDuration = (1.8 + Math.random() * 1.8) + 's';
        layer.appendChild(dot);
      }

      setTimeout(function () {
        if (layer) layer.innerHTML = '';
      }, 4200);
    }
  });
})();
</script>
@endpush

@section('content')
<div class="container-fluid px-3 rewards-page">
  @if(session()->has('message'))
  {!! session('message') !!}
  @endif

  @php
    $points = (int) auth()->user()->point;
    $coupons = (int) auth()->user()->coupon;
    $pointsTarget = 50;

    if ($points < $pointsTarget) {
      $progressPercent = (int) floor(($points / $pointsTarget) * 100);
      $pointsNeeded = $pointsTarget - $points;
      $remainingPoints = $points;
    } else {
      $remainingPoints = $points % $pointsTarget;
      $progressPercent = ($remainingPoints == 0)
        ? 100
        : (int) floor(($remainingPoints / $pointsTarget) * 100);
      $pointsNeeded = ($remainingPoints == 0)
        ? 0
        : $pointsTarget - $remainingPoints;
    }

    $walletValue = $coupons * $couponValueMmk;

    if ($points >= 200) {
      $levelTitle = 'Espresso Elite';
    } elseif ($points >= 100) {
      $levelTitle = 'Cappuccino Champ';
    } elseif ($points >= 50) {
      $levelTitle = 'Latte Lover';
    } else {
      $levelTitle = 'Bean Starter';
    }

    $firstSipUnlocked = $points >= 1;
    $completedOrdersCount = (int) ($completedOrdersCount ?? 0);
    $fiveOrdersUnlocked = $completedOrdersCount >= 5;
    $couponUnlocked = $points >= 50 || $coupons > 0;
    $canConvert = $points >= 50;
  @endphp

  <section class="card border-0 shadow-sm rewards-hero mb-4" aria-label="Rewards hero">
    <div class="card-body p-4 p-lg-5">
      <div class="row g-4 align-items-center">
        <div class="col-12 col-lg-8">
          {{-- <p class="hero-kicker mb-2">Laracoffee Rewards Game</p> --}}
          <h1 class="hero-title mb-2">{{ number_format($points) }} Points</h1>
          <p class="hero-level mb-2">Level: <strong>{{ $levelTitle }}</strong></p>
          <p class="hero-subtitle mb-4">Keep sipping to unlock your next coupon!</p>

          <div class="d-flex flex-wrap gap-2">
            <a href="/product" class="btn hero-btn hero-btn-primary" aria-label="Earn points by shopping products">Earn Points</a>
            <a href="#coupons-section" class="btn hero-btn hero-btn-secondary js-smooth-scroll" aria-label="Scroll to coupons section">See Coupons</a>
          </div>
        </div>

        <div class="col-12 col-lg-4">
          <article class="hero-mini card border-0">
            <div class="card-body p-3">
              <p class="mini-label mb-1">Wallet Coupons</p>
              <h2 class="mini-value mb-1">{{ number_format($coupons) }}</h2>
              <p class="mini-note mb-0">Total value: Ks {{ number_format($walletValue) }}</p>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>

  <section class="row g-3 mb-4" aria-label="Progress and redeem">
    <div class="col-12 col-lg-7">
      <article class="card border-0 shadow-sm h-100 progress-card">
        <div class="card-body p-4">
          <h2 class="section-title mb-3">Coffee Cup Progress</h2>

          <div class="cup-wrap" aria-label="Coffee cup progress">
            <div class="cup-doodle" role="img" aria-label="Coffee cup fill progress">
              <div class="cup-liquid">
                <div class="cup-fill" data-target="{{ $progressPercent }}" style="height: {{ $progressPercent }}%;"></div>
              </div>

              <div class="cup-face" aria-hidden="true">
                <span class="eye left"></span>
                <span class="eye right"></span>
                <span class="mouth"></span>
              </div>
            </div>

            <div class="cup-handle" aria-hidden="true"></div>
          </div>

          <div class="progress-meta mt-3">
            <span class="progress-pill">{{ $remainingPoints }}/{{ $pointsTarget }}</span>
            @if($pointsNeeded > 0)
            <p class="mb-0 text-muted">Need {{ $pointsNeeded }} more points</p>
            @else
            <p class="mb-0 text-success fw-semibold">Coupon ready to redeem!</p>
            @endif
          </div>
        </div>
      </article>
    </div>

    <div class="col-12 col-lg-5">
      <article class="card border-0 shadow-sm h-100 redeem-card">
        <div class="card-body p-4 d-flex flex-column">
          <h2 class="section-title mb-2">Redeem Action</h2>
          <div class="redeem-header mb-3">
            <span class="redeem-chip {{ $canConvert ? 'is-ready' : 'is-locked' }}">
              {{ $canConvert ? 'READY TO REDEEM' : 'NOT ENOUGH POINTS' }}
            </span>
            <span class="redeem-hint">
              {{ $canConvert ? 'Convert now and get +1 coupon 🎉' : 'Earn points to unlock 🔒' }}
            </span>
          </div>
          <p class="text-muted mb-3">Exchange rate: <strong>50 points = 1 coupon</strong></p>

          <div class="redeem-stats mb-4">
            <div class="redeem-line">
              <span>Current Points</span>
              <strong>{{ number_format($points) }}</strong>
            </div>
            <div class="redeem-line">
              <span>Current Coupons</span>
              <strong>{{ number_format($coupons) }}</strong>
            </div>
          </div>

          <form action="/point/convert_point" method="post" class="mt-auto" aria-label="Convert points to coupon form">
            @csrf
            <button
              type="submit"
              class="btn redeem-btn w-100 {{ $canConvert ? 'is-active' : 'is-disabled' }}"
              {{ $canConvert ? '' : 'disabled' }}
              title="{{ $canConvert ? 'Convert now' : 'Need more points' }}"
              aria-label="{{ $canConvert ? 'Convert 50 points to one coupon' : 'Need more points to convert' }}">
              Convert 50 Points -> +1 Coupon
            </button>
          </form>
        </div>
      </article>
    </div>
  </section>

  <section id="coupons-section" class="card border-0 shadow-sm mb-4 coupons-shell" aria-labelledby="coupons-title">
    <div class="card-body p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 id="coupons-title" class="section-title mb-0">My Coupons</h2>
        <span class="coupon-count">Wallet: {{ number_format($coupons) }}</span>
      </div>

      <div class="coupon-ticket {{ $coupons > 0 ? 'is-available' : 'is-locked' }}" aria-label="Coupon ticket">
        <div class="ticket-perf left" aria-hidden="true"></div>
        <div class="ticket-perf right" aria-hidden="true"></div>

        <div class="ticket-top mb-3">
          <span class="ticket-badge {{ $coupons > 0 ? 'is-available' : 'is-locked' }}">
            {{ $coupons > 0 ? 'AVAILABLE' : 'LOCKED' }}
          </span>
          <span class="ticket-code">LARA-COFFEE</span>
        </div>

        <p class="ticket-value mb-2">Ks {{ number_format($couponValueMmk) }}</p>

        @if($coupons > 0)
        <p class="ticket-text mb-1">You have {{ number_format($coupons) }} coupon(s) ready</p>
        @else
        <p class="ticket-text mb-1">No coupons in wallet yet</p>
        @endif

        <p class="ticket-sub mb-2">Auto-applies at checkout</p>

        <div class="d-flex flex-wrap gap-3 align-items-center">
          <small class="text-muted">Expires: -</small>
          <a href="#" class="ticket-terms">Terms</a>
        </div>
      </div>
    </div>
  </section>

  <section class="card border-0 shadow-sm mb-4 badges-shell" aria-labelledby="badges-title">
    <div class="card-body p-4">
      <h2 id="badges-title" class="section-title mb-3">Achievements</h2>

      <div class="row g-3">
        <div class="col-12 col-md-4">
          <article class="badge-tile {{ $firstSipUnlocked ? 'is-unlocked' : 'is-locked' }}" aria-label="First Sip achievement">
            <div class="badge-icon"><i class="bi {{ $firstSipUnlocked ? 'bi-award-fill' : 'bi-lock-fill' }}"></i></div>
            <h3 class="badge-title mb-1">First Sip</h3>
            <p class="badge-text mb-0">{{ $firstSipUnlocked ? 'Unlocked: earned your first point.' : 'Locked: earn your first point.' }}</p>
          </article>
        </div>

        <div class="col-12 col-md-4">
          <article class="badge-tile {{ $fiveOrdersUnlocked ? 'is-unlocked' : 'is-locked' }}" aria-label="Five Orders achievement">
            <div class="badge-icon"><i class="bi {{ $fiveOrdersUnlocked ? 'bi-award-fill' : 'bi-lock-fill' }}"></i></div>
            <h3 class="badge-title mb-1">5 Orders</h3>
            <p class="badge-text mb-0">{{ $fiveOrdersUnlocked ? 'Unlocked: completed 5 orders.' : 'Locked: complete 5 orders (' . number_format($completedOrdersCount) . '/5).' }}</p>
          </article>
        </div>

        <div class="col-12 col-md-4">
          <article class="badge-tile {{ $couponUnlocked ? 'is-unlocked' : 'is-locked' }}" aria-label="Coupon Unlocked achievement">
            <div class="badge-icon"><i class="bi {{ $couponUnlocked ? 'bi-ticket-perforated-fill' : 'bi-lock-fill' }}"></i></div>
            <h3 class="badge-title mb-1">Coupon Unlocked</h3>
            <p class="badge-text mb-0">{{ $couponUnlocked ? 'Unlocked: reward coupon reached.' : 'Locked: reach 50 points.' }}</p>
          </article>
        </div>
      </div>
    </div>
  </section>

  <div id="confetti-layer" aria-hidden="true"></div>
</div>
@endsection
