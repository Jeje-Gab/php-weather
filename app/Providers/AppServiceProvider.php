<?php

namespace App\Providers;

use App\Domain\Contracts\CepApiClientInterface;
use App\Domain\Contracts\CityRepositoryInterface;
use App\Domain\Contracts\WeatherApiClientInterface;
use App\Domain\Contracts\WeatherQueryRepositoryInterface;
use App\Domain\Contracts\WeatherSnapshotRepositoryInterface;
use App\Infrastructure\Http\Clients\ViaCepClient;
use App\Infrastructure\Http\Clients\WeatherstackClient;
use App\Infrastructure\Persistence\Repositories\CityRepository;
use App\Infrastructure\Persistence\Repositories\WeatherQueryRepository;
use App\Infrastructure\Persistence\Repositories\WeatherSnapshotRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CepApiClientInterface::class, ViaCepClient::class);
        $this->app->bind(WeatherApiClientInterface::class, WeatherstackClient::class);

        $this->app->bind(CityRepositoryInterface::class, CityRepository::class);
        $this->app->bind(WeatherSnapshotRepositoryInterface::class, WeatherSnapshotRepository::class);
        $this->app->bind(WeatherQueryRepositoryInterface::class, WeatherQueryRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
