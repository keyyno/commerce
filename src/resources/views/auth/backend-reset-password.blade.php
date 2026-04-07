<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Backend - Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .strength-bar { transition: all 0.3s ease; }
    </style>
</head>
<body class="min-h-screen flex">

    <div class="hidden md:block md:w-1/2">
        <img src="{{ asset('img/road.jpg') }}" class="w-full h-screen object-cover">
    </div>

    <div class="w-full md:w-1/2 flex items-center justify-center bg-gradient-to-br from-blue-100 via-blue-50 to-yellow-100 p-8">
        <div class="w-full max-w-md">

            <div class="text-center mb-6">
                <img src="{{ asset('img/logo.png') }}" class="w-16 mx-auto mb-3" alt="Logo">
                <h1 class="text-lg tracking-widest font-semibold text-gray-800">TERRA TRAIL</h1>
                <hr class="mt-3 border-gray-300">
            </div>

            <div class="bg-white rounded-3xl shadow-[0_30px_60px_-15px_rgba(0,0,0,0.25)] px-8 py-8">

                {{-- Step Indicator --}}
                <div class="flex items-center justify-center gap-0 mb-6">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center text-xs font-bold shadow-md shadow-green-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="ml-1.5 text-xs font-medium text-green-600">Email</span>
                    </div>
                    <div class="w-8 h-0.5 bg-green-400 mx-1.5"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center text-xs font-bold shadow-md shadow-green-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="ml-1.5 text-xs font-medium text-green-600">PIN</span>
                    </div>
                    <div class="w-8 h-0.5 bg-green-400 mx-1.5"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-bold shadow-md shadow-blue-200">3</div>
                        <span class="ml-1.5 text-xs font-semibold text-blue-600">Reset</span>
                    </div>
                </div>

                <div class="text-center mb-5">
                    <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Set New Password</h2>
                    <p class="text-xs text-gray-500 mt-1">Create a strong password for your backend account.</p>
                </div>

                @if($errors->any())
                    <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center gap-2">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('backend.reset.password') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-600 mb-2">New Password</label>
                        <div class="relative">
                            <input type="password" name="password" id="newPassword" required minlength="6"
                                   placeholder="Min. 6 characters" oninput="checkStrength(this.value)"
                                   class="w-full px-4 py-3 pr-12 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none transition">
                            <button type="button" onclick="togglePass('newPassword')" class="absolute right-4 inset-y-0 flex items-center text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                        <div class="flex gap-1 mt-2">
                            <div id="str1" class="strength-bar h-1 flex-1 rounded-full bg-gray-200"></div>
                            <div id="str2" class="strength-bar h-1 flex-1 rounded-full bg-gray-200"></div>
                            <div id="str3" class="strength-bar h-1 flex-1 rounded-full bg-gray-200"></div>
                            <div id="str4" class="strength-bar h-1 flex-1 rounded-full bg-gray-200"></div>
                        </div>
                        <p id="strengthText" class="text-xs mt-1 text-gray-400"></p>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-600 mb-2">Confirm Password</label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="confirmPassword" required minlength="6"
                                   placeholder="Re-enter password" oninput="checkMatch()"
                                   class="w-full px-4 py-3 pr-12 rounded-xl border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none transition">
                            <button type="button" onclick="togglePass('confirmPassword')" class="absolute right-4 inset-y-0 flex items-center text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                        <p id="matchText" class="text-xs mt-1"></p>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-semibold transition shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Save New Password
                    </button>
                </form>

            </div>
        </div>
    </div>

<script>
function togglePass(id) { const i = document.getElementById(id); i.type = i.type === 'password' ? 'text' : 'password'; }

function checkStrength(pw) {
    let s = 0;
    if (pw.length >= 6) s++; if (pw.length >= 8) s++;
    if (/[A-Z]/.test(pw) && /[a-z]/.test(pw)) s++;
    if (/[0-9]/.test(pw) || /[^A-Za-z0-9]/.test(pw)) s++;
    const c = ['bg-red-400','bg-orange-400','bg-yellow-400','bg-green-500'];
    const t = ['Weak','Fair','Good','Strong'];
    const tc = ['text-red-500','text-orange-500','text-yellow-600','text-green-600'];
    for(let i=1;i<=4;i++) document.getElementById('str'+i).className = 'strength-bar h-1 flex-1 rounded-full '+(i<=s?c[s-1]:'bg-gray-200');
    const el = document.getElementById('strengthText');
    if(pw.length>0){el.textContent=t[s-1]||'Too short';el.className='text-xs mt-1 '+(tc[s-1]||'text-red-500');}else{el.textContent='';el.className='text-xs mt-1 text-gray-400';}
}

function checkMatch() {
    const pw = document.getElementById('newPassword').value, conf = document.getElementById('confirmPassword').value, el = document.getElementById('matchText');
    if(!conf.length){el.textContent='';return;}
    if(pw===conf){el.textContent='✓ Passwords match';el.className='text-xs mt-1 text-green-600';}
    else{el.textContent='✗ Passwords do not match';el.className='text-xs mt-1 text-red-500';}
}
</script>

</body>
</html>
