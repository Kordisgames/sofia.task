<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Http\Resources\LeadResource;
use App\Models\Lead;
use App\Services\BelmarApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LeadController extends Controller
{
    public function __construct(
        private BelmarApiService $belmarApiService
    ) {}

    /**
     * Показать форму создания лида
     */
    public function create()
    {
        return view('leads.create');
    }

    /**
     * Сохранить новый лид
     */
    public function store(StoreLeadRequest $request): RedirectResponse
    {
        try {
            // Подготавливаем данные для API
            $apiData = $request->validated();
            $apiData['landingUrl'] = $request->input('landingUrl');
            $apiData['ip'] = $request->input('ip');

            // Отправляем данные в Belmar CRM
            $apiResponse = $this->belmarApiService->addLead($apiData);

            if ($apiResponse['status']) {
                // Сохраняем лид в локальную базу данных только после успешного ответа от API
                $leadData = [
                    'belmar_id' => $apiResponse['id'] ?? null,
                    'first_name' => $request->input('firstName'),
                    'last_name' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'phone' => $request->input('phone'),
                    'country_code' => $request->input('countryCode', 'GB'),
                    'password' => $request->input('password', 'qwerty12'),
                    'landing_url' => $request->input('landingUrl'),
                    'ip_address' => $request->input('ip'),
                    'click_id' => $request->input('clickId'),
                    'quiz_answers' => $request->input('quizAnswers'),
                    'custom1' => $request->input('custom1'),
                    'custom2' => $request->input('custom2'),
                    'custom3' => $request->input('custom3'),
                    'autologin_url' => $apiResponse['autologin'] ?? null,
                    'status' => 'success',
                ];

                $lead = Lead::create($leadData);

                return redirect()->route('leads.create')
                    ->with('success', 'Лид успешно создан! ID: ' . $apiResponse['id']);
            } else {
                // Не сохраняем лид в базу, если API вернул ошибку, но я бы сохранял бы его в любом случае, потому что его можно переслать и это безопасность сохранения данных. Также можно использовать очередь, или что-то вроде этого, но в целях этого проекта нет смысла так усложнять.
                return redirect()->route('leads.create')
                    ->with('error', 'Ошибка при создании лида: ' . ($apiResponse['error'] ?? 'Неизвестная ошибка'));
            }

        } catch (\Exception $e) {
            Log::error('Lead creation error', [
                'error' => $e->getMessage(),
                'data' => $request->validated()
            ]);

            return redirect()->route('leads.create')
                ->with('error', 'Произошла ошибка при создании лида. Попробуйте позже.');
        }
    }

    /**
     * API метод для создания лида
     */
    public function storeApi(StoreLeadRequest $request): JsonResponse
    {
        try {
            // Подготавливаем данные для API
            $apiData = $request->validated();
            $apiData['landingUrl'] = $request->input('landingUrl');
            $apiData['ip'] = $request->input('ip');

            // Отправляем данные в Belmar CRM
            $apiResponse = $this->belmarApiService->addLead($apiData);

            if ($apiResponse['status']) {
                // Сохраняем лид в локальную базу данных только после успешного ответа от API
                $leadData = [
                    'belmar_id' => $apiResponse['id'] ?? null,
                    'first_name' => $request->input('firstName'),
                    'last_name' => $request->input('lastName'),
                    'email' => $request->input('email'),
                    'phone' => $request->input('phone'),
                    'country_code' => $request->input('countryCode', 'GB'),
                    'password' => $request->input('password', 'qwerty12'),
                    'landing_url' => $request->input('landingUrl'),
                    'ip_address' => $request->input('ip'),
                    'click_id' => $request->input('clickId'),
                    'quiz_answers' => $request->input('quizAnswers'),
                    'custom1' => $request->input('custom1'),
                    'custom2' => $request->input('custom2'),
                    'custom3' => $request->input('custom3'),
                    'autologin_url' => $apiResponse['autologin'] ?? null,
                    'status' => 'success',
                ];

                $lead = Lead::create($leadData);

                return response()->json([
                    'success' => true,
                    'message' => 'Лид успешно создан',
                    'data' => new LeadResource($lead),
                    'api_response' => $apiResponse
                ]);
            } else {
                // Не сохраняем лид в базу, если API вернул ошибку
                return response()->json([
                    'success' => false,
                    'message' => 'Ошибка при создании лида',
                    'error' => $apiResponse['error'] ?? 'Неизвестная ошибка',
                    'api_response' => $apiResponse
                ], 400);
            }

        } catch (\Exception $e) {
            Log::error('Lead API creation error', [
                'error' => $e->getMessage(),
                'data' => $request->validated()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Ошибка при создании лида',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
