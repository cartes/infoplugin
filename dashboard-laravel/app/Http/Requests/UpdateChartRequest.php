<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateChartRequest extends FormRequest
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
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'type' => 'sometimes|in:bar,line,pie,area,infographic',
            'data_source' => 'sometimes|in:manual,google_sheets,api',
            'google_sheets_id' => 'nullable|string',
            'google_sheets_range' => 'nullable|string',
            'chart_config' => 'nullable|array',
            'is_published' => 'nullable|boolean',
        ];
    }
}
