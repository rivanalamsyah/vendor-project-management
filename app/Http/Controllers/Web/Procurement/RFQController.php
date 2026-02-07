<?php

namespace App\Http\Controllers\Web\Procurement;

use App\Http\Controllers\Controller;
use App\Models\Rfq;
use App\Models\Bid;
use App\Models\Project;
use App\Models\Vendor;
use App\Repositories\Contracts\RfqRepositoryInterface;
use App\Repositories\Contracts\BidRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class RFQController extends Controller
{
    protected $rfqRepository;
    protected $bidRepository;

    public function __construct(
        RfqRepositoryInterface $rfqRepository,
        BidRepositoryInterface $bidRepository
    ) {
        $this->rfqRepository = $rfqRepository;
        $this->bidRepository = $bidRepository;
    }

    public function rfqIndex(): View
    {
        $this->authorize('viewAny', Rfq::class);
        $rfqs = $this->rfqRepository->paginate(10);
        return view('procurement.rfq.index', compact('rfqs'));
    }

    public function rfqCreate(): View
    {
        $this->authorize('create', Rfq::class);
        $projects = Project::all();
        return view('procurement.rfq.create', compact('projects'));
    }

    public function rfqStore(Request $request): RedirectResponse
    {
        $this->authorize('create', Rfq::class);
        
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'project_id' => 'required|exists:projects,id',
                'deadline' => 'required|date|after:now',
                'description' => 'nullable|string',
                'category' => 'nullable|string',
                'items' => 'nullable|array',
                'items.*.name' => 'required_with:items|string|max:255',
                'items.*.quantity' => 'required_with:items|integer|min:1',
                'items.*.unit' => 'required_with:items|string|max:50',
                'items.*.description' => 'nullable|string',
            ]);

            \Illuminate\Support\Facades\DB::transaction(function () use ($validated) {
                // Generate RFQ number (simple logic)
                $validated['rfq_number'] = 'RFQ-' . date('Ymd') . '-' . rand(100, 999);
                $validated['status'] = 'open';
                $validated['created_by'] = auth()->id();

                $rfq = $this->rfqRepository->create($validated);

                if (!empty($validated['items'])) {
                    foreach ($validated['items'] as $item) {
                        $rfq->items()->create($item);
                    }
                }
            });

            return redirect()->route('procurement.rfq.index')
                ->with('success', 'Request for Quotation published.');
        } catch (Exception $e) {
            Log::error('RFQ Creation Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to publish RFQ: ' . $e->getMessage());
        }
    }

    public function rfqShow(Rfq $rfq): View
    {
        $this->authorize('view', $rfq);
        $rfq->load(['project', 'bids.vendor', 'items', 'creator']);
        return view('procurement.rfq.show', compact('rfq'));
    }

    public function rfqEdit(Rfq $rfq): View
    {
        $this->authorize('update', $rfq);
        $projects = Project::all();
        // Load items if relation exists
        // $rfq->load('items'); 
        return view('procurement.rfq.edit', compact('rfq', 'projects'));
    }

    public function rfqUpdate(Request $request, Rfq $rfq): RedirectResponse
    {
        $this->authorize('update', $rfq);

        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'project_id' => 'required|exists:projects,id',
                'deadline' => 'required|date',
                'description' => 'nullable|string',
                'status' => 'required|string',
                'category' => 'nullable|string',
                'items' => 'nullable|array',
                'items.*.name' => 'required_with:items|string|max:255',
                'items.*.quantity' => 'required_with:items|integer|min:1',
                'items.*.unit' => 'required_with:items|string|max:50',
            ]);

            \Illuminate\Support\Facades\DB::transaction(function () use ($rfq, $validated) {
                $this->rfqRepository->update($rfq->id, $validated); // Updates basic info

                // Process Items - Simplify by deleting old and recreating (or sync if ID provided, but here assuming simple replace)
                // For a robust implementation, we should check for IDs to update vs create.
                // Given the view uses alpine items array without IDs (likely), full replacement is safer/easier for this prototype.
                $rfq->items()->delete();
                
                if (!empty($validated['items'])) {
                    foreach ($validated['items'] as $item) {
                        $rfq->items()->create($item);
                    }
                }
            });

            return redirect()->route('procurement.rfq.show', $rfq->id)
                ->with('success', 'RFQ updated successfully.');
        } catch (Exception $e) {
            Log::error('RFQ Update Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update RFQ: ' . $e->getMessage());
        }
    }

    public function bidSubmit(Request $request, Rfq $rfq): RedirectResponse
    {
        $this->authorize('create', Bid::class);

        try {
            $validated = $request->validate([
                'amount' => 'required|numeric|min:0',
                'notes' => 'nullable|string',
            ]);

            $validated['rfq_id'] = $rfq->id;
            $validated['vendor_id'] = auth()->user()->vendor_id ?? 1; // Fallback or dynamic

            $this->bidRepository->create($validated);

            return redirect()->route('procurement.rfq.show', $rfq->id)
                ->with('success', 'Your bid has been submitted successfully.');
        } catch (Exception $e) {
            Log::error('Bid Submission Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to submit bid.');
        }
    }

    public function suppliersIndex(): View
    {
        $suppliers = Vendor::withCount('contracts')->orderBy('name')->paginate(10);
        return view('procurement.suppliers.index', compact('suppliers'));
    }
}
