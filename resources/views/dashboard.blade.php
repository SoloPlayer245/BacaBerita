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
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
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
        <div class="p-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500">Total Berita</p>
                        <h3 class="text-2xl font-bold">{{ $beritas->count() }}</h3>
                        <p class="text-green-500 text-sm">+2% from last month</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-newspaper text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500">Total Kategori</p>
                        <h3 class="text-2xl font-bold">{{ $kategori->count() }}</h3>
                        <p class="text-green-500 text-sm">+8.5% from last month</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-eye text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Charts and Recent Articles -->
        <div class="p-4 grid grid-cols-1 lg:grid-cols-3 gap-4">
            <!-- Traffic Chart -->
            <div class="bg-white rounded-lg shadow p-6 lg:col-span-2">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold">Website Traffic</h2>
                    <div class="flex space-x-2">
                        <button class="px-3 py-1 text-sm bg-blue-100 text-blue-800 rounded">Week</button>
                        <button class="px-3 py-1 text-sm bg-gray-100 text-gray-800 rounded">Month</button>
                        <button class="px-3 py-1 text-sm bg-gray-100 text-gray-800 rounded">Year</button>
                    </div>
                </div>
                <div class="chart-container">
                    <canvas id="trafficChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection