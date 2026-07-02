<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Handled by policy
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'sometimes|string|in:Pending,Accepted,In Progress,Revision,Completed',
        ];
    }
}
