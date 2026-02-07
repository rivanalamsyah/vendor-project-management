<?php

namespace App\Http\Controllers\Web\Financial;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinancialReportController extends Controller
{
    public function index()
    {
        // Highlight 1: Pending Payables
        $pendingPayable = Invoice::whereIn('status', ['pending', 'approved'])->sum('amount');

        // Highlight 2: Recent Transactions
        $recentTransactions = Payment::with('vendor')
            ->latest('payment_date')
            ->take(5)
            ->get();

        // Highlight 3: Category Stats for Chart
        // Group vendors by category and count them (proxy for spend distribution if spend data is sparse)
        // Or if we have payments, group payments by vendor category
        $categoryStats = Vendor::select('category', DB::raw('count(*) as count'))
            ->whereNotNull('category')
            ->groupBy('category')
            ->pluck('count', 'category');
        
        // Prepare chart data
        $chartLabels = $categoryStats->keys();
        $chartData = $categoryStats->values();

        // Operational Cost (Total Payments)
        $operationalCost = Payment::where('status', 'completed')->sum('amount');
        
        $netProfitMargin = 24; // Placeholder
        $auditScore = 98; // Placeholder

        return view('financial.reports.financial', compact(
            'pendingPayable', 
            'recentTransactions', 
            'chartLabels', 
            'chartData',
            'operationalCost',
            'netProfitMargin',
            'auditScore'
        ));
    }
}
