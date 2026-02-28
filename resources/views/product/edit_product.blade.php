@extends('/layouts/main')

@push('css-dependencies')
<link rel="stylesheet" type="text/css" href="/css/product.css" />
<link rel="stylesheet" type="text/css" href="/css/product_edit.css" />
@endpush

@push('scripts-dependencies')
<script src="/js/product.js" type="module"></script>
@endpush

@section('content')
<main class="product-edit-page">
  <div class="container-fluid p-4">

    @include('/partials/breadcumb')

    @if(session()->has('message'))
    {!! session("message") !!}
    @endif

    <section class="product-edit-hero card mb-4">
      <div class="card-body d-flex flex-wrap align-items-start justify-content-between gap-3">
        <div>
          <p class="product-edit-kicker mb-1">Catalog Management</p>
          <h1 class="product-edit-title mb-2">Edit Product</h1>
          <p class="product-edit-subtitle mb-0">Update item profile, pricing, stock, and media details.</p>
        </div>
        <span class="product-edit-role">Admin</span>
      </div>
    </section>

    <section class="card product-edit-card">
      <div class="card-header d-flex align-items-center gap-2">
        <i class="fas fa-mug-hot"></i>
        <span>Product Details</span>
      </div>
      <div class="card-body">
        <form id="form_edit_product" action="/product/edit_product/{{ $product->id }}" method="post"
          enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="oldImage" value="{{ $product->image }}">

          <div class="row g-4">
            <div class="col-12 col-lg-4">
              <div class="product-edit-preview">
                <img id="image-preview" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}">
                <label for="image" class="form-label mt-3">Product Image</label>
                <input type="file" class="form-control" id="image" name="image">
                @error('image')
                <div class="text-danger mt-1">{{ $message }}</div>
                @enderror

                <div class="product-edit-meta mt-3">
                  <p class="mb-1"><strong>Created:</strong> {{ date('d M Y', strtotime($product->created_at)) }}</p>
                  <p class="mb-0"><strong>Last updated:</strong> {{ date('d M Y', strtotime($product->updated_at)) }}</p>
                </div>
              </div>
            </div>

            <div class="col-12 col-lg-8">
              <div class="row g-3">
                <div class="col-12 col-md-6">
                  <label for="product_name" class="form-label">Product Name</label>
                  <input class="form-control @error('product_name') is-invalid @enderror" type="text" id="product_name"
                    name="product_name" placeholder="Enter product name"
                    value="{{ old('product_name', $product->product_name) }}">
                  @error('product_name')
                  <div class="text-danger mt-1">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-12 col-sm-4 col-md-2">
                  <label for="stock" class="form-label">Stock</label>
                  <input class="form-control @error('stock') is-invalid @enderror" type="text" id="stock" name="stock"
                    placeholder="Stock" value="{{ old('stock', $product->stock) }}">
                  @error('stock')
                  <div class="text-danger mt-1">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-12 col-sm-4 col-md-2">
                  <label for="price" class="form-label">Price</label>
                  <input class="form-control @error('price') is-invalid @enderror" id="price" name="price" type="text"
                    placeholder="Price" value="{{ old('price', $product->price) }}">
                  @error('price')
                  <div class="text-danger mt-1">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-12 col-sm-4 col-md-2">
                  <label for="discount" class="form-label">Discount (%)</label>
                  <input class="form-control @error('discount') is-invalid @enderror" type="text" id="discount"
                    name="discount" placeholder="Discount" value="{{ old('discount', $product->discount) }}">
                  @error('discount')
                  <div class="text-danger mt-1">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-12">
                  <label for="orientation" class="form-label">Product Orientation</label>
                  <textarea class="form-control @error('orientation') is-invalid @enderror product-edit-textarea" id="orientation"
                    name="orientation" placeholder="Enter product orientation">{{ old('orientation', $product->orientation) }}</textarea>
                  @error('orientation')
                  <div class="text-danger mt-1">{{ $message }}</div>
                  @enderror
                </div>

                <div class="col-12">
                  <label for="description" class="form-label">Product Description</label>
                  <textarea class="form-control @error('description') is-invalid @enderror product-edit-textarea" id="description"
                    name="description" placeholder="Enter product description">{{ old('description', $product->description) }}</textarea>
                  @error('description')
                  <div class="text-danger mt-1">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>
          </div>

          <div class="product-edit-actions mt-4">
            <a class="btn btn-outline-secondary" href="/product">Back to Product List</a>
            <button class="btn btn-primary" type="submit" id="button_edit_product">Save Changes</button>
          </div>
        </form>
      </div>
    </section>
  </div>
</main>
@endsection
