<?php

namespace App\Application\Dashboard\Services;

use App\Models\Project;
use App\Models\Vendor;
use App\Models\Rfq;
use App\Models\Invoice;
use App\Models\User;
use App\Models\Contract; // Assuming this exists
use App\Models\ProjectMilestone;
use App\Models\ProjectRisk;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getSharedStats($user)
    {
        // For general users/dashboard
        return [
            'my_tasks_count' => ProjectMilestone::whereHas('project', function($q) use ($user) {
                $q->where('project_manager_id', $user->id);
            })->where('status', '!=', 'completed')->count(),
            
            'active_projects_count' => Project::where('project_manager_id', $user->id)
                ->where('status', 'active')
                ->count(),
                
            'completed_projects_count' => Project::where('project_manager_id', $user->id)
                ->where('status', 'completed')
                ->count(),

            'recent_activity' => [], // Placeholder until Audit Activity built
        ];
    }

    public function getSuperAdminStats()
    {
        return [
            'total_users' => User::count(),
            'total_projects' => Project::count(),
            'total_vendors' => Vendor::count(),
            'total_active_contracts' => Contract::where('status', 'active')->count(),
            'pending_rfqs' => Rfq::where('status', 'open')->count(),
            'total_revenue' => Invoice::where('status', 'paid')->sum('amount'), 
            'recent_logs' => AuditLog::with('user')->latest()->take(5)->get(), 
            'financial_chart' => $this->getMonthlyFinancials(),
        ];
    }

    private function getMonthlyFinancials()
    {
        $months = collect(range(1, 12))->map(function ($m) {
            return now()->month($m)->format('M');
        });

        // Expenses (Invoices)
        $expenses = collect(range(1, 12))->map(function ($m) {
            return Invoice::whereYear('created_at', now()->year)
                ->whereMonth('created_at', $m)
                ->where('status', 'paid') 
                ->sum('amount');
        });

        // Revenue (Mocked for now as we focus on Vendor Management which is mostly expenses)
        // Ideally this comes from Client Contracts or similar. 
        $revenue = collect(range(1, 12))->map(function ($m) {
            return 0; // consistent 0s or random for demo if needed
        });

        return [
            'labels' => $months,
            'revenue' => $revenue,
            'expenses' => $expenses
        ];
    }

    public function getProjectManagerStats($user)
    {
        return [
            'my_projects' => Project::where('project_manager_id', $user->id)->count(),
            'active_projects' => Project::where('project_manager_id', $user->id)->where('status', 'active')->count(),
            'total_budget' => Project::where('project_manager_id', $user->id)->sum('budget'),
            'pending_milestones' => ProjectMilestone::whereHas('project', function($q) use ($user) {
                $q->where('project_manager_id', $user->id);
            })->where('status', '!=', 'completed')->count(),
            
            'critical_risks' => ProjectRisk::whereHas('project', function($q) use ($user) {
                $q->where('project_manager_id', $user->id);
            })->whereIn('impact', ['high', 'critical'])->count(), // Assuming impact field uses these values
            
            'recent_projects' => Project::where('project_manager_id', $user->id)
                ->latest()
                ->take(5)
                ->get(),
        ];
    }

    public function getProcurementStats()
    {
        return [
            'open_rfqs' => Rfq::where('status', 'open')->count(),
            // Assuming Bid model exists or relationship through RFQ
            'pending_bids' => Rfq::where('status', 'open')->withCount('bids')->get()->sum('bids_count'), 
            'active_vendors' => Vendor::where('status', 'active')->count(),
            'recent_rfqs' => Rfq::latest()->take(5)->get(),
            'top_suppliers' => Vendor::where('status', 'active') // simplified logic
                ->take(3)
                ->get()
                ->map(function($v) {
                    $v->total_contract_value = Contract::where('vendor_id', $v->id)->sum('value');
                    return $v;
                }),
            'spend_by_category' => [], // Placeholder for now
        ];
    }

    public function getFinanceStats()
    {
        $currentMonth = now();
        $startOfYear = now()->startOfYear();

        $paidInvoices = Invoice::where('status', 'paid');
        $pendingInvoices = Invoice::where('status', 'pending');

        return [
            'total_disbursed' => $paidInvoices->sum('amount'),
            'cash_balance_change' => 12.5, // Conceptual: would need BankAccount model
            'pending_payables_count' => $pendingInvoices->count(),
            'pending_payables_amount' => $pendingInvoices->sum('amount'),
            'budget_variance' => -2.4, // Conceptual
            'procurement_savings' => 340000, // Conceptual: Contract Value vs Budget
            'pending_approvals' => Invoice::where('status', 'pending')
                ->with('vendor')
                ->latest()
                ->take(5)
                ->get(),
            'cash_flow_chart' => $this->getMonthlyFinancials(), // Reuse existing method
        ];
    }

    public function getVendorStats($user)
    {
        $vendorId = $user->vendor_id;
        
        if (!$vendorId) {
             return [
                'active_contracts_count' => 0,
                'pending_invitations_count' => 0,
                'performance_rating' => 0,
                'open_bid_opportunities' => [],
                'recent_documents' => [],
                'quality_score' => 0,
                'timeliness_score' => 0,
                'documentation_score' => 0,
             ];
        }

        $vendor = Vendor::find($vendorId);

        return [
            'active_contracts_count' => Contract::where('vendor_id', $vendorId)->where('status', 'active')->count(),
            'pending_invitations_count' => 0, // Needs Invitation model/logic
            'performance_rating' => $vendor->rating ?? 0,
            
            // RFQs open to all or specifically invited
            'open_bid_opportunities' => Rfq::where('status', 'open')
                ->latest()
                ->take(5)
                ->get(),

            'recent_documents' => Contract::where('vendor_id', $vendorId)
                ->with('contractDocuments') 
                ->latest()
                ->take(5)
                ->get()
                ->pluck('contractDocuments')
                ->flatten()
                ->take(5),

            'quality_score' => 100, // Placeholder or from VendorEvaluation
            'timeliness_score' => 96,
            'documentation_score' => 99,
        ];
    }

    public function getAuditorStats()
    {
        return [
             'recent_logs' => AuditLog::with('user')->latest()->take(10)->get(),
             'total_projects_reviewed' => 0,
        ];
    }
}
