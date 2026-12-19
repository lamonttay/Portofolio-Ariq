@extends('layouts.app')

@section('title', 'About Me - Ariq Muhammad')

@section('content')
<div>
    <div style="border-bottom: 1px solid #e2e8f0; padding-bottom: 14px; margin-bottom: 20px;">
        <h1 style="margin: 0 0 6px 0;">About Me</h1>
        <p style="color: #64748b; font-size: 14px; margin: 0;">
            Profil dan latar belakang akademik
        </p>
    </div>

    <div style="display: flex; flex-direction: column; gap: 14px; font-size: 14.5px; line-height: 1.6; color: #334155; max-width: 700px;">
        <p>
            Halo! Nama saya <strong>Ariq Muhammad</strong>, mahasiswa Program Studi Teknologi Rekayasa Perangkat Lunak di Universitas Gadjah Mada (UGM).
        </p>
        <p>
            Fokus pembelajaran saya mencakup pengembangan web backend, pemodelan basis data relasional, dan arsitektur aplikasi berbasis PHP dan Laravel.
        </p>
        <p>
            Website portofolio ini mencatat progres praktikum Pemrograman Web 2, mencakup fitur CRUD, manajemen file upload galeri, autentikasi multi-role, pencarian, dan filtering data.
        </p>
    </div>

    <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0; display: flex; gap: 16px; font-size: 13px;">
        <a href="{{ route('education') }}" style="color: #2563eb; text-decoration: none; font-weight: 500;">Lihat Riwayat Pendidikan &rarr;</a>
        <span style="color: #cbd5e1;">&bull;</span>
        <a href="{{ route('experience') }}" style="color: #2563eb; text-decoration: none; font-weight: 500;">Lihat Pengalaman &rarr;</a>
    </div>
</div>
@endsection
