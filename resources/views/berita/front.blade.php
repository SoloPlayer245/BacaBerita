@extends('layouts.user')
@section('usercontent')
    
</head>
<body class="bg-gray-50 font-sans antialiased">
    
    <!-- Mobile Menu (hidden by default) -->
    <!--
    <div class="md:hidden fixed inset-0 bg-white z-40 hidden" id="mobileMenu">
        <div class="p-4">
            <div class="flex justify-between items-center mb-8">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-xl">MN</span>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-800"></h1>
                </div>
                <button class="p-2 text-gray-600" id="closeMenu">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <nav class="flex flex-col space-y-4">
                <a href="#" class="text-gray-800 font-medium hover:text-blue-600 transition py-2 border-b border-gray-100">Home</a>
                <a href="#" class="text-gray-600 hover:text-blue-600 transition py-2 border-b border-gray-100">Politics</a>
                <a href="#" class="text-gray-600 hover:text-blue-600 transition py-2 border-b border-gray-100">Technology</a>
                <a href="#" class="text-gray-600 hover:text-blue-600 transition py-2 border-b border-gray-100">Business</a>
                <a href="#" class="text-gray-600 hover:text-blue-600 transition py-2 border-b border-gray-100">Health</a>
                <button class="w-full px-4 py-3 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition mt-4">
                    Subscribe
                </button>
            </nav>
        </div>
    </div>-->

    <!-- Hero Section -->
    <section class="hero-gradient">
        <div class="container mx-auto px-4 py-12 md:py-16">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8">  
                 @if($LastNews)
                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium mb-4">{{$LastNews->kategori->nama_kategori}}</span>
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 leading-tight mb-4">
                        {{ $LastNews->nama }}
                    </h2>
                    <p class="text-gray-600 text-lg mb-6">
                        {{$LastNews->clickbait}}.
                    </p>
                    <div class="flex items-center">
                        <a href="{{route('berita.news',$LastNews->id)}}" class="px-6 py-3 bg-blue-600 text-white rounded-full hover:bg-blue-700 transition mr-4">
                            Read Full Story
                        </a>
                      
                    </div>
                     </div>
                    <div class="md:w-1/2">
                    <div class="bg-gray-200 rounded-xl overflow-hidden aspect-video">
                        <img src="{{$LastNews->gambar}}" 
                             alt="Global Summit" 
                             class="w-full h-full object-cover">
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Latest News Section -->
    <section class="container mx-auto px-4 py-12">
        <div class="flex justify-between items-center mb-8">
            <h3 class="text-2xl font-bold text-gray-900">Latest News</h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($AllNews as $News)
            <!-- News Card 1 -->
            <a href="{{route('berita.news',$News->id)}}"class="news-card bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="h-48 overflow-hidden">
                    <img src="{{$News->gambar}}" 
                         alt="Tech Innovation" 
                         class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-center mb-2">    
                        <span class="category-tag px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium transition">{{$News->kategori->nama_kategori}}</span>
                        <span class="text-gray-500 text-sm">{{ \Carbon\Carbon::parse($News->created_at)->translatedFormat('l/m/Y') }}</span>
                    </div>
                    <h4 class="news-title text-xl font-bold text-gray-900 mb-2 transition">{{$News->nama}}</h4>
                    <p class="text-gray-600 mb-4">{{$News->clickbait}}</p>
                    <div class="flex items-center text-gray-500 text-sm">
                        <i class="fas fa-user mr-2"></i>
                        <span>{{$News->penulis}}</span>
                    </div>
                </div>
                
                </a>
                    @endforeach   <!-- <a href="#" class="flex items-center justify-center text-blue-600 hover:text-blue-800 font-medium">jawir</a>-->
                    </div>
                        <div class="mt-8">
                            {{ $AllNews->appends(request()->except('page'))->links('vendor.pagination.custom') }}
                            </div> 
      </section>

        <!-- Newsletter Section -->
    <section class="container mx-auto px-4 py-12 ">
        <div class="bg-blue-600 rounded-xl p-8 md:p-10 text-white">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0">
                    <h3 class="text-2xl md:text-3xl font-bold mb-4">Stay Updated</h3>
                    <p class="text-blue-100">Get the latest news delivered straight to your inbox. No spam, just quality journalism.</p>
                </div>

                <div class="md:w-1/2">
                    <form class="flex flex-col sm:flex-row gap-4">
                        <input type="email" 
                               placeholder="Your email address" 
                               class="flex-grow px-4 py-3 rounded-full text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-300">
                        <button type="submit" 
                                class="px-6 py-3 bg-white text-blue-600 font-medium rounded-full hover:bg-gray-100 transition whitespace-nowrap">
                            Subscribe Now
                        </button>
                    </form>
                    <p class="text-blue-100 text-sm mt-3">We respect your privacy. Unsubscribe at any time.</p>
                </div>
            </div>
            
        </div>
    </section>



</body>
</html>
@endsection