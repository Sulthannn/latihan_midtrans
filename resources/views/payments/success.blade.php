@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-body text-center">
            <h3 class="text-success mb-3">Pembayaran Berhasil (Sandbox)</h3>

            <p>Terima kasih, pembayaran untuk order:</p>
            <h5 class="mb-1">{{ $order->order_code }}</h5>

            <p class="mb-3">
                Status pembayaran: <strong>{{ strtoupper($order->payment_status) }}</strong>
            </p>

            <a href="{{ route('products.index') }}" class="btn btn-primary">
                Kembali ke Daftar Produk
            </a>
        </div>
    </div>
@endsection