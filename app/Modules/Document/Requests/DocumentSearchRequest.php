<?php

namespace App\Modules\Document\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentSearchRequest extends FormRequest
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
            'search'     => 'nullable|string|max:100',
            'department' => 'nullable|string|max:50',
            'type'       => 'nullable|string|max:20',
            'factory'    => 'nullable|string|max:50',
            'status'     => 'nullable|string|max:30',
            'page'       => 'nullable|integer|min:1',
            'per_page'   => 'nullable|integer|min:5|max:100',
        ];
    }
}
