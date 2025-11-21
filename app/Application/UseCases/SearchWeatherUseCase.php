<?php

namespace App\Application\UseCases;

use App\Domain\Contracts\CityRepositoryInterface;
use App\Domain\Contracts\WeatherApiClientInterface;
use App\Domain\Contracts\WeatherQueryRepositoryInterface;
use App\Domain\Entities\City;
use DateTime;

class SearchWeatherUseCase
{
    private WeatherApiClientInterface $weatherClient;
    private CityRepositoryInterface $cityRepository;
    private WeatherQueryRepositoryInterface $queryRepository;

    public function __construct(
        WeatherApiClientInterface $weatherClient,
        CityRepositoryInterface $cityRepository,
        WeatherQueryRepositoryInterface $queryRepository
    ) {
        $this->weatherClient = $weatherClient;
        $this->cityRepository = $cityRepository;
        $this->queryRepository = $queryRepository;
    }

    public function execute(string $cityName, ?string $cep = null): ?array
    {
        $city = $this->findOrCreateCity($cityName, $cep);

        if (!$city) {
            return null;
        }

        $weatherData = $this->weatherClient->getCurrentWeather($cityName);

        if (!$weatherData) {
            return null;
        }

        $this->queryRepository->create(
            $city->getId(),
            new DateTime(),
            $cep ? 'cep' : 'city_input'
        );

        return [
            'city_id' => $city->getId(),
            'city_name' => $weatherData['location']['name'],
            'state' => $weatherData['location']['region'] ?? $city->getState(),
            'country' => $weatherData['location']['country'],
            'temperature' => $weatherData['current']['temperature'],
            'feels_like' => $weatherData['current']['feelslike'],
            'humidity' => $weatherData['current']['humidity'],
            'wind_speed' => $weatherData['current']['wind_speed'],
            'description' => implode(', ', $weatherData['current']['weather_descriptions']),
            'weather_icon' => $weatherData['current']['weather_icons'][0] ?? null,
            'observation_time' => $weatherData['current']['observation_time'],
            'raw' => $weatherData['raw'],
        ];
    }

    private function findOrCreateCity(string $cityName, ?string $cep): ?City
    {
        $city = $this->cityRepository->findByName($cityName);

        if ($city) {
            return $city;
        }

        $newCity = new City(
            name: $cityName,
            cep: $cep,
            country: 'Brazil'
        );

        return $this->cityRepository->create($newCity);
    }
}
