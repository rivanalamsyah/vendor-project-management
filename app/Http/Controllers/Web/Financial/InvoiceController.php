<?php

namespace App\Http\Controllers\Web\Financial;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Vendor;
use App\Repositories\Contracts\InvoiceRepositoryInterface;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class InvoiceController extends Controller
{
    protected $invoiceRepository;

    public function __construct(InvoiceRepositoryInterface $invoiceRepository)
    {
        $this->invoiceRepository = $invoiceRepository;
    }

    public function index(): View
    {
        $this->authorize('viewAny', Invoice::class);
        $user = auth()->user();
        
        $query = Invoice::query();
        
        if ($user->hasRole('vendor')) {
            $query->where('vendor_id', $user->vendor_id);
        }

        $invoices = $query->latest()->paginate(10);
        
        // Stats Scoped
        $statsQuery = Invoice::query();
        if ($user->hasRole('vendor')) {
            $statsQuery->where('vendor_id', $user->vendor_id);
        }

        $totalPayable = (clone $statsQuery)->whereIn('status', ['pending', 'approved', 'overdue'])->sum('amount');
        $paidMonth = (clone $statsQuery)->where('status', 'paid')->whereMonth('created_at', now()->month)->sum('amount');
        $pendingCount = (clone $statsQuery)->where('status', 'pending')->count();
        $overdueCount = (clone $statsQuery)->where('status', 'overdue')->count();

        return view('financial.invoices.index', compact('invoices', 'totalPayable', 'paidMonth', 'pendingCount', 'overdueCount'));
    }

    public function create(): View
    {
        $this->authorize('create', Invoice::class);
        $user = auth()->user();
        
        if ($user->hasRole('vendor')) {
            // Vendors can only invoice for projects they have contracts for
            // This is a business rule assumption. For now, let's just show projects they are assigned to via Contracts
            // Or simpler: Show all projects but force their vendor_id selection invisible
            $projects = Project::whereHas('contracts', function($q) use ($user) {
                $q->where('vendor_id', $user->vendor_id);
            })->get();
            $vendors = collect([$user->vendor]); // specific vendor only
        } else {
            $projects = Project::all();
            $vendors = Vendor::all();
        }
        
        return view('financial.invoices.create', compact('projects', 'vendors'));
    }

    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        try {
            $this->invoiceRepository->create($request->validated());
            return redirect()->route('invoices.index')
                ->with('success', 'Invoice has been recorded and queued for review.');
        } catch (Exception $e) {
            Log::error('Invoice Creation Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to register invoice.');
        }
    }

    public function show(Invoice $invoice): View
    {
        $this->authorize('view', $invoice);
        $invoice->load(['project', 'vendor']);
        return view('financial.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice): View
    {
        $this->authorize('update', $invoice);
        $projects = Project::all();
        $vendors = Vendor::all();
        return view('financial.invoices.edit', compact('invoice', 'projects', 'vendors'));
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        try {
            $this->invoiceRepository->update($invoice->id, $request->validated());
            return redirect()->route('invoices.show', $invoice->id)
                ->with('success', 'Invoice details updated.');
        } catch (Exception $e) {
            Log::error('Invoice Update Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update invoice.');
        }
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        try {
            $this->authorize('delete', $invoice);
            $this->invoiceRepository->delete($invoice->id);
            return redirect()->route('invoices.index')
                ->with('success', 'Invoice removed.');
        } catch (Exception $e) {
            Log::error('Invoice Deletion Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete invoice.');
        }
    }
}
