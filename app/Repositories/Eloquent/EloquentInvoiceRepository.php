<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\InvoiceRepositoryInterface;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentInvoiceRepository implements InvoiceRepositoryInterface
{
    public function all(): Collection
    {
        return Invoice::all();
    }

    public function find(int $id): ?Invoice
    {
        return Invoice::find($id);
    }

    public function create(array $data): Invoice
    {
        return Invoice::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $model = Invoice::find($id);
        if ($model) {
            return $model->update($data);
        }
        return false;
    }

    public function delete(int $id): bool
    {
        return Invoice::destroy($id) > 0;
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Invoice::latest()->paginate($perPage); // Added latest() for better UX
    }

    public function findByProject(int $projectId): Collection
    {
        return Invoice::where('project_id', $projectId)->get();
    }

    public function findByVendor(int $vendorId): Collection
    {
        return Invoice::where('vendor_id', $vendorId)->get();
    }
}
