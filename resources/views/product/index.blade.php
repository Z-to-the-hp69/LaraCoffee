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

        @if(($lowStockProducts ?? collect())->count() > 0 && $currentView !== 'archived')
        <div class="alert low-stock-alert" role="alert">
            <strong>Low stock alert (<= {{ $lowStockThreshold }}):</strong>
            @foreach($lowStockProducts as $item)
            <span class="me-2">{{ $item->product_name }} ({{ $item->stock }})</span>
            @endforeach
        </div>
        @endif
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
                                <div class="card-body text-center product-card-body">
                                    <p><img class="img-fluid" src="{{ asset('storage/' . $row->image) }}" alt="Product Name"></p>
                                    <h4 class="card-title product-card-title">
                                        {{ $row->product_name }}
                                        @if($row->is_archived)
                                        <span class="stock-badge is-archived">Archived</span>
                                        @elseif($row->stock <= ($lowStockThreshold ?? 5))
                                        <span class="stock-badge is-low">Low Stock</span>
                                        @endif
                                    </h4>
                                    <p class="card-text product-card-text">{{ $row->orientation }}</p>
                                    <div class="btn btn-primary btn-sm product-card-trigger"><i class="fa fa-plus"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="backside">
                            <div class="card">
                                <div class="card-body text-center product-card-body product-card-back-body">
                                    <h4 class="card-title product-card-title">{{ $row->product_name }}</h4>
                                    <p class="card-text">Stock: {{ $row->stock }} unit</p>

                                    <button data-id="{{ $row->id }}" class="btn btn-primary btn-sm detail">Detail</button>

                                    <a href="/review/product/{{ $row->id }}"><button class="btn btn-primary btn-sm ubah">Review</button></a>

                                    @can('edit_product',App\Models\Product::class)
                                    <a href="/product/edit_product/{{ $row->id }}"><button class="btn btn-primary btn-sm ubah">Edit</button></a>

                                    @if(!$row->is_archived)
                                    <form action="/product/archive/{{ $row->id }}" method="post" class="d-inline">
                                        @csrf
                                        <button class="btn btn-primary btn-sm ubah">Archive</button>
                                    </form>
                                    @else
                                    <form action="/product/restore/{{ $row->id }}" method="post" class="d-inline">
                                        @csrf
                                        <button class="btn btn-primary btn-sm ubah">Restore</button>
                                    </form>
                                    @endif
                                    @endcan

                                    @can('create_order',App\Models\Order::class)
                                    <a href="/order/make_order/{{ $row->id }}"><button class="btn btn-primary btn-sm ubah">Buy</button></a>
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
