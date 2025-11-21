<?php

namespace App\Domain\Contracts;

use App\Domain\Entities\City;

interface CityRepositoryInterface
{
    public function findById(int $id): ?City;

    public function findByName(string $name): ?City;

    public function findByCep(string $cep): ?City;

    public function create(City $city): City;

    public function getAll(): array;
}
