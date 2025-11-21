<?php

namespace App\Http\Controllers;

use App\Application\UseCases\SearchCepUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CepController extends Controller
{
    private SearchCepUseCase $searchCepUseCase;

    public function __construct(SearchCepUseCase $searchCepUseCase)
    {
        $this->searchCepUseCase = $searchCepUseCase;
    }

    public function search(string $cep): JsonResponse
    {
        $result = $this->searchCepUseCase->execute($cep);

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'CEP not found or invalid',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }
}
