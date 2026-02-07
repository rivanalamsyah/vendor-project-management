<?php

namespace App\Http\Controllers\Web\Report;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function index(): View
    {
        return view('financial.reports.financial');
    }
}
