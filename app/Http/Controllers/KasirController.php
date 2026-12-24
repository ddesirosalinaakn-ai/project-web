<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class KasirController extends Controller
{
    public function index(): View
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('kasir.index', compact('products'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
            'paid' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'in:cash,qris,debit'],
            'customer_name' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $result = DB::transaction(function () use ($data) {
                $total = 0;
                $itemsData = [];

                foreach ($data['items'] as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                    if ($product->stock < $item['qty']) {
                        throw new RuntimeException("Stok {$product->name} tidak cukup (sisa {$product->stock}).");
                    }

                    $subtotal = $product->price * $item['qty'];
                    $total += $subtotal;
                    $itemsData[] = [
                        'product' => $product,
                        'qty' => $item['qty'],
                        'price' => $product->price,
                        'subtotal' => $subtotal,
                    ];
                }

                $paymentMethod = $data['payment_method'] ?? 'cash';
                $paid = $paymentMethod === 'cash' ? (float) $data['paid'] : max($total, (float) $data['paid']);

                if ($paid < $total) {
                    throw new RuntimeException('Uang pembayaran kurang dari total belanja.');
                }

                $change = $paid - $total;

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_code' => 'POS-'.now()->format('YmdHis').random_int(100, 999),
                    'type' => 'offline',
                    'status' => 'completed',
                    'customer_name' => $data['customer_name'] ?: 'Pelanggan Toko',
                    'subtotal' => $total,
                    'shipping_cost' => 0,
                    'total' => $total,
                    'payment_method' => $paymentMethod,
                ]);

                foreach ($itemsData as $line) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $line['product']->id,
                        'product_name' => $line['product']->name,
                        'qty' => $line['qty'],
                        'price' => $line['price'],
                        'subtotal' => $line['subtotal'],
                    ]);
                    $line['product']->decrement('stock', $line['qty']);
                    $line['product']->increment('sold', $line['qty']);
                }

                Transaction::create([
                    'order_id' => $order->id,
                    'cashier_id' => auth()->id(),
                    'paid' => $paid,
                    'change' => $change,
                    'payment_method' => $paymentMethod,
                    'payment_status' => 'paid',
                    'paid_at' => now(),
                ]);

                return [
                    'order' => $order,
                    'change' => $change,
                ];
            });

            return response()->json([
                'success' => true,
                'order_code' => $result['order']->order_code,
                'total' => (float) $result['order']->total,
                'change' => (float) $result['change'],
                'redirect' => route('kasir.receipt', $result['order']),
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function receipt(Order $order): View
    {
        $order->load('items.product', 'transaction.cashier');

        return view('kasir.receipt', compact('order'));
    }

    public function history(): View
    {
        $orders = Order::where('type', 'offline')
            ->with('items', 'transaction.cashier')
            ->latest()
            ->paginate(20);

        $todayTotal = Order::where('type', 'offline')
            ->whereDate('created_at', today())
            ->sum('total');

        $todayCount = Order::where('type', 'offline')
            ->whereDate('created_at', today())
            ->count();

        return view('kasir.history', compact('orders', 'todayTotal', 'todayCount'));
    }
}
