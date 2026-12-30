@extends('errors.layout')

@section('code', '503')
@section('tag', 'Pemeliharaan Sistem')
@section('title', 'Layanan Sedang Pemeliharaan')
@section('message', 'Sistem sedang dalam tahap pemeliharaan terjadwal untuk meningkatkan performa. Mohon kunjungi kembali beberapa saat lagi.')

@section('actions')
    <button type="button" onclick="window.location.reload()"
        class="btn-sharp clip-slant-br inline-flex items-center gap-2.5 px-7 py-3.5 bg-red-600 text-white hover:text-red-700 font-extrabold text-xs uppercase tracking-[0.18em] transition-colors cursor-pointer">
        <span>Periksa Kembali</span>
    </button>
@endsection
