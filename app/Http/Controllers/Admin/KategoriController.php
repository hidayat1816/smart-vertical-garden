<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate( [
            'nama_kategori' => 'required|string',
            'deskripsi' => 'required|string',
            'dokumentasi' => 'required|mimes:png,jpg,gif,webp|max:2048'
        ]);

        $data = $request->except( ['_token', 'dokumentasi']);
        $kategori = new Kategori();
        $path = $kategori->photoPath( $request);
        if ($path) {
            $data['dokumentasi'] = $path;
        }

        Kategori::create( $data);


        return redirect()->back()->with('success', 'kategori berhasil dibuat');
    }

    public function show($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.show', compact('kategori'));
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $request->validate([
            'nama_kategori' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'dokumentai' => 'nullable|nimes:jpg,png,jpeg,webp,gif|max:2048',
        ]);

        $data = $request->except(['dokumentasi']);

        if ($request->hasFile('dokumentasi')) {
            if ($kategori->dokumentasi && Storage::disk('public')->exists($kategori->dokumentasi)) {
                Storage::disk('public')->delete($kategori->dokumentasi);
            }

            $data['dokumentasi'] = $kategori->photoPath($request);
        }

        $kategori->update($data);

        return redirect()->back()->with('success', 'Berhasil update Kategori');
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        if ($kategori->dokuemtasi && Storage::disk('public')->exists($kategori->dokumentasi)) {
            Storage::disk('public')->delete($kategori->dokumentasi);
        }

        $kategori->delete();

        return redirect()->back()->with('success', 'Kategori berhasil dihapus');// Logika hapus data nanti di sini
    }
}
