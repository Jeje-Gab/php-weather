<?php

namespace App\Domain\Contracts;

interface WeatherApiClientInterface
{
    public function getCurrentWeather(string $cityName): ?array;
}
