@extends('layouts.app')

@section('title', 'Project Details & Gallery - ' . $project->title)

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 14px;">
        <div>
            <h1 style="margin: 0 0 4px 0;">{{ $project->title }}</h1>
            <p style="color: #64748b; font-size: 13px; margin: 0;">
                Kategori: {{ $project->category->name ?? 'None' }} &bull; Status: <strong style="text-transform: uppercase;">{{ $project->status }}</strong>
            </p>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('projects.public.show', $project->id) }}" target="_blank" class="btn btn-primary">
                Lihat Halaman Publik &rarr;
            </a>
            <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">&larr; Kembali</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-danger">
            <ul style="margin-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 24px; display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
        <div>
            <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 8px;">
                Thumbnail Proyek
            </div>
            @if ($project->thumbnail)
                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" style="width: 100%; max-height: 220px; object-fit: cover; border-radius: 6px; border: 1px solid #e2e8f0;">
            @else
                <div style="background: #ffffff; border: 1px dashed #cbd5e1; border-radius: 6px; padding: 32px 12px; text-align: center; color: #94a3b8; font-size: 13px;">
                    Belum ada thumbnail
                </div>
            @endif
        </div>
        <div>
            <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 8px;">
                Deskripsi
            </div>
            <p style="color: #334155; line-height: 1.6; white-space: pre-line; margin-top: 0; font-size: 14px;">
                {{ $project->description }}
            </p>
        </div>
    </div>

    <div style="border-top: 1px solid #e2e8f0; padding-top: 20px; margin-top: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <div>
                <h2 style="margin: 0 0 4px 0; font-size: 1.15rem;">Galeri Foto Proyek</h2>
                <p style="font-size: 12.5px; color: #64748b; margin: 0;">
                    Kapasitas: {{ $project->images->count() }} / 10 foto
                </p>
            </div>
        </div>

        <form action="{{ route('projects.gallery.store', $project->id) }}" method="POST" enctype="multipart/form-data" style="margin-bottom: 24px; background: #f8fafc; padding: 16px; border-radius: 6px; border: 1px dashed #cbd5e1;">
            @csrf
            <label style="display: block; font-weight: 600; margin-bottom: 4px; color: #0f172a; font-size: 13.5px;">
                + Upload Foto Galeri Baru:
            </label>
            <p style="font-size: 12px; color: #64748b; margin-bottom: 10px;">
                Pilih satu atau beberapa gambar sekaligus (maksimal total 10 gambar per project).
            </p>
            <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                <input type="file" name="images[]" multiple accept="image/*" required class="form-control" style="max-width: 380px; padding: 6px 10px;">
                <button type="submit" class="btn btn-primary">Upload ke Galeri</button>
            </div>
            @error('images')
                <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
            @error('images.*')
                <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </form>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px;">
            @forelse($project->images as $img)
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption }}" style="width: 100%; height: 130px; object-fit: cover; border-radius: 4px; border: 1px solid #f1f5f9;">
                    </div>

                    <form action="{{ route('projects.gallery.update', [$project->id, $img->id]) }}" method="POST" style="margin-top: 8px;">
                        @csrf
                        @method('PUT')
                        <div style="display: flex; gap: 4px;">
                            <input type="text" name="caption" value="{{ old('caption', $img->caption) }}" placeholder="Keterangan foto..." class="form-control" style="font-size: 12px; padding: 4px 6px;">
                            <button type="submit" class="btn btn-secondary" style="padding: 4px 8px; font-size: 11px;">Simpan</button>
                        </div>
                    </form>

                    <form action="{{ route('projects.gallery.destroy', [$project->id, $img->id]) }}" method="POST" onsubmit="return confirm('Hapus gambar ini dari galeri?');" style="margin-top: 6px;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" style="padding: 4px 8px; font-size: 11px; width: 100%;">Hapus</button>
                    </form>
                </div>
            @empty
                <div style="grid-column: 1 / -1; padding: 24px; text-align: center; color: #94a3b8; font-size: 13px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
                    Belum ada foto dalam galeri proyek ini.
                </div>
            @endforelse
        </div>
    </div>
@endsection
