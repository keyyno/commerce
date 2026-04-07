<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Sign Up</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen w-screen overflow-hidden">

<div class="flex h-full">

    {{-- LEFT IMAGE --}}
    <div class="hidden md:block md:w-1/2">
        <img 
            src="{{ asset('img/s.jpg') }}" 
            alt="Register Image"
            class="h-full w-full object-cover"
        >
    </div>

    {{-- RIGHT SIDE --}}
    <div class="w-full md:w-1/2 flex items-center justify-center
                bg-gradient-to-br from-slate-100 via-blue-100 to-amber-100">

        <div class="w-[420px] bg-white rounded-3xl
                    shadow-[0_30px_60px_-15px_rgba(0,0,0,0.25)]
                    px-10 py-10">

            <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">
                Create Account
            </h2>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Name --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-2">
                        Full Name
                    </label>
                    <input 
                        type="text"
                        name="name"
                        required
                        class="w-full px-4 py-3 rounded-xl border
                               border-gray-300 focus:ring-2
                               focus:ring-blue-500 focus:border-blue-500
                               outline-none transition"
                    >
                </div>

                {{-- Email --}}
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-2">
                        Email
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
                <div class="mb-4">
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
                </div>

                {{-- Confirm Password --}}
                <div class="mb-6">
                    <label class="block text-sm text-gray-600 mb-2">
                        Confirm Password
                    </label>
                    <input 
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full px-4 py-3 rounded-xl border
                               border-gray-300 focus:ring-2
                               focus:ring-blue-500 focus:border-blue-500
                               outline-none transition"
                    >
                </div>

                {{-- Register Button --}}
                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700
                           text-white py-3 rounded-xl font-semibold
                           transition">
                    Sign Up
                </button>

            </form>

            <div class="my-6 border-t border-gray-200"></div>

            <p class="text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" 
                   class="text-blue-600 font-medium hover:underline">
                    Log in
                </a>
            </p>

        </div>
    </div>

</div>

</body>
</html>