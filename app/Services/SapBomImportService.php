<?php

namespace App\Services;

use App\Enums\MaterialType;
use App\Enums\SapSourceType;
use App\Models\Material;
use App\Models\SapBomSnapshot;
use App\Models\SapBomSnapshotItem;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use SimpleXMLElement;
use ZipArchive;

class SapBomImportService
{
    /**
     * Import an SAP BoM snapshot from an uploaded CSV/XLSX file.
     *
     * @throws ValidationException
     */
    public function importFromFile(
        UploadedFile $file,
        SapSourceType $sourceType,
        User $uploader,
        ?string $overrideChangeNo = null
    ): SapBomSnapshot {
        $rows = $this->parseFile($file);

        if ($rows === []) {
            throw ValidationException::withMessages([
                'file' => 'File BoM SAP kosong atau tidak memiliki baris data yang valid.',
            ]);
        }

        return DB::transaction(function () use ($rows, $file, $sourceType, $uploader, $overrideChangeNo): SapBomSnapshot {
            $firstRow = $rows[0];

            $materialCode = $this->pick($firstRow, ['material_code', 'material', 'header_material', 'kode_produk', 'product_code']);
            $materialName = $this->pick($firstRow, ['material_number', 'material_description', 'bom_description', 'product_name']) ?: $materialCode;
            $baseUom = $this->pick($firstRow, ['base_uom', 'header_uom', 'bunit', 'uom_header']) ?: 'KG';

            if ($materialCode === '') {
                throw ValidationException::withMessages([
                    'file' => 'Kolom kode material header (Material / material_code) tidak ditemukan.',
                ]);
            }

            $headerMaterial = Material::firstOrCreate(
                ['material_code' => $materialCode],
                [
                    'material_number' => $materialName,
                    'material_type' => str_starts_with(strtoupper($materialCode), 'FG')
                        ? MaterialType::Fg
                        : MaterialType::Bulk,
                    'base_uom' => $baseUom,
                ]
            );

            $headerChangeNo = $overrideChangeNo ?: ($this->pick($firstRow, ['header_change_no', 'change_no_header', 'change_no', 'ecn']) ?: null);

            $snapshot = SapBomSnapshot::create([
                'material_id' => $headerMaterial->id,
                'plant' => $this->pick($firstRow, ['plant', 'plnt']) ?: '0100',
                'bom_usage' => $this->pick($firstRow, ['bom_usage', 'bom_usg', 'usage']) ?: '1',
                'bom_number' => $this->pick($firstRow, ['bom_number', 'bom', 'bom_no']) ?: '00000001',
                'alt_bom' => $this->pick($firstRow, ['alt_bom', 'altbom', 'alternative_bom']) ?: '1',
                'bom_status' => $this->pick($firstRow, ['bom_status', 'bom_st', 'status']) ?: '1',
                'base_quantity' => $this->toDecimal($this->pick($firstRow, ['base_quantity', 'base_qty']) ?: '1000'),
                'base_uom' => $baseUom,
                'header_change_no' => $headerChangeNo,
                'bom_description' => $this->pick($firstRow, ['bom_description', 'description']) ?: $materialName,
                'valid_from' => $this->toDate($this->pick($firstRow, ['valid_from', 'header_valid_from'])),
                'valid_to' => $this->toDate($this->pick($firstRow, ['valid_to', 'header_valid_to'])),
                'source_type' => $sourceType,
                'source_filename' => $file->getClientOriginalName(),
                'uploaded_by' => $uploader->id,
            ]);

            foreach ($rows as $index => $row) {
                $componentCode = $this->pick($row, ['component_code', 'component', 'item_component']);
                if ($componentCode === '') {
                    continue;
                }

                $componentName = $this->pick($row, ['bom_component_name', 'bom_component', 'component_description', 'component_name']) ?: $componentCode;
                $itemUom = $this->pick($row, ['uom_2', 'item_uom', 'uom', 'un', 'unit']) ?: 'KG';

                $component = Material::firstOrCreate(
                    ['material_code' => $componentCode],
                    [
                        'material_number' => $componentName,
                        'material_type' => MaterialType::Component,
                        'base_uom' => $itemUom,
                    ]
                );

                $itemNo = $this->pick($row, ['item_no', 'item']) ?: str_pad((string) (($index + 1) * 10), 4, '0', STR_PAD_LEFT);
                $itemQty = $this->toDecimal($this->pick($row, ['quantity', 'qty', 'comp_qty']) ?: '0');
                $itemUom = $this->pick($row, ['uom_2', 'item_uom', 'uom', 'un', 'unit']) ?: 'KG';
                $itemChangeNo = $this->pick($row, ['change_no_2', 'item_change_no', 'change_no_item']) ?: $headerChangeNo;
                $combineKey = $this->pick($row, ['combine', 'combine_key'])
                    ?: "{$materialCode}|{$itemNo}|{$componentCode}|".number_format($itemQty, 4, '.', '')."|{$itemUom}";

                SapBomSnapshotItem::create([
                    'sap_bom_snapshot_id' => $snapshot->id,
                    'item_no' => $itemNo,
                    'item_id_code' => $this->pick($row, ['item_id_code', 'item_id']) ?: null,
                    'component_id' => $component->id,
                    'bom_component_name' => $componentName,
                    'item_category' => $this->pick($row, ['item_category', 'ict']) ?: 'L',
                    'bom_category' => $this->pick($row, ['bom_category', 'bomcat']) ?: 'M',
                    'quantity' => $itemQty,
                    'uom' => $itemUom,
                    'item_change_no' => $itemChangeNo,
                    'deletion_indicator' => $this->pick($row, ['deid_2', 'deletion_indicator', 'deid', 'del_ind']) ?: null,
                    'strategy' => $this->pick($row, ['strategy', 'str']) ?: null,
                    'item_group' => $this->pick($row, ['item_group', 'grp']) ?: null,
                    'storage_location' => $this->pick($row, ['storage_location', 'stloc']) ?: null,
                    'alt_item' => $this->pick($row, ['alt_item', 'altitm']) ?: null,
                    'usage_probability' => $this->toNullableDecimal($this->pick($row, ['usage_probability', 'usagepr'])),
                    'costing' => $this->pick($row, ['costing']) ?: null,
                    'priority' => $this->pick($row, ['priority', 'pr']) ?: null,
                    'sap_flag' => $this->pick($row, ['sap_flag', 'id']) ?: null,
                    'combine_key' => $combineKey,
                    'valid_from' => $this->toDate($this->pick($row, ['item_valid_from', 'valid_from'])),
                    'valid_to' => $this->toDate($this->pick($row, ['valid_to_2', 'item_valid_to', 'valid_to'])),
                ]);
            }

            if ($snapshot->items()->count() === 0) {
                throw ValidationException::withMessages([
                    'file' => 'Tidak ada baris komponen BoM yang valid (kolom Component tidak ditemukan).',
                ]);
            }

            return $snapshot->load(['material', 'items.component']);
        });
    }

    /**
     * @return list<array<string, string>>
     */
    private function parseFile(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if ($extension === 'xlsx') {
            return $this->parseXlsx($file->getRealPath());
        }

        return $this->parseCsv($file->getRealPath());
    }

    /**
     * @return list<array<string, string>>
     */
    private function parseCsv(string $path): array
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            return [];
        }

        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);

            return [];
        }

        $delimiter = ',';
        if (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
            $delimiter = ';';
        } elseif (substr_count($firstLine, "\t") > substr_count($firstLine, ',')) {
            $delimiter = "\t";
        }

        rewind($handle);
        $headers = null;
        $rows = [];

        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            if ($headers === null) {
                $headers = $this->normalizeHeaders($data);

                continue;
            }

            if (count(array_filter($data, fn (?string $v): bool => trim((string) $v) !== '')) === 0) {
                continue;
            }

            $assoc = [];
            foreach ($headers as $idx => $header) {
                if ($header !== '') {
                    $assoc[$header] = trim((string) ($data[$idx] ?? ''));
                }
            }
            $rows[] = $assoc;
        }

        fclose($handle);

        return $rows;
    }

    /**
     * @return list<array<string, string>>
     */
    private function parseXlsx(string $path): array
    {
        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            return [];
        }

        $sharedStrings = [];
        $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedStringsXml !== false) {
            $xml = new SimpleXMLElement($sharedStringsXml);
            foreach ($xml->si as $si) {
                if (isset($si->t)) {
                    $sharedStrings[] = (string) $si->t;
                } else {
                    $text = '';
                    foreach ($si->r as $run) {
                        $text .= (string) $run->t;
                    }
                    $sharedStrings[] = $text;
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if ($sheetXml === false) {
            return [];
        }

        $sheet = new SimpleXMLElement($sheetXml);
        $rawRows = [];

        foreach ($sheet->sheetData->row as $row) {
            $rowValues = [];
            foreach ($row->c as $cell) {
                $ref = (string) $cell['r'];
                $colIndex = $this->columnLettersToIndex(preg_replace('/\d+/', '', $ref) ?? 'A');
                $type = (string) $cell['t'];
                $value = (string) $cell->v;

                if ($type === 's' && isset($sharedStrings[(int) $value])) {
                    $value = $sharedStrings[(int) $value];
                } elseif ($type === 'inlineStr' && isset($cell->is->t)) {
                    $value = (string) $cell->is->t;
                }

                $rowValues[$colIndex] = trim($value);
            }

            if ($rowValues !== []) {
                ksort($rowValues);
                $maxCol = max(array_keys($rowValues));
                $filled = [];
                for ($i = 0; $i <= $maxCol; $i++) {
                    $filled[] = $rowValues[$i] ?? '';
                }
                $rawRows[] = $filled;
            }
        }

        if (count($rawRows) < 2) {
            return [];
        }

        $headers = $this->normalizeHeaders($rawRows[0]);
        $rows = [];

        foreach (array_slice($rawRows, 1) as $rowValues) {
            if (count(array_filter($rowValues, fn (string $v): bool => $v !== '')) === 0) {
                continue;
            }

            $assoc = [];
            foreach ($headers as $idx => $header) {
                if ($header !== '') {
                    $assoc[$header] = $rowValues[$idx] ?? '';
                }
            }
            $rows[] = $assoc;
        }

        return $rows;
    }

    private function columnLettersToIndex(string $letters): int
    {
        $index = 0;
        $length = strlen($letters);
        for ($i = 0; $i < $length; $i++) {
            $index = $index * 26 + (ord(strtoupper($letters[$i])) - ord('A') + 1);
        }

        return max(0, $index - 1);
    }

    /**
     * Disambiguate duplicate normalized header names (e.g., UoM / Change No. / Valid to).
     *
     * @param  array<int, string|null>  $rawHeaders
     * @return list<string>
     */
    private function normalizeHeaders(array $rawHeaders): array
    {
        $seen = [];
        $result = [];

        foreach ($rawHeaders as $raw) {
            $base = $this->normalizeHeader((string) $raw);
            if ($base === '') {
                $result[] = '';

                continue;
            }

            $seen[$base] = ($seen[$base] ?? 0) + 1;
            $result[] = $seen[$base] === 1 ? $base : "{$base}_{$seen[$base]}";
        }

        return $result;
    }

    private function normalizeHeader(string $header): string
    {
        $clean = preg_replace('/^\xEF\xBB\xBF/', '', $header) ?? $header;
        $clean = strtolower(trim($clean));
        $clean = preg_replace('/[^a-z0-9]+/', '_', $clean) ?? $clean;

        return trim($clean, '_');
    }

    /**
     * @param  array<string, string>  $row
     * @param  list<string>  $keys
     */
    private function pick(array $row, array $keys): string
    {
        foreach ($keys as $key) {
            if (isset($row[$key]) && $row[$key] !== '') {
                return $row[$key];
            }
        }

        return '';
    }

    private function toDecimal(string $value): float
    {
        $normalized = str_replace(',', '.', preg_replace('/[^0-9.,-]/', '', $value) ?? '0');

        return (float) $normalized;
    }

    private function toNullableDecimal(string $value): ?float
    {
        if ($value === '') {
            return null;
        }

        return $this->toDecimal($value);
    }

    private function toDate(string $value): ?string
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }

        foreach (['d/m/y', 'd/m/Y', 'Y-m-d', 'd.m.Y', 'd.m.y'] as $format) {
            $parsed = \DateTimeImmutable::createFromFormat($format, $value);
            if ($parsed !== false) {
                if (str_ends_with($format, 'y') && (int) $parsed->format('Y') < 2000) {
                    $parsed = $parsed->modify('+100 years');
                }

                return $parsed->format('Y-m-d');
            }
        }

        $timestamp = strtotime($value);

        return $timestamp !== false ? date('Y-m-d', $timestamp) : null;
    }
}
