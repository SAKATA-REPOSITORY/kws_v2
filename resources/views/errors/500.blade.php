@extends('errors.minimal')

@section('title', __('Kendala Sistem Silsilah'))
@section('code', '500')
@section('subtitle', __('Basis Data Kasepuhan Sukapura'))

@section('icon')
<svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#DC2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    <rect width="20" height="8" x="2" y="2" rx="2" ry="2"/>
    <rect width="20" height="8" x="2" y="14" rx="2" ry="2"/>
    <line x1="6" x2="6.01" y1="6" y2="6"/>
    <line x1="6" x2="6.01" y1="18" y2="18"/>
</svg>
@endsection

@section('message', __('Terjadi kendala teknis pada server basis data silsilah KWS. Pengurus teknis kami sedang memeriksa dan menanganinya.'))

