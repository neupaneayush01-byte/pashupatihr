@php
    $heading = $heading ?? 'Notice';
    $title = $title ?? 'Request Unavailable';
    $message = $message ?? 'We could not complete your request right now. Please try again or return to the homepage.';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $title }} | Pashupati HR Solution Pvt. Ltd.</title>
    <link rel="icon" type="image/png" href="{{ asset('images/phr-logo-transparent.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen flex flex-col justify-between bg-slate-50 text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white py-4 px-6">
        <div class="mx-auto max-w-5xl flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/phr-logo-transparent.png') }}" alt="Pashupati HR Solution" class="h-10 w-auto">
            </a>
            <a href="{{ url('/contact') }}" class="text-xs sm:text-sm font-semibold text-emerald-700 hover:underline">Need Assistance?</a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-6">
        <div class="w-full max-w-xl rounded-3xl border border-slate-200 bg-white p-8 sm:p-10 text-center shadow-lg">
            <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-4 py-1 text-xs font-bold uppercase tracking-wider text-emerald-700">
                {{ $heading }}
            </span>

            <h1 class="mt-4 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $title }}</h1>

            <p class="mt-3 text-sm sm:text-base leading-relaxed text-slate-600">
                {{ $message }}
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ url('/') }}" class="rounded-full bg-[#006233] px-6 py-2.5 text-sm font-bold text-white shadow hover:opacity-90 transition">
                    Return to Home
                </a>
                <a href="{{ url('/track') }}" class="rounded-full border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Track Application
                </a>
                <a href="{{ url('/contact') }}" class="rounded-full border border-emerald-600 px-5 py-2.5 text-sm font-semibold text-emerald-700 hover:bg-emerald-50 transition">
                    Contact Support
                </a>
            </div>
        </div>
    </main>

    <footer class="border-t border-slate-200 bg-white py-4 px-6 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} Pashupati HR Solution Pvt. Ltd. All rights reserved. |
        Developed By <a href="https://ayushneupane13.com.np/" target="_blank" rel="noopener noreferrer" class="font-bold text-emerald-700 hover:underline">Ayush Neupane</a> CAO.
    </footer>
</body>
</html>
