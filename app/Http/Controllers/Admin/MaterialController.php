<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\MaterialUnit;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('kategori');
        $search = $request->query('cari');
        $filter = $request->query('status'); // all, low

        $query = Material::with('movements')->latest();

        if ($category && $category !== 'semua') {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('supplier', 'like', "%{$search}%");
            });
        }

        if ($filter === 'kritis') {
            $query->whereColumn('current_stock', '<=', 'minimum_stock');
        }

        $materials = $query->paginate(15);
        $lowStockMaterials = Material::whereColumn('current_stock', '<=', 'minimum_stock')->get();
        $totalValuation = Material::all()->sum(function ($mat) {
            return $mat->current_stock * $mat->cost_per_unit;
        });

        $materialCategories = MaterialCategory::orderBy('name')->get();
        $materialUnits = MaterialUnit::orderBy('name')->get();

        $categories = Material::select('category')->distinct()->pluck('category');

        return view('admin.materials.index', compact(
            'materials',
            'lowStockMaterials',
            'totalValuation',
            'categories',
            'materialCategories',
            'materialUnits',
            'category',
            'search',
            'filter'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|not_in:__new__',
            'current_stock' => 'required|numeric|min:0',
            'minimum_stock' => 'nullable|numeric|min:0',
            'unit' => 'required|string|not_in:__new__',
            'cost_per_unit' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string',
            'notes' => 'nullable|string',
        ], [
            'category.not_in' => 'Silakan simpan kategori bahan terlebih dahulu sebelum menambahkan bahan.',
            'unit.not_in' => 'Silakan isi dan simpan satuan bahan terlebih dahulu (jangan biarkan opsi "Tambah Satuan Baru..." belum tersimpan).',
        ]);

        $validated['minimum_stock'] = $validated['minimum_stock'] ?? 5;
        $validated['cost_per_unit'] = $validated['cost_per_unit'] ?? 0;

        $material = Material::create($validated);

        if ($material->current_stock > 0) {
            StockMovement::create([
                'material_id' => $material->id,
                'type' => 'in',
                'quantity' => $material->current_stock,
                'notes' => 'Stok awal bahan baru',
                'created_by' => Auth::user()->name ?? 'Admin',
            ]);
        }

        return back()->with('success', "Bahan baku {$material->name} berhasil ditambahkan!");
    }

    public function update(Request $request, $id)
    {
        $material = Material::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|not_in:__new__',
            'minimum_stock' => 'required|numeric|min:0',
            'unit' => 'required|string|not_in:__new__',
            'cost_per_unit' => 'required|numeric|min:0',
            'supplier' => 'nullable|string',
            'notes' => 'nullable|string',
        ], [
            'category.not_in' => 'Kategori bahan tidak valid. Silakan pilih atau simpan kategori baru terlebih dahulu.',
            'unit.not_in' => 'Satuan bahan tidak valid. Silakan pilih atau simpan satuan baru terlebih dahulu.',
        ]);

        $material->update($validated);

        return back()->with('success', "Data bahan baku {$material->name} diperbarui!");
    }

    public function adjustStock(Request $request, $id)
    {
        $material = Material::findOrFail($id);

        $validated = $request->validate([
            'type' => 'required|in:in,out',
            'quantity' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        if ($validated['type'] === 'out' && $material->current_stock < $validated['quantity']) {
            return back()->with('error', "Stok tidak mencukupi! Sisa stok saat ini {$material->current_stock} {$material->unit}.");
        }

        if ($validated['type'] === 'in') {
            $material->current_stock += $validated['quantity'];
        } else {
            $material->current_stock -= $validated['quantity'];
        }
        $material->save();

        StockMovement::create([
            'material_id' => $material->id,
            'type' => $validated['type'],
            'quantity' => $validated['quantity'],
            'notes' => ($validated['notes'] ?? null) ?: ($validated['type'] === 'in' ? 'Restock bahan' : 'Pemakaian pesanan florist'),
            'created_by' => Auth::user()->name ?? 'Admin',
        ]);

        return back()->with('success', "Penyesuaian stok {$material->name} berhasil dicatat!");
    }

    public function destroy($id)
    {
        $material = Material::findOrFail($id);
        $material->delete();

        return back()->with('success', 'Bahan baku berhasil dihapus dari inventaris.');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:material_categories,name',
        ]);

        $cat = MaterialCategory::create(['name' => trim($validated['name'])]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'category' => $cat]);
        }

        return back()->with('success', "Kategori bahan '{$cat->name}' berhasil ditambahkan!");
    }

    public function updateCategory(Request $request, $id)
    {
        $cat = MaterialCategory::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:material_categories,name,' . $id,
        ]);

        $oldName = $cat->name;
        $newName = trim($validated['name']);

        $cat->update(['name' => $newName]);

        // Perbarui bahan yang menggunakan nama kategori lama
        Material::where('category', $oldName)->update(['category' => $newName]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'category' => $cat]);
        }

        return back()->with('success', "Kategori '{$oldName}' berhasil diubah menjadi '{$newName}'!");
    }

    public function destroyCategory(Request $request, $id)
    {
        $cat = MaterialCategory::findOrFail($id);
        $name = $cat->name;
        $cat->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'id' => (int) $id, 'name' => $name]);
        }

        return back()->with('success', "Kategori '{$name}' berhasil dihapus.");
    }

    public function storeUnit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:material_units,name',
        ]);

        $unit = MaterialUnit::create(['name' => trim($validated['name'])]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'unit' => $unit]);
        }

        return back()->with('success', "Satuan bahan '{$unit->name}' berhasil ditambahkan!");
    }

    public function updateUnit(Request $request, $id)
    {
        $unit = MaterialUnit::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:material_units,name,' . $id,
        ]);

        $oldName = $unit->name;
        $newName = trim($validated['name']);

        $unit->update(['name' => $newName]);

        // Perbarui bahan yang menggunakan satuan lama
        Material::where('unit', $oldName)->update(['unit' => $newName]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'unit' => $unit]);
        }

        return back()->with('success', "Satuan '{$oldName}' berhasil diubah menjadi '{$newName}'!");
    }

    public function destroyUnit(Request $request, $id)
    {
        $unit = MaterialUnit::findOrFail($id);
        $name = $unit->name;
        $unit->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'id' => (int) $id, 'name' => $name]);
        }

        return back()->with('success', "Satuan '{$name}' berhasil dihapus.");
    }
}
