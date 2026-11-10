@extends('errors.minimal')

@section('title', __('Sesi Keamanan Kedaluwarsa'))
@section('code', '419')
@section('subtitle', __('Batas Waktu Formulir Silsilah Berakhir'))

@section('icon')
<svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#CA8A04" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <circle cx="12" cy="12" r="10"/>
    <polyline points="12 6 12 12 16 14"/>
</svg>
@endsection

@section('message', __('Sesi interaksi atau token formulir keamanan Anda telah berakhir karena tidak ada aktivitas. Silakan muat ulang halaman untuk melanjutkan.'))

