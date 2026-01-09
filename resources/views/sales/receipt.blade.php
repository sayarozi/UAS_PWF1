@extends('adminlte::page')

@section('title', 'Struk')

@section('content_header')
    <h1>Struk / Receipt</h1>
@stop

@section('content')
    <div class="mb-3">
        <a href="{{ route('sales.create') }}" class="btn btn-secondary">Kembali ke Kasir</a>
        <button class="btn btn-primary" onclick="window.print()">Print</button>
    </div>

    <div class="card" style="max-width: 700px;">
        <div class="card-body">
            <h4 class="mb-0">TOKO SEDERHANA</h4>
            <small>Alamat: -</small>
            <hr>

            <div><b>Invoice:</b> {{ $sale->invoice_no }}</div>
            <div><b>Tanggal:</b> {{ $sale->sold_at->format('d-m-Y H:i') }}</div>
            <div><b>Kasir:</b> {{ optional($sale->user)->name ?? $sale->user_id }}</div>
            <div><b>Pelanggan:</b> {{ $sale->customer_name ?? '-' }}</div>
            <hr>

            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $it)
                        <tr>
                            <td>{{ $it->product_name }}</td>
                            <td class="text-right">{{ number_format($it->price, 0, ',', '.') }}</td>
                            <td class="text-right">{{ $it->qty }}</td>
                            <td class="text-right">{{ number_format($it->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <hr>
            <div class="d-flex justify-content-between"><b>Total</b><b>Rp {{ number_format($sale->total, 0, ',', '.') }}</b></div>
            <div class="d-flex justify-content-between"><span>Bayar</span><span>Rp {{ number_format($sale->paid, 0, ',', '.') }}</span></div>
            <div class="d-flex justify-content-between"><span>Kembali</span><span>Rp {{ number_format($sale->change, 0, ',', '.') }}</span></div>

            <hr>
            <div class="text-center">Terima kasih</div>
        </div>
    </div>
@stop
