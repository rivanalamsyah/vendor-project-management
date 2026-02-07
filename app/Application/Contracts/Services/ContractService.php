<?php

namespace App\Application\Contracts\Services;

use App\Models\Contract;
use App\Repositories\Contracts\ContractRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ContractService
{
    protected $contractRepository;

    public function __construct(ContractRepositoryInterface $contractRepository)
    {
        $this->contractRepository = $contractRepository;
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            return $this->contractRepository->create($data);
        });
    }

    public function update(Contract $contract, array $data)
    {
        return DB::transaction(function () use ($contract, $data) {
            return $this->contractRepository->update($contract->id, $data);
        });
    }

    public function delete(Contract $contract)
    {
        return DB::transaction(function () use ($contract) {
            return $this->contractRepository->delete($contract->id);
        });
    }
}
