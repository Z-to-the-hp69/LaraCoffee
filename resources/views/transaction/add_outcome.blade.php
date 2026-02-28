@extends('/layouts/main')

@push('css-dependencies')
<link rel="stylesheet" type="text/css" href="/css/transaction_form.css" />
@endpush

@section('content')
<main class="transaction-form-page">
  <div class="container-fluid pt-4 px-4">

    @include('/partials/breadcumb')

    @if(session()->has('message'))
    {!! session("message") !!}
    @endif

    <section class="transaction-form-hero card mb-4">
      <div class="card-body">
        <p class="transaction-form-kicker mb-1">Finance Control</p>
        <h1 class="transaction-form-title mb-2">Add Outcome</h1>
        <p class="transaction-form-subtitle mb-0">Create a new expense entry for accounting and profit tracking.</p>
      </div>
    </section>

    <section class="card transaction-form-card">
      <div class="card-header d-flex align-items-center gap-2">
        <i class="fas fa-receipt"></i>
        <span>Outcome Details</span>
      </div>
      <div class="card-body">
        <form action="/transaction/add_outcome" method="post" class="transaction-form-grid">
          @csrf

          <div class="row g-3">
            <div class="col-12 col-md-8">
              <label for="category" class="form-label">Category</label>
              <select class="form-control" name="category_id" id="category">
                <option value="0">Select Category</option>
                @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                  {{ $category->category_name }}
                </option>
                @endforeach
              </select>
              @error('category_id')
              <div class="text-danger mt-1">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12 col-md-4">
              <label for="outcome" class="form-label">Total Outcome (MMK)</label>
              <input class="form-control" type="text" id="outcome" name="outcome" placeholder="Enter outcome"
                value="{{ old('outcome') }}">
              @error('outcome')
              <div class="text-danger mt-1">{{ $message }}</div>
              @enderror
            </div>

            <div class="col-12">
              <label for="description" class="form-label">Description</label>
              <textarea class="form-control transaction-form-textarea" id="description" name="description"
                placeholder="Add short description for this expense">{{ old('description') }}</textarea>
              @error('description')
              <div class="text-danger mt-1">{{ $message }}</div>
              @enderror
            </div>
          </div>

          <div class="transaction-form-actions mt-4">
            <a class="btn btn-outline-secondary" href="/transaction">Back to Transaction List</a>
            <button class="btn btn-dark" type="submit">Submit</button>
          </div>
        </form>
      </div>
    </section>

  </div>
</main>
@endsection
