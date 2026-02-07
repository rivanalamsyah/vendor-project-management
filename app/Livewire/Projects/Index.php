<?php

namespace App\Livewire\Projects;

use Livewire\Component;
use Livewire\WithPagination;
use App\Services\ProjectService;
use Illuminate\View\View;

class Index extends Component
{
    use WithPagination;

    public function render(ProjectService $service): View
    {
        return view('livewire.projects.index', [
            'projects' => $service->getAllWithCache()
        ]);
    }
}
