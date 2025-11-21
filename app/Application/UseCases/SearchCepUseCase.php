<?php

namespace App\Application\UseCases;

use App\Domain\Contracts\CepApiClientInterface;

class SearchCepUseCase
{
    private CepApiClientInterface $cepClient;

    public function __construct(CepApiClientInterface $cepClient)
    {
        $this->cepClient = $cepClient;
    }

    public function execute(string $cep): ?array
    {
        $data = $this->cepClient->fetchByCep($cep);

        if (!$data) {
            return null;
        }

        return [
            'cep' => $data['cep'],
            'city' => $data['localidade'],
            'state' => $data['uf'],
            'neighborhood' => $data['bairro'],
            'street' => $data['logradouro'],
        ];
    }
}
