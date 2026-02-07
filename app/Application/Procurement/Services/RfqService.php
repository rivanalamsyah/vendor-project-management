<?php

namespace App\Application\Procurement\Services;

use App\Models\Rfq;
use App\Models\Bid;
use App\Repositories\Contracts\RfqRepositoryInterface;
use App\Repositories\Contracts\BidRepositoryInterface;
use Illuminate\Support\Facades\DB;

class RfqService
{
    protected $rfqRepository;
    protected $bidRepository;

    public function __construct(
        RfqRepositoryInterface $rfqRepository,
        BidRepositoryInterface $bidRepository
    ) {
        $this->rfqRepository = $rfqRepository;
        $this->bidRepository = $bidRepository;
    }

    public function createRfq(array $data)
    {
        return DB::transaction(function () use ($data) {
            return $this->rfqRepository->create($data);
        });
    }

    public function submitBid(array $data)
    {
        return DB::transaction(function () use ($data) {
            return $this->bidRepository->create($data);
        });
    }
}
