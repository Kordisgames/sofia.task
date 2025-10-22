<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class BelmarApiService
{
    private string $baseUrl;
    private string $token;

    public function __construct()
    {
        $this->baseUrl = config('belmar.api_url', 'https://crm.belmar.pro/api/v1');
        $this->token = config('belmar.token', 'ba67df6a-a17c-476f-8e95-bcdb75ed3958');
    }

    /**
     * Добавить лид в CRM
     */
    public function addLead(array $data): array
    {
        $payload = [
            'firstName' => $data['firstName'],
            'lastName' => $data['lastName'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'countryCode' => $data['countryCode'] ?? 'GB',
            'box_id' => $data['box_id'] ?? 28,
            'offer_id' => $data['offer_id'] ?? 5,
            'landingUrl' => $data['landingUrl'],
            'ip' => $data['ip'],
            'password' => $data['password'] ?? 'qwerty12',
            'language' => 'en', // Статичное значение согласно задаче
            'clickId' => $data['clickId'] ?? '',
            'quizAnswers' => $data['quizAnswers'] ?? '',
            'custom1' => $data['custom1'] ?? '',
            'custom2' => $data['custom2'] ?? '',
            'custom3' => $data['custom3'] ?? '',
        ];

        return $this->makeRequest('addlead', $payload);
    }

    /**
     * Получить статусы лидов
     */
    public function getStatuses(array $filters = []): array
    {
        $payload = [
            'date_from' => $filters['date_from'] ?? now()->subDays(30)->format('Y-m-d H:i:s'),
            'date_to' => $filters['date_to'] ?? now()->format('Y-m-d H:i:s'),
            'page' => $filters['page'] ?? 0,
            'limit' => $filters['limit'] ?? 100,
        ];

        return $this->makeRequest('getstatuses', $payload);
    }

    /**
     * Выполнить HTTP запрос к Belmar API
     */
    private function makeRequest(string $endpoint, array $data): array
    {
        try {
            $response = Http::withHeaders([
                'token' => $this->token,
                'Content-Type' => 'application/json',
            ])->timeout(30)->withOptions([
                'verify' => false, // Отключаем проверку SSL сертификатов
            ])->post($this->baseUrl . '/' . $endpoint, $data);

            if ($response->successful()) {
                return $response->json();
                dd($response->json());
            }

            Log::error('Belmar API Error', [
                'endpoint' => $endpoint,
                'status' => $response->status(),
                'response' => $response->body(),
                'data' => $data
            ]);

            return [
                'status' => false,
                'error' => 'API request failed with status: ' . $response->status()
            ];

        } catch (Exception $e) {
            Log::error('Belmar API Exception', [
                'endpoint' => $endpoint,
                'error' => $e->getMessage(),
                'data' => $data
            ]);

            return [
                'status' => false,
                'error' => 'Network error: ' . $e->getMessage()
            ];
        }
    }
}
