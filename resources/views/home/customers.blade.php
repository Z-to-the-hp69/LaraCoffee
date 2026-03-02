@extends('/layouts/main')

@push('css-dependencies')
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" />
<link rel="stylesheet" type="text/css" href="/css/customers.css" />
@endpush

@push('scripts-dependencies')
<script src="/js/customers_table.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
@endpush

@section('content')
@php
$totalCustomers = $customers->count();
$maleCustomers = $customers->where('gender', 'M')->count();
$femaleCustomers = $customers->where('gender', 'F')->count();
$activeFilter = request()->query('username', '');
@endphp

<div class="container-fluid mt-4 px-3 customers-page">

    @include('/partials/breadcumb')

    <input type="hidden" name="username" id="username" value="{{ $activeFilter }}">

    <section class="customers-hero card mb-4">
        <div class="card-body">
            <div class="customers-hero-heading">
                <p class="customers-kicker mb-1">Customer Management</p>
                <h1 class="customers-title mb-2">Customers Directory</h1>
                <p class="customers-subtitle mb-0">Track customer profiles and quickly find account details from one place.</p>
            </div>
            <div class="customers-stats mt-4">
                <article class="customers-stat-card">
                    <p class="customers-stat-label mb-1">Total Customers</p>
                    <h3 class="customers-stat-value mb-0">{{ $totalCustomers }}</h3>
                </article>
                <article class="customers-stat-card">
                    <p class="customers-stat-label mb-1">Male</p>
                    <h3 class="customers-stat-value mb-0">{{ $maleCustomers }}</h3>
                </article>
                <article class="customers-stat-card">
                    <p class="customers-stat-label mb-1">Female</p>
                    <h3 class="customers-stat-value mb-0">{{ $femaleCustomers }}</h3>
                </article>
            </div>
        </div>
    </section>

    <div class="card mb-4 customers-table-card">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <i class="fas fa-fw fa-solid fa-users me-1"></i>
                <span>Customers</span>
            </div>
            <div class="customers-tools">
                <label class="customers-search-wrap" for="customersSearch">
                    <i class="fas fa-search"></i>
                    <input id="customersSearch" type="search" placeholder="Search customer" autocomplete="off">
                </label>
            </div>
        </div>
        <div class="card-body">
            @if ($activeFilter)
            <p class="customers-filter-note">Showing results for username: <span>{{ $activeFilter }}</span></p>
            @endif

            <div class="table-responsive customers-table-wrap">
                <table id="datatablesSimple" class="display customers-table" width="100%">
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Gender</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $row)
                        <tr>
                            <td>
                                <div class="customers-name">
                                    <span class="customers-name-text">{{ $row->fullname }}</span>
                                </div>
                            </td>
                            <td><span class="customers-username">{{ '@' . $row->username }}</span></td>
                            <td><span class="customers-email">{{ $row->email }}</span></td>
                            <td><span class="customers-badge customers-badge-role">{{ $row->role->role_name }}</span></td>
                            <td>
                                <span class="customers-badge {{ $row->gender == 'M' ? 'customers-badge-male' : 'customers-badge-female' }}">
                                    {{ $row->gender == "M" ? "Male" : "Female" }}
                                </span>
                            </td>
                            <td>{{ $row->phone ?: '-' }}</td>
                            <td class="customers-address">{{ $row->address ?: '-' }}</td>
                            <td><span class="customers-date">{{ date('d M Y', strtotime($row->created_at)) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
