<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class ProductsImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        $sku = trim((string) ($row['sku'] ?? ''));
        $name = trim((string) ($row['name'] ?? ''));
        if ($sku === '' || $name === '') {
            return null; // skip
        }

        $categoryName = trim((string) ($row['category'] ?? ''));
        $categoryId = null;
        if ($categoryName !== '') {
            $category = Category::firstOrCreate(['name' => $categoryName]);
            $categoryId = $category->id;
        }

        $unit = trim((string) ($row['unit'] ?? 'pcs'));
        $price = (int) ($row['price'] ?? 0);
        $stock = (int) ($row['stock'] ?? 0);

        // update or create by SKU
        Product::updateOrCreate(
            ['sku' => $sku],
            [
                'name' => $name,
                'category_id' => $categoryId,
                'unit' => $unit ?: 'pcs',
                'price' => max(0, $price),
                'stock' => max(0, $stock),
            ]
        );

        return null; // we already handle create/update
    }
}
