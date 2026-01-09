<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SaleController extends Controller
{
    private function cart(Request $request): array
    {
        return $request->session()->get('cart', []);
    }

    private function saveCart(Request $request, array $cart): void
    {
        $request->session()->put('cart', $cart);
    }

    private function cartTotals(array $cart): array
    {
        $total = 0;
        foreach ($cart as $row) {
            $total += (int) $row['subtotal'];
        }
        return ['total' => $total, 'count' => count($cart)];
    }

    public function create(Request $request)
    {
        $cart = $this->cart($request);
        $totals = $this->cartTotals($cart);
        return view('sales.create', compact('cart', 'totals'));
    }

    public function addItem(Request $request)
    {
        $data = $request->validate([
            'sku' => ['required', 'string'],
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::where('sku', $data['sku'])->first();
        if (!$product) {
            return back()->with('error', 'Produk tidak ditemukan (SKU salah)');
        }

        if ($product->stock < $data['qty']) {
            return back()->with('error', 'Stok tidak cukup');
        }

        $cart = $this->cart($request);
        $id = (string) $product->id;

        $existingQty = isset($cart[$id]) ? (int) $cart[$id]['qty'] : 0;
        $newQty = $existingQty + (int) $data['qty'];

        if ($product->stock < $newQty) {
            return back()->with('error', 'Stok tidak cukup untuk qty total di keranjang');
        }

        $cart[$id] = [
            'product_id' => $product->id,
            'sku' => $product->sku,
            'name' => $product->name,
            'price' => (int) $product->price,
            'qty' => $newQty,
            'subtotal' => $newQty * (int) $product->price,
        ];

        $this->saveCart($request, $cart);
        return back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function updateQty(Request $request, int $productId)
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->cart($request);
        $key = (string) $productId;

        if (!isset($cart[$key])) {
            return back()->with('error', 'Item tidak ada di keranjang');
        }

        $product = Product::find($productId);
        if (!$product) {
            return back()->with('error', 'Produk sudah tidak ada');
        }

        if ($product->stock < (int) $data['qty']) {
            return back()->with('error', 'Stok tidak cukup');
        }

        $cart[$key]['qty'] = (int) $data['qty'];
        $cart[$key]['subtotal'] = (int) $cart[$key]['qty'] * (int) $cart[$key]['price'];

        $this->saveCart($request, $cart);
        return back()->with('success', 'Qty diperbarui');
    }

    public function removeItem(Request $request, int $productId)
    {
        $cart = $this->cart($request);
        unset($cart[(string) $productId]);
        $this->saveCart($request, $cart);
        return back()->with('success', 'Item dihapus dari keranjang');
    }

    public function clear(Request $request)
    {
        $request->session()->forget('cart');
        return back()->with('success', 'Keranjang dikosongkan');
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:150'],
            'paid' => ['required', 'integer', 'min:0'],
        ]);

        $cart = $this->cart($request);
        if (count($cart) === 0) {
            return back()->with('error', 'Keranjang kosong');
        }

        $totals = $this->cartTotals($cart);
        $total = (int) $totals['total'];

        if ((int) $data['paid'] < $total) {
            return back()->with('error', 'Uang bayar kurang');
        }

        $sale = DB::transaction(function () use ($request, $cart, $data, $total) {
            $invoice = 'INV-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));

            $sale = Sale::create([
                'invoice_no' => $invoice,
                'user_id' => $request->user()->id,
                'customer_name' => $data['customer_name'] ?? null,
                'total' => $total,
                'paid' => (int) $data['paid'],
                'change' => (int) $data['paid'] - $total,
                'sold_at' => now(),
            ]);

            foreach ($cart as $row) {
                $product = Product::lockForUpdate()->find($row['product_id']);
                if (!$product) {
                    throw new \RuntimeException('Produk tidak ditemukan saat checkout');
                }
                if ($product->stock < (int) $row['qty']) {
                    throw new \RuntimeException('Stok tidak cukup saat checkout');
                }

                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => (int) $row['price'],
                    'qty' => (int) $row['qty'],
                    'subtotal' => (int) $row['subtotal'],
                ]);

                $product->decrement('stock', (int) $row['qty']);
            }

            return $sale;
        });

        $request->session()->forget('cart');

        return redirect()->route('sales.receipt', $sale)->with('success', 'Transaksi berhasil');
    }

    public function receipt(Sale $sale)
    {
        $sale->load('items','user');
        return view('sales.receipt', compact('sale'));
    }
}
