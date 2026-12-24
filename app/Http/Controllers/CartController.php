<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class CartController extends Controller
{
    private const VOUCHERS = [
        'BEBER10' => ['type' => 'percent', 'value' => 10, 'label' => 'Diskon 10% Batik Beber Pace'],
        'PACITAN20' => ['type' => 'fixed', 'value' => 20000, 'label' => 'Potongan Rp 20.000'],
        'GRATISONGKIR' => ['type' => 'fixed', 'value' => 15000, 'label' => 'Potongan Ongkir Rp 15.000'],
    ];

    public function index(): View
    {
        $items = Cart::with('product.category')
            ->where('user_id', auth()->id())
            ->get();

        $subtotal = $items->sum(fn ($item) => $item->product ? $item->product->price * $item->qty : 0);
        $voucherCode = session('cart_voucher');
        $discount = $this->calculateDiscount($voucherCode, $subtotal);
        $total = max(0, $subtotal - $discount);
        $totalQty = $items->sum('qty');

        return view('cart.index', compact('items', 'subtotal', 'voucherCode', 'discount', 'total', 'totalQty'));
    }

    public function applyVoucher(Request $request): RedirectResponse
    {
        $code = strtoupper(trim((string) $request->input('voucher_code', '')));

        if ($code === '') {
            session()->forget('cart_voucher');

            return back()->with('success', 'Voucher dihapus.');
        }

        if (! isset(self::VOUCHERS[$code])) {
            return back()->with('error', 'Kode voucher tidak ditemukan. Coba: BEBER10 atau PACITAN20.');
        }

        session(['cart_voucher' => $code]);

        return back()->with('success', 'Voucher ' . $code . ' berhasil diterapkan: ' . self::VOUCHERS[$code]['label']);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        abort_if(! $product->is_active, 404);

        $data = $request->validate([
            'qty' => ['nullable', 'integer', 'min:1'],
            'size' => ['nullable', 'in:S,M,L,XL'],
            'buy_now' => ['nullable', 'boolean'],
        ]);

        $qty = $data['qty'] ?? 1;
        $size = $data['size'] ?? 'M';

        if ($product->stock <= 0) {
            return back()->with('error', 'Maaf, stok produk sedang habis.');
        }

        $cart = Cart::firstOrNew([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'size' => $size,
        ]);

        $newQty = ($cart->exists ? $cart->qty : 0) + $qty;

        if ($newQty > $product->stock) {
            return back()->with('error', "Stok tidak mencukupi. Maksimal {$product->stock} item.");
        }

        $cart->qty = $newQty;
        $cart->save();

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.page');
        }

        return back()->with('success', "{$product->name} (Ukuran {$size}) ditambahkan ke keranjang.");
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_if($cart->user_id !== auth()->id(), 403);

        $qty = (int) $request->input('qty', 0);

        if ($qty <= 0) {
            $cart->delete();

            return back()->with('success', 'Produk dihapus dari keranjang.');
        }

        $cart->load('product');
        if ($cart->product && $qty > $cart->product->stock) {
            return back()->with('error', "Stok {$cart->product->name} tersisa {$cart->product->stock}.");
        }

        $cart->update(['qty' => $qty]);

        return back();
    }

    public function remove(Cart $cart): RedirectResponse
    {
        abort_if($cart->user_id !== auth()->id(), 403);

        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkoutPage(): View|RedirectResponse
    {
        $items = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        $subtotal = $items->sum(fn ($item) => $item->product->price * $item->qty);
        $voucherCode = session('cart_voucher');
        $discount = $this->calculateDiscount($voucherCode, $subtotal);
        $shippingCost = $subtotal >= 300000 ? 0 : 15000;
        $total = max(0, $subtotal - $discount + $shippingCost);

        return view('cart.checkout', compact('items', 'subtotal', 'voucherCode', 'discount', 'shippingCost', 'total'));
    }

    public function checkout(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:25'],
            'address' => ['required', 'string', 'max:1000'],
            'courier' => ['required', 'in:JNE,J&T,SiCepat,Ambil di Toko'],
            'payment_method' => ['required', 'in:transfer,cod,e-wallet'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $order = DB::transaction(function () use ($data) {
                $items = Cart::with('product')
                    ->where('user_id', auth()->id())
                    ->get();

                if ($items->isEmpty()) {
                    throw new RuntimeException('Keranjang belanja kosong.');
                }

                $subtotal = 0;
                $prepared = [];

                foreach ($items as $item) {
                    $product = Product::lockForUpdate()->find($item->product_id);

                    if (! $product || ! $product->is_active) {
                        throw new RuntimeException('Salah satu produk tidak lagi tersedia.');
                    }

                    if ($product->stock < $item->qty) {
                        throw new RuntimeException("Stok {$product->name} tidak cukup (sisa {$product->stock}).");
                    }

                    $lineTotal = $product->price * $item->qty;
                    $subtotal += $lineTotal;
                    $prepared[] = [
                        'product' => $product,
                        'size' => $item->size,
                        'qty' => $item->qty,
                        'price' => $product->price,
                        'subtotal' => $lineTotal,
                    ];
                }

                $voucherCode = session('cart_voucher');
                $discount = $this->calculateDiscount($voucherCode, $subtotal);
                $shippingCost = $data['courier'] === 'Ambil di Toko'
                    ? 0
                    : ($subtotal >= 300000 ? 0 : 15000);

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_code' => 'BBP-'.now()->format('YmdHis').random_int(100, 999),
                    'type' => 'online',
                    'status' => 'pending',
                    'customer_name' => $data['customer_name'],
                    'customer_phone' => $data['customer_phone'],
                    'subtotal' => $subtotal,
                    'shipping_cost' => $shippingCost,
                    'voucher_code' => $discount > 0 ? $voucherCode : null,
                    'discount' => $discount,
                    'total' => max(0, $subtotal - $discount + $shippingCost),
                    'shipping_address' => $data['address'],
                    'courier' => $data['courier'],
                    'payment_method' => $data['payment_method'],
                    'notes' => $data['notes'] ?? null,
                ]);

                foreach ($prepared as $line) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $line['product']->id,
                        'product_name' => $line['product']->name,
                        'size' => $line['size'],
                        'qty' => $line['qty'],
                        'price' => $line['price'],
                        'subtotal' => $line['subtotal'],
                    ]);

                    $line['product']->decrement('stock', $line['qty']);
                    $line['product']->increment('sold', $line['qty']);
                }

                Cart::where('user_id', auth()->id())->delete();
                session()->forget('cart_voucher');

                return $order;
            });
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        return redirect()->route('orders.show', $order)
            ->with('success', "Pesanan {$order->order_code} berhasil dibuat.");
    }

    private function calculateDiscount(?string $code, float $subtotal): float
    {
        if (! $code || ! isset(self::VOUCHERS[$code])) {
            return 0;
        }

        $voucher = self::VOUCHERS[$code];
        if ($voucher['type'] === 'percent') {
            return round($subtotal * ($voucher['value'] / 100));
        }

        return min($subtotal, (float) $voucher['value']);
    }
}
