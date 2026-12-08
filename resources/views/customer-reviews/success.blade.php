<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Review submitted | Ocean Tour</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-[#f5f6f8] px-4 py-10 text-[#172b3d]">
    <main class="w-full max-w-lg rounded-3xl border border-slate-200 bg-white p-7 text-center shadow-[0_20px_70px_-40px_rgba(20,42,62,.4)] sm:p-10">
        <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-emerald-50 text-3xl text-emerald-700" aria-hidden="true">✓</div>
        <p class="mt-6 text-xs font-semibold uppercase tracking-[.22em] text-[#856b30]">Thank you</p>
        <h1 class="mt-3 text-2xl font-semibold">Your review is live.</h1>
        <p class="mt-3 text-sm leading-6 text-slate-600">Your experience{{ $tourName ? ' with '.$tourName : '' }} is now shared with future travelers. We appreciate you taking the time to help our community.</p>
        <a href="{{ route('home', ['locale' => 'en']) }}" class="mt-7 inline-flex rounded-xl bg-[#14283a] px-5 py-3 text-sm font-semibold text-white hover:bg-[#203b53]">Explore Ocean Tour</a>
    </main>
</body>
</html>
