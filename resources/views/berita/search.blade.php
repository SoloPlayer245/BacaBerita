@extends('layouts.user')
@section('usercontent')

@if(isset($query))
    <p class="ml-5 mb-4">Hasil pencarian untuk: <strong>{{ $query }}</strong></p>
@endif

<div class="ml-5 px-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach ($berita as $B)
        <!-- News Card -->
        <a href="{{route('berita.news',$B->id)}}" class="news-card bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
            <div class="h-48 overflow-hidden">
                <img src="{{$B->gambar}}" 
                     alt="{{$B->judul}}" 
                     class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
            </div>
            <div class="p-6">
                <div class="flex justify-between items-center mb-2">    
                    <span class="category-tag px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium transition">{{$B->kategori->nama_kategori}}</span>
                    <span class="text-gray-500 text-sm">{{ \Carbon\Carbon::parse($B->created_at)->translatedFormat('l/m/Y') }}</span>
                </div>
                <h4 class="news-title text-xl font-bold text-gray-900 mb-2 transition">{{$B->nama}}</h4>
                <p class="text-gray-600 mb-4">{{ Str::limit($B->deskripsi, 150) }}</p>
                <div class="flex items-center text-gray-500 text-sm">
                    <i class="fas fa-user mr-2"></i>
                    <span>{{$B->penulis}}</span>
                </div>
            </div>
        </a>
    @endforeach
</div>

<div class="mt-8">
    {{ $berita->links() }}
</div>

@endsection