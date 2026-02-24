<?php

namespace App\Repositories;

use App\Models\StockTransaction;
use Carbon\Carbon;

class StockTransactionRepository extends BaseRepository
{
    public function __construct(StockTransaction $model)
    {
        parent::__construct($model);
    }

    public function getByProductId($productId, $perPage = 15)
    {
        return $this->model
            ->where('product_id', $productId)
            ->with(['product', 'user'])
            ->latest()
            ->paginate($perPage);
    }

    public function getByStatus(string $status, $perPage = 15)
    {
        return $this->model
            ->where('status', $status)
            ->with(['product', 'user'])
            ->latest()
            ->paginate($perPage);
    }

    public function getByType(string $type, $perPage = 15)
    {
        return $this->model
            ->where('type', $type)
            ->with(['product', 'user'])
            ->latest()
            ->paginate($perPage);
    }

  public function getReportByDateRange(Carbon $startDate, Carbon $endDate)
{
    return $this->model
        ->whereBetween('date', [$startDate, $endDate])
        ->with(['product', 'user'])
        ->latest()
        ->get();
}

    public function getIncomingToday()
    {
        return $this->model
            ->where('type', 'Masuk')
            ->where('date', today())
            ->with(['product', 'user'])
            ->get();
    }

    public function getOutgoingToday()
    {
        return $this->model
            ->where('type', 'Keluar')
            ->where('date', today())
            ->with(['product', 'user'])
            ->get();
    }

    public function getPending($perPage = 15)
    {
        return $this->model
            ->where('status', 'Pending')
            ->with(['product', 'user'])
            ->latest()
            ->paginate($perPage);
    }

    protected function getSearchableColumns(): array
    {
        return ['notes'];
    }
}