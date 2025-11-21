<?php

namespace App\Application\UseCases;

use App\Domain\Contracts\WeatherSnapshotRepositoryInterface;
use App\Domain\Entities\WeatherSnapshot;
use DateTime;

class SaveWeatherSnapshotUseCase
{
    private WeatherSnapshotRepositoryInterface $snapshotRepository;

    public function __construct(WeatherSnapshotRepositoryInterface $snapshotRepository)
    {
        $this->snapshotRepository = $snapshotRepository;
    }

    public function execute(array $weatherData): array
    {
        $snapshot = new WeatherSnapshot(
            cityId: $weatherData['city_id'],
            queriedAt: new DateTime(),
            temperature: $weatherData['temperature'],
            feelsLike: $weatherData['feels_like'] ?? null,
            humidity: $weatherData['humidity'] ?? null,
            windSpeed: $weatherData['wind_speed'] ?? null,
            description: $weatherData['description'] ?? null,
            weatherIcon: $weatherData['weather_icon'] ?? null,
            rawPayload: $weatherData['raw'] ?? null
        );

        $savedSnapshot = $this->snapshotRepository->create($snapshot);

        return [
            'id' => $savedSnapshot->getId(),
            'city_id' => $savedSnapshot->getCityId(),
            'temperature' => $savedSnapshot->getTemperature(),
            'feels_like' => $savedSnapshot->getFeelsLike(),
            'humidity' => $savedSnapshot->getHumidity(),
            'wind_speed' => $savedSnapshot->getWindSpeed(),
            'description' => $savedSnapshot->getDescription(),
            'weather_icon' => $savedSnapshot->getWeatherIcon(),
            'queried_at' => $savedSnapshot->getQueriedAt()->format('Y-m-d H:i:s'),
        ];
    }
}
