<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Coffe Candu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Outfit:wght@300;400;500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0705] min-h-screen flex items-center justify-center px-6 py-16"
      style="font-family: 'Outfit', sans-serif;">

    <div class="w-full max-w-sm">

        {{-- Card Login --}}
        <div class="bg-[#18110A] border border-amber-800/20 rounded-lg overflow-hidden">

            {{-- Accent bar atas --}}
            <div class="h-px bg-gradient-to-r from-transparent via-amber-600/60 to-transparent"></div>

            {{-- Header / Brand --}}
            <div class="px-8 pt-10 pb-7 border-b border-amber-800/10 text-center">

                <h1 class="text-3xl font-bold text-amber-400 mb-1" style="font-family: 'Playfair Display', serif;">
                    <em class="italic">Coffe</em> Candu
                </h1>

                <p class="text-[10px] tracking-[0.2em] uppercase text-amber-800/60 font-light mb-4">
                    Admin Dashboard
                </p>

                {{-- Ornamen pemisah --}}
                <div class="flex items-center justify-center gap-2">
                    <span class="w-6 h-px bg-amber-700/30"></span>
                    <span class="w-1 h-1 rounded-full bg-amber-700/40"></span>
                    <span class="w-6 h-px bg-amber-700/30"></span>
                </div>

            </div>

            {{-- Form --}}
            <form action="/admin/login" method="POST" class="px-8 py-8 flex flex-col gap-5">

                @csrf

                {{-- Email --}}
                <div class="flex flex-col gap-2">
                    <label class="text-[10px] tracking-[0.15em] uppercase text-amber-800/80 font-medium">
                        Email
                    </label>
                    <input type="email"
                           name="email"
                           placeholder="admin@coffecandu.id"
                           class="bg-[#0e0b08] border border-amber-800/25 focus:border-amber-600/50 rounded-sm px-4 py-3 text-sm text-stone-200 placeholder-stone-800 outline-none transition-colors duration-200 font-light">
                </div>

                {{-- Password --}}
                <div class="flex flex-col gap-2">
                    <label class="text-[10px] tracking-[0.15em] uppercase text-amber-800/80 font-medium">
                        Password
                    </label>
                    <input type="password"
                           name="password"
                           placeholder="••••••••"
                           class="bg-[#0e0b08] border border-amber-800/25 focus:border-amber-600/50 rounded-sm px-4 py-3 text-sm text-stone-200 placeholder-stone-600 outline-none transition-colors duration-200 font-light tracking-widest">
                </div>

                <div class="h-px bg-amber-800/10 my-1"></div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-400 text-stone-900 text-xs font-medium tracking-widest uppercase py-3.5 transition-colors duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                    </svg>
                    Masuk ke Dashboard
                </button>

            </form>

            {{-- Footer --}}
            <div class="text-center pb-6 px-8">
                <p class="text-[10px] text-amber-900/40 tracking-widest">
                    © 2024 Coffe Candu · Admin Access Only
                </p>
            </div>

        </div>

    </div>

</body>
</html>