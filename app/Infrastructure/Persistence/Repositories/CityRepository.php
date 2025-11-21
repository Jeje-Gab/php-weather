<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Contracts\CityRepositoryInterface;
use App\Domain\Entities\City;
use Illuminate\Support\Facades\DB;

class CityRepository implements CityRepositoryInterface
{
    public function findById(int $id): ?City
    {
        $result = DB::selectOne(
            'SELECT id, name, state, country, cep, created_at, updated_at
             FROM cities
             WHERE id = ?',
            [$id]
        );

        return $result ? $this->mapToEntity($result) : null;
    }

    public function findByName(string $name): ?City
    {
        $result = DB::selectOne(
            'SELECT id, name, state, country, cep, created_at, updated_at
             FROM cities
             WHERE LOWER(name) = LOWER(?)
             ORDER BY id DESC
             LIMIT 1',
            [$name]
        );

        return $result ? $this->mapToEntity($result) : null;
    }

    public function findByCep(string $cep): ?City
    {
        $result = DB::selectOne(
            'SELECT id, name, state, country, cep, created_at, updated_at
             FROM cities
             WHERE cep = ?',
            [$cep]
        );

        return $result ? $this->mapToEntity($result) : null;
    }

    public function create(City $city): City
    {
        $id = DB::table('cities')->insertGetId([
            'name' => $city->getName(),
            'state' => $city->getState(),
            'country' => $city->getCountry(),
            'cep' => $city->getCep(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $city->setId($id);
        return $city;
    }

    public function getAll(): array
    {
        $results = DB::select(
            'SELECT id, name, state, country, cep, created_at, updated_at
             FROM cities
             ORDER BY name ASC'
        );

        return array_map(fn($row) => $this->mapToEntity($row), $results);
    }

    private function mapToEntity(object $row): City
    {
        return new City(
            name: $row->name,
            state: $row->state,
            country: $row->country,
            cep: $row->cep,
            id: $row->id
        );
    }
}
