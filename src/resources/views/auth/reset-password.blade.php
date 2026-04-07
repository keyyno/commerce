<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen w-screen overflow-hidden">

<div class="flex h-full">

    <div class="hidden md:block md:w-1/2">
        <img src="{{ asset('img/s.jpg') }}"
             class="h-full w-full object-cover">
    </div>

    <div class="w-full md:w-1/2 flex items-center justify-center
                bg-gradient-to-br from-slate-100 via-blue-100 to-amber-100">

        <div class="w-[420px] bg-white rounded-3xl shadow-xl px-10 py-10">

            <h2 class="text-2xl font-semibold text-gray-800 mb-6 text-center">
                Create New Password
            </h2>

            <form method="POST" action="/reset-password">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-2">
                        New Password
                    </label>
                    <input type="password"
                           name="password"
                           required
                           class="w-full px-4 py-3 rounded-xl border border-gray-300
                                  focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div class="mb-6">
                    <label class="block text-sm text-gray-600 mb-2">
                        Confirm Password
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           required
                           class="w-full px-4 py-3 rounded-xl border border-gray-300
                                  focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700
                               text-white py-3 rounded-xl font-semibold">
                    Save Password
                </button>
            </form>

        </div>
    </div>

</div>

</body>
</html>