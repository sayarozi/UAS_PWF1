<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Product::with('category')->orderBy('name')->get();
    }

    public function headings(): array
    {
        return ['sku', 'name', 'category', 'unit', 'price', 'stock'];
    }

    public function map($product): array
    {
        return [
            $product->sku,
            $product->name,
            optional($product->category)->name,
            $product->unit,
            (int) $product->price,
            (int) $product->stock,
        ];
    }
}
