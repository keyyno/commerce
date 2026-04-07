<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="h-screen w-screen overflow-hidden">

<div class="flex h-full">

    <!-- LEFT IMAGE -->
    <div class="hidden md:block md:w-1/2">
        <img src="{{ asset('img/s.jpg') }}"
             class="h-full w-full object-cover">
    </div>

    <!-- RIGHT -->
    <div class="w-full md:w-1/2 flex items-center justify-center
                bg-gradient-to-br from-slate-100 via-blue-100 to-amber-100">

        <div class="w-[440px] bg-white rounded-3xl shadow-[0_30px_60px_-15px_rgba(0,0,0,0.25)] px-10 py-10">

            {{-- Step Indicator --}}
            <div class="flex items-center justify-center gap-0 mb-8">
                {{-- Step 1 - Active --}}
                <div class="flex items-center">
                    <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-bold shadow-md shadow-blue-200">
                        1
                    </div>
                    <span class="ml-2 text-sm font-semibold text-blue-600">Email</span>
                </div>
                <div class="w-10 h-0.5 bg-gray-200 mx-2"></div>
                {{-- Step 2 --}}
                <div class="flex items-center">
                    <div class="w-9 h-9 rounded-full bg-gray-200 text-gray-400 flex items-center justify-center text-sm font-bold">
                        2
                    </div>
                    <span class="ml-2 text-sm font-medium text-gray-400">PIN</span>
                </div>
                <div class="w-10 h-0.5 bg-gray-200 mx-2"></div>
                {{-- Step 3 --}}
                <div class="flex items-center">
                    <div class="w-9 h-9 rounded-full bg-gray-200 text-gray-400 flex items-center justify-center text-sm font-bold">
                        3
                    </div>
                    <span class="ml-2 text-sm font-medium text-gray-400">Reset</span>
                </div>
            </div>

            {{-- Header --}}
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Verify Your Email
                </h2>
                <p class="text-sm text-gray-500 mt-2">
                    Enter the email address associated with your account and we'll send you a 5-digit PIN.
                </p>
            </div>

            {{-- Error --}}
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/forgot-password">
                @csrf

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-600 mb-2">
                        Email Address
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                        </div>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               placeholder="you@example.com"
                               class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-300
                                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700
                               text-white py-3 rounded-xl font-semibold
                               transition shadow-md hover:shadow-lg hover:shadow-blue-200
                               flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Send PIN Code
                </button>
            </form>

            {{-- Back to login --}}
            <div class="mt-6 text-center">
                <a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-blue-600 transition inline-flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Login
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>