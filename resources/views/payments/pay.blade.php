@extends('layouts.app')

@section('content')
    <h3 class="mb-3">Pembayaran Midtrans (Sandbox)</h3>

    <div class="card">
        <div class="card-body">
            <p class="mb-1">
                Order: <strong>{{ $order->order_code }}</strong>
            </p>
            <p class="mb-1">
                Total asli: Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </p>
            <p class="mb-3 text-danger">
                Di sandbox, yang ditagihkan hanya: <strong>Rp {{ number_format($amount, 0, ',', '.') }}</strong>
            </p>

            <button id="pay-button" class="btn btn-primary">
                Bayar Sekarang (Dummy)
            </button>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key') }}"></script>

    <script>
        document.getElementById('pay-button').addEventListener('click', function () {
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function (result) {
                    console.log('success', result);
                    alert('Pembayaran sukses (dummy).');

                    // redirect ke halaman sukses
                    window.location.href = "{{ route('payment.success', $order) }}";
                },
                onPending: function (result) {
                    console.log('pending', result);
                    alert('Pembayaran pending (dummy).');
                },
                onError: function (result) {
                    console.log('error', result);
                    alert('Terjadi error saat pembayaran.');
                },
                onClose: function () {
                    console.log('customer closed the popup without finishing the payment');
                }
            });
        });
    </script>
@endsection