<?php

namespace App\Domain\Entities;

class City
{
    private ?int $id;
    private string $name;
    private ?string $state;
    private string $country;
    private ?string $cep;

    public function __construct(
        string $name,
        ?string $state = null,
        string $country = 'Brazil',
        ?string $cep = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->state = $state;
        $this->country = $country;
        $this->cep = $cep;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function getCountry(): string
    {
        return $this->country;
    }

    public function getCep(): ?string
    {
        return $this->cep;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
}
