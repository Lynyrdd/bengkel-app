@extends('layouts.app')

@section('judul', (isset($pelanggan) && $pelanggan->exists) ? 'Ubah Pelanggan' : 'Tambah Pelanggan')

@section('isi')
@php
    $isEdit = isset($pelanggan) && $pelanggan->exists;
@endphp

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="fw-bold mb-1">{{ $isEdit ? 'Ubah Data Pelanggan' : 'Tambah Pelanggan Baru' }}</h3>
                <p class="text-secondary small mb-0">Data kontak pelanggan untuk pendaftaran motor dan riwayat servis</p>
            </div>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                &larr; Kembali
            </a>
        </div>

        <div class="card p-4">
            <form method="POST"
                  action="{{ $isEdit ? route('pelanggan.update', $pelanggan) : route('pelanggan.store') }}">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="nama_pelanggan" class="form-label fw-semibold small">Nama Lengkap Pelanggan</label>
                    <input type="text" id="nama_pelanggan" name="nama_pelanggan" class="form-control" maxlength="100"
                           placeholder="Contoh: Budi Santoso"
                           value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan ?? '') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="no_hp" class="form-label fw-semibold small">Nomor HP / WhatsApp</label>
                    <input type="text" id="no_hp" name="no_hp" class="form-control font-mono" maxlength="20"
                           placeholder="Contoh: 081234567890"
                           value="{{ old('no_hp', $pelanggan->no_hp ?? '') }}" required>
                    <div class="form-text">Digunakan untuk menautkan akun otomatis jika pelanggan mendaftar mandiri via web.</div>
                </div>

                <div class="mb-4">
                    <label for="alamat" class="form-label fw-semibold small">Alamat Lengkap (Opsional)</label>
                    <textarea id="alamat" name="alamat" class="form-control" rows="3"
                              placeholder="Jl. Raya Perawang...">{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-amber px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Data
                    </button>
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary px-3">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection