<?php

namespace App\Livewire\Vendors;

use Livewire\Component;
use Livewire\WithPagination;
use App\Services\VendorService;
use Illuminate\View\View;

class Index extends Component
{
    use WithPagination;

    public function render(VendorService $service): View
    {
        return view('livewire.vendors.index', [
            'vendors' => $service->getAllPaginated()
        ]);
    }
}
