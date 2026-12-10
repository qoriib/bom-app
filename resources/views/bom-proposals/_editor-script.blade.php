<script>
document.addEventListener('DOMContentLoaded', () => {
    const tbody = document.getElementById('proposal-items-body');
    const addBtn = document.getElementById('add-proposal-row');
    if (!tbody || !addBtn) return;

    let rowIndex = tbody.querySelectorAll('tr').length;

    const materialOptions = `@foreach ($materials as $mat)<option value="{{ $mat->id }}" data-code="{{ e($mat->material_code) }}">{{ e($mat->material_code) }} — {{ e($mat->material_number) }}</option>@endforeach`;
    const changeOptions = `@foreach ($changeOptions as $opt)<option value="{{ $opt->value }}">{{ e($opt->label()) }}</option>@endforeach`;

    function updateRowRemark(row) {
        const badge = row.querySelector('.auto-remark');
        const combineEl = row.querySelector('.combine-preview');
        if (!badge) return;

        const origQty = row.dataset.origQty;
        const origUom = row.dataset.origUom;
        const origComp = row.dataset.origComp;
        const origIct = row.dataset.origIct;
        const headerCode = row.dataset.headerCode || 'BOM';

        const itemNo = row.querySelector('.item-no-input')?.value || '';
        const compSelect = row.querySelector('.comp-select');
        const compCode = compSelect?.selectedOptions?.[0]?.dataset?.code || '';
        const curQty = parseFloat(row.querySelector('.qty-input')?.value || '0');
        const curUom = (row.querySelector('.uom-input')?.value || '').trim().toUpperCase();
        const curComp = compSelect?.value || '';
        const curIct = row.querySelector('.ict-select')?.value || '';
        const curOpt = row.querySelector('.option-select')?.value || 'NONE';

        const changed = !origComp
            || curOpt !== 'NONE'
            || String(curComp) !== String(origComp)
            || Math.abs(curQty - parseFloat(origQty || '0')) > 0.0001
            || curUom !== String(origUom || '').toUpperCase()
            || curIct !== String(origIct || '');

        badge.textContent = changed ? 'Change' : 'No Change';
        badge.className = changed
            ? 'auto-remark badge text-bg-warning mb-1'
            : 'auto-remark badge text-bg-secondary mb-1';

        if (combineEl) {
            combineEl.textContent = `${headerCode}|${itemNo}|${compCode}|${curQty.toFixed(4)}|${curUom}`;
        }
    }

    tbody.addEventListener('input', (e) => {
        const row = e.target.closest('tr');
        if (row) updateRowRemark(row);
    });
    tbody.addEventListener('change', (e) => {
        const row = e.target.closest('tr');
        if (row) updateRowRemark(row);
    });
    tbody.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-row')) {
            e.target.closest('tr')?.remove();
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
                <span class="auto-remark badge text-bg-warning mb-1">Change</span>
                <div class="combine-preview text-secondary font-monospace mb-1" style="font-size: 0.7rem;">NEW</div>
                <input type="text" name="items[${rowIndex}][item_remark]" placeholder="Catatan..." class="form-control form-control-sm">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger btn-sm remove-row">Hapus</button>
            </td>
        `;
        tr.querySelector('.option-select').value = 'ADD';
        tbody.appendChild(tr);
        rowIndex++;
    });
});
</script>
