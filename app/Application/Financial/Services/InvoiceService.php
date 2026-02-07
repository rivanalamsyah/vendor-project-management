<?php

namespace App\Application\Financial\Services;

use App\Models\Invoice;
use App\Repositories\Contracts\InvoiceRepositoryInterface;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    protected $invoiceRepository;

    public function __construct(InvoiceRepositoryInterface $invoiceRepository)
    {
        $this->invoiceRepository = $invoiceRepository;
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            return $this->invoiceRepository->create($data);
        });
    }

    public function update(Invoice $invoice, array $data)
    {
        return DB::transaction(function () use ($invoice, $data) {
            return $this->invoiceRepository->update($invoice->id, $data);
        });
    }

    public function delete(Invoice $invoice)
    {
        return DB::transaction(function () use ($invoice) {
            return $this->invoiceRepository->delete($invoice->id);
        });
    }
}
