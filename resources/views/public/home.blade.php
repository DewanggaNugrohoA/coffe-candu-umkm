<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffe Candu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Outfit:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0a0705]">

    {{-- Navbar --}}
    <nav class="bg-[#0a0705]/95 border-b border-amber-800/20 sticky top-0 z-50">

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

                    <span class="text-[10px] text-amber-700/70 tracking-[0.2em] uppercase font-light"
                          style="font-family: 'Outfit', sans-serif;">

                        est. 2024

                    </span>

                </div>

            </div>

            {{-- Menu --}}
            <div class="flex gap-8 font-light"
                 style="font-family: 'Outfit', sans-serif;">

                <a href="/"
                   class="text-amber-400 text-xs tracking-widest uppercase border-b border-amber-400 pb-1">

                    Home

                </a>

                <a href="/produk"
                   class="text-stone-400 hover:text-amber-400 text-xs tracking-widest uppercase transition-colors duration-200 pb-1 border-b border-transparent hover:border-amber-400">

                    Produk

                </a>

                <a href="/galeri"
                   class="text-stone-400 hover:text-amber-400 text-xs tracking-widest uppercase transition-colors duration-200 pb-1 border-b border-transparent hover:border-amber-400">

                    Galeri

                </a>

            </div>

        </div>

    </nav>

    {{-- Hero Section --}}
    <section class="min-h-screen flex items-center justify-center bg-cover bg-center relative"
             style="background-image: url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=1400');">

        {{-- Overlay --}}
        <div class="absolute inset-0 bg-[#0a0705]/65"></div>

        <div class="relative z-10 text-center px-6 max-w-2xl mx-auto">

            {{-- Eyebrow --}}
            <div class="flex items-center justify-center gap-3 mb-6">

                <span class="w-8 h-px bg-amber-500/60"></span>

                <span class="text-amber-500 text-[10px] tracking-[0.25em] uppercase font-medium"
                      style="font-family: 'Outfit', sans-serif;">

                    Specialty Coffee

                </span>

                <span class="w-8 h-px bg-amber-500/60"></span>

            </div>

            {{-- Title --}}
            <h1 class="text-5xl md:text-6xl font-bold text-stone-100 mb-4 leading-tight"
                style="font-family: 'Playfair Display', serif;">

                Selamat Datang di<br>

                <em class="text-amber-400 italic">

                    Coffe Candu

                </em>

            </h1>

            {{-- Subtitle --}}
            <p class="text-base text-stone-400 mb-10 font-light leading-relaxed tracking-wide"
               style="font-family: 'Outfit', sans-serif;">

                Tempat nongkrong dan menikmati kopi terbaik.

            </p>

            {{-- CTA Buttons --}}
            <div class="flex gap-4 justify-center flex-wrap">

                <a href="/produk"
                   class="bg-amber-500 hover:bg-amber-400 text-stone-900 px-8 py-3.5 text-xs font-medium tracking-widest uppercase transition-all duration-200 hover:-translate-y-0.5"
                   style="font-family: 'Outfit', sans-serif;">

                    Lihat Produk

                </a>

                <a href="/galeri"
                   class="border border-stone-400/40 hover:border-amber-500/60 hover:bg-amber-500/10 text-stone-200 px-8 py-3.5 text-xs font-light tracking-widest uppercase transition-all duration-200"
                   style="font-family: 'Outfit', sans-serif;">

                    Galeri

                </a>

            </div>

        </div>

    </section>

    {{-- Profil Singkat --}}
    <section class="py-24 bg-[#0e0b08]">

        <div class="container mx-auto px-6 max-w-5xl">

            {{-- Header --}}
            <div class="text-center mb-14">

                <div class="flex items-center justify-center gap-3 mb-4">

                    <span class="w-7 h-px bg-amber-500/50"></span>

                    <span class="text-amber-500 text-[10px] tracking-[0.25em] uppercase font-medium">

                        Tentang Kami

                    </span>

                    <span class="w-7 h-px bg-amber-500/50"></span>

                </div>

                <h2 class="text-4xl md:text-5xl font-bold text-stone-100"
                    style="font-family: 'Playfair Display', serif;">

                    Profil <em class="italic text-amber-400">Coffe Candu</em>

                </h2>

            </div>

            {{-- Card --}}
            <div class="bg-[#18110A] border border-amber-800/15 rounded-2xl p-8 md:p-12">

                <p class="text-stone-400 leading-relaxed text-base mb-10">

                    Kopi Candu merupakan UMKM di bidang kuliner yang menjual berbagai minuman kopi dan non-kopi menggunakan konsep gerobak sederhana dengan harga terjangkau. Coffe Candu hadir sebagai tempat santai untuk menikmati minuman berkualitas dengan suasana hangat dan nyaman bagi semua kalangan.

                </p>

                {{-- Info Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>

                        <h3 class="text-amber-400 text-xs tracking-[0.2em] uppercase mb-2">
                            Nama UMKM
                        </h3>

                        <p class="text-stone-200">
                            Kopi Candu
                        </p>

                    </div>

                    <div>

                        <h3 class="text-amber-400 text-xs tracking-[0.2em] uppercase mb-2">
                            Pemilik
                        </h3>

                        <p class="text-stone-200">
                            Khairul Muslim
                        </p>

                    </div>

                    <div>

                        <h3 class="text-amber-400 text-xs tracking-[0.2em] uppercase mb-2">
                            Jenis Usaha
                        </h3>

                        <p class="text-stone-200">
                            Usaha Minuman
                        </p>

                    </div>

                    <div>

                        <h3 class="text-amber-400 text-xs tracking-[0.2em] uppercase mb-2">
                            Produk
                        </h3>

                        <p class="text-stone-200">
                            Kopi dan Non-Kopi
                        </p>

                    </div>

                    <div>

                        <h3 class="text-amber-400 text-xs tracking-[0.2em] uppercase mb-2">
                            Alamat
                        </h3>

                        <p class="text-stone-200">
                            Jl WR Supratman, Kandang Limun, Kec. Muara Bangka Hulu, Kota Bengkulu, Bengkulu
                        </p>

                    </div>

                    <div>

                        <h3 class="text-amber-400 text-xs tracking-[0.2em] uppercase mb-2">
                            Kontak
                        </h3>

                        <p class="text-stone-200">
                            +62 852-8265-1008
                        </p>

                    </div>

                    <div>

                        <h3 class="text-amber-400 text-xs tracking-[0.2em] uppercase mb-2">
                            Instagram
                        </h3>

                        <p class="text-stone-200">
                            @kopi_candu_bkl
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    @include('components.footer')

</body>
</html>