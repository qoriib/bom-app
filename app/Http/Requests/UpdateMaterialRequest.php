<?php

namespace App\Http\Requests;

use App\Enums\MaterialType;
use App\Models\Material;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaterialRequest extends FormRequest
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
        /** @var Material $material */
        $material = $this->route('material');

        return [
            'material_code' => ['required', 'string', 'max:64', Rule::unique('materials', 'material_code')->ignore($material->id)],
            'material_number' => ['required', 'string', 'max:150'],
            'material_type' => ['required', Rule::enum(MaterialType::class)],
            'base_uom' => ['required', 'string', 'max:20'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'material_code.required' => 'Kode material wajib diisi.',
            'material_code.unique' => 'Kode material sudah digunakan material lain.',
            'material_number.required' => 'Nama/nomor material wajib diisi.',
            'material_type.enum' => 'Tipe material tidak valid.',
            'base_uom.required' => 'Base UoM wajib diisi.',
        ];
    }
}
