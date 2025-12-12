@extends('layouts.app')

@section('content')
    <h3 class="mb-3">Checkout</h3>

    <div class="card">
        <div class="card-body">
            <h5>{{ $product->name }}</h5>
            <p class="mb-1 text-muted">
                Harga asli: Rp {{ number_format($product->price, 0, ',', '.') }}
            </p>
            <p class="small text-danger mb-4">
                (Untuk sandbox, pembayaran akan diset Rp 1 saja, aman hanya dummy)
            </p>

            <form action="{{ route('payment.pay') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" placeholder="Nama pelanggan (opsional)">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Email (opsional)">
                </div>

                <div class="mb-3">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="phone" class="form-control" placeholder="No HP (opsional)">
                </div>

                <button type="submit" class="btn btn-success">
                    Lanjutkan ke Pembayaran (Dummy Rp 1)
                </button>
            </form>
        </div>
    </div>
@endsection