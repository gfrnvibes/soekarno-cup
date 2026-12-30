@extends('errors.layout')

@section('code', '429')
@section('tag', 'Batas Permintaan')
@section('title', 'Terlalu Banyak Permintaan')
@section('message', 'Anda mengirim terlalu banyak permintaan dalam waktu singkat. Mohon tunggu beberapa saat sebelum mencoba kembali.')

@section('actions')
    <button type="button" onclick="window.location.reload()"
        class="btn-sharp clip-slant-br inline-flex items-center gap-2.5 px-7 py-3.5 bg-red-600 text-white hover:text-red-700 font-extrabold text-xs uppercase tracking-[0.18em] transition-colors cursor-pointer">
        <span>Coba Lagi</span>
    </button>
    <a href="{{ url('/') }}"
        class="inline-flex items-center gap-2 px-6 py-3.5 border border-white/25 bg-white/5 hover:bg-white/10 hover:border-red-500 text-white font-bold text-xs uppercase tracking-[0.16em] transition-all">
        <span>Ke Beranda</span>
    </a>
@endsection
