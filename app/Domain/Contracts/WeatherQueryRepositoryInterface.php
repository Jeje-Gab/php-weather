<?php

namespace App\Domain\Contracts;

use DateTime;

interface WeatherQueryRepositoryInterface
{
    public function create(int $cityId, DateTime $requestedAt, string $source): int;

    public function findByCityId(int $cityId): array;

    public function getAll(): array;
}
