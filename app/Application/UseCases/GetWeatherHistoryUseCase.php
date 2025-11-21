<?php

namespace App\Application\UseCases;

use App\Domain\Contracts\WeatherSnapshotRepositoryInterface;

class GetWeatherHistoryUseCase
{
    private WeatherSnapshotRepositoryInterface $snapshotRepository;

    public function __construct(WeatherSnapshotRepositoryInterface $snapshotRepository)
    {
        $this->snapshotRepository = $snapshotRepository;
    }

    public function execute(): array
    {
        $snapshots = $this->snapshotRepository->getAll();

        return array_map(function ($row) {
            return [
                'id' => $row->id,
                'city_id' => $row->city_id,
                'city_name' => $row->city_name,
                'city_state' => $row->city_state,
                'temperature' => (float) $row->temperature,
                'feels_like' => $row->feels_like ? (float) $row->feels_like : null,
                'humidity' => $row->humidity ? (int) $row->humidity : null,
                'wind_speed' => $row->wind_speed ? (float) $row->wind_speed : null,
                'description' => $row->description,
                'weather_icon' => $row->weather_icon,
                'queried_at' => $row->queried_at,
                'created_at' => $row->created_at,
            ];
        }, $snapshots);
    }
}
