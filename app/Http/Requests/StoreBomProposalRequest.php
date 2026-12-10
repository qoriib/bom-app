<?php

namespace App\Http\Requests;

use App\Enums\ProposalItemChangeOption;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreBomProposalRequest extends FormRequest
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
            'base_snapshot_id' => ['required', 'integer', 'exists:sap_bom_snapshots,id'],
            'target_change_no' => ['nullable', 'string', 'max:50'],
            'bom_no_doc' => ['nullable', 'string', 'max:50'],
            'product_code' => ['nullable', 'string', 'max:64'],
            'reference_code' => ['nullable', 'string', 'max:100'],
            'issued_date' => ['nullable', 'date'],
            'batch_size' => ['nullable', 'numeric', 'gt:0', 'max:99999999999.9999'],
            'pack_size' => ['nullable', 'string', 'max:50'],
            'proposed_base_quantity' => ['required', 'numeric', 'gt:0', 'max:99999999999.9999'],
            'proposed_base_uom' => ['required', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'submit_after_save' => ['nullable', 'boolean'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.original_snapshot_item_id' => ['nullable', 'integer', 'exists:sap_bom_snapshot_items,id'],
            'items.*.item_no' => ['required', 'string', 'max:20'],
            'items.*.item_id_code' => ['nullable', 'string', 'max:30'],
            'items.*.component_id' => ['required', 'integer', 'exists:materials,id'],
            'items.*.bom_component_name' => ['nullable', 'string', 'max:150'],
            'items.*.item_category' => ['required', 'string', Rule::in(['L', 'N'])],
            'items.*.quantity' => ['required', 'numeric', 'min:0', 'max:99999999999.9999'],
            'items.*.uom' => ['required', 'string', 'max:20'],
            'items.*.item_change_no' => ['nullable', 'string', 'max:50'],
            'items.*.storage_location' => ['nullable', 'string', 'max:20'],
            'items.*.alt_item' => ['nullable', 'string', 'max:10'],
            'items.*.alt_item_group' => ['nullable', 'string', 'max:20'],
            'items.*.item_group' => ['nullable', 'string', 'max:20'],
            'items.*.strategy' => ['nullable', 'string', 'max:20'],
            'items.*.priority' => ['nullable', 'string', 'max:20'],
            'items.*.usage_probability' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.change_option' => ['required', Rule::enum(ProposalItemChangeOption::class)],
            'items.*.item_remark' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $items = $this->input('items', []);
            if (! is_array($items)) {
                return;
            }

            foreach ($items as $index => $item) {
                $option = (string) ($item['change_option'] ?? 'NONE');
                $qty = (float) ($item['quantity'] ?? 0);

                if (! in_array($option, [ProposalItemChangeOption::Delete->value, ProposalItemChangeOption::Discontinue->value], true) && $qty <= 0) {
                    $validator->errors()->add("items.{$index}.quantity", 'Quantity item harus lebih besar dari 0.');
                }
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'base_snapshot_id.required' => 'Snapshot BoM dasar wajib dipilih.',
            'base_snapshot_id.exists' => 'Snapshot BoM dasar tidak ditemukan.',
            'proposed_base_quantity.required' => 'Proposed Base Quantity wajib diisi.',
            'proposed_base_quantity.gt' => 'Proposed Base Quantity harus lebih besar dari 0.',
            'proposed_base_uom.required' => 'Proposed Base UoM wajib diisi.',
            'items.required' => 'Minimal harus ada 1 baris item BoM.',
            'items.min' => 'Minimal harus ada 1 baris item BoM.',
            'items.*.item_no.required' => 'Nomor item wajib diisi.',
            'items.*.component_id.required' => 'Komponen material wajib dipilih.',
            'items.*.component_id.exists' => 'Komponen material tidak ditemukan.',
            'items.*.item_category.in' => 'Item Category harus L (Stock) atau N (Non-Stock).',
            'items.*.quantity.required' => 'Quantity item wajib diisi.',
            'items.*.quantity.min' => 'Quantity item tidak boleh bernilai negatif.',
            'items.*.uom.required' => 'UoM item wajib diisi.',
            'items.*.change_option.enum' => 'Opsi perubahan item tidak valid.',
        ];
    }
}
