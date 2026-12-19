@extends('layouts.app')

@section('title', 'Projects - Ariq Muhammad')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 14px;">
        <div>
            <h1 style="margin: 0 0 4px 0;">Projects</h1>
            <p style="color: #64748b; font-size: 13px; margin: 0;">
                Kelola proyek portofolio, thumbnail, dan galeri gambar
            </p>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('post.dashboard') }}" class="btn btn-secondary">Dashboard</a>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">+ Add New Project</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    {{-- Filter & Search Form --}}
    <form method="GET" action="{{ route('projects.index') }}" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap; margin-bottom: 20px; background: #f8fafc; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 6px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / deskripsi..." class="form-control" style="flex: 1; min-width: 200px; padding: 6px 10px; font-size: 13px;">

        <select name="status" class="form-control" style="width: auto; padding: 6px 10px; font-size: 13px;">
            <option value="">Semua status</option>
            <option value="published" @selected(request('status') === 'published')>Published</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
        </select>

        <button type="submit" class="btn btn-primary" style="padding: 6px 14px; font-size: 13px;">Filter</button>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 13px;">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th style="width: 70px;">Thumbnail</th>
                <th style="width: 28%;">Project</th>
                <th>Category</th>
                <th>Status</th>
                <th>Gallery</th>
                <th style="width: 200px; text-align: center;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projects as $project)
            <tr>
                <td>
                    @if ($project->thumbnail)
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" style="width: 54px; height: 38px; object-fit: cover; border-radius: 4px; border: 1px solid #e2e8f0;">
                    @else
                        <span style="font-size: 11px; color: #94a3b8;">No image</span>
                    @endif
                </td>
                <td>
                    <strong style="color: #0f172a;">{{ $project->title }}</strong>
                </td>
                <td style="color: #475569; font-size: 13px;">
                    {{ $project->category->name ?? '-' }}
                </td>
                <td>
                    @if($project->status === 'published')
                        <span class="status-tag published">Published</span>
                    @else
                        <span class="status-tag">Draft</span>
                    @endif
                </td>
                <td style="color: #475569; font-size: 13px;">
                    {{ $project->images->count() }}/10 foto
                </td>
                <td style="text-align: center;">
                    <div style="display: inline-flex; gap: 4px; justify-content: center;">
                        <a href="{{ route('projects.show', $project->id) }}" class="btn btn-secondary" style="padding: 4px 8px; font-size: 12px;">Gallery</a>
                        <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-warning" style="padding: 4px 8px; font-size: 12px;">Edit</a>
                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Hapus project ini beserta gambarnya?');" style="margin: 0; display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 4px 8px; font-size: 12px;">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #94a3b8; padding: 24px;">
                    Belum ada project yang terdaftar.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        {{ $projects->links() }}
    </div>
@endsection
