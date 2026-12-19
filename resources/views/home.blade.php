@extends('layouts.app')

@section('title', 'Ariq Muhammad — Portfolio')

@section('content')
<div class="portfolio-home">
    <section class="home-intro" aria-labelledby="home-title">
        <div class="home-intro-copy">
            <p class="home-location">Software Engineering · Universitas Gadjah Mada</p>
            <h1 id="home-title">Ariq Muhammad</h1>
            <p class="home-summary">
                Saya membangun aplikasi web dan mendokumentasikan proses belajar saya di bidang rekayasa perangkat lunak.
            </p>
            <div class="home-actions">
                <a href="{{ route('projects') }}" class="btn btn-primary">Jelajahi proyek <span aria-hidden="true">→</span></a>
                <a href="{{ route('contact') }}" class="text-link">Hubungi saya</a>
            </div>
        </div>
        <div class="home-index" aria-hidden="true">
            <span>PORTFOLIO</span>
            <span>2026</span>
        </div>
    </section>

    @if (isset($featured) && $featured->isNotEmpty())
        <section class="home-section" aria-labelledby="featured-title">
            <div class="section-heading">
                <div>
                    <h2 id="featured-title">Proyek pilihan</h2>
                    <p>Beberapa hal yang sedang dan pernah saya kerjakan.</p>
                </div>
                <a href="{{ route('projects') }}" class="text-link">Semua proyek <span aria-hidden="true">→</span></a>
            </div>

            <div class="featured-grid">
                @foreach ($featured as $project)
                    <article class="featured-project">
                        @if ($project->thumbnail)
                            <a class="project-image-link" href="{{ route('projects.show', $project->slug ?? $project->id) }}" aria-label="Lihat {{ $project->name }}">
                                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="" loading="lazy">
                            </a>
                        @else
                            <a class="project-image-placeholder" href="{{ route('projects.show', $project->slug ?? $project->id) }}" aria-label="Lihat {{ $project->name }}">
                                <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            </a>
                        @endif
                        <div class="featured-project-copy">
                            @if ($project->category)
                                <p class="project-category">{{ $project->category->name }}</p>
                            @endif
                            <h3><a href="{{ route('projects.show', $project->slug ?? $project->id) }}">{{ $project->name ?? $project->title }}</a></h3>
                            <p class="project-summary">{{ $project->short_description ?? Str::limit($project->description, 110) }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if (isset($skills) && $skills->isNotEmpty())
        <section class="home-section skills-section" aria-labelledby="skills-title">
            <div class="section-heading">
                <div>
                    <h2 id="skills-title">Teknologi yang saya gunakan</h2>
                    <p>Bidang yang saya pelajari dan terapkan dalam proyek.</p>
                </div>
            </div>
            <div class="skills-list">
                @foreach ($skills as $skill)
                    <span class="skill-item">{{ $skill->name }}@if($skill->level)<span>{{ $skill->level }}%</span>@endif</span>
                @endforeach
            </div>
        </section>
    @endif

    <section class="home-more" aria-label="Informasi lainnya">
        <a href="{{ route('about') }}"><span>Tentang saya</span><span aria-hidden="true">↗</span></a>
        <a href="{{ route('experience') }}"><span>Pengalaman</span><span aria-hidden="true">↗</span></a>
        <a href="{{ route('education') }}"><span>Pendidikan</span><span aria-hidden="true">↗</span></a>
    </section>
</div>
@endsection
