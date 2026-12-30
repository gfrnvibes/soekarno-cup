@extends('errors.layout')

@section('code', '419')
@section('tag', 'Sesi Berakhir')
@section('title', 'Sesi Halaman Kedaluwarsa')
@section('message', 'Sesi Anda telah berakhir karena terlalu lama tidak aktif. Silakan muat ulang halaman dan coba kembali.')

@section('actions')
    <button type="button" onclick="window.location.reload()"
        class="btn-sharp clip-slant-br inline-flex items-center gap-2.5 px-7 py-3.5 bg-red-600 text-white hover:text-red-700 font-extrabold text-xs uppercase tracking-[0.18em] transition-colors cursor-pointer">
        <span>Muat Ulang Halaman</span>
    </button>
    <a href="{{ url('/admin/login') }}"
        class="inline-flex items-center gap-2 px-6 py-3.5 border border-white/25 bg-white/5 hover:bg-white/10 hover:border-red-500 text-white font-bold text-xs uppercase tracking-[0.16em] transition-all">
        <span>Login Ulang</span>
    </a>
@endsection
