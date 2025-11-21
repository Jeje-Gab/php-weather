<?php

namespace App\Domain\Contracts;

interface CepApiClientInterface
{
    public function fetchByCep(string $cep): ?array;
}
