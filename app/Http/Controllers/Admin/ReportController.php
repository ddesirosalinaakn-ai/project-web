<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to = $request->get('to', now()->toDateString());

        $baseQuery = Order::whereBetween('created_at', ["{$from} 00:00:00", "{$to} 23:59:59"]);
        $paidStatuses = ['paid', 'processing', 'shipped', 'completed'];

        $summary = [
            'total_orders' => (clone $baseQuery)->count(),
            'total_revenue' => (clone $baseQuery)->whereIn('status', $paidStatuses)->sum('total'),
            'online_revenue' => (clone $baseQuery)->where('type', 'online')->whereIn('status', $paidStatuses)->sum('total'),
            'offline_revenue' => (clone $baseQuery)->where('type', 'offline')->where('status', '!=', 'cancelled')->sum('total'),
        ];

        $dailySales = Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(total) as total')
        )
            ->whereBetween('created_at', ["{$from} 00:00:00", "{$to} 23:59:59"])
            ->whereIn('status', $paidStatuses)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.reports.index', compact('summary', 'dailySales', 'from', 'to'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $from = $request->get('from', now()->startOfMonth()->toDateString());
        $to = $request->get('to', now()->toDateString());

        $orders = Order::with('items')
            ->whereBetween('created_at', ["{$from} 00:00:00", "{$to} 23:59:59"])
            ->orderBy('created_at')
            ->get();

        $filename = "laporan-batik-{$from}-sd-{$to}.csv";

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode Order', 'Tanggal', 'Tipe', 'Pelanggan', 'Metode Bayar', 'Status', 'Total']);

            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->order_code,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->type,
                    $order->customer_name ?? '-',
                    $order->payment_method ?? '-',
                    $order->status,
                    $order->total,
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
