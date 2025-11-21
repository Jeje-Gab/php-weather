<?php

namespace App\Http\Controllers;

use App\Application\UseCases\CompareWeatherUseCase;
use App\Application\UseCases\GetCitiesUseCase;
use App\Application\UseCases\GetWeatherHistoryUseCase;
use App\Application\UseCases\SaveWeatherSnapshotUseCase;
use App\Application\UseCases\SearchWeatherUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    private SearchWeatherUseCase $searchWeatherUseCase;
    private SaveWeatherSnapshotUseCase $saveSnapshotUseCase;
    private GetWeatherHistoryUseCase $getHistoryUseCase;
    private CompareWeatherUseCase $compareWeatherUseCase;
    private GetCitiesUseCase $getCitiesUseCase;

    public function __construct(
        SearchWeatherUseCase $searchWeatherUseCase,
        SaveWeatherSnapshotUseCase $saveSnapshotUseCase,
        GetWeatherHistoryUseCase $getHistoryUseCase,
        CompareWeatherUseCase $compareWeatherUseCase,
        GetCitiesUseCase $getCitiesUseCase
    ) {
        $this->searchWeatherUseCase = $searchWeatherUseCase;
        $this->saveSnapshotUseCase = $saveSnapshotUseCase;
        $this->getHistoryUseCase = $getHistoryUseCase;
        $this->compareWeatherUseCase = $compareWeatherUseCase;
        $this->getCitiesUseCase = $getCitiesUseCase;
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'city' => 'required|string|min:2|max:255',
            'cep' => 'nullable|string',
        ]);

        $result = $this->searchWeatherUseCase->execute(
            $request->input('city'),
            $request->input('cep')
        );

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Weather data not found for this city',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }

    public function save(Request $request): JsonResponse
    {
        $request->validate([
            'city_id' => 'required|integer',
            'temperature' => 'required|numeric',
            'feels_like' => 'nullable|numeric',
            'humidity' => 'nullable|integer',
            'wind_speed' => 'nullable|numeric',
            'description' => 'nullable|string',
            'weather_icon' => 'nullable|string',
            'raw' => 'nullable|array',
        ]);

        $result = $this->saveSnapshotUseCase->execute($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Weather snapshot saved successfully',
            'data' => $result,
        ], 201);
    }

    public function history(): JsonResponse
    {
        $history = $this->getHistoryUseCase->execute();

        return response()->json([
            'success' => true,
            'data' => $history,
        ]);
    }

    public function compare(Request $request): JsonResponse
    {
        $request->validate([
            'city_a' => 'required|string|min:2|max:255',
            'city_b' => 'required|string|min:2|max:255',
        ]);

        $result = $this->compareWeatherUseCase->execute(
            $request->input('city_a'),
            $request->input('city_b')
        );

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Could not fetch weather data for comparison',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }

    public function cities(): JsonResponse
    {
        $cities = $this->getCitiesUseCase->execute();

        return response()->json([
            'success' => true,
            'data' => $cities,
        ]);
    }
}
