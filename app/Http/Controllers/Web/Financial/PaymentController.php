<?php

namespace App\Http\Controllers\Web\Financial;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        // For the landing page card, maybe just return a view or redirect
        return view('financial.payments.index');
    }

    public function history()
    {
        $payments = Payment::with(['vendor', 'invoice'])
            ->latest('payment_date')
            ->paginate(10);
            
        // Calculate total processed this month for the summary stats at bottom
        $totalProcessed = Payment::where('status', 'completed')
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        return view('financial.payments.history', compact('payments', 'totalProcessed'));
    }
}
