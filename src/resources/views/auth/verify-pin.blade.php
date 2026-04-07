<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify PIN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .pin-input {
            width: 56px;
            height: 64px;
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            border: 2px solid #e5e7eb;
            border-radius: 16px;
            outline: none;
            transition: all 0.2s;
            caret-color: #2563eb;
        }
        .pin-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }
        .pin-input.filled {
            border-color: #2563eb;
            background: #eff6ff;
        }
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
                {{-- Step 2 - Active --}}
                <div class="flex items-center">
                    <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-bold shadow-md shadow-blue-200">
                        2
                    </div>
                    <span class="ml-2 text-sm font-semibold text-blue-600">PIN</span>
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
                <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Enter PIN Code
                </h2>
                <p class="text-sm text-gray-500 mt-2">
                    We've sent a 5-digit PIN to your email.<br>
                    Enter it below to continue.
                </p>
            </div>

            {{-- Error --}}
            @if($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="/verify-pin" id="pinForm">
                @csrf

                {{-- Hidden full pin field --}}
                <input type="hidden" name="pin" id="fullPin">

                {{-- 5 individual PIN boxes --}}
                <div class="flex justify-center gap-3 mb-6">
                    <input type="text" maxlength="1" class="pin-input" data-index="0" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                    <input type="text" maxlength="1" class="pin-input" data-index="1" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                    <input type="text" maxlength="1" class="pin-input" data-index="2" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                    <input type="text" maxlength="1" class="pin-input" data-index="3" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                    <input type="text" maxlength="1" class="pin-input" data-index="4" inputmode="numeric" pattern="[0-9]" autocomplete="off">
                </div>

                <button type="submit" id="verifyBtn"
                        class="w-full bg-blue-600 hover:bg-blue-700
                               text-white py-3 rounded-xl font-semibold
                               transition shadow-md hover:shadow-lg hover:shadow-blue-200
                               disabled:opacity-50 disabled:cursor-not-allowed
                               flex items-center justify-center gap-2" disabled>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Verify PIN
                </button>
            </form>

            {{-- Info --}}
            <div class="mt-5 bg-blue-50 border border-blue-200 rounded-xl p-3 text-sm text-blue-700 flex items-start gap-2">
                <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>PIN berlaku selama <strong>10 menit</strong>. Cek folder spam jika tidak menerima email.</span>
            </div>

            {{-- Back --}}
            <div class="mt-5 text-center">
                <a href="{{ route('forgot.password') }}" class="text-sm text-gray-500 hover:text-blue-600 transition inline-flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kirim ulang PIN
                </a>
            </div>

        </div>
    </div>

</div>

<script>
const inputs = document.querySelectorAll('.pin-input');
const fullPin = document.getElementById('fullPin');
const verifyBtn = document.getElementById('verifyBtn');

inputs.forEach((input, i) => {
    input.addEventListener('input', (e) => {
        const val = e.target.value.replace(/[^0-9]/g, '');
        e.target.value = val;

        if (val) {
            e.target.classList.add('filled');
            // Move to next
            if (i < inputs.length - 1) {
                inputs[i + 1].focus();
            }
        } else {
            e.target.classList.remove('filled');
        }
        updatePin();
    });

    input.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && !e.target.value && i > 0) {
            inputs[i - 1].focus();
            inputs[i - 1].value = '';
            inputs[i - 1].classList.remove('filled');
            updatePin();
        }
    });

    // Paste support
    input.addEventListener('paste', (e) => {
        e.preventDefault();
        const pasteData = e.clipboardData.getData('text').replace(/[^0-9]/g, '').slice(0, 5);
        pasteData.split('').forEach((char, idx) => {
            if (inputs[idx]) {
                inputs[idx].value = char;
                inputs[idx].classList.add('filled');
            }
        });
        if (inputs[Math.min(pasteData.length, 4)]) {
            inputs[Math.min(pasteData.length, 4)].focus();
        }
        updatePin();
    });
});

function updatePin() {
    let pin = '';
    inputs.forEach(inp => pin += inp.value);
    fullPin.value = pin;
    verifyBtn.disabled = pin.length !== 5;
}

// Auto focus first input
inputs[0].focus();
</script>

</body>
</html>