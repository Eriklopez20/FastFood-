<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function salesReport(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');

        if ($startDate && $endDate) {
            $sales = Sale::with('table', 'paymentMethod')
                ->whereBetween('sale_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->where('status', 'pagada')
                ->orderBy('sale_date', 'desc')
                ->get();

            $filterLabel = "Del $startDate al $endDate";
        } else {
            $sales = Sale::with('table', 'paymentMethod')
                ->whereMonth('sale_date', Carbon::now()->month)
                ->whereYear('sale_date', Carbon::now()->year)
                ->where('status', 'pagada')
                ->orderBy('sale_date', 'desc')
                ->get();

            $filterLabel = "Mes actual (" . Carbon::now()->translatedFormat('F Y') . ")";
        }

        $totalSales = $sales->count();
        $totalAmount = $sales->sum('total');

        return view('reports.sales', compact('sales', 'totalSales', 'totalAmount', 'filterLabel', 'startDate', 'endDate'));
    }

    public function showSale($id)
    {
        $sale = Sale::with(['table', 'paymentMethod', 'details.product'])->findOrFail($id);
        return view('reports.sale_detail', compact('sale'));
    }
}
