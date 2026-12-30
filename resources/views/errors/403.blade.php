@extends('errors.layout')

@section('code', '403')
@section('tag', 'Akses Ditolak')
@section('title', 'Anda Tidak Memiliki Izin')
@section('message', isset($exception) && $exception->getMessage() ? $exception->getMessage() : 'Maaf, akun Anda tidak memiliki hak akses untuk membuka halaman atau tindakan ini.')

@section('actions')
    <a href="{{ url('/admin') }}"
        class="btn-sharp clip-slant-br inline-flex items-center gap-2.5 px-7 py-3.5 bg-red-600 text-white hover:text-red-700 font-extrabold text-xs uppercase tracking-[0.18em] transition-colors">
        <span>Ke Dasbor</span>
    </a>
    <a href="{{ url('/') }}"
        class="inline-flex items-center gap-2 px-6 py-3.5 border border-white/25 bg-white/5 hover:bg-white/10 hover:border-red-500 text-white font-bold text-xs uppercase tracking-[0.16em] transition-all">
        <span>Ke Beranda</span>
    </a>
@endsection
