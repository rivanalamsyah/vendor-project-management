<?php

namespace App\Http\Controllers\Web\Project;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Application\Projects\Services\ProjectService;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Requests\UpdateProjectStatusRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Exception;

class ProjectController extends Controller
{
    protected $projectService;
    protected $projectRepository;

    public function __construct(ProjectService $projectService, ProjectRepositoryInterface $projectRepository)
    {
        $this->projectService = $projectService;
        $this->projectRepository = $projectRepository;
    }

    public function index(): View
    {
        $this->authorize('viewAny', Project::class);
        $projects = $this->projectRepository->paginate(10);
        return view('project.index', compact('projects'));
    }

    public function create(): View
    {
        $this->authorize('create', Project::class);
        $projectManagers = User::all();
        return view('project.create', compact('projectManagers'));
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        try {
            $this->projectService->create($request->validated());
            return redirect()->route('projects.index')
                ->with('success', 'Project has been initialized successfully.');
        } catch (Exception $e) {
            Log::error('Project Creation Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to initialize project.');
        }
    }

    public function show(Project $project): View
    {
        $this->authorize('view', $project);
        $project->load([
            'projectManager', 
            'contracts.vendor', 
            'invoices', 
            'vendors',
            'milestones',
            'risks',
            'rfqs'
        ]);
        return view('project.show', compact('project'));
    }

    public function edit(Project $project): View
    {
        $this->authorize('update', $project);
        $projectManagers = User::all();
        return view('project.edit', compact('project', 'projectManagers'));
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        try {
            $this->projectService->update($project, $request->validated());
            return redirect()->route('projects.show', $project->id)
                ->with('success', 'Project parameters updated.');
        } catch (Exception $e) {
            Log::error('Project Update Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update project.');
        }
    }

    public function destroy(Project $project): RedirectResponse
    {
        try {
            $this->authorize('delete', $project);
            $this->projectService->delete($project);
            return redirect()->route('projects.index')
                ->with('success', 'Project archived and removed.');
        } catch (Exception $e) {
            Log::error('Project Deletion Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to remove project.');
        }
    }

    public function updateStatus(UpdateProjectStatusRequest $request, Project $project): RedirectResponse
    {
        try {
            $this->authorize('update', $project);
            $this->projectService->changeStatus($project, $request->validated());
            
            return back()->with('success', 'Project status updated to ' . $request->status);
        } catch (Exception $e) {
            Log::error('Project Status Update Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to update project status: ' . $e->getMessage());
        }
    }
}
