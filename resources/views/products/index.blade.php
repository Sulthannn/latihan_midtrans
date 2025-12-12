@extends('layouts.app')

@section('content')
    <h3 class="mb-3">Daftar Produk</h3>

    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </h6>
                        <p class="card-text flex-grow-1">
                            {{ $product->description }}
                        </p>
                        <a href="{{ route('products.checkout', $product) }}"
                           class="btn btn-primary mt-auto">
                            Checkout
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection