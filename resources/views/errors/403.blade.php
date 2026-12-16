@extends('errors.layout')

@section('code', '403')
@section('title', 'Akses Ditolak')
@section('message')
    {{ $exception->getMessage() ?: 'Peran akun Anda tidak memiliki izin untuk membuka halaman atau menjalankan aksi ini.' }}
@endsection

@section('icon')
<svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
</svg>
@endsection
