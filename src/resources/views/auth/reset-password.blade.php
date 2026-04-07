<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .strength-bar { transition: all 0.3s ease; }
    </style>
</head>
<body class="h-screen w-screen overflow-hidden">

<div class="flex h-full">

    <div class="hidden md:block md:w-1/2">
        <img src="{{ asset('img/s.jpg') }}"
             class="h-full w-full object-cover">
    </div>

    <div class="w-full md:w-1/2 flex items-center justify-center
                bg-gradient-to-br from-slate-100 via-blue-100 to-amber-100">

        <div class="w-[440px] bg-white rounded-3xl shadow-[0_30px_60px_-15px_rgba(0,0,0,0.25)] px-10 py-10">

            {{-- Step Indicator --}}
            <div class="flex items-center justify-center gap-0 mb-8">
                {{-- Step 1 - Done --}}
                <div class="flex items-center">
                    <div class="w-9 h-9 rounded-full bg-green-500 text-white flex items-center justify-center text-sm font-bold shadow-md shadow-green-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="ml-2 text-sm font-medium text-green-600">Email</span>
                </div>
                <div class="w-10 h-0.5 bg-green-400 mx-2"></div>
                {{-- Step 2 - Done --}}
                <div class="flex items-center">
                    <div class="w-9 h-9 rounded-full bg-green-500 text-white flex items-center justify-center text-sm font-bold shadow-md shadow-green-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <span class="ml-2 text-sm font-medium text-green-600">PIN</span>
                </div>
                <div class="w-10 h-0.5 bg-green-400 mx-2"></div>
                {{-- Step 3 - Active --}}
                <div class="flex items-center">
                    <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-bold shadow-md shadow-blue-200">
                        3
                    </div>
                    <span class="ml-2 text-sm font-semibold text-blue-600">Reset</span>
                </div>
            </div>

            {{-- Header --}}
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Set New Password
                </h2>
                <p class="text-sm text-gray-500 mt-2">
                    Almost done! Create your new password below.
                </p>
            </div>

            {{-- Error --}}
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/reset-password">
                @csrf

                {{-- New Password --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-600 mb-2">
                        New Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input type="password"
                               name="password"
                               id="newPassword"
                               required
                               minlength="6"
                               placeholder="Minimum 6 characters"
                               oninput="checkStrength(this.value)"
                               class="w-full pl-12 pr-12 py-3 rounded-xl border border-gray-300
                                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        <button type="button" onclick="togglePass('newPassword')" class="absolute right-4 inset-y-0 flex items-center text-gray-400 hover:text-gray-600 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    {{-- Strength indicator --}}
                    <div class="flex gap-1 mt-2">
                        <div id="str1" class="strength-bar h-1 flex-1 rounded-full bg-gray-200"></div>
                        <div id="str2" class="strength-bar h-1 flex-1 rounded-full bg-gray-200"></div>
                        <div id="str3" class="strength-bar h-1 flex-1 rounded-full bg-gray-200"></div>
                        <div id="str4" class="strength-bar h-1 flex-1 rounded-full bg-gray-200"></div>
                    </div>
                    <p id="strengthText" class="text-xs mt-1 text-gray-400"></p>
                </div>

                {{-- Confirm Password --}}
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-600 mb-2">
                        Confirm Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <input type="password"
                               name="password_confirmation"
                               id="confirmPassword"
                               required
                               minlength="6"
                               placeholder="Re-enter your password"
                               oninput="checkMatch()"
                               class="w-full pl-12 pr-12 py-3 rounded-xl border border-gray-300
                                      focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        <button type="button" onclick="togglePass('confirmPassword')" class="absolute right-4 inset-y-0 flex items-center text-gray-400 hover:text-gray-600 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    <p id="matchText" class="text-xs mt-1"></p>
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700
                               text-white py-3 rounded-xl font-semibold
                               transition shadow-md hover:shadow-lg hover:shadow-blue-200
                               flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save New Password
                </button>
            </form>

        </div>
    </div>

</div>

<script>
function togglePass(id) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}

function checkStrength(password) {
    let score = 0;
    if (password.length >= 6) score++;
    if (password.length >= 8) score++;
    if (/[A-Z]/.test(password) && /[a-z]/.test(password)) score++;
    if (/[0-9]/.test(password) || /[^A-Za-z0-9]/.test(password)) score++;

    const colors = ['bg-red-400', 'bg-orange-400', 'bg-yellow-400', 'bg-green-500'];
    const texts = ['Weak', 'Fair', 'Good', 'Strong'];
    const textColors = ['text-red-500', 'text-orange-500', 'text-yellow-600', 'text-green-600'];

    for(let i = 1; i <= 4; i++) {
        const bar = document.getElementById('str' + i);
        bar.className = 'strength-bar h-1 flex-1 rounded-full ' + (i <= score ? colors[score-1] : 'bg-gray-200');
    }

    const textEl = document.getElementById('strengthText');
    if (password.length > 0) {
        textEl.textContent = texts[score-1] || 'Too short';
        textEl.className = 'text-xs mt-1 ' + (textColors[score-1] || 'text-red-500');
    } else {
        textEl.textContent = '';
        textEl.className = 'text-xs mt-1 text-gray-400';
    }
}

function checkMatch() {
    const pw = document.getElementById('newPassword').value;
    const conf = document.getElementById('confirmPassword').value;
    const el = document.getElementById('matchText');

    if (conf.length === 0) {
        el.textContent = '';
        return;
    }

    if (pw === conf) {
        el.textContent = '✓ Passwords match';
        el.className = 'text-xs mt-1 text-green-600';
    } else {
        el.textContent = '✗ Passwords do not match';
        el.className = 'text-xs mt-1 text-red-500';
    }
}
</script>

</body>
</html>