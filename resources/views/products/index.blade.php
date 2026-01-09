@extends('adminlte::page')

@section('title', 'Produk')

@section('content_header')
    <h1>Produk</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex mb-3" style="gap: 10px; flex-wrap: wrap;">
        <a href="{{ route('sales.create') }}" class="btn btn-secondary">Kasir</a>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">Laporan</a>
        <a href="{{ route('io.index') }}" class="btn btn-secondary">Export/Import</a>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between" style="gap:10px; flex-wrap: wrap;">
            <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Produk</a>

            <form method="GET" action="{{ route('products.index') }}" class="d-flex" style="gap: 10px;">
                <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari SKU / nama">
                <button class="btn btn-outline-primary">Cari</button>
            </form>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="140">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $p)
                        <tr>
                            <td>{{ $p->sku }}</td>
                            <td>{{ $p->name }}</td>
                            <td>{{ optional($p->category)->name ?? '-' }}</td>
                            <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                            <td>{{ $p->stock }}</td>
                            <td>
                                <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">Belum ada produk</td></tr>
                    @endforelse
                </tbody>
            </table>

            {{ $products->links() }}
        </div>
    </div>
@stop
