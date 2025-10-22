<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class GetStatusesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'date_from' => 'nullable|date|before_or_equal:date_to',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'page' => 'nullable|integer|min:0',
            'limit' => 'nullable|integer|min:1|max:500',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'date_from.date' => 'Дата начала должна быть корректной датой',
            'date_to.date' => 'Дата окончания должна быть корректной датой',
            'date_from.before_or_equal' => 'Дата начала должна быть меньше или равна дате окончания',
            'date_to.after_or_equal' => 'Дата окончания должна быть больше или равна дате начала',
            'page.integer' => 'Страница должна быть числом',
            'page.min' => 'Страница не может быть отрицательной',
            'limit.integer' => 'Лимит должен быть числом',
            'limit.min' => 'Лимит должен быть больше 0',
            'limit.max' => 'Максимальный лимит - 500',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $defaults = config('belmar.limits');

        // Устанавливаем значения по умолчанию
        $this->merge([
            'date_from' => $this->input('date_from') ?? Carbon::now()->subDays($defaults['default_date_range_days'])->format('Y-m-d H:i:s'),
            'date_to' => $this->input('date_to') ?? Carbon::now()->format('Y-m-d H:i:s'),
            'page' => (int) ($this->input('page') ?? 0),
            'limit' => (int) ($this->input('limit') ?? $defaults['default_lead_limit']),
        ]);
    }
}
