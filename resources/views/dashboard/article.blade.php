@extends('layouts.dash')
@push('scripts')
<script>
  const deleteBtns = document.querySelectorAll(".deleteBtn");
  const modal = document.getElementById("confirmModal");
  const confirmYes = document.getElementById("confirmYes");
  const confirmNo = document.getElementById("confirmNo");
  let deleteForm = null; // penampung form sementara

  // kalau ada banyak tombol delete
  deleteBtns.forEach(btn => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      deleteForm = btn.closest("form"); // cari form terdekat dari tombol
      modal.classList.remove("hidden"); // buka modal
    });
  });

  confirmNo.addEventListener("click", () => {
    modal.classList.add("hidden"); // tutup modal
  });

  confirmYes.addEventListener("click", () => {
    if (deleteForm) {
      deleteForm.submit(); // submit form yang dipilih
    }
  });
</script>

@endpush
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
            <h1 class="text-2xl font-bold text-gray-800">News</h1>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="relative">
                    <button class="text-gray-600 hover:text-gray-900">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div id="categories" class="tab-content">
            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold">News List</h2>
                    <a href="{{ route('dashboard.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-plus mr-2"></i> Add News
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penulis</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                                </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($beritas as $news)
                                <tr class="recipe-card hover:bg-gray-50 cursor-pointer dataList">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">#00{{ $news->id }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div>
                                                <div class="text-sm text-gray-900 capitalize">{{ $news->nama }}</div>
                                                <div class="text-sm text-gray-500 capitalize">Added {{ optional($news->created_at)->diffForHumans() ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 capitalize">{{ $news->kategori->nama_kategori }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 capitalize">{{ $news->penulis }}</div>
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{route('berita.edit',$news->id)}}"onclick="editCategory({{ $news->id }})" class="bg-blue-50 text-blue-600 hover:bg-blue-100 px-3 py-1 rounded-md text-sm font-medium mr-2">
                                            <i class="fas fa-edit mr-1"></i> Edit
                                        </a>
                                        <form action="{{route('berita.destroy',$news->id)}}" id="deleteForm" method="POST" style="display:inline;">
                                        @csrf
                                            @method('DELETE')
                                            <button type="button" class="deleteBtn bg-red-50 text-red-500 hover:bg-red-100 px-3 py-1 rounded-md text-sm font-medium">
                                                <i class="fas fa-trash mr-1"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <p>No Article Here.</p>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-8">
                {{ $beritas->appends(request()->except('page'))->links('vendor.pagination.custom') }}
                 </div>  
            </div>
        </div>
    </div>

     <div id="confirmModal" 
            class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 hidden">
        <div class="bg-white rounded-lg shadow-xl w-96">
            <!-- Header -->
            <div class="px-6 pt-6">
            <h2 class="text-lg font-medium text-gray-900">Hapus buku?</h2>
            <p class="text-sm text-gray-500 mt-2">Aksi ini tidak bisa dibatalkan.</p>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 px-6 py-4 mt-4 border-t">
            <button id="confirmNo" 
                class="px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-300">
                Batal
            </button>
            <button id="confirmYes" 
                class="px-4 py-2 rounded-md bg-red-600 text-white shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                Hapus
            </button>
    </div>
 
        </div>
    </div>
@endsection

