@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            @if(session('error'))

                <div class="alert alert-danger">

                    {{ session('error') }}

                </div>

            @endif

            <div class="card shadow border-0">

                <div class="card-header bg-dark text-white">

                    <h4 class="mb-0">

                        Pembayaran Pesanan

                    </h4>

                </div>

                <div class="card-body">

                    <table class="table table-borderless">

                        <tr>

                            <th width="220">
                                Kode Pesanan
                            </th>

                            <td>
                                {{ $order->order_code }}
                            </td>

                        </tr>

                        <tr>

                            <th>
                                Nama Pembeli
                            </th>

                            <td>

                                {{ $order->nama_pembeli }}

                            </td>

                        </tr>

                        <tr>

                            <th>
                                Email
                            </th>

                            <td>

                                {{ $order->email }}

                            </td>

                        </tr>

                        <tr>

                            <th>
                                No HP
                            </th>

                            <td>

                                {{ $order->phone }}

                            </td>

                        </tr>

                        <tr>

                            <th>
                                Total Pembayaran
                            </th>

                            <td class="fw-bold text-success fs-4">

                                Rp {{ number_format($order->total,0,',','.') }}

                            </td>

                        </tr>

                        <tr>

                            <th>
                                Status Pembayaran
                            </th>

                            <td>

                                @if($order->payment_status == 'paid')

                                    <span class="badge bg-success">

                                        Lunas

                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark">

                                        Menunggu Pembayaran

                                    </span>

                                @endif

                            </td>

                        </tr>

                    </table>

                    <hr>

                    @if($order->payment_status != 'paid')

                        <button
                            id="pay-button"
                            class="btn btn-success btn-lg w-100">

                            Bayar Sekarang

                        </button>

                    @else

                        <a
                            href="{{ route('orders.show',$order) }}"
                            class="btn btn-primary w-100">

                            Lihat Detail Pesanan

                        </a>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.clientKey') }}"></script>
<script>
document.getElementById('pay-button')?.addEventListener('click', function () {
    snap.pay("{{ $order->snap_token }}", {
        onSuccess: function(result){
            window.location.href = "{{ route('payment.finish') }}?order_id={{ $order->order_code }}";
        },
        onPending: function(result){
            window.location.href = "{{ route('payment.finish') }}?order_id={{ $order->order_code }}";
        },
        onError: function(result){
            // Redirect ke method error yang sudah dibuat
            window.location.href = "{{ route('payment.error') }}?order_id={{ $order->order_code }}";
        },
        onClose: function(){
            // Redirect ke method unfinish
            window.location.href = "{{ route('payment.unfinish') }}?order_id={{ $order->order_code }}";
        }
    });
});
</script>

@endsection