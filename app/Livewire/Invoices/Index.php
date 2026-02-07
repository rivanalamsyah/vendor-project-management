<?php

namespace App\Livewire\Invoices;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Invoice; // Using Model directly for builder
use Illuminate\View\View;

class Index extends Component
{
    use WithPagination;

    public function render(): View
    {
        $invoices = Invoice::with(['project', 'vendor', 'contract'])->latest()->paginate(20);

        return view('livewire.invoices.index', [
            'invoices' => $invoices
        ]);
    }
}
