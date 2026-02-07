<?php

namespace App\Http\Controllers\Web\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Application\Dashboard\Services\DashboardService;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index(): View
    {
        $user = Auth::user();

        // Check Roles (Assuming simple role checking or Spatie)
        if (method_exists($user, 'hasRole')) {
            if ($user->hasRole('super_admin')) {
                $data = $this->dashboardService->getSuperAdminStats();
                return view('dashboard.super-admin.index', compact('data'));
            }

            if ($user->hasRole('project_manager')) {
                $data = $this->dashboardService->getProjectManagerStats($user);
                return view('dashboard.project-manager.index', compact('data'));
            }

            if ($user->hasRole('procurement')) {
                $data = $this->dashboardService->getProcurementStats();
                return view('dashboard.procurement.index', compact('data'));
            }

            if ($user->hasRole('finance')) {
                $data = $this->dashboardService->getFinanceStats();
                return view('dashboard.finance.index', compact('data'));
            }

            if ($user->hasRole('vendor')) {
                $data = $this->dashboardService->getVendorStats($user);
                return view('dashboard.vendor.index', compact('data'));
            }

            if ($user->hasRole('auditor')) {
                $data = $this->dashboardService->getAuditorStats();
                return view('dashboard.auditor.index', compact('data'));
            }
        }

        // Default Dashboard for individuals without specific dashboard roles
        $data = $this->dashboardService->getSharedStats($user);
        return view('dashboard.index', compact('data'));
    }
}
