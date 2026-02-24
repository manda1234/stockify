<?php 
namespace App\Services;

use App\Repositories\ReportRepository;

class ReportService
{
    protected $repository;

    public function __construct(ReportRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getStockReport($request)
    {
        $products = $this->repository->getStockData($request);

        return [
            'products' => $products,
            'filters' => $request->all()
        ];
    }

    public function getTransactionReport($request, $type)
    {
        $transactions = $this->repository->getTransactionData($request, $type);

        return [
            'transactions' => $transactions,
            'type' => $type,
            'filters' => $request->all()
        ];
    }
}
