<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BacaBerita</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">
    <style>
        .news-card:hover .news-title {
            color: #3b82f6;
        }
        .category-tag:hover {
            background-color: #1d4ed8;
        }
        .hero-gradient {
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>   
</head>
<body>
    <!-- Header -->
    <header class="sticky top-0 z-50 bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-xl">
                            <i class="ri-account-circle-line text-[35px] leading-none "></i>
                        </span>
                    </div>
                    @auth
                    <h1 class="text-2xl font-bold text-gray-800">{{ Auth::user()->name }}</h1>
                    @endauth
                </div>
                
                <nav class="hidden md:flex space-x-8">
                    <a href="{{route('berita.front')}}" class="text-gray-800 font-medium hover:text-blue-600 transition">Home</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition">Politics</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition">Technology</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition">Business</a>
                    <a href="#" class="text-gray-600 hover:text-blue-600 transition">Health</a>
                </nav>
                
                <div class="flex items-center space-x-4">
                    <form action="{{route('berita.search')}}" method="GET" class="flex items-center border rounded-lg overflow-hidden">
                        <input type="text" name="query" placeholder="Cari berita..." value="{{ request('query') }}" class="px-3 py-2 w-64 outline-none text-gray-700">
                        <button type="submit" class="p-2 text-gray-600 hover:text-blue-600">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    <button class="md:hidden p-2 text-gray-600 hover:text-blue-600">
                        <i class="fas fa-bars"></i>
                    </button>
                    @guest
                    <a href="{{route('login')}}"class="hidden md:block px-4 py-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition">
                        Login
                    </a>
                    @endguest

                    @auth

                    <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <a href="route('logout')" class="hidden md:block px-4 py-2 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </a>
                        </form>
                    @endauth
                    
                </div>
            </div>
        </div>
    </header>

            @yield('usercontent')

    
  

    <!-- Footer -->
    <footer class=" bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                       
                        <h4 class="text-xl font-bold">BacaBerita</h4>
                    </div>
                    <p class="text-gray-400">Delivering clear, concise news without the noise.</p>
                    <div class="flex space-x-4 mt-6">
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                
                <div>
                    <h5 class="text-lg font-bold mb-4">Categories</h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Politics</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Business</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Technology</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Health</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Sports</a></li>
                    </ul>
                </div>
                
                <div>
                    <h5 class="text-lg font-bold mb-4">Company</h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition">About Us</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Careers</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Advertise</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Contact</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition">Ethics Policy</a></li>
                    </ul>
                </div>
                
                <div>
                    <h5 class="text-lg font-bold mb-4">Contact</h5>
                    <address class="text-gray-400 not-italic">
                        123 News Street<br>
                        Media City, MC 10001<br>
                        United States
                    </address>
                    <div class="mt-4 space-y-1">
                        <div class="flex items-center">
                            <i class="fas fa-phone mr-2 text-gray-400"></i>
                            <span class="text-gray-400">+1 (555) 123-4567</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-envelope mr-2 text-gray-400"></i>
                            <span class="text-gray-400">info@minimalnews.com</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm mb-4 md:mb-0">© 2023 MinimalNews. All rights reserved.</p>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition">Privacy Policy</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition">Terms of Service</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')

    <script>
        // Mobile menu toggle
        const mobileMenu = document.getElementById('mobileMenu');
        const menuButton = document.querySelector('.md\\:hidden button');
        const closeButton = document.getElementById('closeMenu');
        
        menuButton.addEventListener('click', () => {
            mobileMenu.classList.remove('hidden');
        });
        
        closeButton.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
        });
        
        // Simple dark mode toggle (optional)
        const darkModeToggle = document.createElement('button');
        darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        darkModeToggle.className = 'p-2 text-gray-600 hover:text-blue-600 hidden md:block';
        darkModeToggle.addEventListener('click', () => {
            document.body.classList.toggle('dark');
            document.body.classList.toggle('bg-gray-900');
            document.body.classList.toggle('text-white');
        });
        
        // Insert dark mode toggle next to search button
        const searchButton = document.querySelector('header button:first-of-type');
        searchButton.parentNode.insertBefore(darkModeToggle, searchButton.nextSibling);
    </script>
</body>
</html>