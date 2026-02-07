<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\RfqRepositoryInterface;
use App\Models\Rfq;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentRfqRepository implements RfqRepositoryInterface
{
    public function all(): array
    {
        return Rfq::all()->all();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Rfq::paginate($perPage);
    }

    public function find(int $id): ?Rfq
    {
        return Rfq::find($id);
    }

    public function create(array $data): Rfq
    {
        return Rfq::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $model = Rfq::find($id);
        if ($model) {
            return $model->update($data);
        }
        return false;
    }

    public function delete(int $id): bool
    {
        return Rfq::destroy($id) > 0;
    }

    public function findByNumber(string $number): ?Rfq
    {
        return Rfq::where('rfq_number', $number)->first();
    }
}
