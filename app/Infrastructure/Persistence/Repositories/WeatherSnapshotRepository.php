<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Contracts\WeatherSnapshotRepositoryInterface;
use App\Domain\Entities\WeatherSnapshot;
use DateTime;
use Illuminate\Support\Facades\DB;

class WeatherSnapshotRepository implements WeatherSnapshotRepositoryInterface
{
    public function create(WeatherSnapshot $snapshot): WeatherSnapshot
    {
        $id = DB::table('weather_snapshots')->insertGetId([
            'city_id' => $snapshot->getCityId(),
            'queried_at' => $snapshot->getQueriedAt()->format('Y-m-d H:i:s'),
            'temperature' => $snapshot->getTemperature(),
            'feels_like' => $snapshot->getFeelsLike(),
            'humidity' => $snapshot->getHumidity(),
            'wind_speed' => $snapshot->getWindSpeed(),
            'description' => $snapshot->getDescription(),
            'weather_icon' => $snapshot->getWeatherIcon(),
            'raw_payload' => json_encode($snapshot->getRawPayload()),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $snapshot->setId($id);
        return $snapshot;
    }

    public function findByCityId(int $cityId): array
    {
        $results = DB::select(
            'SELECT id, city_id, queried_at, temperature, feels_like, humidity,
                    wind_speed, description, weather_icon, raw_payload, created_at, updated_at
             FROM weather_snapshots
             WHERE city_id = ?
             ORDER BY queried_at DESC',
            [$cityId]
        );

        return array_map(fn($row) => $this->mapToEntity($row), $results);
    }

    public function findLatestByCityId(int $cityId): ?WeatherSnapshot
    {
        $result = DB::selectOne(
            'SELECT id, city_id, queried_at, temperature, feels_like, humidity,
                    wind_speed, description, weather_icon, raw_payload, created_at, updated_at
             FROM weather_snapshots
             WHERE city_id = ?
             ORDER BY queried_at DESC
             LIMIT 1',
            [$cityId]
        );

        return $result ? $this->mapToEntity($result) : null;
    }

    public function getAll(): array
    {
        $results = DB::select(
            'SELECT ws.id, ws.city_id, ws.queried_at, ws.temperature, ws.feels_like,
                    ws.humidity, ws.wind_speed, ws.description, ws.weather_icon,
                    ws.raw_payload, ws.created_at, ws.updated_at,
                    c.name as city_name, c.state as city_state
             FROM weather_snapshots ws
             INNER JOIN cities c ON c.id = ws.city_id
             ORDER BY ws.queried_at DESC'
        );

        return array_map(function ($row) {
            $snapshot = $this->mapToEntity($row);
            $row->snapshot = $snapshot;
            return $row;
        }, $results);
    }

    private function mapToEntity(object $row): WeatherSnapshot
    {
        return new WeatherSnapshot(
            cityId: $row->city_id,
            queriedAt: new DateTime($row->queried_at),
            temperature: (float) $row->temperature,
            feelsLike: $row->feels_like ? (float) $row->feels_like : null,
            humidity: $row->humidity ? (int) $row->humidity : null,
            windSpeed: $row->wind_speed ? (float) $row->wind_speed : null,
            description: $row->description,
            weatherIcon: $row->weather_icon,
            rawPayload: $row->raw_payload ? json_decode($row->raw_payload, true) : null,
            id: $row->id
        );
    }
}
