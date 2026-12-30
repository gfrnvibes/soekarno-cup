@php
    $gambar = $record ? ($record->getFirstMedia('foto') ?? $record->getFirstMedia('foto_formal')) : null;
@endphp
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Akreditasi ID Card — {{ $site->site_name }}</title>
    <link rel="icon" href="{{ $site->favicon_url }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100 font-sans antialiased flex flex-col selection:bg-red-600 selection:text-white">

    <div class="h-1 w-full bg-gradient-to-r from-red-700 via-red-500 to-amber-400"></div>

    <header class="border-b border-white/10">
        <div class="max-w-5xl mx-auto px-4 h-18 flex items-center justify-between">
            <a href="{{ url('/') }}">
                <img src="{{ $site->logo_light_url }}" alt="{{ $site->site_name }}" class="h-9 w-auto">
            </a>
            <span class="text-[11px] font-extrabold uppercase tracking-[0.2em] text-zinc-400">
                Verifikasi QR Akreditasi
            </span>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md relative">
            <div class="absolute -top-2.5 -left-2.5 w-8 h-8 border-t-4 border-l-4 {{ $isValid ? 'border-emerald-500' : 'border-red-500' }}"></div>
            <div class="absolute -bottom-2.5 -right-2.5 w-8 h-8 border-b-4 border-r-4 {{ $isValid ? 'border-emerald-500' : 'border-red-500' }}"></div>

            <div class="bg-zinc-900 border {{ $isValid ? 'border-emerald-600/60' : 'border-red-600/60' }} overflow-hidden shadow-2xl">
                {{-- Status Header --}}
                <div class="p-6 text-center {{ $isValid ? 'bg-emerald-600/15 border-b border-emerald-600/30' : 'bg-red-600/15 border-b border-red-600/30' }}">
                    @if ($isValid)
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-emerald-600 text-white text-xs font-extrabold uppercase tracking-[0.22em]">
                            ✓ AKREDITASI VALID &amp; TERVERIFIKASI
                        </div>
                    @else
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-red-600 text-white text-xs font-extrabold uppercase tracking-[0.22em]">
                            ✕ AKREDITASI TIDAK VALID
                        </div>
                    @endif
                </div>

                <div class="p-7 text-center space-y-5">
                    @if ($validSignature && $record)
                        {{-- Photo --}}
                        <div class="mx-auto w-36 h-44 border-2 border-red-600 bg-zinc-950 overflow-hidden flex items-center justify-center">
                            @if ($gambar)
                                <img src="{{ route('media.show', $gambar) }}" alt="{{ $record->name }}" class="w-full h-full object-cover object-top">
                            @else
                                <span class="text-xs text-zinc-500 font-bold uppercase">No Photo</span>
                            @endif
                        </div>

                        <div>
                            <span class="inline-block px-3 py-1 {{ $type === 'player' ? 'bg-red-600 text-white' : 'bg-amber-400 text-zinc-950' }} text-[10px] font-extrabold uppercase tracking-[0.2em]">
                                {{ $type === 'player' ? 'PEMAIN' : ($record->position ?? 'OFFICIAL') }}
                            </span>
                            <h1 class="font-display text-3xl font-bold uppercase text-white mt-2">
                                {{ $record->name }}
                            </h1>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-left text-xs pt-2 border-t border-zinc-800">
                            <div class="p-3 bg-zinc-950 border border-zinc-800">
                                <div class="text-[10px] uppercase tracking-wider text-zinc-500 font-bold">Nama Tim</div>
                                <div class="font-bold text-white mt-0.5">{{ $record->team?->name ?? '-' }}</div>
                                <div class="text-[11px] text-zinc-400">{{ $record->team?->asal_daerah }}</div>
                            </div>
                            <div class="p-3 bg-zinc-950 border border-zinc-800">
                                @if ($type === 'player')
                                    <div class="text-[10px] uppercase tracking-wider text-zinc-500 font-bold">No. Punggung &amp; Posisi</div>
                                    <div class="font-display text-2xl font-bold text-red-500 mt-0.5">#{{ $record->back_number ?? '-' }}</div>
                                    <div class="text-[11px] text-zinc-400">{{ $record->position?->name ?? '-' }}</div>
                                @else
                                    <div class="text-[10px] uppercase tracking-wider text-zinc-500 font-bold">Jabatan</div>
                                    <div class="font-bold text-amber-400 mt-1">{{ $record->position ?? '-' }}</div>
                                @endif
                            </div>
                        </div>

                        @if (! $record->is_verified)
                            <p class="text-xs text-red-400 bg-red-950/40 border border-red-600/30 p-3">
                                Data terdaftar di sistem, namun status verifikasi panitia belum disetujui.
                            </p>
                        @endif
                    @else
                        <div class="py-6 space-y-2">
                            <h1 class="font-display text-2xl font-bold uppercase text-white">Kode QR Tidak Dikenali</h1>
                            <p class="text-sm text-zinc-400">
                                Tanda tangan QR Code tidak valid atau data peserta tidak ditemukan dalam sistem resmi {{ $site->site_name }}.
                            </p>
                        </div>
                    @endif

                    <div class="pt-3">
                        <a href="{{ url('/') }}"
                            class="inline-block w-full py-3 bg-zinc-800 hover:bg-red-600 text-white text-xs font-extrabold uppercase tracking-[0.18em] transition-colors">
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

</body>

</html>
