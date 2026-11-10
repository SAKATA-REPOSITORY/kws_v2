@extends('errors.minimal')

@section('title', __('Jejak Arsip Tidak Ditemukan'))
@section('code', '404')
@section('subtitle', __('Pencarian Silsilah Lintas Generasi'))

@section('icon')
<svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#1B4D20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #1B4D20;">
    <circle cx="12" cy="12" r="10"/>
    <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>
</svg>
@endsection

@section('message', __('Halaman atau catatan silsilah yang Anda cari tidak dapat ditemukan, telah dipindahkan, atau tautan yang dimasukkan kurang tepat.'))

