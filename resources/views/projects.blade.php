@extends('layouts.app')

@section('title', 'Proyek — Ariq Muhammad')

@section('content')
<div class="projects-page">
    <header class="page-heading">
        <p class="page-kicker">KARYA & EKSPERIMEN</p>
        <div class="page-heading-row">
            <div>
                <h1>Proyek</h1>
                <p>Rangkaian proyek web, aplikasi, dan eksplorasi teknologi.</p>
            </div>
            <span class="results-count">{{ $projects->total() }} proyek</span>
        </div>
    </header>

    <form method="GET" action="{{ route('projects') }}" class="project-filters" role="search">
        <div class="filter-search">
            <label class="visually-hidden" for="project-search">Cari proyek</label>
            <input id="project-search" type="search" name="search" value="{{ request('search') }}" placeholder="Cari proyek">
        </div>
        <div class="filter-selects">
            <label class="visually-hidden" for="project-category">Kategori</label>
            <select id="project-category" name="category">
                <option value="">Semua kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->slug }}" @selected(request('category') && request('category') === $c->slug)>{{ $c->name }}</option>
                @endforeach
            </select>

            <label class="visually-hidden" for="project-technology">Teknologi</label>
            <select id="project-technology" name="technology">
                <option value="">Semua teknologi</option>
                @foreach ($technologies as $t)
                    <option value="{{ $t->slug }}" @selected(request('technology') && request('technology') === $t->slug)>{{ $t->name }}</option>
                @endforeach
            </select>

            <label class="visually-hidden" for="project-sort">Urutkan proyek</label>
            <select id="project-sort" name="sort">
                <option value="">Terbaru</option>
                <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
                <option value="az" @selected(request('sort') === 'az')>Nama A–Z</option>
                <option value="tanggal" @selected(request('sort') === 'tanggal')>Tanggal proyek</option>
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">Terapkan filter</button>
            @if (request()->hasAny(['search', 'category', 'technology', 'sort']))
                <a href="{{ route('projects') }}" class="text-link">Hapus filter</a>
            @endif
        </div>
    </form>

    @if ($projects->isNotEmpty())
        <div class="project-grid">
            @foreach ($projects as $project)
                <article class="project-card">
                    <a class="project-card-image" href="{{ route('projects.show', $project) }}" aria-label="Lihat {{ $project->name }}">
                        @if ($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="" loading="lazy">
                        @else
                            <span>{{ str_pad((string) ($projects->firstItem() + $loop->index), 2, '0', STR_PAD_LEFT) }}</span>
                        @endif
                    </a>
                    <div class="project-card-content">
                        @if($project->category)
                            <p class="project-category">{{ $project->category->name }}</p>
                        @endif
                        <h2><a href="{{ route('projects.show', $project) }}">{{ $project->name }}</a></h2>
                        <p class="project-summary">{{ $project->short_description ?? Str::limit($project->description, 120) }}</p>
                        @if($project->technologies->isNotEmpty())
                            <div class="technology-list" aria-label="Teknologi yang digunakan">
                                @foreach($project->technologies as $tech)
                                    <span>{{ $tech->name }}</span>
                                @endforeach
                            </div>
                        @endif
                        <a class="project-card-link" href="{{ route('projects.show', $project) }}">Lihat detail <span aria-hidden="true">→</span></a>
                    </div>
                </article>
            @endforeach
        </div>
        <nav class="projects-pagination" aria-label="Navigasi halaman proyek">{{ $projects->links() }}</nav>
    @else
        <div class="projects-empty">
            <h2>Belum ada proyek yang cocok</h2>
            <p>Coba ubah kata pencarian atau pilih filter lain.</p>
            <a href="{{ route('projects') }}" class="text-link">Tampilkan semua proyek <span aria-hidden="true">→</span></a>
        </div>
    @endif
</div>
@endsection
