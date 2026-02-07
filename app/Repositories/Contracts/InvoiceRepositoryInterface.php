<?php

namespace App\Repositories\Contracts;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface InvoiceRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Invoice;
    public function create(array $data): Invoice;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function findByProject(int $projectId): Collection;
    public function findByVendor(int $vendorId): Collection;
}
