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

<body class="bg-[#0a0705] min-h-screen flex items-center justify-center px-6"
      style="font-family: 'Outfit', sans-serif;">

    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="text-center mb-10">

            <h1 class="text-5xl font-bold text-amber-400"
                style="font-family: 'Playfair Display', serif;">

                <em class="italic">Coffe</em> Candu

            </h1>

            <p class="text-[10px] tracking-[0.35em] uppercase text-amber-900/60 mt-4">

                Admin Panel

            </p>

        </div>

        {{-- Card --}}
        <div class="bg-[#18110A] border border-amber-800/15 rounded-2xl p-8 shadow-2xl">

            {{-- Header --}}
            <div class="mb-8">

                <div class="flex items-center gap-3 mb-3">

                    <span class="w-5 h-px bg-amber-500/50"></span>

                    <span class="text-amber-500 text-[9px] tracking-[0.22em] uppercase font-medium">

                        Authentication

                    </span>

                </div>

                <h2 class="text-3xl font-bold text-stone-100"
                    style="font-family: 'Playfair Display', serif;">

                    Login <em class="italic text-amber-400">Admin</em>

                </h2>

            </div>

            {{-- Error --}}
            @if ($errors->any())

                <div class="bg-red-500/10 border border-red-500/20 text-red-400 text-xs px-4 py-3 rounded-lg mb-6">

                    {{ $errors->first() }}

                </div>

            @endif

            {{-- Form --}}
            <form action="/admin/login" method="POST">

                @csrf

                {{-- Email --}}
                <div class="mb-5">

                    <label class="block text-stone-400 text-xs tracking-wide mb-2">

                        Email

                    </label>

                    <input type="email"
                           name="email"
                           required
                           class="w-full bg-[#0f0a07] border border-amber-800/15 focus:border-amber-500/40 text-stone-200 px-4 py-3 rounded-lg outline-none transition-all duration-200">

                </div>

                {{-- Password --}}
                <div class="mb-7">

                    <label class="block text-stone-400 text-xs tracking-wide mb-2">

                        Password

                    </label>

                    <input type="password"
                           name="password"
                           required
                           class="w-full bg-[#0f0a07] border border-amber-800/15 focus:border-amber-500/40 text-stone-200 px-4 py-3 rounded-lg outline-none transition-all duration-200">

                </div>

                {{-- Button --}}
                <button type="submit"
                        class="w-full bg-amber-500 hover:bg-amber-400 text-black text-xs tracking-[0.25em] uppercase font-medium py-3 rounded-lg transition-all duration-200">

                    Login

                </button>

            </form>

        </div>

    </div>

</body>
</html>