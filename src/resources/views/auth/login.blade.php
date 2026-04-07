<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .btn-google {
            position: relative;
            overflow: hidden;
        }
        .btn-google::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, transparent 30%, rgba(255,255,255,0.3) 50%, transparent 70%);
            transform: translateX(-100%);
            transition: transform 0.5s;
        }
        .btn-google:hover::after {
            transform: translateX(100%);
        }
    </style>
</head>
<body class="h-screen w-screen overflow-hidden">

<div class="flex h-full">

    {{-- LEFT IMAGE --}}
    <div class="hidden md:block md:w-1/2">
        <img 
            src="{{ asset('img/s.jpg') }}"
            alt="Running Shoe"
            class="h-full w-full object-cover"
        >
    </div>

    {{-- RIGHT SIDE --}}
    <div class="w-full md:w-1/2 flex items-center justify-center
                bg-gradient-to-br from-slate-100 via-blue-100 to-amber-100">

        <div class="w-[420px] bg-white rounded-3xl
                    shadow-[0_30px_60px_-15px_rgba(0,0,0,0.25)]
                    px-10 py-12">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Google Login --}}
            <a href="{{ route('google.redirect') }}"
               class="btn-google w-full flex items-center justify-center gap-3
                      border border-gray-200 rounded-xl py-3
                      hover:bg-gray-50 hover:border-gray-300 hover:shadow-md
                      transition-all duration-300">

                <img src="https://www.svgrepo.com/show/475656/google-color.svg"
                     class="w-5 h-5">

                <span class="text-gray-700 font-medium">
                    Log in with Google
                </span>
            </a>

            {{-- Divider --}}
            <div class="my-6 flex items-center gap-3">
                <div class="flex-1 h-px bg-gray-200"></div>
                <span class="text-xs text-gray-400 font-medium uppercase tracking-wider">or</span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            {{-- FORM --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-5">
                    <label class="block text-sm text-gray-600 mb-2">
                        Your Gmail
                    </label>
                    <input 
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full px-4 py-3 rounded-xl border
                               border-gray-300 focus:ring-2
                               focus:ring-blue-500 focus:border-blue-500
                               outline-none transition"
                    >
                </div>

                {{-- Password --}}
                <div class="mb-3 relative">
                    <label class="block text-sm text-gray-600 mb-2">
                        Password
                    </label>
                    <input 
                        type="password"
                        name="password"
                        id="passwordInput"
                        required
                        class="w-full px-4 py-3 rounded-xl border
                               border-gray-300 focus:ring-2
                               focus:ring-blue-500 focus:border-blue-500
                               outline-none transition pr-12"
                    >

                    {{-- Eye icon --}}
                    <button type="button" onclick="togglePassword()" 
                            class="absolute right-4 top-[42px] text-gray-400 hover:text-gray-600 transition cursor-pointer">
                        <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>

                {{-- Forgot --}}
                <div class="text-right mb-6">
                    <a href="{{ route('forgot.password') }}" 
                       class="text-sm text-gray-500 hover:text-blue-600 transition">
                        Forgot Your Password?
                    </a>
                </div>

                {{-- Login Button --}}
                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700
                           text-white py-3 rounded-xl font-semibold
                           transition shadow-md hover:shadow-lg hover:shadow-blue-200">
                    Log in
                </button>

            </form>

            {{-- Bottom Divider --}}
            <div class="my-6 border-t border-gray-200"></div>

            {{-- Register --}}
            <p class="text-center text-sm text-gray-600">
                Don't have an account?
                <a href="{{ route('register') }}" 
                class="text-blue-600 font-medium hover:underline">
                    Sign up
                </a>
            </p>

        </div>
    </div>

</div>

<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>