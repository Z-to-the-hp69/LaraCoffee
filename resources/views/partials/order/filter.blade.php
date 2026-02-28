<div class="panel-heading d-flex justify-content-between align-items-center order-filter-bar">
  <div>
    <h1 class="main-title mb-1">
      <?= $title; ?>
    </h1>
    <p class="order-filter-subtitle mb-0">Track orders, review status, and take action quickly.</p>
  </div>
  @if ($title == "Order Data")
  <div class="btn-group pull-right">
    <div class="btn-group">
      <button type="button" class="btn btn-default btn-xs dropdown-toggle modern-filter-btn" data-bs-toggle="dropdown">
        Filter Status
        <i class="fa fa-filter"></i></button>
      <ul class="dropdown-menu dropdown-menu-end">
        @foreach ($status as $item)
        @if ($item->id != "4")
        <a href="/order/order_data/{{ $item->id }}">
          <li class="dropdown-item">{{ $item->order_status }}
          </li>
        </a>
        @endif
        @endforeach
        <li>
          <hr class="dropdown-divider">
        </li>
        <a href="/order/order_data">
          <li class="dropdown-item">Show All
          </li>
        </a>
      </ul>
    </div>
  </div>
  @endif
</div>

@if ($title == "Order Data")
@php
$pendingCount = $orders->where('status_id', 2)->count();
$approvedCount = $orders->whereIn('status_id', [1, 4])->count();
$totalOrderCount = $orders->count();
$totalRevenue = $orders->sum('total_price');
$isAdmin = auth()->user()->role_id == 1;
@endphp
@if ($isAdmin)
<div class="order-status-tabs">
  <a href="/order/order_data" class="order-status-tab {{ empty($activeStatus) ? 'order-status-tab-active' : '' }}">All</a>
  <a href="/order/order_data/2"
    class="order-status-tab {{ isset($activeStatus) && $activeStatus == 2 ? 'order-status-tab-active' : '' }}">Pending</a>
  <a href="/order/order_data/1"
    class="order-status-tab {{ isset($activeStatus) && $activeStatus == 1 ? 'order-status-tab-active' : '' }}">Approved</a>
  <a href="/order/order_data/5"
    class="order-status-tab {{ isset($activeStatus) && $activeStatus == 5 ? 'order-status-tab-active' : '' }}">Canceled</a>
</div>
@endif
<div class="order-kpi-strip">
  <article class="kpi-card">
    <span class="kpi-label">Open Orders</span>
    <strong class="kpi-value">{{ $totalOrderCount }}</strong>
  </article>
  <article class="kpi-card">
    <span class="kpi-label">Pending Approval</span>
    <strong class="kpi-value text-warning">{{ $pendingCount }}</strong>
  </article>
  <article class="kpi-card">
    <span class="kpi-label">Approved / Done</span>
    <strong class="kpi-value text-success">{{ $approvedCount }}</strong>
  </article>
  <article class="kpi-card">
    <span class="kpi-label">Current Basket</span>
    <strong class="kpi-value">Ks {{ $totalRevenue }}</strong>
  </article>
</div>
@endif
