@extends('layouts.dash')

@section('content')
    <!-- Main Content -->
    <div class="content-area flex-grow overflow-y-auto">
        <!-- Mobile Menu Button -->
        <div class="md:hidden p-4">
            <button onclick="toggleMobileMenu()" class="mobile-menu-btn bg-blue-800 text-white p-2 rounded">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <!-- Header -->
        <div class="p-4 border-b flex justify-between items-center bg-white">
            <h1 class="text-2xl font-bold text-gray-800">Added News</h1>
        </div>
        
        <!-- Stats Cards -->
        <div class="mt-6 px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-2xl overflow-hidden">
                <form action="{{ route('berita.store') }}" method="POST" class="p-6 space-y-6" enctype="multipart/form-data">
                    @csrf
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">Tambah Berita Baru</h2>
                        <p class="text-sm text-gray-500">Isi detail berita dengan lengkap.</p>
                    </div>
                    <div>
                        <label for="gambar" class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                        <input type="text" name="gambar" id="gambar" required value="{{ old('gambar') }}"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Judul Berita</label>
                        <input type="text" name="nama" id="nama" required value="{{ old('nama') }}"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="clickbait" class="block text-sm font-medium text-gray-700 mb-1">Clickbait</label>
                        <textarea type="text" name="clickbait" id="clickbait" required value="{{ old('clickbait') }}"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Isi Berita</label>
                        <textarea type="text" name="deskripsi" id="deskripsi" required value="{{ old('deskripsi') }}"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>
                    <div>
                        <label for="kategori_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select name="kategori_id" id="kategori_id" required value="{{ old('kategori_id') }}"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih Kategori</option>
                            @foreach($kategori as $k)
                                <option value="{{$k->id}}">{{$k->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                     <div>
                        <label for="penulis" class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
                        <input type="text" name="penulis" id="penulis" required value="{{ old('penulis') }}"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>

                     <div>
                        <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" required value="{{ old('tanggal') }}"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex justify-end gap-2">
                        <a href="{{ route('dashboard.article') }}"
                            class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-600 text-white text-sm font-semibold rounded-md shadow hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition">
                            Kembali
                        </a>
                        <button type="submit"
                            class="inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-md shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection