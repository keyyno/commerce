<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Backend Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex">

    <!-- LEFT IMAGE -->
    <div class="hidden md:block md:w-1/2">
        <img 
            src="{{ asset('img/road.jpg') }}" 
            alt="Login Image"
            class="w-full h-screen object-cover"
        >
    </div>

    <!-- RIGHT PANEL -->
    <div class="w-full md:w-1/2 flex items-center justify-center bg-gradient-to-br from-blue-100 via-blue-50 to-yellow-100 p-8">

        <div class="w-full max-w-md">

            <!-- LOGO -->
            <div class="text-center mb-8">
                <img src="{{ asset('img/logo.png') }}" 
                     class="w-20 mx-auto mb-4" 
                     alt="Logo">

                <h1 class="text-2xl tracking-widest font-semibold text-gray-800">
                    TERRA TRAIL
                </h1>

                <hr class="mt-4 border-gray-300">
            </div>

            <!-- SUCCESS -->
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- ERROR -->
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- FORM -->
            <form method="POST" action="{{ route('backend.login') }}" class="space-y-5">
                @csrf

                <!-- EMAIL -->
                <div>
                    <label class="block text-sm text-gray-600 mb-1">
                        Your Gmail
                    </label>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white/70">
                </div>

                <!-- PASSWORD -->
                <div>
                    <label class="block text-sm text-gray-600 mb-1">
                        Password
                    </label>
                    <input type="password"
                           name="password"
                           required
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none bg-white/70">
                </div>

                <!-- ROLE SWITCH BUTTON -->
                <div>
                    <label class="block text-sm text-gray-600 mb-2">
                        Login As
                    </label>

                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="admin"
                                   class="hidden peer"
                                   {{ old('role') == 'admin' ? 'checked' : '' }}>

                            <div class="text-center py-2 rounded-xl border 
                                        border-gray-300 peer-checked:bg-blue-600 
                                        peer-checked:text-white 
                                        peer-checked:border-blue-600 
                                        transition">
                                Admin
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="staff"
                                   class="hidden peer"
                                   {{ old('role') == 'staff' ? 'checked' : '' }}>

                            <div class="text-center py-2 rounded-xl border 
                                        border-gray-300 peer-checked:bg-blue-600 
                                        peer-checked:text-white 
                                        peer-checked:border-blue-600 
                                        transition">
                                Staff
                            </div>
                        </label>
                    </div>
                </div>

                <!-- FORGOT PASSWORD -->
                <div class="text-right">
                    <a href="{{ route('backend.forgot.password') }}"
                       class="text-sm text-gray-600 hover:text-blue-600 transition">
                        Forgot Your Password?
                    </a>
                </div>

                <!-- LOGIN BUTTON -->
                <button type="submit"
                        class="w-full py-3 rounded-xl bg-blue-600 text-white font-semibold 
                               hover:bg-blue-700 transition shadow-md">
                    Log in
                </button>

                <hr class="mt-6 border-gray-300">

            </form>
        </div>
    </div>

</body>
</html>