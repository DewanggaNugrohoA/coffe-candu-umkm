<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->nama_produk }} — Coffe Candu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Outfit:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0e0b08] min-h-screen flex items-center"
      style="font-family: 'Outfit', sans-serif;">

    <div class="container mx-auto py-16 px-6">

        <div class="grid md:grid-cols-2 border border-amber-800/20 rounded-lg overflow-hidden max-w-5xl mx-auto">

            {{-- Gambar --}}
            <div class="relative">

                <img src="{{ asset('storage/' . $product->gambar) }}"
                     alt="{{ $product->nama_produk }}"
                     class="w-full h-full object-cover min-h-[420px]">

                {{-- Overlay --}}
                <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#0e0b08]/60 to-transparent"></div>

            </div>

            {{-- Konten --}}
            <div class="bg-[#18110A] border-l border-amber-800/15 px-10 py-12 flex flex-col justify-center">

                {{-- Eyebrow --}}
                <div class="flex items-center gap-3 mb-5">

                    <span class="w-5 h-px bg-amber-500/50"></span>

                    <span class="text-amber-500 text-[9px] tracking-[0.22em] uppercase font-medium">

                        Produk Kami

                    </span>

                </div>

                {{-- Nama Produk --}}
                <h1 class="text-3xl md:text-4xl font-bold text-stone-100 leading-tight mb-3"
                    style="font-family: 'Playfair Display', serif;">

                    {{ $product->nama_produk }}

                </h1>

                <div class="w-7 h-px bg-amber-500/35 mb-5"></div>

                {{-- Harga --}}
                <p class="text-amber-400 font-medium text-2xl mb-6 tracking-wide">

                    <span class="text-amber-700/70 font-light text-sm mr-1">

                        Rp

                    </span>

                    {{ number_format($product->harga) }}

                </p>

                {{-- Deskripsi --}}
                <p class="text-stone-400 font-light leading-relaxed text-sm mb-10 border-l-2 border-amber-700/25 pl-4">

                    {{ $product->deskripsi }}

                </p>

                {{-- Button --}}
                <div class="flex flex-wrap gap-4">

                    {{-- Kembali --}}
                    <a href="/produk"
                       class="inline-flex items-center gap-2 border border-amber-700/40 hover:border-amber-500 hover:bg-amber-500/10 text-amber-400 text-xs tracking-widest uppercase px-5 py-3 transition-all duration-200">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-3.5 h-3.5"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.5">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M7 16l-4-4m0 0l4-4m-4 4h18"/>

                        </svg>

                        Kembali

                    </a>

                    {{-- Pesan WA --}}
                    <a href="https://wa.me/6285282651008?text=Halo%20Kopi%20Candu,%20saya%20ingin%20memesan%20produk%20{{ urlencode($product->nama_produk) }}"
                       target="_blank"
                       class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-400 text-white text-xs tracking-widest uppercase px-5 py-3 transition-all duration-200">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-4 h-4"
                             fill="currentColor"
                             viewBox="0 0 24 24">

                            <path d="M20.52 3.48A11.86 11.86 0 0012.04 0C5.4 0 .02 5.37 0 12c0 2.12.56 4.2 1.62 6.03L0 24l6.13-1.6A11.94 11.94 0 0012.04 24h.01c6.63 0 12-5.38 12-12 0-3.2-1.25-6.2-3.53-8.52zM12.05 21.8a9.8 9.8 0 01-5-1.37l-.36-.22-3.64.95.97-3.55-.24-.37a9.78 9.78 0 01-1.52-5.24c0-5.42 4.4-9.82 9.82-9.82a9.76 9.76 0 016.95 2.88 9.75 9.75 0 012.87 6.94c0 5.42-4.4 9.82-9.81 9.82zm5.38-7.35c-.3-.15-1.77-.87-2.05-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.95 1.17-.17.2-.35.22-.65.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.47-1.75-1.65-2.05-.17-.3-.02-.46.13-.6.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.48-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.05 1.02-1.05 2.5 0 1.47 1.08 2.9 1.23 3.1.15.2 2.12 3.23 5.13 4.52.72.3 1.28.48 1.72.62.72.23 1.38.2 1.9.12.58-.08 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/>

                        </svg>

                        Pesan via WhatsApp

                    </a>

                </div>

            </div>

        </div>

    </div>

    @include('components.footer')

</body>
</html>