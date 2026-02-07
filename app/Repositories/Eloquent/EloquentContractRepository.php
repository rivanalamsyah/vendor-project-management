<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\ContractRepositoryInterface;
use App\Models\Contract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentContractRepository implements ContractRepositoryInterface
{
    public function all(): Collection
    {
        return Contract::all();
    }

    public function find(int $id): ?Contract
    {
        return Contract::find($id);
    }

    public function create(array $data): Contract
    {
        return Contract::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $model = Contract::find($id);
        if ($model) {
            return $model->update($data);
        }
        return false;
    }

    public function delete(int $id): bool
    {
        return Contract::destroy($id) > 0;
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Contract::paginate($perPage);
    }

    public function findByProject(int $projectId): Collection
    {
        return Contract::where('project_id', $projectId)->get();
    }

    public function findByVendor(int $vendorId): Collection
    {
        return Contract::where('vendor_id', $vendorId)->get();
    }
}
