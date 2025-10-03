<?php

namespace App\Http\Controllers;
use App\Models\Berita;
use App\Models\Visitor;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    //
    public function index()
    {
        $beritas = Berita::all();
        $kategori = Kategori::all();
        return view('dashboard', compact('beritas', 'kategori'));
    }

    public function pengunjung()
{
    $totalBerita = Berita::count();
    $totalKategori = Kategori::count();

    return view('admin.dashboard', compact('totalBerita', 'totalKategori'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|string',
            'nama' => 'required|string',
            'clickbait' => 'required|string',
            'deskripsi' => 'required',  
            'kategori_id' => 'required|exists:kategori,id',
            'penulis' => 'required|string',
            'tanggal' => 'required|date',
        ]);

        Berita::create($validated);
        $berita = Berita::all();
        return redirect()->route('dashboard.article')->with('success', 'Berita berhasil ditambahkan!');
    }

    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        return view('berita.news', compact('berita'));
    }

    public function news($id)
    {
        $berita = Berita::findOrFail($id);
        return view('berita.news', compact('berita'));
    }

    public function edit(Berita $berita)
    {   
         $kategori = Kategori::all(); 
        return view('dashboard.newsedit', compact('berita','kategori'));
    }

    public function update(Request $request, $id)
{
    // Validasi input
    $validated = $request->validate([
        'nama' => 'required|string',
        'deskripsi' => 'required|string',
        'clickbait' => 'required|string',
        'penulis' => 'required|string',
        'gambar' => 'required|url',
        'tanggal' => 'required|date',
    ]);

    // Cari berita berdasarkan ID
    $berita = Berita::findOrFail($id);

    // Update data
    $berita->update($validated);

    // Redirect dengan pesan sukses
    return redirect()->route('dashboard.article')->with('success', 'Berita berhasil diperbarui!');
}
    
    
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->delete();
        return redirect()->back()->with('success', 'Berita berhasil dihapus.');
    }
    

    public function create()
{
    $kategori = Kategori::all(); // langsung fetch dari DB
    return view('berita.dashboard', compact('kategori'));
}

public function search(Request $request)
{
    $query = $request->input('query');

    $berita = Berita::where('nama', 'like', "%$query%") // Ganti 'nama' dengan 'judul'
                    ->orWhere('deskripsi', 'like', "%$query%") // Ganti 'deskripsi' dengan 'isi'
                    ->latest()
                    ->paginate(10);

    return view('berita.search', compact('berita', 'query'));
}




}
