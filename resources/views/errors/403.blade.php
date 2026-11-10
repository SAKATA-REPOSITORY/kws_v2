@extends('errors.minimal')

@section('title', __('Akses Arsip Dibatasi'))
@section('code', '403')
@section('subtitle', __('Wilayah Khusus Pengurus & Verifikator KWS'))

@section('icon')
<svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <rect width="18" height="11" x="3" y="11" rx="2" ry="2"/>
    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
</svg>
@endsection

@section('message', __('Halaman ini memerlukan hak akses khusus pengurus atau verifikator trah Sukapura. Silakan masuk dengan akun yang berwenang.'))

