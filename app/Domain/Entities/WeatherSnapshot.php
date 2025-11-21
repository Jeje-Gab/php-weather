<?php

namespace App\Domain\Entities;

use DateTime;

class WeatherSnapshot
{
    private ?int $id;
    private int $cityId;
    private DateTime $queriedAt;
    private float $temperature;
    private ?float $feelsLike;
    private ?int $humidity;
    private ?float $windSpeed;
    private ?string $description;
    private ?string $weatherIcon;
    private ?array $rawPayload;

    public function __construct(
        int $cityId,
        DateTime $queriedAt,
        float $temperature,
        ?float $feelsLike = null,
        ?int $humidity = null,
        ?float $windSpeed = null,
        ?string $description = null,
        ?string $weatherIcon = null,
        ?array $rawPayload = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->cityId = $cityId;
        $this->queriedAt = $queriedAt;
        $this->temperature = $temperature;
        $this->feelsLike = $feelsLike;
        $this->humidity = $humidity;
        $this->windSpeed = $windSpeed;
        $this->description = $description;
        $this->weatherIcon = $weatherIcon;
        $this->rawPayload = $rawPayload;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCityId(): int
    {
        return $this->cityId;
    }

    public function getQueriedAt(): DateTime
    {
        return $this->queriedAt;
    }

    public function getTemperature(): float
    {
        return $this->temperature;
    }

    public function getFeelsLike(): ?float
    {
        return $this->feelsLike;
    }

    public function getHumidity(): ?int
    {
        return $this->humidity;
    }

    public function getWindSpeed(): ?float
    {
        return $this->windSpeed;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getWeatherIcon(): ?string
    {
        return $this->weatherIcon;
    }

    public function getRawPayload(): ?array
    {
        return $this->rawPayload;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
}
