<?php

namespace App\Repositories\Contracts;

use App\Models\Bid;
use Illuminate\Pagination\LengthAwarePaginator;

interface BidRepositoryInterface
{
    public function all(): array;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function find(int $id): ?Bid;
    public function create(array $data): Bid;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function findByRfq(int $rfqId): array;
}
