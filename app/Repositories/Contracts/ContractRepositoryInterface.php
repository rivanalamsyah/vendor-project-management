<?php

namespace App\Repositories\Contracts;

use App\Models\Contract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ContractRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Contract;
    public function create(array $data): Contract;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function findByProject(int $projectId): Collection;
    public function findByVendor(int $vendorId): Collection;
}
