<?php

namespace App\Http\Requests;

use App\Enums\Countries;
use Illuminate\Foundation\Http\FormRequest;

class StoreLeadRequest extends FormRequest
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
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'countryCode' => 'nullable|string|in:' . implode(',', array_column(Countries::cases(), 'value')),
            'password' => 'nullable|string|max:255',
            'clickId' => 'nullable|string|max:255',
            'quizAnswers' => 'nullable|string',
            'custom1' => 'nullable|string|max:255',
            'custom2' => 'nullable|string|max:255',
            'custom3' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'firstName.required' => 'Имя обязательно для заполнения',
            'lastName.required' => 'Фамилия обязательна для заполнения',
            'phone.required' => 'Телефон обязателен для заполнения',
            'email.required' => 'Email обязателен для заполнения',
            'email.email' => 'Введите корректный email адрес',
            'countryCode.size' => 'Код страны должен состоять из 2 символов',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'landingUrl' => $this->header('referer') ?? url('/'),
            'ip' => $this->ip(),
        ]);
    }
}
