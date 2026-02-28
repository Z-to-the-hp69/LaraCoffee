@extends('/layouts/main')

@section('content')
<div class="container-fluid px-4 mt-4">
  @include('/partials/breadcumb')

  <div class="card mb-4">
    <div class="card-header"><i class="fas fa-clipboard-list me-1"></i>Audit Logs</div>
    <div class="card-body">
      <form method="get" action="/admin/audit-logs" class="row g-3 align-items-end mb-3">
        <div class="col-md-3">
          <label class="form-label" for="action">Action</label>
          <input id="action" type="text" class="form-control" name="action" value="{{ $action }}" placeholder="e.g. product.update">
        </div>
        <div class="col-md-3">
          <label class="form-label" for="entity_type">Entity Type</label>
          <input id="entity_type" type="text" class="form-control" name="entity_type" value="{{ $entityType }}" placeholder="e.g. Product">
        </div>
        <div class="col-md-3">
          <label class="form-label" for="user_id">User</label>
          <select id="user_id" name="user_id" class="form-control">
            <option value="">All users</option>
            @foreach($adminUsers as $user)
            <option value="{{ $user->id }}" {{ (string)$userId === (string)$user->id ? 'selected' : '' }}>{{ $user->username }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
          <button class="btn btn-dark" type="submit">Filter</button>
          <a class="btn btn-outline-secondary" href="/admin/audit-logs">Reset</a>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-sm table-hover align-middle">
          <thead>
            <tr>
              <th>Time</th>
              <th>User</th>
              <th>Action</th>
              <th>Entity</th>
              <th>Description</th>
              <th>IP</th>
              <th>Meta</th>
            </tr>
          </thead>
          <tbody>
            @forelse($logs as $log)
            <tr>
              <td>{{ optional($log->created_at)->format('d-m-Y H:i:s') }}</td>
              <td>{{ optional($log->user)->username ?? 'System' }}</td>
              <td><code>{{ $log->action }}</code></td>
              <td>{{ $log->entity_type }}#{{ $log->entity_id }}</td>
              <td>{{ $log->description }}</td>
              <td>{{ $log->ip_address }}</td>
              <td><small>{{ $log->meta ? json_encode($log->meta) : '-' }}</small></td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="text-center text-muted">No logs found.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="mt-3">
        {{ $logs->links() }}
      </div>
    </div>
  </div>
</div>
@endsection
