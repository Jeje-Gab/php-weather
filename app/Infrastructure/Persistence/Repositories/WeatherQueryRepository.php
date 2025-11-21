<?php

namespace App\Infrastructure\Persistence\Repositories;

use App\Domain\Contracts\WeatherQueryRepositoryInterface;
use DateTime;
use Illuminate\Support\Facades\DB;

class WeatherQueryRepository implements WeatherQueryRepositoryInterface
{
    public function create(int $cityId, DateTime $requestedAt, string $source): int
    {
        return DB::table('weather_queries')->insertGetId([
            'city_id' => $cityId,
            'requested_at' => $requestedAt->format('Y-m-d H:i:s'),
            'source' => $source,
        ]);
    }

    public function findByCityId(int $cityId): array
    {
        return DB::select(
            'SELECT id, city_id, requested_at, source
             FROM weather_queries
             WHERE city_id = ?
             ORDER BY requested_at DESC',
            [$cityId]
        );
    }

    public function getAll(): array
    {
        return DB::select(
            'SELECT wq.id, wq.city_id, wq.requested_at, wq.source,
                    c.name as city_name, c.state as city_state, c.country as city_country
             FROM weather_queries wq
             INNER JOIN cities c ON c.id = wq.city_id
             ORDER BY wq.requested_at DESC'
        );
    }
}
