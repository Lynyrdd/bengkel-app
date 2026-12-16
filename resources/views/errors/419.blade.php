@extends('errors.layout')

@section('code', '419')
@section('title', 'Sesi Formulir Kedaluwarsa')
@section('message', 'Token keamanan halaman sudah tidak berlaku karena halaman terbuka terlalu lama. Muat ulang halaman dan kirim ulang formulir.')

@section('icon')
<svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
</svg>
@endsection
