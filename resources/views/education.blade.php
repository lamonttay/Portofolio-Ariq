@extends('layouts.app')

@section('title', 'Education - Ariq Muhammad')

@section('content')
<div>
    <div style="border-bottom: 1px solid #e2e8f0; padding-bottom: 14px; margin-bottom: 20px;">
        <h1 style="margin: 0 0 6px 0;">Education Journey</h1>
        <p style="color: #64748b; font-size: 14px; margin: 0;">
            Riwayat pendidikan formal
        </p>
    </div>

    <div style="display: flex; flex-direction: column; gap: 16px;">
        @forelse ($educations ?? [] as $edu)
            <div style="padding: 16px 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px;">
                    <h2 style="font-size: 16px; font-weight: 600; color: #0f172a; margin: 0;">
                        {{ $edu->institution }}
                    </h2>
                    <span style="font-size: 13px; color: #64748b;">
                        {{ $edu->period }}
                    </span>
                </div>
                <div style="font-size: 14px; color: #2563eb; font-weight: 500; margin-bottom: 6px;">
                    {{ $edu->degree }}
                </div>
                @if ($edu->description)
                    <p style="margin: 0; font-size: 13.5px; color: #475569; line-height: 1.5;">
                        {{ $edu->description }}
                    </p>
                @endif
            </div>
        @empty
            <div style="padding: 16px 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
                <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 4px;">
                    <h2 style="font-size: 16px; font-weight: 600; color: #0f172a; margin: 0;">
                        Universitas Gadjah Mada
                    </h2>
                    <span style="font-size: 13px; color: #64748b;">
                        2025 &mdash; Sekarang
                    </span>
                </div>
                <div style="font-size: 14px; color: #2563eb; font-weight: 500; margin-bottom: 6px;">
                    Sarjana Terapan &bull; Teknologi Rekayasa Perangkat Lunak
                </div>
                <p style="margin: 0; font-size: 13.5px; color: #475569; line-height: 1.5;">
                    Fokus studi: Pemrograman Berorientasi Objek, Basis Data Relasional, Pemrograman Web II (Laravel), Rekayasa Perangkat Lunak.
                </p>
            </div>
        @endforelse
    </div>
</div>
@endsection
