@extends('adminlte::page')

@section('title', 'Laporan')

@section('content_header')
    <h1>Laporan Penjualan</h1>
@stop

@section('content')
    <div class="d-flex mb-3" style="gap:10px; flex-wrap: wrap;">
        <a href="{{ route('sales.create') }}" class="btn btn-secondary">Kasir</a>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Inventori</a>
        <a href="{{ route('io.index') }}" class="btn btn-secondary">Export/Import</a>
    </div>

    <div class="card">
        <div class="card-header"><b>Filter Tanggal</b></div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.index') }}" class="d-flex" style="gap:10px; flex-wrap: wrap;">
                <div>
                    <label>Dari</label>
                    <input type="date" name="from" value="{{ $from }}" class="form-control">
                </div>
                <div>
                    <label>Sampai</label>
                    <input type="date" name="to" value="{{ $to }}" class="form-control">
                </div>
                <div style="align-self: end;">
                    <button class="btn btn-primary">Terapkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div><b>Total Transaksi:</b> {{ (int)($summary->total_trx ?? 0) }}</div>
                    <div><b>Total Penjualan:</b> Rp {{ number_format((int)($summary->total_sales ?? 0), 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><b>Data Penjualan</b></div>
        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Invoice</th>
                        <th>Total</th>
                        <th>Bayar</th>
                        <th>Kembali</th>
                        <th>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $s)
                        <tr>
                            <td>{{ $s->sold_at->format('d-m-Y H:i') }}</td>
                            <td>{{ $s->invoice_no }}</td>
                            <td>Rp {{ number_format($s->total, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($s->paid, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($s->change, 0, ',', '.') }}</td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('sales.receipt', $s) }}">Lihat</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $sales->links() }}
        </div>
    </div>
@stop
