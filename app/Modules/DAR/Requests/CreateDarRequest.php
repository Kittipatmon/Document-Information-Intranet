<?php

namespace App\Modules\DAR\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateDarRequest extends FormRequest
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
            'request_type'    => 'required|in:new,revise,cancel',
            'document_code'   => 'required|string|max:50',
            'document_title'  => 'required|string|max:255',
            'department'      => 'required|string|max:50',
            'factory'         => 'required|string|max:100',
            'reason'          => 'required|string|min:10',
            'urgency'         => 'nullable|in:normal,urgent',
            'document_file'   => 'nullable|file|mimes:pdf,docx,xlsx|max:20480',
        ];
    }
}
