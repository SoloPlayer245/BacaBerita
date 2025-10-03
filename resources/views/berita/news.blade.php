@extends('layouts.user')
@section('usercontent')
    <style>
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-thumb {
            background: #3b82f6;
            border-radius: 3px;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-up {
            animation: fadeInUp .6s ease-out;
        }
        ::selection {
            background: rgba(59, 130, 246, .3);
        }
    </style>

    <div class="min-h-screen bg-gradient-to-b from-gray-50 to-gray-100 py-10">
        <div class="container mx-auto px-4 grid grid-cols-1 lg:grid-cols-3 gap-10">

            <!-- Sidebar: Info -->
            <aside class="lg:col-span-1 space-y-6 fade-up">
                <div class="bg-white rounded-2xl shadow-md p-6">
                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-3 py-1 rounded-full">
                        {{$berita->kategori->nama_kategori}}
                    </span>
                    <h1 class="text-2xl font-bold mt-4 mb-2">{{$berita->nama}}</h1>
                    <p class="text-sm text-gray-500 mb-6">Estimated read: 5 min</p>
                    
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="w-12 h-12 flex items-center justify-center rounded-full bg-gray-100">
                            <i class="ri-account-circle-line text-[40px]"></i>
                        </div>
                        <div>
                            <p class="font-semibold">{{$berita->penulis}}</p>
                            <p class="text-xs text-gray-400">
                                {{ \Carbon\Carbon::parse($berita->created_at)->format('d M Y') }}
                            </p>
                        </div>
                    </div>

                    <!-- Gambar -->
                    <div class="overflow-hidden rounded-2xl shadow-md">
                        <img src="{{$berita->gambar}}" alt="Thumbnail"
                             class="w-full h-64 object-cover">
                    </div>
                </div>
            </aside>

            <!-- Content (deskripsi) -->
            <article class="lg:col-span-2 fade-up">
                <div class="bg-white rounded-2xl shadow-md p-8 leading-relaxed relative">
                    <h2 class="text-xl font-bold mb-4 text-gray-800 border-b pb-2">Deskripsi</h2>
                    <div class="prose max-w-none text-gray-700 text-justify space-y-4">
                        {!! nl2br(e($berita->deskripsi)) !!}
                    </div>
                </div>
            </article>

        </div>
    </div>
@endsection
