<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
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

            {{-- Google Login --}}
            <button
                class="w-full flex items-center justify-center gap-3
                       border border-gray-200 rounded-xl py-3
                       hover:bg-gray-50 transition">

                <img src="https://www.svgrepo.com/show/475656/google-color.svg"
                     class="w-5 h-5">

                <span class="text-gray-700 font-medium">
                    Log in with Google
                </span>
            </button>

            {{-- Divider --}}
            <div class="my-6 border-t border-gray-200"></div>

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
                        required
                        class="w-full px-4 py-3 rounded-xl border
                               border-gray-300 focus:ring-2
                               focus:ring-blue-500 focus:border-blue-500
                               outline-none transition"
                    >

                    {{-- Eye icon --}}
                    <span class="absolute right-4 top-[42px] text-gray-400 cursor-pointer">
                        👁
                    </span>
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
                    action="{{ route('login') }}"
                    class="w-full bg-blue-600 hover:bg-blue-700
                           text-white py-3 rounded-xl font-semibold
                           transition">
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
                    Sign in
                </a>
            </p>

        </div>
    </div>

</div>

</body>
</html>