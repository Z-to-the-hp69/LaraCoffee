<!-- Order Data Admin -->
<div class="admin-order-board">
  @foreach ($orders as $row)
  <article class="admin-order-row">
    <div class="admin-order-main">
      <div class="admin-order-product">
        <img src="{{ asset('storage/'. $row->product->image) }}" class="admin-order-thumb" alt="{{ $row->product->product_name }}" />
        <div>
          <h5 class="admin-order-title mb-1">{{ $row->product->product_name }}</h5>
          <div class="admin-order-sub">Order #{{ $row->id }} · {{ $row->created_at->format('d M Y') }}</div>
        </div>
      </div>

      <div class="admin-order-grid">
        <div class="admin-meta-item">
          <span class="admin-meta-label">Customer</span>
          <a href="/home/customers?username={{ $row->user->username }}" class="admin-meta-value">{{ '@' . $row->user->username }}</a>
        </div>
        <div class="admin-meta-item">
          <span class="admin-meta-label">Payment</span>
          <span class="admin-meta-value">{{ $row->payment->payment_method }}</span>
        </div>
        <div class="admin-meta-item">
          <span class="admin-meta-label">Quantity</span>
          <span class="admin-meta-value">{{ $row->quantity }} pcs</span>
        </div>
        <div class="admin-meta-item">
          <span class="admin-meta-label">Total</span>
          <span class="admin-meta-value">Ks {{ $row->total_price }}</span>
        </div>
      </div>

      <div class="admin-order-note">
        {{ (isset($row->refusal_reason)) ? $row->refusal_reason : $row->note->order_notes }}
      </div>
    </div>

    <div class="admin-order-side">
      <label class="badge bg-{{ $row->status->style }} admin-order-status">
        {{ $row->status->order_status }}
      </label>
      <button class="btn btn-sm admin-order-action order-detail-link" title="order detail" data-id="{{ $row->id }}"
        data-dipesan="{{ $row->created_at->format('d M Y') }}">
        Review & Actions
      </button>
      @if ((int)$row->status_id === 5 && (int)$row->is_done === 0)
      <form method="post" action="/order/archive_order/{{ $row->id }}" class="w-100 archive-order-inline-form">
        @csrf
        <button class="btn btn-sm btn-outline-secondary w-100 button-archive-order-inline" type="button">
          Archive
        </button>
      </form>
      @endif
    </div>
  </article>
  @endforeach
</div>
