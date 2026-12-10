<?php

namespace App\Http\Controllers;

use App\Enums\MaterialType;
use App\Http\Requests\StoreMaterialRequest;
use App\Http\Requests\UpdateMaterialRequest;
use App\Models\Material;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'material_type' => ['nullable', Rule::enum(MaterialType::class)],
        ]);

        $query = Material::query()->orderBy('material_code');

        if (! empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($q) use ($search): void {
                $q->where('material_code', 'like', "%{$search}%")
                    ->orWhere('material_number', 'like', "%{$search}%");
            });
        }

        if (! empty($validated['material_type'])) {
            $query->where('material_type', $validated['material_type']);
        }

        $materials = $query->paginate(20)->withQueryString();
        $materialTypes = MaterialType::cases();

        return view('materials.index', compact('materials', 'materialTypes'));
    }

    public function store(StoreMaterialRequest $request): RedirectResponse
    {
        $material = Material::create($request->validated());

        return redirect()
            ->route('materials.index')
            ->with('success', "Material {$material->material_code} berhasil ditambahkan.");
    }

    public function update(UpdateMaterialRequest $request, Material $material): RedirectResponse
    {
        $material->update($request->validated());

        return redirect()
            ->route('materials.index')
            ->with('success', "Material {$material->material_code} berhasil diperbarui.");
    }

    public function destroy(Material $material): RedirectResponse
    {
        if ($material->bomSnapshots()->exists() || $material->snapshotItems()->exists() || $material->proposalItems()->exists()) {
            return redirect()
                ->route('materials.index')
                ->with('error', "Material {$material->material_code} tidak dapat dihapus karena sudah digunakan pada BoM.");
        }

        $material->delete();

        return redirect()
            ->route('materials.index')
            ->with('success', "Material {$material->material_code} berhasil dihapus.");
    }

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $term = trim((string) ($validated['q'] ?? ''));

        $results = Material::query()
            ->when($term !== '', function ($q) use ($term): void {
                $q->where('material_code', 'like', "%{$term}%")
                    ->orWhere('material_number', 'like', "%{$term}%");
            })
            ->orderBy('material_code')
            ->limit(20)
            ->get(['id', 'material_code', 'material_number', 'material_type', 'base_uom']);

        return response()->json($results);
    }
}
