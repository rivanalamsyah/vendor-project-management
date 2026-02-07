<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\VendorRepositoryInterface;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentVendorRepository implements VendorRepositoryInterface
{
    public function all(): Collection
    {
        return Vendor::all();
    }

    public function find(int $id): ?Vendor
    {
        return Vendor::find($id);
    }

    public function create(array $data): Vendor
    {
        return Vendor::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $model = Vendor::find($id);
        if ($model) {
            return $model->update($data);
        }
        return false;
    }

    public function delete(int $id): bool
    {
        return Vendor::destroy($id) > 0;
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Vendor::with('contracts')->paginate($perPage);
    }
}
