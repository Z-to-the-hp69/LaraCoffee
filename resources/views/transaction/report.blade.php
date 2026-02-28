@extends('/layouts/main')

@push('css-dependencies')
<link rel="stylesheet" type="text/css" href="/css/transaction.css" />
@endpush

@section('content')
<main class="transaction-page">
  <div class="container-fluid px-4 mt-4">
    @include('/partials/breadcumb')

    @if(session()->has('message'))
    {!! session("message") !!}
    @endif

    <div class="card mb-4">
      <div class="card-header"><i class="fas fa-chart-line me-1"></i>Transaction Report</div>
      <div class="card-body">
        <form method="get" action="/transaction/report" class="row g-3 align-items-end">
          <div class="col-md-3">
            <label class="form-label" for="date_from">From</label>
            <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
          </div>
          <div class="col-md-3">
            <label class="form-label" for="date_to">To</label>
            <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
          </div>
          <div class="col-md-6 d-flex gap-2">
            <button class="btn btn-dark" type="submit">Apply Filter</button>
            <a class="btn btn-outline-secondary" href="/transaction/report">Reset</a>
            <a class="btn btn-outline-success ms-auto"
              href="/transaction/report?date_from={{ request('date_from') }}&date_to={{ request('date_to') }}&export=csv">Export CSV</a>
          </div>
        </form>
      </div>
    </div>

    <div class="row">
      <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
          <div class="card-body">Entries: {{ $summary['count'] }}</div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
          <div class="card-body">Income: Ks {{ number_format($summary['income']) }}</div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-dark mb-4">
          <div class="card-body">Outcome: Ks {{ number_format($summary['outcome']) }}</div>
        </div>
      </div>
      <div class="col-xl-3 col-md-6">
        <div class="card {{ $summary['net'] >= 0 ? 'bg-secondary' : 'bg-danger' }} text-white mb-4">
          <div class="card-body">Net: Ks {{ number_format($summary['net']) }}</div>
        </div>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header"><i class="fas fa-layer-group me-1"></i>By Category</div>
      <div class="card-body table-responsive">
        <table class="table table-striped align-middle mb-0">
          <thead>
            <tr>
              <th>Category</th>
              <th>Entries</th>
              <th>Income</th>
              <th>Outcome</th>
            </tr>
          </thead>
          <tbody>
            @forelse($categorySummary as $row)
            <tr>
              <td>{{ $row['category_name'] }}</td>
              <td>{{ $row['entries'] }}</td>
              <td>Ks {{ number_format($row['income']) }}</td>
              <td>Ks {{ number_format($row['outcome']) }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="4" class="text-center text-muted">No data for selected range.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="card mb-4">
      <div class="card-header"><i class="fas fa-table me-1"></i>Transactions</div>
      <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Date</th>
              <th>Category</th>
              <th>Description</th>
              <th>Income</th>
              <th>Outcome</th>
            </tr>
          </thead>
          <tbody>
            @forelse($transactions as $transaction)
            <tr>
              <td>{{ $transaction->id }}</td>
              <td>{{ $transaction->created_at->format('d-m-Y H:i') }}</td>
              <td>{{ optional($transaction->category)->category_name ?? 'Uncategorized' }}</td>
              <td>{{ $transaction->description }}</td>
              <td>{{ $transaction->income ? 'Ks ' . number_format($transaction->income) : '----' }}</td>
              <td>{{ $transaction->outcome ? 'Ks ' . number_format($transaction->outcome) : '----' }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="6" class="text-center text-muted">No transactions found.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>
@endsection
