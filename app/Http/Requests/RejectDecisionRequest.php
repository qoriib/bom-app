<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RejectDecisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'comment.required' => 'Alasan penolakan atau catatan revisi wajib diisi.',
            'comment.string' => 'Catatan harus berupa teks.',
            'comment.min' => 'Alasan penolakan minimal :min karakter.',
            'comment.max' => 'Alasan penolakan maksimal :max karakter.',
        ];
    }
}
