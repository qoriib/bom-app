<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UploadSapResultRequest extends FormRequest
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
            'file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:10240'],
            'target_change_no' => ['required', 'string', 'max:50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'File BoM SAP terbaru wajib diunggah.',
            'file.mimes' => 'Format file harus berupa CSV, TXT, atau XLSX.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
            'target_change_no.required' => 'Change Number baru dari SAP wajib diisi.',
            'target_change_no.max' => 'Change Number maksimal :max karakter.',
        ];
    }
}
