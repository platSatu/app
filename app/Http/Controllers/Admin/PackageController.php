<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\CategoryPackage;
use App\Models\Admin\Package;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class PackageController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth'); // ✅ 
    // }

    // Index (list packages)
    public function index()
    {
        $packages = Package::all();
        return view('admin.package.index', compact('packages'));
    }

    // Show form create package
    public function create()
    {
        $categories = CategoryPackage::all();
        return view('admin.package.create', compact('categories'));
    }


    // Store package baru
    protected function generateUniqueVoucherCode()
    {
        do {
            $code = 'PKG' . mt_rand(100000, 999999); // Prefix 'PKG' bisa kamu ganti
        } while (Package::where('code_vouchers', $code)->exists());

        return $code;
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_packages_id' => 'required|exists:category_packages,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'status' => 'required|string|max:50',
           'duration_days' => 'required'
        ]);

        // Generate slug dari name
        $validated['slug'] = Str::slug($validated['name']);

        // User id dari yang login
        $validated['user_id'] = Auth::id();

        // Generate kode voucher unik untuk package
        $validated['code_vouchers'] = $this->generateUniqueVoucherCode();

        // Simpan data baru
        Package::create($validated);

        return redirect()->route('admin.package.index')->with('success', 'Package berhasil dibuat');
    }
    // Show form edit
    public function edit($id)
    {
        $package = Package::findOrFail($id);
        $categories = CategoryPackage::all(); // ambil semua kategori

        return view('admin.package.edit', compact('package', 'categories'));
    }

    // Update package
    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $validated = $request->validate([
            'category_packages_id' => 'required|exists:category_packages,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            // 'code_vouchers' => 'nullable|string|max:100', ❌ hapus validasi ini
            'status' => 'required|string|max:50',
            'duration_days' => 'required'
          
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // Generate kode voucher baru (pastikan unik)
        $validated['code_vouchers'] = $this->generateUniqueVoucherCode();

        $package->update($validated);

        return redirect()->route('admin.package.index')->with('success', 'Package berhasil diperbarui');
    }

    // Hapus package
    public function destroy($id)
    {
        $package = Package::findOrFail($id);
        $package->delete();

        return redirect()->route('admin.package.index')->with('success', 'Package berhasil dihapus');
    }
}
