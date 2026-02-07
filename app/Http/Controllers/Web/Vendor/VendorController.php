<?php

namespace App\Http\Controllers\Web\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Application\Vendors\Services\VendorService;
use App\Repositories\Contracts\VendorRepositoryInterface;
use App\Http\Requests\StoreVendorRequest;
use App\Http\Requests\UpdateVendorRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class VendorController extends Controller
{
    protected $vendorService;
    protected $vendorRepository;

    public function __construct(VendorService $vendorService, VendorRepositoryInterface $vendorRepository)
    {
        $this->vendorService = $vendorService;
        $this->vendorRepository = $vendorRepository;
    }

    public function index(): View
    {
        $this->authorize('viewAny', Vendor::class);
        $vendors = $this->vendorRepository->paginate(10);
        return view('vendor.index', compact('vendors'));
    }

    public function create(): View
    {
        $this->authorize('create', Vendor::class);
        return view('vendor.create');
    }

    public function store(StoreVendorRequest $request): RedirectResponse
    {
        try {
            $this->vendorService->create($request->validated());
            return redirect()->route('vendors.index')
                ->with('success', 'Vendor has been registered successfully.');
        } catch (Exception $e) {
            Log::error('Vendor Creation Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to register vendor. ' . $e->getMessage());
        }
    }

    public function show(Vendor $vendor): View
    {
        $this->authorize('view', $vendor);
        $vendor->load([
            'contracts.project',
            'invoices.project',
            'documents',
        ]);
        return view('vendor.show', compact('vendor'));
    }

    public function edit(Vendor $vendor): View
    {
        $this->authorize('update', $vendor);
        return view('vendor.edit', compact('vendor'));
    }

    public function update(UpdateVendorRequest $request, Vendor $vendor): RedirectResponse
    {
        try {
            $this->vendorService->update($vendor, $request->validated());
            return redirect()->route('vendors.index')
                ->with('success', 'Vendor details updated successfully.');
        } catch (Exception $e) {
            Log::error('Vendor Update Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update vendor.');
        }
    }

    public function destroy(Vendor $vendor): RedirectResponse
    {
        try {
            $this->authorize('delete', $vendor);
            $this->vendorService->delete($vendor);
            return redirect()->route('vendors.index')
                ->with('success', 'Vendor removed from system.');
        } catch (Exception $e) {
            Log::error('Vendor Deletion Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete vendor.');
        }
    }
}
