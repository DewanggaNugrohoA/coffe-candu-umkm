<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri — Coffe Candu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Outfit:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0e0b08]"
      style="font-family: 'Outfit', sans-serif;">

    {{-- Navbar --}}
    <nav class="bg-[#0a0705]/97 border-b border-amber-800/20 sticky top-0 z-50">

        <div class="container mx-auto px-10 py-5 flex justify-between items-center">

            {{-- Brand --}}
            <div class="flex items-center gap-3">

                {{-- Logo --}}
                <img src="{{ asset('images/logo.png') }}"
                     alt="Logo Coffe Candu"
                     class="w-12 h-12 rounded-full object-cover overflow-hidden border border-amber-500/20 shadow-lg shadow-amber-500/10">

                {{-- Text --}}
                <div>

                    <h1 class="text-xl font-bold text-amber-400 tracking-wide"
                        style="font-family: 'Playfair Display', serif;">

                        Coffe Candu

                    </h1>

                    <span class="text-[10px] text-amber-700/60 tracking-[0.2em] uppercase font-light">

                        est. 2024

                    </span>

                </div>

            </div>

            {{-- Menu --}}
            <div class="flex gap-8">

                <a href="/"
                   class="text-stone-400 hover:text-amber-400 text-xs tracking-widest uppercase transition-colors duration-200 pb-1 border-b border-transparent hover:border-amber-400">

                    Home

                </a>

                <a href="/produk"
                   class="text-stone-400 hover:text-amber-400 text-xs tracking-widest uppercase transition-colors duration-200 pb-1 border-b border-transparent hover:border-amber-400">

                    Produk

                </a>

                <a href="/galeri"
                   class="text-amber-400 text-xs tracking-widest uppercase pb-1 border-b border-amber-400">

                    Galeri

                </a>

            </div>

        </div>

    </nav>

    {{-- Main Content --}}
    <div class="container mx-auto py-16 px-6">

        {{-- Header --}}
        <div class="text-center mb-14">

            <div class="flex items-center justify-center gap-3 mb-4">

                <span class="w-7 h-px bg-amber-500/50"></span>

                <span class="text-amber-500 text-[10px] tracking-[0.25em] uppercase font-medium">

                    Momen Terbaik

                </span>

                <span class="w-7 h-px bg-amber-500/50"></span>

            </div>

            <h1 class="text-4xl md:text-5xl font-bold text-stone-100 leading-tight"
                style="font-family: 'Playfair Display', serif;">

                Galeri <em class="italic text-amber-400">Coffe Candu</em>

            </h1>

        </div>

        {{-- Gallery Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            @foreach ($galleries as $gallery)

                {{-- Card --}}
                <div class="bg-[#18110A] border border-amber-800/15 rounded-xl overflow-hidden hover:-translate-y-1 hover:border-amber-600/40 transition-all duration-300">

                    {{-- Image --}}
                    <div class="w-full aspect-[5/4] bg-[#120d09] overflow-hidden">

                        <img src="{{ asset('storage/' . $gallery->gambar) }}"
                             alt="{{ $gallery->judul }}"
                             class="w-full h-full object-cover object-center hover:scale-105 transition-all duration-700">

                    </div>

                    {{-- Content --}}
                    <div class="px-5 py-4 border-t border-amber-800/10">

                        <h2 class="text-base text-center text-stone-200 font-normal tracking-wide"
                            style="font-family: 'Playfair Display', serif;">

                            {{ $gallery->judul }}

                        </h2>

                        <div class="w-6 h-px bg-amber-500/40 mx-auto mt-2"></div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

    @include('components.footer')

</body>
</html>