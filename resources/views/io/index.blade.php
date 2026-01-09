@extends('adminlte::page')

@section('title', 'Export/Import')

@section('content_header')
    <h1>Export / Import Produk</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="d-flex mb-3" style="gap:10px; flex-wrap: wrap;">
        <a href="{{ route('sales.create') }}" class="btn btn-secondary">Kasir</a>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Inventori</a>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">Laporan</a>
    </div>

    <div class="card">
        <div class="card-header"><b>Export Produk</b></div>
        <div class="card-body">
            <a href="{{ route('io.products.export') }}" class="btn btn-primary">Download products.xlsx</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><b>Import Produk</b></div>
        <div class="card-body">
            <p>Format kolom: <code>sku, name, category, unit, price, stock</code></p>
            <p>Contoh CSV ada di folder <code>sample_import/products_sample.csv</code></p>

            <form method="POST" action="{{ route('io.products.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>File (.xlsx / .xls / .csv)</label>
                    <input type="file" name="file" class="form-control" required>
                </div>
                <button class="btn btn-success">Upload & Import</button>
            </form>
        </div>
    </div>
@stop
