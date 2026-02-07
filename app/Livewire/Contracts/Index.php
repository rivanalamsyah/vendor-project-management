<?php

namespace App\Livewire\Contracts;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Contract; // Using Model directly for builder for now, ideally Repo should support criteria
use App\Models\Project;
use Illuminate\View\View;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $status = '';
    public $project_id = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
        'project_id' => ['except' => '']
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function updatingProjectId()
    {
        $this->resetPage();
    }

    public function render(): View
    {
        $query = Contract::with(['project', 'vendor', 'approvedBy']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('contract_number', 'like', "%{$this->search}%")
                  ->orWhere('title', 'like', "%{$this->search}%");
            });
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->project_id) {
            $query->where('project_id', $this->project_id);
        }

        $contracts = $query->latest()->paginate(15);
        $projects = Project::all();

        return view('livewire.contracts.index', [
            'contracts' => $contracts,
            'projects' => $projects
        ]);
    }
}
