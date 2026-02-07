<?php

namespace App\Application\Projects\Services;

use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ProjectService
{
    protected $projectRepository;

    public function __construct(ProjectRepositoryInterface $projectRepository)
    {
        $this->projectRepository = $projectRepository;
    }

    public function getAllWithCache()
    {
        return Project::all(); // Simple for now
    }

    public function getByIdWithCache(int $id)
    {
        return Project::findOrFail($id);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            return $this->projectRepository->create($data);
        });
    }

    public function update(Project $project, array $data)
    {
        return DB::transaction(function () use ($project, $data) {
            return $this->projectRepository->update($project->id, $data);
        });
    }

    public function delete(Project $project)
    {
        return DB::transaction(function () use ($project) {
            return $this->projectRepository->delete($project->id);
        });
    }

    public function changeStatus(Project $project, array $data)
    {
        return DB::transaction(function () use ($project, $data) {
            return $this->projectRepository->update($project->id, ['status' => $data['status']]);
        });
    }
}
