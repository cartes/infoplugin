<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreChartRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:bar,line,pie,area,infographic',
            'data_source' => 'nullable|in:manual,google_sheets,api',
            'google_sheets_id' => 'nullable|string',
            'google_sheets_range' => 'nullable|string',
            'chart_config' => 'nullable|array',
        ];
    }
}
