<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Terra Trail - Sepatu Hiking')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
<body class="bg-gray-50 text-gray-800">

<!-- NAVBAR -->
<nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">

        <a href="{{ route('home') }}" class="flex items-center space-x-2">
            <img src="{{ asset('img/logo.png') }}" class="w-12 h-12 object-contain" alt="Logo">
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
            <a href="{{ route('shop') }}" class="hover:text-gray-500 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </a>

            @auth
                <a href="{{ route('user.profile') }}" class="hover:text-gray-500 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </a>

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

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button class="text-red-400 hover:text-red-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:text-gray-500 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </a>
                <a href="{{ route('login') }}" class="hover:text-gray-500 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                </a>
            @endauth
        </div>

    </div>
</nav>

<!-- FOOTWEAR MEGA MENU -->
<div id="megaMenu" class="mega-menu bg-gray-100 border-b-4 border-blue-600 z-40 relative">
    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="flex items-start gap-12">
            <!-- Left: Title -->
            <div class="flex-shrink-0">
                <h2 class="text-5xl md:text-6xl font-black tracking-tight">SHOES</h2>
            </div>

            <!-- Right: Category Cards -->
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
<div class="max-w-7xl mx-auto px-6 mt-4">
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-4 text-sm">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
            ❌ {{ session('error') }}
        </div>
    @endif
</div>

<!-- MAIN CONTENT -->
@yield('content')

<!-- FOOTER -->
<footer class="bg-gray-100 border-t border-gray-200 mt-16">
    <div class="max-w-7xl mx-auto px-6 py-14 grid grid-cols-1 md:grid-cols-5 gap-10">

        <div class="md:col-span-1">
            <img src="{{ asset('img/logo.png') }}" class="w-20 mb-4" alt="Logo">
            <p class="font-bold text-xl leading-tight">TERRA<br>TRAIL</p>
        </div>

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

        <div>
            <h4 class="font-bold text-sm tracking-wider mb-4">SHOP</h4>
            <ul class="space-y-2 text-gray-600 text-sm">
                <li><a href="{{ route('shop', ['category' => 'Trail Running']) }}" class="hover:text-black transition">Trail Running</a></li>
                <li><a href="{{ route('shop', ['category' => 'Road Running']) }}" class="hover:text-black transition">Road Running</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-bold text-sm tracking-wider mb-4">STAY CONNECTED</h4>
            <ul class="space-y-2 text-gray-600 text-sm">
                <li><a href="#" class="hover:text-black transition">Instagram</a></li>
                <li><a href="#" class="hover:text-black transition">TikTok</a></li>
                <li><a href="#" class="hover:text-black transition">Strava Club</a></li>
            </ul>
        </div>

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

@yield('scripts')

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

    // Also toggle on click for mobile
    menuTrigger.querySelector('a').addEventListener('click', function(e) {
        e.preventDefault();
        megaMenu.classList.toggle('open');
        isOpen = !isOpen;
    });

    // Close when clicking outside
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
