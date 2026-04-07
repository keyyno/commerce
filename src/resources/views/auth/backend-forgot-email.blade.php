<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Backend - Forgot Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex">

    <!-- LEFT IMAGE -->
    <div class="hidden md:block md:w-1/2">
        <img src="{{ asset('img/road.jpg') }}" class="w-full h-screen object-cover">
    </div>

    <!-- RIGHT -->
    <div class="w-full md:w-1/2 flex items-center justify-center bg-gradient-to-br from-blue-100 via-blue-50 to-yellow-100 p-8">

        <div class="w-full max-w-md">

            <!-- LOGO -->
            <div class="text-center mb-6">
                <img src="{{ asset('img/logo.png') }}" class="w-16 mx-auto mb-3" alt="Logo">
                <h1 class="text-lg tracking-widest font-semibold text-gray-800">TERRA TRAIL</h1>
                <hr class="mt-3 border-gray-300">
            </div>

            <div class="bg-white rounded-3xl shadow-[0_30px_60px_-15px_rgba(0,0,0,0.25)] px-8 py-8">

                {{-- Step Indicator --}}
                <div class="flex items-center justify-center gap-0 mb-6">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-bold shadow-md shadow-blue-200">1</div>
                        <span class="ml-1.5 text-xs font-semibold text-blue-600">Email</span>
                    </div>
                    <div class="w-8 h-0.5 bg-gray-200 mx-1.5"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-400 flex items-center justify-center text-xs font-bold">2</div>
                        <span class="ml-1.5 text-xs font-medium text-gray-400">PIN</span>
                    </div>
                    <div class="w-8 h-0.5 bg-gray-200 mx-1.5"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-gray-200 text-gray-400 flex items-center justify-center text-xs font-bold">3</div>
                        <span class="ml-1.5 text-xs font-medium text-gray-400">Reset</span>
                    </div>
                </div>

                <div class="text-center mb-5">
                    <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Verify Your Email</h2>
                    <p class="text-xs text-gray-500 mt-1">Enter your admin/staff email to receive a PIN.</p>
                </div>

                @if($errors->any())
                    <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center gap-2">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('backend.forgot.password') }}">
                    @csrf
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-600 mb-2">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="admin@example.com"
                               class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold transition shadow-md hover:shadow-lg hover:shadow-blue-200 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Send PIN Code
                    </button>
                </form>

                <div class="mt-5 text-center">
                    <a href="{{ route('backend.login') }}" class="text-sm text-gray-500 hover:text-blue-600 transition inline-flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
