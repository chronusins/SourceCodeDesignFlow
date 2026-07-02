<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('Admin');
    }

    public function rules(): array
    {
        return [
            'result_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // max 10MB
            'status' => 'nullable|string|in:Pending,Accepted,In Progress,Revision,Completed',
        ];
    }
}
