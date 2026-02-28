<!-- Order Data -->
<div class="order-list-modern">
  @foreach ($orders as $row)
  @php
  if (auth()->user()->role_id == 1) {
  $dest = "/home/customers?username=" . $row->user->username;
  }
  else {
  $dest = "/profile/my_profile";
  }
  @endphp
  <div class="order-item-card">
    <div class="order-item-media">
      <img src="{{ asset('storage/'. $row->product->image) }}" class="img-thumbnail order-item-image" />
      <span class="order-detail-link order-open-link" title="order detail" data-id="{{ $row->id }}"
        data-dipesan="{{ $row->created_at->format('d M Y') }}">
        View detail
      </span>
    </div>

    <div class="order-item-content">
      <div class="order-item-top">
        <h5 class="order-item-title mb-0">{{ $row->product->product_name }}</h5>
        <label class="badge bg-{{ $row->status->style }} order-status-badge">
          {{ $row->status->order_status }}
        </label>
      </div>

      <div class="order-item-meta">
        <span class="badge bg-primary">{{ $row->payment->payment_method }}</span>
        <span>Qty: <strong>{{ $row->quantity }}</strong></span>
        <span>Total: <strong>Ks {{ $row->total_price }}</strong></span>
      </div>

      <div class="order-item-note">
        Notes: {{ (isset($row->refusal_reason)) ? $row->refusal_reason : $row->note->order_notes }}
      </div>

      <div class="order-timeline">
        <div class="timeline-step timeline-step-done">
          <span class="timeline-dot"></span>
          <span class="timeline-label">Ordered</span>
        </div>
        <div
          class="timeline-step {{ in_array($row->status_id, [1, 4]) ? 'timeline-step-done' : '' }} {{ in_array($row->status_id, [3, 5]) ? 'timeline-step-muted' : '' }}">
          <span class="timeline-dot"></span>
          <span class="timeline-label">Approved</span>
        </div>
        <div class="timeline-step {{ $row->status_id == 4 ? 'timeline-step-done' : '' }}">
          <span class="timeline-dot"></span>
          <span class="timeline-label">Completed</span>
        </div>
        @if (in_array($row->status_id, [3, 5]))
        <div class="timeline-step timeline-step-alert">
          <span class="timeline-dot"></span>
          <span class="timeline-label">{{ ucfirst($row->status->order_status) }}</span>
        </div>
        @endif
      </div>

      @if ($row->is_done == '1')
      <div class="order-item-footnote">Order ended at {{ $row->updated_at->format('d M Y') }} by <span
          class="link-danger">@admin</span></div>
      @else
      <div class="order-item-footnote">Order created at {{ $row->created_at->format('d M Y') }} by <a href="{{ $dest }}"
          class="order-user-link">{{ "@" . $row->user->username }}</a></div>
      @endif
    </div>

    <div class="order-item-actions-col">
      <button class="btn btn-sm btn-dark-soft order-detail-link" title="order detail" data-id="{{ $row->id }}"
        data-dipesan="{{ $row->created_at->format('d M Y') }}">
        <i class="fa fa-eye"></i> Details
      </button>

      @if (auth()->user()->role_id == 2 && $row->status_id == 2)
      <a href="/order/edit_order/{{ $row->id }}" class="btn btn-sm btn-outline-secondary order-action-btn">Edit</a>
      <form method="post" action="/order/cancel_order/{{ $row->id }}" class="w-100 cancel-order-inline-form">
        @csrf
        <button class="btn btn-sm btn-outline-danger w-100 button-cancel-order-inline" type="button">
          Cancel Order
        </button>
      </form>
      @endif

      @if ($row->payment->payment_method == "Transfer Bank" && auth()->user()->role_id == 2 && $row->status_id == 2)
      <a data-bs-placement="top" class="uploadProof modern-proof-btn order-action-btn" title="Upload Transfer Proof"
        data-id="{{ $row->id }}">
        <i class="fa fa-fw fa-camera"></i> Upload Proof
      </a>
      @endif

      @if (isset($row->product_id) && auth()->user()->role_id == 2 && $row->is_done == 1)
      <a href="/review/product/{{ $row->product_id }}" class="order-review-link order-action-btn">Review Now</a>
      @endif
    </div>
  </div>
  @endforeach
</div>
