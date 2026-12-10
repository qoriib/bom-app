<?php

namespace App\Http\Requests;

use App\Enums\SapSourceType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSapBomSnapshotRequest extends FormRequest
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
            'source_type' => ['required', Rule::enum(SapSourceType::class)],
            'header_change_no' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.required' => 'File export BoM SAP wajib diunggah.',
            'file.file' => 'Unggahan harus berupa file yang valid.',
            'file.mimes' => 'Format file harus berupa CSV, TXT, atau XLSX.',
            'file.max' => 'Ukuran file maksimal 10 MB.',
            'source_type.required' => 'Tipe snapshot SAP wajib dipilih.',
            'source_type.enum' => 'Tipe snapshot SAP tidak valid.',
            'header_change_no.max' => 'Header Change Number maksimal :max karakter.',
        ];
    }
}
