<?php

namespace App\Application\UseCases;

use App\Domain\Contracts\CityRepositoryInterface;

class GetCitiesUseCase
{
    private CityRepositoryInterface $cityRepository;

    public function __construct(CityRepositoryInterface $cityRepository)
    {
        $this->cityRepository = $cityRepository;
    }

    public function execute(): array
    {
        $cities = $this->cityRepository->getAll();

        return array_map(function ($city) {
            return [
                'id' => $city->getId(),
                'name' => $city->getName(),
                'state' => $city->getState(),
                'country' => $city->getCountry(),
                'cep' => $city->getCep(),
            ];
        }, $cities);
    }
}
