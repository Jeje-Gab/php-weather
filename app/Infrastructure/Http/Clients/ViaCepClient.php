<?php

namespace App\Infrastructure\Http\Clients;

use App\Domain\Contracts\CepApiClientInterface;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class ViaCepClient implements CepApiClientInterface
{
    private Client $httpClient;
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.viacep.base_url', 'https://viacep.com.br/ws');
        $this->httpClient = new Client([
            'timeout' => 10,
            'verify' => false,
        ]);
    }

    public function fetchByCep(string $cep): ?array
    {
        try {
            $cleanCep = preg_replace('/[^0-9]/', '', $cep);

            if (strlen($cleanCep) !== 8) {
                Log::warning('Invalid CEP format', ['cep' => $cep]);
                return null;
            }

            $url = sprintf('%s/%s/json/', $this->baseUrl, $cleanCep);

            $response = $this->httpClient->get($url);

            if ($response->getStatusCode() !== 200) {
                Log::error('ViaCEP API error', ['status' => $response->getStatusCode()]);
                return null;
            }

            $data = json_decode($response->getBody()->getContents(), true);

            if (isset($data['erro']) && $data['erro'] === true) {
                Log::info('CEP not found', ['cep' => $cep]);
                return null;
            }

            return [
                'cep' => $data['cep'] ?? null,
                'logradouro' => $data['logradouro'] ?? null,
                'complemento' => $data['complemento'] ?? null,
                'bairro' => $data['bairro'] ?? null,
                'localidade' => $data['localidade'] ?? null,
                'uf' => $data['uf'] ?? null,
                'ibge' => $data['ibge'] ?? null,
                'gia' => $data['gia'] ?? null,
                'ddd' => $data['ddd'] ?? null,
                'siafi' => $data['siafi'] ?? null,
            ];
        } catch (GuzzleException $e) {
            Log::error('ViaCEP API request failed', [
                'cep' => $cep,
                'error' => $e->getMessage(),
            ]);
            return null;
        } catch (\Exception $e) {
            Log::error('Unexpected error in ViaCEP client', [
                'cep' => $cep,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }
}
