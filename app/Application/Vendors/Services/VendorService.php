<?php

namespace App\Application\Vendors\Services;

use App\Models\Vendor;
use App\Repositories\Contracts\VendorRepositoryInterface;
use Illuminate\Support\Facades\DB;

class VendorService
{
    protected $vendorRepository;

    public function __construct(VendorRepositoryInterface $vendorRepository)
    {
        $this->vendorRepository = $vendorRepository;
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            return $this->vendorRepository->create($data);
        });
    }

    public function update(Vendor $vendor, array $data)
    {
        return DB::transaction(function () use ($vendor, $data) {
            return $this->vendorRepository->update($vendor->id, $data);
        });
    }

    public function delete(Vendor $vendor)
    {
        return DB::transaction(function () use ($vendor) {
            return $this->vendorRepository->delete($vendor->id);
        });
    }
}
