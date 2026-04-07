<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Terra Trail - Hiking Shoes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Terra Trail - Toko online sepatu hiking terbaik. Trail running, road running, dan hiking shoes.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .nav-link { position: relative; }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #000;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after { width: 100%; }
        .product-card:hover .product-img {
            transform: scale(1.05);
        }
        .product-img {
            transition: transform 0.4s ease;
        }
        .hero-slide {
            animation: fadeIn 0.8s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .arrival-img {
            transition: transform 0.5s ease, box-shadow 0.5s ease;
        }
        .arrival-img:hover {
            transform: scale(1.03);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        /* Mega Menu */
        .mega-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease, opacity 0.3s ease;
            opacity: 0;
        }
        .mega-menu.open {
            max-height: 500px;
            opacity: 1;
        }
        .mega-card img {
            transition: transform 0.5s ease;
        }
        .mega-card:hover img {
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-white text-gray-800">

<!-- ================= NAVBAR ================= -->
<nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center space-x-2">
            <img src="{{ asset('img/logo.png') }}" class="w-12 h-12 object-contain" alt="Terra Trail">
        </a>

        <!-- Center Menu -->
        <div class="hidden md:flex items-center space-x-8 font-semibold text-sm tracking-wide">
            <a href="{{ route('shop') }}" class="nav-link hover:text-gray-600 transition">NEW ARRIVALS</a>
            <div class="relative group" id="footwearMenu">
                <a href="{{ route('shop') }}" class="nav-link hover:text-gray-600 transition flex items-center gap-1">
                    FOOTWEAR
                    <svg class="w-3 h-3 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Right Icons -->
        <div class="flex items-center space-x-5">
            <!-- Search -->
            <a href="{{ route('shop') }}" class="hover:text-gray-500 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </a>

            <!-- User -->
            @auth
                <a href="{{ route('user.profile') }}" class="hover:text-gray-500 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </a>
            @else
                <a href="{{ route('login') }}" class="hover:text-gray-500 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </a>
            @endauth

            <!-- Cart -->
            @auth
                <a href="{{ route('user.cart') }}" class="hover:text-gray-500 transition relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    @if(Auth::user()->cartCount() > 0)
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center font-bold" style="font-size:10px;">
                            {{ Auth::user()->cartCount() }}
                        </span>
                    @endif
                </a>
            @else
                <a href="{{ route('login') }}" class="hover:text-gray-500 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </a>
            @endauth

            <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="text-red-400 hover:text-red-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </button>
                </form>
        </div>
    </div>
</nav>

<!-- FOOTWEAR MEGA MENU -->
<div id="megaMenu" class="mega-menu bg-gray-100 border-b-4 border-blue-600 z-40 relative">
    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="flex items-start gap-12">
            <div class="flex-shrink-0">
                <h2 class="text-5xl md:text-6xl font-black tracking-tight">SHOES</h2>
            </div>
            <div class="flex-1 grid grid-cols-3 gap-6">
                <a href="{{ route('shop', ['category' => 'Road Running']) }}" class="mega-card group">
                    <div class="overflow-hidden rounded-lg aspect-[4/3]">
                        <img src="{{ asset('img/road.jpg') }}" class="w-full h-full object-cover" alt="Road Running">
                    </div>
                    <p class="mt-3 text-center font-bold text-sm tracking-widest uppercase">ROAD</p>
                </a>
                <a href="{{ route('shop', ['category' => 'Trail Running']) }}" class="mega-card group">
                    <div class="overflow-hidden rounded-lg aspect-[4/3]">
                        <img src="{{ asset('img/trail.jpg') }}" class="w-full h-full object-cover" alt="Trail Running">
                    </div>
                    <p class="mt-3 text-center font-bold text-sm tracking-widest uppercase">TRAIL</p>
                </a>
                <a href="{{ route('shop', ['category' => 'Hiking']) }}" class="mega-card group">
                    <div class="overflow-hidden rounded-lg aspect-[4/3]">
                        <img src="{{ asset('img/hiking.png') }}" class="w-full h-full object-cover" alt="Hiking">
                    </div>
                    <p class="mt-3 text-center font-bold text-sm tracking-widest uppercase">HIKING</p>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Flash Messages -->
@if(session('success'))
<div class="bg-green-50 border-b border-green-200 px-6 py-3 text-center text-green-700 text-sm">
    ✅ {{ session('success') }}
</div>
@endif


<!-- ================= HERO BANNER (PAY DAY SALE) ================= -->
<section class="w-full hero-slide">
    <img src="{{ asset('img/pd.jpg') }}" class="w-full object-cover" alt="Pay Day Sale Banner">
</section>


<!-- ================= OUR LATEST ARRIVALS ================= -->
<section class="py-16 md:py-20">
    <div class="text-center mb-10">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Our latest arrivals</h2>
        <p class="text-gray-500 max-w-xl mx-auto leading-relaxed text-sm md:text-base">
            Experience the next generation of trail and road performance. Our
            newest collection features cutting-edge cushioning and breathable
            materials designed to keep you running faster and further, no matter
            the terrain.
        </p>

        <a href="{{ route('shop') }}"
           class="inline-block mt-6 border border-gray-300 px-8 py-2.5 text-sm font-medium hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-all duration-300 rounded-sm">
            Shop All
        </a>
    </div>

    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 px-6">
        <div class="overflow-hidden rounded-lg">
            <img src="{{ asset('img/s.jpg') }}" class="arrival-img w-full h-72 object-cover rounded-lg" alt="Latest 1">
        </div>
        <div class="overflow-hidden rounded-lg">
            <img src="{{ asset('img/h.jpg') }}" class="arrival-img w-full h-72 object-cover rounded-lg" alt="Latest 2">
        </div>
        <div class="overflow-hidden rounded-lg">
            <img src="{{ asset('img/road.jpg') }}" class="arrival-img w-full h-72 object-cover rounded-lg" alt="Latest 3">
        </div>
    </div>
</section>


<!-- ================= OUR PRODUCTS ================= -->
<section class="py-16 bg-gray-50">
    <div class="text-center mb-10">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Our Products</h2>
        <p class="text-gray-500 max-w-xl mx-auto leading-relaxed text-sm md:text-base">
            Engineered for durability and comfort. From rugged mountain paths
            to city marathons, explore our curated selection of high-performance
            footwear built for athletes who refuse to compromise.
        </p>

        <a href="{{ route('shop') }}"
           class="inline-block mt-6 border border-gray-300 px-8 py-2.5 text-sm font-medium hover:bg-gray-900 hover:text-white hover:border-gray-900 transition-all duration-300 rounded-sm">
            Shop All
        </a>
    </div>

    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 px-6">

        @forelse($products as $product)
        <!-- Product Card -->
        <a href="{{ route('product.show', $product) }}" class="product-card bg-white rounded-xl overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300 group">
            <div class="p-6 pb-4 flex items-center justify-center bg-gray-50/50 h-52 overflow-hidden">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         class="product-img max-h-44 object-contain"
                         alt="{{ $product->name }}">
                @else
                    <div class="text-gray-300 text-center">
                        <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-sm mt-2">No Image</p>
                    </div>
                @endif
            </div>

            <div class="px-6 py-4 border-t border-gray-50">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-sm uppercase tracking-wide group-hover:text-blue-600 transition">
                            {{ $product->name }}
                        </h3>
                        <p class="text-gray-800 font-semibold mt-1 text-sm">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-1 text-sm text-gray-500">
                        <span class="text-yellow-400">★</span>
                        <span>4.8/5</span>
                    </div>
                </div>
            </div>
        </a>
        @empty
        <!-- Fallback: static products if no DB products -->
        <div class="product-card bg-white rounded-xl overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300">
            <div class="p-6 pb-4 flex items-center justify-center bg-gray-50/50 h-52 overflow-hidden">
                <img src="{{ asset('img/eiger.jpeg') }}" class="product-img max-h-44 object-contain" alt="Talon Trail">
            </div>
            <div class="px-6 py-4 border-t border-gray-50">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-sm uppercase tracking-wide">TALON TRAIL</h3>
                        <p class="text-gray-800 font-semibold mt-1 text-sm">Rp 579.000,00</p>
                    </div>
                    <div class="flex items-center gap-1 text-sm text-gray-500">
                        <span class="text-yellow-400">★</span>
                        <span>4.8/5</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="product-card bg-white rounded-xl overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300">
            <div class="p-6 pb-4 flex items-center justify-center bg-gray-50/50 h-52 overflow-hidden">
                <img src="{{ asset('img/hokag.png') }}" class="product-img max-h-44 object-contain" alt="Hoka Speedgoat">
            </div>
            <div class="px-6 py-4 border-t border-gray-50">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-sm uppercase tracking-wide">HOKA SPEEDGOAT 6</h3>
                        <p class="text-gray-800 font-semibold mt-1 text-sm">Rp 579.000,00</p>
                    </div>
                    <div class="flex items-center gap-1 text-sm text-gray-500">
                        <span class="text-yellow-400">★</span>
                        <span>4.8/5</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="product-card bg-white rounded-xl overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300">
            <div class="p-6 pb-4 flex items-center justify-center bg-gray-50/50 h-52 overflow-hidden">
                <img src="{{ asset('img/yuzas.jpeg') }}" class="product-img max-h-44 object-contain" alt="910 Yuza">
            </div>
            <div class="px-6 py-4 border-t border-gray-50">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-bold text-sm uppercase tracking-wide">910 YUZA SPEEDGOAT</h3>
                        <p class="text-gray-800 font-semibold mt-1 text-sm">Rp 579.000,00</p>
                    </div>
                    <div class="flex items-center gap-1 text-sm text-gray-500">
                        <span class="text-yellow-400">★</span>
                        <span>4.8/5</span>
                    </div>
                </div>
            </div>
        </div>
        @endforelse

    </div>
</section>


<!-- ================= FOOTER ================= -->
<footer class="bg-gray-100 border-t border-gray-200">
    <div class="max-w-7xl mx-auto px-6 py-14 grid grid-cols-1 md:grid-cols-5 gap-10">

        <!-- Logo -->
        <div class="md:col-span-1">
            <img src="{{ asset('img/logo.png') }}" class="w-20 mb-4" alt="Logo">
            <p class="font-bold text-xl leading-tight">TERRA<br>TRAIL</p>
        </div>

        <!-- Support -->
        <div>
            <h4 class="font-bold text-sm tracking-wider mb-4">SUPPORT</h4>
            <ul class="space-y-2 text-gray-600 text-sm">
                @auth
                    <li><a href="{{ route('user.orders') }}" class="hover:text-black transition">Track My Order</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="hover:text-black transition">Track My Order</a></li>
                @endauth
                <li><a href="#" class="hover:text-black transition">Shipping Policy</a></li>
                <li><a href="#" class="hover:text-black transition">Returns & Exchanges</a></li>
                <li><a href="#" class="hover:text-black transition">Contact Us</a></li>
            </ul>
        </div>

        <!-- Shop -->
        <div>
            <h4 class="font-bold text-sm tracking-wider mb-4">SHOP</h4>
            <ul class="space-y-2 text-gray-600 text-sm">
                <li><a href="{{ route('shop', ['category' => 'Trail Running']) }}" class="hover:text-black transition">Trail Running</a></li>
                <li><a href="{{ route('shop', ['category' => 'Road Running']) }}" class="hover:text-black transition">Road Running</a></li>
            </ul>
        </div>

        <!-- Stay Connected -->
        <div>
            <h4 class="font-bold text-sm tracking-wider mb-4">STAY CONNECTED</h4>
            <ul class="space-y-2 text-gray-600 text-sm">
                <li><a href="#" class="hover:text-black transition">Instagram</a></li>
                <li><a href="#" class="hover:text-black transition">TikTok</a></li>
                <li><a href="#" class="hover:text-black transition">Strava Club</a></li>
            </ul>
        </div>

        <!-- Store Info -->
        <div>
            <h4 class="font-bold text-sm tracking-wider mb-4">STORE INFO</h4>
            <p class="text-gray-600 text-sm leading-relaxed">
                Jl. Raya Citayam<br>
                Depok/Bogor, Indonesia<br>
                Mon-Sun: 9AM – 9PM
            </p>
        </div>

    </div>

    <div class="bg-black text-white text-center py-4 text-xs tracking-wider font-medium">
        COPYRIGHTS SITE.COM. ALL RIGHTS RESERVED
    </div>
</footer>

<script>
(function() {
    const menuTrigger = document.getElementById('footwearMenu');
    const megaMenu = document.getElementById('megaMenu');
    if (!menuTrigger || !megaMenu) return;

    let isOpen = false;

    menuTrigger.addEventListener('mouseenter', function() {
        megaMenu.classList.add('open');
        isOpen = true;
    });

    menuTrigger.addEventListener('mouseleave', function() {
        setTimeout(function() {
            if (!megaMenu.matches(':hover')) {
                megaMenu.classList.remove('open');
                isOpen = false;
            }
        }, 100);
    });

    megaMenu.addEventListener('mouseenter', function() {
        megaMenu.classList.add('open');
        isOpen = true;
    });

    megaMenu.addEventListener('mouseleave', function() {
        megaMenu.classList.remove('open');
        isOpen = false;
    });

    menuTrigger.querySelector('a').addEventListener('click', function(e) {
        e.preventDefault();
        megaMenu.classList.toggle('open');
        isOpen = !isOpen;
    });

    document.addEventListener('click', function(e) {
        if (isOpen && !menuTrigger.contains(e.target) && !megaMenu.contains(e.target)) {
            megaMenu.classList.remove('open');
            isOpen = false;
        }
    });
})();
</script>

</body>
</html>