<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BacaBerita-Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            transition: all 0.3s ease;
        }
        .sidebar-collapsed {
            width: 70px;
        }
        .content-area {
            transition: all 0.3s ease;
        }
        .chart-container {
            height: 300px;
        }
        @media (max-width: 768px) {
            .sidebar {
                position: absolute;
                z-index: 100;
                left: -250px;
            }
            .sidebar.active {
                left: 0;
            }
            .content-area {
                margin-left: 0 !important;
            }
            .mobile-menu-btn {
                display: block;
            }
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="sidebar bg-blue-800 text-white w-64 flex-shrink-0 flex flex-col">
            <!-- Logo -->
            <div class="p-4 flex items-center space-x-2 border-b border-blue-700">
                <i class="fas fa-newspaper text-2xl"></i>
                <span class="logo-text text-xl font-bold">BacaBerita</span>
            </div>
            
            <!-- User Profile -->
            <div class="p-4 flex items-center space-x-3 border-b border-blue-700">
                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center">
                    <i class="fas fa-user"></i>
                </div>
                <div class="sidebar-text">
                    <div class="font-medium">
                         @Auth
                        <p class="user">{{ Auth::user()->name }}</p>
                        @endauth
                    </div>
                    <div class="text-xs text-blue-200">Super Admin</div>
                </div>
            </div>
            
            <!-- Menu -->
            <div class="flex-grow overflow-y-auto">
                <div class="p-2">
                    <div class="space-y-1">
                        <a href="{{ route('dashboard') }}" class="menu-item flex items-center space-x-3 p-3 rounded hover:bg-blue-700 {{Request::is('dashboard') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-tachometer-alt"></i>
                            <span class="sidebar-text">Dashboard</span>
                        </a>
                        <a href="{{route('dashboard.article')}}" class="menu-item flex items-center space-x-3 p-3 rounded hover:bg-blue-700 {{Request::is('article') ? 'bg-blue-700' : '' }} {{Request::is('article/*') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-newspaper"></i>
                            <span class="sidebar-text">Articles</span>
                        </a>
                        <a href="{{route('dashboard.kategori')}}" class="menu-item flex items-center space-x-3 p-3 rounded hover:bg-blue-700 {{Request::is('kategori') ? 'bg-blue-700' : '' }} {{Request::is('kategori/*') ? 'bg-blue-700' : '' }}">
                            <i class="fas fa-tags"></i>
                            <span class="sidebar-text">Categories</span>
                        </a>    
                    </div>
                </div>
            </div>
            
            <!-- Collapse Button -->
            <div class="p-4 border-t border-blue-700 hidden md:block text-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <a href="route('logout')" class="flex items-center space-x-2 text-blue-200 hover:text-white"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </a>
                </form>
            </div>
        </div>
        
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Toggle mobile menu
        function toggleMobileMenu() {
            const sidebar = document.querySelector('.sidebar');
            sidebar.classList.toggle('active');
        }
        
        // Initialize traffic chart
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('trafficChart').getContext('2d');
            const trafficChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                    datasets: [
                        {
                            label: 'Page Views',
                            data: [12000, 19000, 3000, 5000, 2000, 3000, 45000],
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderColor: 'rgba(59, 130, 246, 1)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true
                        },
                        {
                            label: 'Unique Visitors',
                            data: [8000, 12000, 2500, 3000, 1500, 2000, 30000],
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            borderColor: 'rgba(16, 185, 129, 1)',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                drawBorder: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>

@stack('scripts')
</body>
</html>