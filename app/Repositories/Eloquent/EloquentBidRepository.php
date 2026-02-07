<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\BidRepositoryInterface;
use App\Models\Bid;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentBidRepository implements BidRepositoryInterface
{
    public function all(): array
    {
        return Bid::all()->all();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Bid::paginate($perPage);
    }

    public function find(int $id): ?Bid
    {
        return Bid::find($id);
    }

    public function create(array $data): Bid
    {
        return Bid::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $model = Bid::find($id);
        if ($model) {
            return $model->update($data);
        }
        return false;
    }

    public function delete(int $id): bool
    {
        return Bid::destroy($id) > 0;
    }

    public function findByRfq(int $rfqId): array
    {
        return Bid::where('rfq_id', $rfqId)->get()->all();
    }
}
