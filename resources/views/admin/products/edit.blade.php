<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk — Coffe Candu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Outfit:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0a0705] min-h-screen flex items-center justify-center px-6 py-16"
      style="font-family: 'Outfit', sans-serif;">

    <div class="w-full max-w-2xl">

        {{-- Back --}}
        <div class="mb-5">

            <a href="/admin/products"
               class="inline-flex items-center gap-2 text-amber-400 hover:text-amber-300 text-xs tracking-[0.2em] uppercase transition-all duration-200">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 h-4"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.5">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M15.75 19.5L8.25 12l7.5-7.5"/>

                </svg>

                Kembali ke Produk

            </a>

        </div>

        {{-- Header --}}
        <div class="mb-8">

            <div class="flex items-center gap-3 mb-3">

                <span class="w-5 h-px bg-amber-500/50"></span>

                <span class="text-amber-500 text-[9px] tracking-[0.22em] uppercase font-medium">

                    Admin

                </span>

            </div>

            <h1 class="text-4xl font-bold text-stone-100"
                style="font-family: 'Playfair Display', serif;">

                Edit <em class="italic text-amber-400">Produk</em>

            </h1>

        </div>

        {{-- Card --}}
        <div class="bg-[#18110A] border border-amber-800/15 rounded-2xl p-8 shadow-2xl">

            <form action="/admin/products/{{ $product->id }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- Nama Produk --}}
                <div class="mb-6">

                    <label class="block text-stone-400 text-xs tracking-wide mb-2">

                        Nama Produk

                    </label>

                    <input type="text"
                           name="nama_produk"
                           value="{{ $product->nama_produk }}"
                           required
                           class="w-full bg-[#0f0a07] border border-amber-800/15 focus:border-amber-500/40 text-stone-200 px-4 py-3 rounded-lg outline-none transition-all duration-200">

                </div>

                {{-- Harga --}}
                <div class="mb-6">

                    <label class="block text-stone-400 text-xs tracking-wide mb-2">

                        Harga

                    </label>

                    <input type="number"
                           name="harga"
                           value="{{ $product->harga }}"
                           min="0"
                           required
                           class="w-full bg-[#0f0a07] border border-amber-800/15 focus:border-amber-500/40 text-stone-200 px-4 py-3 rounded-lg outline-none transition-all duration-200">

                </div>

                {{-- Deskripsi --}}
                <div class="mb-6">

                    <label class="block text-stone-400 text-xs tracking-wide mb-2">

                        Deskripsi

                    </label>

                    <textarea name="deskripsi"
                              rows="5"
                              required
                              class="w-full bg-[#0f0a07] border border-amber-800/15 focus:border-amber-500/40 text-stone-200 px-4 py-3 rounded-lg outline-none transition-all duration-200 resize-none">{{ $product->deskripsi }}</textarea>

                </div>

                {{-- Preview --}}
                <div class="mb-6">

                    <label class="block text-stone-400 text-xs tracking-wide mb-3">

                        Gambar Saat Ini

                    </label>

                    <div class="w-full aspect-[5/4] bg-[#120d09] rounded-xl overflow-hidden border border-amber-800/10">

                        <img src="{{ asset('storage/' . $product->gambar) }}"
                             alt="{{ $product->nama_produk }}"
                             class="w-full h-full object-cover">

                    </div>

                </div>

                {{-- Upload --}}
                <div class="mb-8">

                    <label class="block text-stone-400 text-xs tracking-wide mb-2">

                        Upload Gambar Baru

                    </label>

                    <input type="file"
                           name="gambar"
                           class="w-full bg-[#0f0a07] border border-amber-800/15 focus:border-amber-500/40 text-stone-400 px-4 py-3 rounded-lg outline-none transition-all duration-200">

                </div>

                {{-- Button --}}
                <div class="flex gap-3">

                    <a href="/admin/products"
                       class="flex-1 text-center border border-amber-800/20 hover:border-amber-500/30 text-stone-400 hover:text-amber-400 py-3 rounded-lg text-xs tracking-[0.25em] uppercase transition-all duration-200">

                        Batal

                    </a>

                    <button type="submit"
                            class="flex-1 bg-amber-500 hover:bg-amber-400 text-black text-xs tracking-[0.25em] uppercase font-medium py-3 rounded-lg transition-all duration-200">

                        Update

                    </button>

                </div>

            </form>

        </div>

    </div>

</body>
</html>