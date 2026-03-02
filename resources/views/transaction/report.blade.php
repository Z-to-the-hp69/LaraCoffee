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

    <div class="card mb-4 transaction-report-card">
      <div class="card-header"><i class="fas fa-chart-line me-1"></i>Transaction Report</div>
      <div class="card-body transaction-report-filter-body">
        <form method="get" action="/transaction/report" class="row g-3 align-items-end">
          <div class="col-md-3">
            <label class="form-label" for="date_from">From</label>
            <input type="date" class="form-control transaction-input" id="date_from" name="date_from" value="{{ request('date_from') }}">
          </div>
          <div class="col-md-3">
            <label class="form-label" for="date_to">To</label>
            <input type="date" class="form-control transaction-input" id="date_to" name="date_to" value="{{ request('date_to') }}">
          </div>
          <div class="col-md-6 d-flex gap-2">
            <button class="btn btn-dark transaction-filter-btn" type="submit">Apply Filter</button>
            <a class="btn btn-outline-secondary transaction-filter-btn" href="/transaction/report">Reset</a>
            <a class="btn btn-outline-success ms-auto transaction-filter-btn"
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

    <div class="card mb-4 transaction-report-card">
      <div class="card-header"><i class="fas fa-layer-group me-1"></i>By Category</div>
      <div class="card-body table-responsive transaction-report-table-wrap">
        <table class="table align-middle mb-0 transaction-report-table transaction-report-category-table">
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
              <td><span class="transaction-title-pill">{{ $row['category_name'] }}</span></td>
              <td><span class="transaction-count-pill">{{ $row['entries'] }}</span></td>
              <td><span class="transaction-money is-income">Ks {{ number_format($row['income']) }}</span></td>
              <td><span class="transaction-money is-outcome">Ks {{ number_format($row['outcome']) }}</span></td>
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

    <div class="card mb-4 transaction-report-card">
      <div class="card-header"><i class="fas fa-table me-1"></i>Transactions</div>
      <div class="card-body table-responsive transaction-report-table-wrap">
        <table class="table align-middle mb-0 transaction-report-table transaction-report-transactions-table">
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
              <td><span class="transaction-count-pill">#{{ $transaction->id }}</span></td>
              <td><span class="transaction-date">{{ $transaction->created_at->format('d M Y H:i') }}</span></td>
              <td><span class="transaction-title-pill">{{ optional($transaction->category)->category_name ?? 'Uncategorized' }}</span></td>
              <td class="transaction-description">{{ $transaction->description ?: '-' }}</td>
              <td>
                <span class="transaction-money {{ $transaction->income ? 'is-income' : 'is-empty' }}">
                  {{ $transaction->income ? 'Ks ' . number_format($transaction->income) : '----' }}
                </span>
              </td>
              <td>
                <span class="transaction-money {{ $transaction->outcome ? 'is-outcome' : 'is-empty' }}">
                  {{ $transaction->outcome ? 'Ks ' . number_format($transaction->outcome) : '----' }}
                </span>
              </td>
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
