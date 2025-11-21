<?php

namespace App\Domain\Contracts;

use App\Domain\Entities\WeatherSnapshot;

interface WeatherSnapshotRepositoryInterface
{
    public function create(WeatherSnapshot $snapshot): WeatherSnapshot;

    public function findByCityId(int $cityId): array;

    public function findLatestByCityId(int $cityId): ?WeatherSnapshot;

    public function getAll(): array;
}
