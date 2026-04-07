<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white shadow-xl fixed h-screen flex flex-col">

        <!-- LOGO -->
        <div class="p-6 border-b">
            <div class="flex flex-col items-center">
                <img src="{{ asset('img/logo.png') }}" class="w-24 mb-4">
                <h1 class="text-3xl font-bold leading-none text-center">
                    TERRA <br> TRAIL
                </h1>
            </div>
        </div>

        <!-- MENU -->
        <nav class="flex-1 p-6 space-y-2 overflow-y-auto">

            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-3 rounded-xl font-medium transition-all duration-200
               {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                📊 Dashboard
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="block px-4 py-3 rounded-xl font-medium transition-all duration-200
               {{ request()->routeIs('admin.products.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                📦 Manage Products
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="block px-4 py-3 rounded-xl font-medium transition-all duration-200
               {{ request()->routeIs('admin.orders.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                🛒 Order History
            </a>

            <a href="{{ route('admin.revenue.index') }}"
               class="block px-4 py-3 rounded-xl font-medium transition-all duration-200
               {{ request()->routeIs('admin.revenue.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                💰 Pendapatan
            </a>

            <a href="{{ route('admin.staff.index') }}"
               class="block px-4 py-3 rounded-xl font-medium transition-all duration-200
               {{ request()->routeIs('admin.staff.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">
                👥 Manage Staff
            </a>

        </nav>

        <!-- LOGOUT -->
        <div class="p-6 border-t">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full bg-red-500 text-white py-3 rounded-xl hover:bg-red-600 transition font-medium">
                    🚪 Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- CONTENT AREA -->
    <div class="flex-1 ml-64 p-10">

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-xl mb-6">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-xl mb-6">
                ❌ {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-xl mb-6">
                <ul class="list-disc ml-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

</div>

@yield('scripts')

</body>
</html>