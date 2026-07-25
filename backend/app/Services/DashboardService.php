<?php

namespace App\Services;

use App\Contracts\DashboardRepositoryInterface;

class DashboardService
{
    public function __construct(
        private DashboardRepositoryInterface $repository
    ) {}

    public function getDashboardSummary(): array
    {
        return $this->repository->getStatistics();
    }
}
