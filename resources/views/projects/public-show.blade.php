@extends('layouts.app')

@section('title', $project->title . ' — Project Detail')

@section('content')
<div>
    <div style="margin-bottom: 16px;">
        <a href="{{ route('home') }}" style="color: #2563eb; font-size: 13px; text-decoration: none; font-weight: 500;">
            &larr; Kembali ke Portofolio
        </a>
    </div>

    <div style="border-bottom: 1px solid #e2e8f0; padding-bottom: 18px; margin-bottom: 24px;">
        <div style="display: flex; gap: 8px; margin-bottom: 10px;">
            @if($project->category)
                <span style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; font-size: 11.5px; font-weight: 600; padding: 2px 8px; border-radius: 4px;">
                    {{ $project->category->name }}
                </span>
            @endif
            <span class="status-tag published">
                {{ strtoupper($project->status) }}
            </span>
        </div>
        <h1 style="font-size: 1.85rem; font-weight: 700; color: #0f172a; margin: 0 0 8px 0;">
            {{ $project->title }}
        </h1>
        <p style="font-size: 12.5px; color: #64748b; margin: 0;">
            Dipublikasikan pada {{ $project->created_at->format('d M Y') }}
        </p>
    </div>

    @if ($project->thumbnail)
        <div style="margin-bottom: 24px; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0;">
            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" style="width: 100%; max-height: 420px; object-fit: cover; display: block;">
        </div>
    @endif

    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 28px;">
        <h3 style="font-size: 14px; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; margin: 0 0 10px 0; font-weight: 600;">
            Tentang Proyek Ini
        </h3>
        <p style="color: #334155; line-height: 1.7; font-size: 14.5px; margin: 0; white-space: pre-line;">
            {{ $project->description }}
        </p>
    </div>

    @if($project->images->count() > 0)
        <div style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 14px;">
                <h2 style="font-size: 1.25rem; font-weight: 600; color: #0f172a; margin: 0;">
                    Galeri Tangkapan Layar
                </h2>
                <span style="font-size: 12.5px; color: #64748b;">
                    {{ $project->images->count() }} foto
                </span>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px;">
                @foreach ($project->images as $img)
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden;">
                        <a href="{{ asset('storage/' . $img->image) }}" target="_blank">
                            <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption }}" style="width: 100%; height: 160px; object-fit: cover; display: block;">
                        </a>
                        @if($img->caption)
                            <div style="padding: 8px 12px; font-size: 12.5px; color: #475569; border-top: 1px solid #f1f5f9;">
                                {{ $img->caption }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
