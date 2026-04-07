<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify PIN</title>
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

            <h2 class="text-2xl font-semibold text-gray-800 mb-2 text-center">
                Check Your Email
            </h2>

            <p class="text-sm text-gray-500 text-center mb-6">
                Enter the 5 digit PIN sent to your email
            </p>

            <form method="POST" action="/verify-pin">
                @csrf

                <input type="text"
                       name="pin"
                       maxlength="5"
                       required
                       class="w-full text-center tracking-[10px] text-2xl
                              px-4 py-3 rounded-xl border border-gray-300
                              focus:ring-2 focus:ring-blue-500 outline-none">

                <button type="submit"
                        class="w-full mt-6 bg-blue-600 hover:bg-blue-700
                               text-white py-3 rounded-xl font-semibold">
                    Verify PIN
                </button>
            </form>

        </div>
    </div>

</div>

</body>
</html>