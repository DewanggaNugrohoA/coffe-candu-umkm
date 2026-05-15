<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk — Coffe Candu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Outfit:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#0a0705]"
      style="font-family: 'Outfit', sans-serif;">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside class="w-[240px] min-h-screen bg-[#0d0805] border-r border-amber-800/15 flex flex-col px-5 py-7">

            {{-- Brand --}}
            <div class="mb-8 pb-6 border-b border-amber-800/10">

                <div class="flex items-center gap-3">

                    {{-- Logo --}}
                    <img src="{{ asset('images/logo.png') }}"
                         alt="Logo Coffe Candu"
                         class="w-11 h-11 rounded-full object-cover border border-amber-500/20 shadow-lg shadow-amber-500/10">

                    {{-- Text --}}
                    <div>

                        <h1 class="text-lg font-bold text-amber-400"
                            style="font-family: 'Playfair Display', serif;">

                            <em class="italic">Coffe</em> Candu

                        </h1>

                        <span class="text-[9px] tracking-[0.18em] uppercase text-amber-900/60 font-light">

                            Admin Panel

                        </span>

                    </div>

                </div>

            </div>

            {{-- Nav --}}
            <nav class="flex flex-col gap-1 flex-1">

                <span class="text-[8px] tracking-[0.2em] uppercase text-amber-900/40 font-medium px-2.5 mb-1">

                    Menu

                </span>

                {{-- Dashboard --}}
                <a href="/admin/dashboard"
                   class="flex items-center gap-2.5 pl-3 py-2 rounded-sm text-xs text-stone-500 hover:text-amber-400/80 hover:bg-amber-500/5 border border-transparent hover:border-amber-800/20 tracking-wide transition-all duration-200">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-4 h-4 opacity-70 relative z-10"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>

                    </svg>

                    Dashboard

                </a>

                {{-- Produk --}}
                <a href="/admin/products"
                   class="flex items-center gap-2.5 pl-3 py-2 rounded-sm text-xs text-amber-400 bg-amber-500/8 border border-amber-700/20 tracking-wide transition-all duration-200">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-4 h-4 opacity-60 relative z-10"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>

                    </svg>

                    Kelola Produk

                </a>

                {{-- Galeri --}}
                <a href="/admin/galleries"
                   class="flex items-center gap-2.5 pl-3 py-2 rounded-sm text-xs text-stone-500 hover:text-amber-400/80 hover:bg-amber-500/5 border border-transparent hover:border-amber-800/20 tracking-wide transition-all duration-200">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-4 h-4 opacity-60 relative z-10"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M8 11l2.5 3 3.5-4.5L19 16"/>

                        <circle cx="8.5"
                                cy="8.5"
                                r="1"/>

                    </svg>

                    Kelola Galeri

                </a>

                {{-- Logout --}}
                <div class="mt-auto pt-6 border-t border-amber-800/10">

                    <form id="logout-form"
                          action="/admin/logout"
                          method="POST">

                        @csrf

                        <button type="button"
                                onclick="confirmLogout()"
                                class="flex items-center gap-2.5 pl-3 py-2 rounded-sm text-xs text-red-900/70 hover:text-red-500/80 hover:bg-red-500/5 border border-transparent hover:border-red-900/20 tracking-wide transition-all duration-200 w-full">

                            Logout

                        </button>

                    </form>

                </div>

            </nav>

        </aside>

        {{-- Main --}}
        <main class="flex-1 bg-[#0e0b08] p-10">

            {{-- Header --}}
            <div class="flex justify-between items-end mb-10">

                <div>

                    <div class="flex items-center gap-3 mb-3">

                        <span class="w-5 h-px bg-amber-500/50"></span>

                        <span class="text-amber-500 text-[9px] tracking-[0.22em] uppercase font-medium">

                            Admin

                        </span>

                    </div>

                    <h1 class="text-3xl font-bold text-stone-100"
                        style="font-family: 'Playfair Display', serif;">

                        Kelola <em class="italic text-amber-400">Produk</em>

                    </h1>

                </div>

                <a href="/admin/products/create"
                   class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-400 text-stone-900 text-xs font-medium tracking-widest uppercase px-5 py-3 transition-colors duration-200">

                    Tambah Produk

                </a>

            </div>

            {{-- Product Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                @foreach ($products as $product)

                    <div class="bg-[#18110A] border border-amber-800/15 rounded-lg overflow-hidden hover:-translate-y-1 hover:border-amber-600/40 transition-all duration-300">

                        {{-- Image --}}
                        <div class="w-full aspect-[5/4] bg-[#120d09] overflow-hidden">

                            <img src="{{ asset('storage/' . $product->gambar) }}"
                                 alt="{{ $product->nama_produk }}"
                                 class="w-full h-full object-cover hover:scale-105 transition-all duration-700">

                        </div>

                        {{-- Content --}}
                        <div class="px-5 pt-4 pb-5 border-t border-amber-800/8">

                            <h2 class="text-sm text-stone-200 font-normal truncate mb-1 tracking-wide"
                                style="font-family: 'Playfair Display', serif;">

                                {{ $product->nama_produk }}

                            </h2>

                            <div class="w-4 h-px bg-amber-500/30 mb-3"></div>

                            <p class="text-xs text-amber-400 font-medium mb-4 tracking-wide">

                                <span class="text-amber-800/70 font-light mr-0.5">

                                    Rp

                                </span>

                                {{ number_format($product->harga) }}

                            </p>

                            {{-- Action --}}
                            <div class="flex gap-2">

                                {{-- Edit --}}
                                <a href="/admin/products/{{ $product->id }}/edit"
                                   class="inline-flex items-center gap-1.5 bg-blue-500/10 border border-blue-500/20 hover:bg-blue-500/20 text-blue-400/80 text-xs px-3 py-1.5 tracking-wide transition-all duration-200">

                                    Edit

                                </a>

                                {{-- Delete --}}
                                <form action="/admin/products/{{ $product->id }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="button"
                                            onclick="confirmDelete(this.closest('form'))"
                                            class="inline-flex items-center gap-1.5 bg-red-500/10 border border-red-500/18 hover:bg-red-500/20 text-red-400/80 text-xs px-3 py-1.5 tracking-wide transition-all duration-200">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </main>

    </div>

    {{-- SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>

        function confirmDelete(form) {

            Swal.fire({
                title: 'Hapus Produk?',
                text: 'Produk yang dihapus tidak bisa dikembalikan.',
                icon: 'warning',
                background: '#18110A',
                color: '#e7e5e4',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#44403c',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                borderRadius: '14px'
            }).then((result) => {

                if (result.isConfirmed) {

                    form.submit();

                }

            });

        }

        function confirmLogout() {

            Swal.fire({
                title: 'Logout?',
                text: 'Apakah yakin ingin keluar dari admin panel?',
                icon: 'question',
                background: '#18110A',
                color: '#e7e5e4',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#44403c',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal',
                borderRadius: '14px'
            }).then((result) => {

                if (result.isConfirmed) {

                    document.getElementById('logout-form').submit();

                }

            });

        }

    </script>

</body>
</html>