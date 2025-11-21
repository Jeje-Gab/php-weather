<?php

namespace App\Application\UseCases;

use App\Domain\Contracts\CityRepositoryInterface;
use App\Domain\Contracts\WeatherApiClientInterface;

class CompareWeatherUseCase
{
    private WeatherApiClientInterface $weatherClient;
    private CityRepositoryInterface $cityRepository;

    public function __construct(
        WeatherApiClientInterface $weatherClient,
        CityRepositoryInterface $cityRepository
    ) {
        $this->weatherClient = $weatherClient;
        $this->cityRepository = $cityRepository;
    }

    public function execute(string $cityNameA, string $cityNameB): ?array
    {
        $weatherA = $this->weatherClient->getCurrentWeather($cityNameA);
        $weatherB = $this->weatherClient->getCurrentWeather($cityNameB);

        if (!$weatherA || !$weatherB) {
            return null;
        }

        return [
            'city_a' => [
                'name' => $weatherA['location']['name'],
                'region' => $weatherA['location']['region'] ?? null,
                'country' => $weatherA['location']['country'],
                'temperature' => $weatherA['current']['temperature'],
                'feels_like' => $weatherA['current']['feelslike'],
                'humidity' => $weatherA['current']['humidity'],
                'wind_speed' => $weatherA['current']['wind_speed'],
                'description' => implode(', ', $weatherA['current']['weather_descriptions']),
                'weather_icon' => $weatherA['current']['weather_icons'][0] ?? null,
            ],
            'city_b' => [
                'name' => $weatherB['location']['name'],
                'region' => $weatherB['location']['region'] ?? null,
                'country' => $weatherB['location']['country'],
                'temperature' => $weatherB['current']['temperature'],
                'feels_like' => $weatherB['current']['feelslike'],
                'humidity' => $weatherB['current']['humidity'],
                'wind_speed' => $weatherB['current']['wind_speed'],
                'description' => implode(', ', $weatherB['current']['weather_descriptions']),
                'weather_icon' => $weatherB['current']['weather_icons'][0] ?? null,
            ],
            'comparison' => [
                'temperature_difference' => abs($weatherA['current']['temperature'] - $weatherB['current']['temperature']),
                'humidity_difference' => abs($weatherA['current']['humidity'] - $weatherB['current']['humidity']),
                'warmer_city' => $weatherA['current']['temperature'] > $weatherB['current']['temperature']
                    ? $weatherA['location']['name']
                    : $weatherB['location']['name'],
            ],
        ];
    }
}
