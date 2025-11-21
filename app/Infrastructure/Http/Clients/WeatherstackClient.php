<?php

namespace App\Infrastructure\Http\Clients;

use App\Domain\Contracts\WeatherApiClientInterface;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Support\Facades\Log;

class WeatherstackClient implements WeatherApiClientInterface
{
    private Client $httpClient;
    private string $baseUrl;
    private ?string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.weatherstack.base_url', 'http://api.weatherstack.com');
        $this->apiKey = config('services.weatherstack.api_key');
        $this->httpClient = new Client([
            'timeout' => 15,
            'verify' => false,
        ]);
    }

    public function getCurrentWeather(string $cityName): ?array
    {
        if (empty($this->apiKey)) {
            Log::error('Weatherstack API key not configured');
            return null;
        }

        try {
            $url = sprintf('%s/current', $this->baseUrl);

            $response = $this->httpClient->get($url, [
                'query' => [
                    'access_key' => $this->apiKey,
                    'query' => $cityName,
                    'units' => 'm',
                ],
            ]);

            if ($response->getStatusCode() !== 200) {
                Log::error('Weatherstack API error', ['status' => $response->getStatusCode()]);
                return null;
            }

            $data = json_decode($response->getBody()->getContents(), true);

            if (isset($data['error'])) {
                Log::error('Weatherstack API returned error', [
                    'error' => $data['error'],
                    'city' => $cityName,
                ]);
                return null;
            }

            if (!isset($data['current'])) {
                Log::warning('Weatherstack API returned unexpected format', ['city' => $cityName]);
                return null;
            }

            return [
                'location' => [
                    'name' => $data['location']['name'] ?? null,
                    'region' => $data['location']['region'] ?? null,
                    'country' => $data['location']['country'] ?? null,
                ],
                'current' => [
                    'temperature' => $data['current']['temperature'] ?? null,
                    'weather_descriptions' => $data['current']['weather_descriptions'] ?? [],
                    'weather_icons' => $data['current']['weather_icons'] ?? [],
                    'wind_speed' => $data['current']['wind_speed'] ?? null,
                    'humidity' => $data['current']['humidity'] ?? null,
                    'feelslike' => $data['current']['feelslike'] ?? null,
                    'observation_time' => $data['current']['observation_time'] ?? null,
                ],
                'raw' => $data,
            ];
        } catch (GuzzleException $e) {
            Log::error('Weatherstack API request failed', [
                'city' => $cityName,
                'error' => $e->getMessage(),
            ]);
            return null;
        } catch (\Exception $e) {
            Log::error('Unexpected error in Weatherstack client', [
                'city' => $cityName,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }
}
