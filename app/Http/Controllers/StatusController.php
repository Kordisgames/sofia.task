<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetStatusesRequest;
use App\Http\Resources\StatusResource;
use App\Services\BelmarApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StatusController extends Controller
{
    public function __construct(
        private BelmarApiService $belmarApiService
    ) {}

    /**
     * Показать страницу со статусами лидов
     */
    public function index(Request $request)
    {
        try {
            // Получаем параметры фильтрации из запроса
            $filters = [
                'date_from' => $request->input('date_from') ?? now()->subDays(30)->format('Y-m-d H:i:s'),
                'date_to' => $request->input('date_to') ?? now()->format('Y-m-d H:i:s'),
                'page' => (int) ($request->input('page') ?? 0),
                'limit' => (int) ($request->input('limit') ?? 100),
            ];

            // Получаем данные из Belmar CRM
            $apiResponse = $this->belmarApiService->getStatuses($filters);

            $statuses = [];
            $error = null;

            if ($apiResponse['status']) {
                // Парсим данные из API ответа
                $statuses = $apiResponse['data'] ?? [];
            } else {
                $error = $apiResponse['error'] ?? 'Неизвестная ошибка';
            }

            return view('statuses.index', compact('statuses', 'filters', 'error'));

        } catch (\Exception $e) {
            Log::error('Get statuses page error', [
                'error' => $e->getMessage()
            ]);

            return view('statuses.index', [
                'statuses' => [],
                'filters' => [],
                'error' => 'Произошла ошибка при загрузке данных'
            ]);
        }
    }

    /**
     * Получить статусы лидов через API
     */
    public function getStatuses(GetStatusesRequest $request): JsonResponse
    {
        try {
            $filters = [
                'date_from' => $request->input('date_from'),
                'date_to' => $request->input('date_to'),
                'page' => $request->input('page'),
                'limit' => $request->input('limit'),
            ];

            // Получаем данные из Belmar CRM
            $apiResponse = $this->belmarApiService->getStatuses($filters);

            if ($apiResponse['status']) {
                // Парсим данные из API ответа
                $statusesData = json_decode($apiResponse['data'], true) ?? [];

                return response()->json([
                    'success' => true,
                    'data' => StatusResource::collection($statusesData),
                    'pagination' => [
                        'limit' => $apiResponse['limit'],
                        'page' => $apiResponse['page'],
                    ]
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Ошибка при получении статусов: ' . ($apiResponse['error'] ?? 'Неизвестная ошибка'),
                    'error' => $apiResponse['error'] ?? 'Unknown error'
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Get statuses error', [
                'error' => $e->getMessage(),
                'filters' => $request->validated()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Произошла ошибка при получении статусов',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
