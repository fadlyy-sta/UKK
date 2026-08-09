<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $startDate = null;
        $endDate = null;

        $now = Carbon::now();

        switch ($period) {
            case 'daily':
                $startDate = $now->copy()->startOfDay();
                $endDate = $now->copy()->endOfDay();
                break;
            case 'weekly':
                $startDate = $now->copy()->startOfWeek();
                $endDate = $now->copy()->endOfWeek();
                break;
            case 'monthly':
                $startDate = $now->copy()->startOfMonth();
                $endDate = $now->copy()->endOfMonth();
                break;
            case 'yearly':
                $startDate = $now->copy()->startOfYear();
                $endDate = $now->copy()->endOfYear();
                break;
            case 'custom':
                if ($request->filled('start_date') && $request->filled('end_date')) {
                    $startDate = Carbon::parse($request->start_date)->startOfDay();
                    $endDate = Carbon::parse($request->end_date)->endOfDay();
                } else {
                    $startDate = $now->copy()->startOfMonth();
                    $endDate = $now->copy()->endOfMonth();
                }
                break;
            default:
                $startDate = $now->copy()->startOfMonth();
                $endDate = $now->copy()->endOfMonth();
                break;
        }

        $query = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'Dibatalkan')
            ->with(['user', 'orderItems.product']);

        $orders = $query->latest()->get();

        // Summary Metrics
        $totalTransactions = $orders->count();
        $totalRevenue = $orders->sum('grand_total');
        
        $orderIds = $orders->pluck('id');
        $totalItemsSold = OrderItem::whereIn('order_id', $orderIds)->sum('quantity');

        // Top Selling Product in period
        $topProductItem = OrderItem::whereIn('order_id', $orderIds)
            ->selectRaw('product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_sales')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->first();

        return view('admin.reports.index', compact(
            'orders',
            'period',
            'startDate',
            'endDate',
            'totalTransactions',
            'totalRevenue',
            'totalItemsSold',
            'topProductItem'
        ));
    }

    public function exportPdf(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $startDate = null;
        $endDate = null;

        $now = Carbon::now();

        switch ($period) {
            case 'daily':
                $startDate = $now->copy()->startOfDay();
                $endDate = $now->copy()->endOfDay();
                break;
            case 'weekly':
                $startDate = $now->copy()->startOfWeek();
                $endDate = $now->copy()->endOfWeek();
                break;
            case 'monthly':
                $startDate = $now->copy()->startOfMonth();
                $endDate = $now->copy()->endOfMonth();
                break;
            case 'yearly':
                $startDate = $now->copy()->startOfYear();
                $endDate = $now->copy()->endOfYear();
                break;
            case 'custom':
                if ($request->filled('start_date') && $request->filled('end_date')) {
                    $startDate = Carbon::parse($request->start_date)->startOfDay();
                    $endDate = Carbon::parse($request->end_date)->endOfDay();
                } else {
                    $startDate = $now->copy()->startOfMonth();
                    $endDate = $now->copy()->endOfMonth();
                }
                break;
            default:
                $startDate = $now->copy()->startOfMonth();
                $endDate = $now->copy()->endOfMonth();
                break;
        }

        $orders = Order::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', 'Dibatalkan')
            ->with(['user', 'orderItems'])
            ->latest()
            ->get();

        $totalTransactions = $orders->count();
        $totalRevenue = $orders->sum('grand_total');
        
        $orderIds = $orders->pluck('id');
        $totalItemsSold = OrderItem::whereIn('order_id', $orderIds)->sum('quantity');

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        
        $html = view('admin.reports.pdf', compact(
            'orders',
            'period',
            'startDate',
            'endDate',
            'totalTransactions',
            'totalRevenue',
            'totalItemsSold'
        ))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'Laporan_Penjualan_KlikKartini_' . date('Ymd_His') . '.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}
