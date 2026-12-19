@extends('layouts.app')

@section('title', ($project->name ?? $project->title) . ' — Proyek')

@section('content')
<article class="project-detail">
    <a href="{{ route('projects') }}" class="detail-back">← Semua proyek</a>

    <header class="detail-header">
        @if($project->category)
            <p class="project-category">{{ $project->category->name }}</p>
        @endif
        <h1>{{ $project->name ?? $project->title }}</h1>
        @if($project->short_description)
            <p class="detail-lead">{{ $project->short_description }}</p>
        @endif
        <div class="detail-meta">
            @if($project->project_date)
                <span>{{ \Carbon\Carbon::parse($project->project_date)->format('M Y') }}</span>
            @endif
            @if($project->technologies->isNotEmpty())
                <span>{{ $project->technologies->pluck('name')->join(' · ') }}</span>
            @endif
        </div>
    </header>

    @if ($project->thumbnail)
        <figure class="detail-cover">
            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="Tampilan {{ $project->name }}">
        </figure>
    @endif

    <div class="detail-body">
        <section class="detail-description">
            <h2>Tentang proyek</h2>
            <p>{{ $project->description }}</p>
        </section>

        @if($project->project_url || $project->repository_url)
            <aside class="detail-links" aria-label="Tautan proyek">
                <h2>Tautan</h2>
                @if($project->project_url)
                    <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer">Buka website <span aria-hidden="true">↗</span></a>
                @endif
                @if($project->repository_url)
                    <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer">Lihat repository <span aria-hidden="true">↗</span></a>
                @endif
            </aside>
        @endif
    </div>

    @if($project->images->isNotEmpty())
        <section class="detail-gallery" aria-labelledby="gallery-title">
            <div class="section-heading">
                <div>
                    <h2 id="gallery-title">Galeri</h2>
                    <p>{{ $project->images->count() }} gambar proyek</p>
                </div>
            </div>
            <div class="gallery-grid">
                @foreach($project->images as $image)
                    <figure>
                        <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->caption ?: 'Galeri ' . $project->name }}" loading="lazy">
                        @if($image->caption)
                            <figcaption>{{ $image->caption }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        </section>
    @endif
</article>
@endsection
