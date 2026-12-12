<script>
document.addEventListener('DOMContentLoaded', () => {
    const tbody = document.getElementById('proposal-items-body');
    const addBtn = document.getElementById('add-proposal-row');
    if (!tbody || !addBtn) return;

    let rowIndex = tbody.querySelectorAll('tr').length;

    const materialOptions = `@foreach ($materials as $mat)<option value="{{ $mat->id }}" data-code="{{ e($mat->material_code) }}">{{ e($mat->material_code) }} — {{ e($mat->material_number) }}</option>@endforeach`;
    const changeOptions = `@foreach ($changeOptions as $opt)<option value="{{ $opt->value }}">{{ e($opt->label()) }}</option>@endforeach`;

    function syncRowState(row, sourceElement) {
        const badge = row.querySelector('.auto-remark');
        const optSelect = row.querySelector('.option-select');
        if (!badge || !optSelect) return;

        const origQty = row.dataset.origQty;
        const origUom = row.dataset.origUom;
        const origComp = row.dataset.origComp;
        const origIct = row.dataset.origIct;

        const compSelect = row.querySelector('.comp-select');
        const curQty = parseFloat(row.querySelector('.qty-input')?.value || '0');
        const curUom = (row.querySelector('.uom-input')?.value || '').trim().toUpperCase();
        const curComp = compSelect?.value || '';
        const curIct = row.querySelector('.ict-select')?.value || '';

        const isNewRow = !origComp;
        const dataModified = isNewRow
            || String(curComp) !== String(origComp)
            || Math.abs(curQty - parseFloat(origQty || '0')) > 0.0001
            || curUom !== String(origUom || '').toUpperCase()
            || curIct !== String(origIct || '');

        // Otomatis isi dropdown Opsi saat user mengubah field data (kecuali jika user mengubah Opsi itu sendiri)
        if (sourceElement !== optSelect) {
            const currentOpt = optSelect.value;
            const manualSpecialOpt = ['DELETE', 'DISCONTINUE', 'REACTIVE'].includes(currentOpt);

            if (isNewRow) {
                optSelect.value = 'ADD';
            } else if (!manualSpecialOpt) {
                optSelect.value = dataModified ? 'CHANGE_QTY' : 'NONE';
            }
        }

        const changed = dataModified || optSelect.value !== 'NONE';
        badge.textContent = changed ? 'Berubah' : 'Tidak Berubah';
        badge.className = changed
            ? 'auto-remark badge text-bg-warning'
            : 'auto-remark badge text-bg-secondary';
    }

    tbody.addEventListener('input', (e) => {
        const row = e.target.closest('tr');
        if (row) syncRowState(row, e.target);
    });
    tbody.addEventListener('change', (e) => {
        const row = e.target.closest('tr');
        if (row) syncRowState(row, e.target);
    });
    tbody.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('.remove-row');
        if (removeBtn) {
            removeBtn.closest('tr')?.remove();
        }
    });

    addBtn.addEventListener('click', () => {
        const nextItemNo = String((tbody.querySelectorAll('tr').length + 1) * 10).padStart(4, '0');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <input type="hidden" name="items[${rowIndex}][original_snapshot_item_id]" value="">
                <input type="text" name="items[${rowIndex}][item_no]" value="${nextItemNo}" class="form-control form-control-sm font-monospace item-no-input" required>
            </td>
            <td>
                <select name="items[${rowIndex}][component_id]" class="form-select form-select-sm comp-select" required>${materialOptions}</select>
            </td>
            <td>
                <select name="items[${rowIndex}][item_category]" class="form-select form-select-sm font-monospace ict-select">
                    <option value="L">L</option>
                    <option value="N">N</option>
                </select>
            </td>
            <td>
                <input type="number" step="0.0001" name="items[${rowIndex}][quantity]" value="1" class="form-control form-control-sm text-end font-monospace qty-input" required>
            </td>
            <td>
                <input type="text" name="items[${rowIndex}][uom]" value="KG" class="form-control form-control-sm font-monospace uom-input" required>
            </td>
            <td>
                <select name="items[${rowIndex}][change_option]" class="form-select form-select-sm option-select">${changeOptions}</select>
            </td>
            <td>
                <div class="d-flex align-items-center gap-2">
                    <span class="auto-remark badge text-bg-warning">Berubah</span>
                    <input type="text" name="items[${rowIndex}][item_remark]" placeholder="Catatan..." class="form-control form-control-sm">
                </div>
            </td>
            <td class="text-end">
                <button type="button" class="btn btn-outline-danger btn-sm remove-row"><i class="bi bi-trash"></i></button>
            </td>
        `;
        tr.querySelector('.option-select').value = 'ADD';
        tbody.appendChild(tr);
        rowIndex++;
    });
});
</script>
