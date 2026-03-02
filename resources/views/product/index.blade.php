@extends('/layouts/main')

@push('css-dependencies')
<link rel="stylesheet" type="text/css" href="/css/product.css" />
@endpush

@push('scripts-dependencies')
<script src="/js/product.js" type="module"></script>
@endpush

@push('modals-dependencies')
@include('/partials/product/product_detail_modal')
@endpush

@section('content')
<section id="product" class="pb-5">
    <div class="container">

        @if(session()->has('message'))
        {!! session("message") !!}
        @endif

        <h5 class="section-title h1">Our Product</h5>

        @can('is_admin')
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="btn-group" role="group" aria-label="Product filter">
                <a href="/product?view=active" class="btn btn-outline-secondary {{ $currentView === 'active' ? 'active' : '' }}">Active</a>
                <a href="/product?view=archived" class="btn btn-outline-secondary {{ $currentView === 'archived' ? 'active' : '' }}">Archived</a>
                <a href="/product?view=all" class="btn btn-outline-secondary {{ $currentView === 'all' ? 'active' : '' }}">All</a>
            </div>
            <a class="btn btn-primary" href="/product/add_product">Add Product</a>
        </div>

        @else
        <div class="mb-5"></div>
        @endcan

        <div class="row justify-content-center">
            @foreach($product as $row)
            <div class="col-12 col-sm-6 col-md-4 d-flex product-card-col">
                <div class="image-flip w-100" ontouchstart="this.classList.toggle('hover');">
                    <div class="mainflip">
                        <div class="frontside">
                            <div class="card">
                                <div class="card-body text-center product-card-body product-front">
                                    <div class="product-media">
                                        <img class="img-fluid product-img" src="{{ asset('storage/' . $row->image) }}" alt="{{ $row->product_name }}">

                                        <div class="product-badges">
                                            @if($row->is_archived)
                                            <span class="badge-pill badge-archived">Archived</span>
                                            @elseif($row->stock <= ($lowStockThreshold ?? 5))
                                            <span class="badge-pill badge-low">Low stock</span>
                                            @else
                                            <span class="badge-pill badge-ok">In stock</span>
                                            @endif

                                            @if($row->discount > 0)
                                            <span class="badge-pill badge-sale">{{ $row->discount }}% off</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="product-front-body">
                                        <h4 class="card-title product-card-title">{{ $row->product_name }}</h4>

                                        <p class="card-text product-card-text">{{ $row->orientation }}</p>

                                        @php
                                        $finalPrice = $row->discount > 0 ? ((100 - $row->discount)/100) * $row->price : $row->price;
                                        @endphp

                                        <div class="product-front-meta product-front-meta-single">
                                            <div class="meta-item">
                                                <span class="meta-label">Price</span>
                                                <div class="meta-value">
                                                    <strong>Ks {{ number_format($finalPrice, 0) }}</strong>
                                                    @if($row->discount > 0)
                                                    <span class="old">Ks {{ number_format($row->price, 0) }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="backside">
                            <div class="card">
                                <div class="card-body text-center product-card-body product-card-back-body">
                                    <h4 class="card-title product-card-title">{{ $row->product_name }}</h4>
                                    <div class="product-back-quickstats">
                                        <div class="product-back-thumb">
                                            <img src="{{ asset('storage/' . $row->image) }}" alt="{{ $row->product_name }}">
                                        </div>
                                        <div class="quickstats-top">
                                            @if($row->is_archived)
                                            <span class="quick-pill is-archived">Archived</span>
                                            @elseif($row->stock <= ($lowStockThreshold ?? 5))
                                            <span class="quick-pill is-low">Low stock</span>
                                            @else
                                            <span class="quick-pill is-ok">Ready</span>
                                            @endif
                                        </div>

                                        <div class="quickstats-grid">
                                            <div class="quickstats-item">
                                                <span class="quickstats-icon"><i class="fa fa-cubes" aria-hidden="true"></i></span>
                                                <span class="quickstats-label">Stock</span>
                                                <strong class="quickstats-value">{{ number_format($row->stock) }} unit</strong>
                                            </div>
                                            <div class="quickstats-item">
                                                <span class="quickstats-icon"><i class="fa fa-tag" aria-hidden="true"></i></span>
                                                <span class="quickstats-label">Price</span>
                                                <strong class="quickstats-value">Ks {{ number_format($finalPrice, 0) }}</strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="product-back-actions">
                                        <button data-id="{{ $row->id }}" class="btn btn-outline-secondary btn-sm detail">Detail</button>

                                        <a href="/review/product/{{ $row->id }}" class="btn btn-outline-secondary btn-sm">Review</a>

                                        @can('create_order',App\Models\Order::class)
                                        @if(!$row->is_archived && $row->stock > 0)
                                        <a href="/order/make_order/{{ $row->id }}" class="btn btn-primary btn-sm">Buy</a>
                                        @else
                                        <button class="btn btn-primary btn-sm" disabled>Buy</button>
                                        @endif
                                        @endcan
                                    </div>

                                    @can('edit_product',App\Models\Product::class)
                                    <div class="product-back-admin">
                                        <a href="/product/edit_product/{{ $row->id }}" class="btn btn-light btn-sm">Edit</a>

                                        @if(!$row->is_archived)
                                        <form action="/product/archive/{{ $row->id }}" method="post" class="d-inline">
                                            @csrf
                                            <button class="btn btn-light btn-sm">Archive</button>
                                        </form>
                                        @else
                                        <form action="/product/restore/{{ $row->id }}" method="post" class="d-inline">
                                            @csrf
                                            <button class="btn btn-light btn-sm">Restore</button>
                                        </form>
                                        @endif
                                    </div>
                                    @endcan

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            @if($product->count() === 0)
            <div class="col-12 text-center text-muted">No products found for this filter.</div>
            @endif
        </div>
    </div>
</section>
@endsection
