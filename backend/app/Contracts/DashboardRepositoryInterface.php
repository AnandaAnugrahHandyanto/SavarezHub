<?php

namespace App\Contracts;

interface DashboardRepositoryInterface
{
    public function getStatistics(): array;
}
