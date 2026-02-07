<?php

namespace App\Repositories\Contracts;

use App\Models\Rfq;
use Illuminate\Pagination\LengthAwarePaginator;

interface RfqRepositoryInterface
{
    public function all(): array;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function find(int $id): ?Rfq;
    public function create(array $data): Rfq;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function findByNumber(string $number): ?Rfq;
}
