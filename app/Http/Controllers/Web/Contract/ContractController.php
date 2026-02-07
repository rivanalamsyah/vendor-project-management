<?php

namespace App\Http\Controllers\Web\Contract;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Project;
use App\Models\Vendor;
use App\Models\User;
use App\Repositories\Contracts\ContractRepositoryInterface; // Using Repository directly or Service
use App\Http\Requests\StoreContractRequest;
use App\Http\Requests\UpdateContractRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class ContractController extends Controller
{
    protected $contractRepository;

    public function __construct(ContractRepositoryInterface $contractRepository)
    {
        $this->contractRepository = $contractRepository;
    }

    public function index(): View
    {
        $this->authorize('viewAny', Contract::class);
        $user = auth()->user();
        
        // Base Query
        $query = Contract::query();
        
        // Scope to Vendor if applicable
        if ($user->hasRole('vendor')) {
            $query->where('vendor_id', $user->vendor_id);
        }

        $contracts = $query->latest()->paginate(10);
        
        // Stats (scoped)
        $statsQuery = Contract::query();
        if ($user->hasRole('vendor')) {
            $statsQuery->where('vendor_id', $user->vendor_id);
        }

        $activeContracts = (clone $statsQuery)->where('status', 'active')->count();
        $totalValue = (clone $statsQuery)->where('status', 'active')->sum('value');
        $expiringSoon = (clone $statsQuery)->where('status', 'active')
            ->whereBetween('end_date', [now(), now()->addDays(30)])
            ->count();
        $pendingSign = (clone $statsQuery)->whereIn('status', ['draft', 'pending_signature'])->count();

        return view('contract.index', compact('contracts', 'activeContracts', 'totalValue', 'expiringSoon', 'pendingSign'));
    }

    public function create(): View
    {
        $this->authorize('create', Contract::class);
        $projects = Project::all();
        $vendors = Vendor::all();
        $users = User::all();
        return view('contract.create', compact('projects', 'vendors', 'users'));
    }

    public function store(StoreContractRequest $request): RedirectResponse
    {
        try {
            $this->contractRepository->create($request->validated());
            return redirect()->route('contracts.index')
                ->with('success', 'Contract metadata has been recorded.');
        } catch (Exception $e) {
            Log::error('Contract Creation Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to create contract.');
        }
    }

    public function show(Contract $contract): View
    {
        $this->authorize('view', $contract);
        $contract->load(['project', 'vendor', 'invoices']);
        return view('contract.show', compact('contract'));
    }

    public function edit(Contract $contract): View
    {
        $this->authorize('update', $contract);
        $projects = Project::all();
        $vendors = Vendor::all();
        $users = User::all();
        return view('contract.edit', compact('contract', 'projects', 'vendors', 'users'));
    }

    public function update(UpdateContractRequest $request, Contract $contract): RedirectResponse
    {
        try {
            $this->contractRepository->update($contract->id, $request->validated());
            return redirect()->route('contracts.show', $contract->id)
                ->with('success', 'Contract updated successfully.');
        } catch (Exception $e) {
            Log::error('Contract Update Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update contract.');
        }
    }

    public function destroy(Contract $contract): RedirectResponse
    {
        try {
            $this->authorize('delete', $contract);
            $this->contractRepository->delete($contract->id);
            return redirect()->route('contracts.index')
                ->with('success', 'Contract record removed.');
        } catch (Exception $e) {
            Log::error('Contract Deletion Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete contract.');
        }
    }
}
