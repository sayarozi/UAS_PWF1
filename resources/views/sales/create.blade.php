@extends('adminlte::page')

@section('title', 'Kasir')

@section('content_header')
    <h1>Kasir (Transaksi)</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex mb-3" style="gap:10px; flex-wrap: wrap;">
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Inventori</a>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">Laporan</a>
        <a href="{{ route('io.index') }}" class="btn btn-secondary">Export/Import</a>
    </div>

    <div class="row">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header"><b>Tambah Item (berdasarkan SKU)</b></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('sales.add') }}">
                        @csrf
                        <div class="form-group">
                            <label>SKU</label>
                            <input name="sku" class="form-control" placeholder="contoh: BRG001" required>
                        </div>
                        <div class="form-group">
                            <label>Qty</label>
                            <input type="number" name="qty" class="form-control" value="1" min="1" required>
                        </div>
                        <button class="btn btn-primary">Tambah</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><b>Checkout</b></div>
                <div class="card-body">
                    <div class="mb-2"><b>Total:</b> Rp {{ number_format($totals['total'], 0, ',', '.') }}</div>

                    <form method="POST" action="{{ route('sales.checkout') }}">
                        @csrf
                        <div class="form-group">
                            <label>Nama Pelanggan (opsional)</label>
                            <input name="customer_name" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Bayar (Rp)</label>
                            <input type="number" name="paid" class="form-control" value="{{ $totals['total'] }}" min="0" required>
                        </div>
                        <button class="btn btn-success" {{ $totals['total'] == 0 ? 'disabled' : '' }}>Proses</button>
                    </form>

                    <form method="POST" action="{{ route('sales.clear') }}" class="mt-2" onsubmit="return confirm('Kosongkan keranjang?')">
                        @csrf
                        <button class="btn btn-outline-danger" {{ $totals['total'] == 0 ? 'disabled' : '' }}>Clear Keranjang</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card">
                <div class="card-header"><b>Keranjang</b></div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Nama</th>
                                <th>Harga</th>
                                <th width="120">Qty</th>
                                <th>Subtotal</th>
                                <th width="90">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cart as $row)
                                <tr>
                                    <td>{{ $row['sku'] }}</td>
                                    <td>{{ $row['name'] }}</td>
                                    <td>Rp {{ number_format($row['price'], 0, ',', '.') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('sales.item.update', $row['product_id']) }}" class="d-flex" style="gap:6px;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="qty" value="{{ $row['qty'] }}" min="1" class="form-control form-control-sm" style="width: 70px;">
                                            <button class="btn btn-sm btn-outline-primary">OK</button>
                                        </form>
                                    </td>
                                    <td>Rp {{ number_format($row['subtotal'], 0, ',', '.') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('sales.item.delete', $row['product_id']) }}" onsubmit="return confirm('Hapus item?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center">Keranjang kosong</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@stop
