@extends('/layouts/main')

@push('css-dependencies')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" />
<link rel="stylesheet" type="text/css" href="/css/transaction.css" />
@endpush

@push('scripts-dependencies')
<script src="/js/transaction.js"></script>
<script src="/js/transaction_table.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
@endpush

@section('content')
@php
$totalTransactions = $transactions->count();
$totalIncome = (int) $transactions->sum('income');
$totalOutcome = (int) $transactions->sum('outcome');
$netBalance = $totalIncome - $totalOutcome;
@endphp

<main class="transaction-page">
  <div class="container-fluid px-4 mt-4">

    @if(session()->has('message'))
    {!! session("message") !!}
    @endif

    @include('/partials/breadcumb')

    <section class="transaction-hero card mb-4">
      <div class="card-body">
        <div class="transaction-hero-top">
          <div>
            <p class="transaction-kicker mb-1">Finance Control</p>
            <h1 class="transaction-title mb-2">Transaction Center</h1>
            <p class="transaction-subtitle mb-0">Monitor income and outcomes, then update expense entries quickly.</p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <a href="/transaction/report" class="btn btn-outline-secondary transaction-add-btn">Report</a>
            <a href="/transaction/add_outcome" title="add outcome" class="btn btn-dark transaction-add-btn">Add Outcome</a>
          </div>
        </div>

        <div class="transaction-stats mt-4">
          <article class="transaction-stat-card">
            <p class="transaction-stat-label mb-1">Total Entries</p>
            <h3 class="transaction-stat-value mb-0">{{ $totalTransactions }}</h3>
          </article>
          <article class="transaction-stat-card">
            <p class="transaction-stat-label mb-1">Total Income</p>
            <h3 class="transaction-stat-value mb-0">Ks {{ number_format($totalIncome) }}</h3>
          </article>
          <article class="transaction-stat-card">
            <p class="transaction-stat-label mb-1">Total Outcome</p>
            <h3 class="transaction-stat-value mb-0">Ks {{ number_format($totalOutcome) }}</h3>
          </article>
          <article class="transaction-stat-card {{ $netBalance >= 0 ? 'is-positive' : 'is-negative' }}">
            <p class="transaction-stat-label mb-1">Net Balance</p>
            <h3 class="transaction-stat-value mb-0">Ks {{ number_format($netBalance) }}</h3>
          </article>
        </div>
      </div>
    </section>

    <div class="card mb-4 transaction-table-card">
      <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
          <i class="fas fa-fw fa-solid fa-money-check-dollar me-1"></i>
          <span>Transaction List</span>
        </div>
        <div class="transaction-tools">
          <label class="transaction-search-wrap" for="transactionSearch">
            <i class="fas fa-search"></i>
            <input id="transactionSearch" type="search" placeholder="Search transaction" autocomplete="off">
          </label>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive transaction-table-wrap">
          <table id="transaction_table" class="display transaction-table" width="100%">
            <thead>
              <tr>
                <th>Index</th>
                <th>Title</th>
                <th>Description</th>
                <th>Income</th>
                <th>Outcome</th>
                <th>Created At</th>
                <th>Updated At</th>
                <th>Interface</th>
              </tr>
            </thead>
            <tbody>
              @php
              $inc = 0;
              @endphp
              @foreach ($transactions as $transaction)
              <tr>
                <td>{{ ++$inc }}</td>
                <td><span class="transaction-title-pill">{{ $transaction->category->category_name }}</span></td>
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
                <td><span class="transaction-date">{{ $transaction->created_at->format('d M Y') }}</span></td>
                <td><span class="transaction-date">{{ $transaction->updated_at->format('d M Y') }}</span></td>
                <td>
                  <button class="btn transaction-edit-btn button_edit_transaction"
                    data-transactionId="{{ $transaction->id }}" data-isOutcome="{{ $transaction->outcome ? '1' : '0' }}">
                    <i class="fas fa-solid fa-marker"></i>
                  </button>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
