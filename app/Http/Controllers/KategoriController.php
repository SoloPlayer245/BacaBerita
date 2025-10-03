<?php

namespace App\Http\Controllers;
use App\Models\Kategori;


use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function create()
    {
        $Kategori = Kategori::all(); // ambil semua kategori
    return view('berita.addkategori', compact('kategori')); // kirim ke view
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        return redirect()->route('dashboard.kategori')->with('success', 'Berita berhasil ditambahkan!');
    }

   public function destroy(Kategori $kategori)
{
    // Hapus semua berita terkait kategori ini
    $kategori->beritas()->delete();

    // Hapus kategori
    $kategori->delete();

    return redirect()->route('dashboard.kategori')->with('success', 'Kategori berhasil dihapus!');
}

     public function edit($id)
    {   
        $kategori = Kategori::findOrFail($id);
        return view('dashboard.kategoriedit', compact('kategori'));
    }

   public function update(Request $request, $id)
{
    $validated = $request->validate([
        'nama_kategori' => 'required|string',
    ]);

    $kategori = Kategori::findOrFail($id);
    $kategori->update($validated);

    return redirect()->route('dashboard.kategori')->with('success', 'Kategori berhasil diperbarui!');
}

    
}
