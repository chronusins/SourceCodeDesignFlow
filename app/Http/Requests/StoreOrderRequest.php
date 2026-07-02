<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by Policy
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service_id' => 'required|exists:services,id',
            'brief_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // max 5MB
        ];
    }

    public function messages(): array
    {
        return [
            'brief_file.mimes' => 'Format file brief harus PDF, JPG, atau PNG.',
            'brief_file.max' => 'Ukuran file brief maksimal 5MB.',
        ];
    }
}
