<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\CategoryPackage;

class CategoryPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categoryPackages = CategoryPackage::latest()->paginate(10);
        return view('admin.categorypackage.index', compact('categoryPackages'));
    }

    // Tampilkan form buat category package baru
    public function create()
    {
        return view('admin.categorypackage.create');
    }

    // Simpan data category package baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|string|max:50',
        ]);

        CategoryPackage::create($validated);

        return redirect()->route('admin.categorypackage.index')
            ->with('success', 'Category Package berhasil dibuat');
    }


    // Tampilkan form edit
    public function edit($id)
    {
        $categoryPackage = CategoryPackage::findOrFail($id);  // <-- ini wajib!

        return view('admin.categorypackage.edit', compact('categoryPackage'));
    }


    public function update(Request $request, $id)
    {
        $categoryPackage = CategoryPackage::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|string|max:50',
        ]);

        $categoryPackage->update($validated);

        return redirect()->route('admin.categorypackage.index')
            ->with('success', 'Category Package berhasil diperbarui');
    }



    // Hapus data category package
    public function destroy($id)
    {
        $categoryPackage = CategoryPackage::findOrFail($id);
        $categoryPackage->delete();

        return redirect()->route('admin.categorypackage.index')->with('success', 'Category Package berhasil dihapus');
    }

}
