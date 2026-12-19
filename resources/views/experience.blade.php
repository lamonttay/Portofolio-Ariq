@extends('layouts.app')

@section('title', 'Experience - Ariq Muhammad')

@section('content')
<div>
    <div style="border-bottom: 1px solid #e2e8f0; padding-bottom: 14px; margin-bottom: 20px;">
        <h1 style="margin: 0 0 6px 0;">Experience</h1>
        <p style="color: #64748b; font-size: 14px; margin: 0;">
            Pengalaman praktikum dan pengembangan proyek
        </p>
    </div>

    <div style="display: flex; flex-direction: column; gap: 16px;">
        @forelse ($experiences ?? [] as $exp)
            <div style="padding: 16px 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px;">
                    <h2 style="font-size: 16px; font-weight: 600; color: #0f172a; margin: 0;">
                        {{ $exp->title }}
                    </h2>
                    <span style="font-size: 13px; color: #64748b;">
                        {{ $exp->period }}
                    </span>
                </div>
                <div style="font-size: 14px; color: #2563eb; font-weight: 500; margin-bottom: 6px;">
                    {{ $exp->company }}
                </div>
                @if ($exp->description)
                    <p style="margin: 0; font-size: 13.5px; color: #475569; line-height: 1.5;">
                        {{ $exp->description }}
                    </p>
                @endif
            </div>
        @empty
            <div style="padding: 16px 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px;">
                    <h2 style="font-size: 16px; font-weight: 600; color: #0f172a; margin: 0;">
                        Junior Web Developer (Praktikum Pemrograman Web)
                    </h2>
                    <span style="font-size: 13px; color: #64748b;">
                        2026 &mdash; Sekarang
                    </span>
                </div>
                <div style="font-size: 14px; color: #2563eb; font-weight: 500; margin-bottom: 6px;">
                    Departemen Teknik Elektro dan Informatika &bull; Sekolah Vokasi UGM
                </div>
                <p style="margin: 0; font-size: 13.5px; color: #475569; line-height: 1.5;">
                    Membangun modul praktikum web, mengelola implementasi sistem Laravel, integrasi database MySQL/SQLite, dan implementasi fitur galeri upload file serta otentikasi peran.
                </p>
            </div>
        @endforelse
    </div>
</div>
@endsection
