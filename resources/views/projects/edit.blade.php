@extends('layouts.app')

@section('title', 'Edit Project - ' . $project->title)

@section('content')
    <div style="margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px;">
        <h1 style="margin: 0 0 4px 0;">Edit Project</h1>
        <p style="color: #64748b; font-size: 13px; margin: 0;">
            Perbarui informasi proyek dan thumbnail
        </p>
    </div>
    
    @if ($errors->any())
        <div class="alert-danger">
            <ul style="margin-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="title">Title <span style="color: #ef4444;">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" required class="form-control">
        </div>

        <div class="form-group">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id" class="form-control">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $project->category_id) == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="status">Publication Status</label>
            <select id="status" name="status" class="form-control">
                <option value="draft" {{ old('status', $project->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ old('status', $project->status) == 'published' ? 'selected' : '' }}>Published</option>
            </select>
        </div>

        <div class="form-group">
            <label for="short_description">Short Description</label>
            <input type="text" id="short_description" name="short_description" value="{{ old('short_description', $project->short_description) }}" class="form-control" placeholder="Ringkasan singkat proyek">
        </div>

        <div class="form-group">
            <label for="description">Description <span style="color: #ef4444;">*</span></label>
            <textarea id="description" name="description" rows="4" required class="form-control">{{ old('description', $project->description) }}</textarea>
        </div>

        @if(isset($technologies) && $technologies->count() > 0)
        <div class="form-group">
            <label>Technologies</label>
            <div style="display: flex; flex-wrap: wrap; gap: 14px; background: #f8fafc; padding: 12px 14px; border: 1px solid #e2e8f0; border-radius: 6px;">
                @php
                    $selectedTechs = old('technologies', $project->technologies->pluck('id')->toArray());
                @endphp
                @foreach($technologies as $tech)
                    <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #334155; cursor: pointer;">
                        <input type="checkbox" name="technologies[]" value="{{ $tech->id }}" {{ in_array($tech->id, $selectedTechs) ? 'checked' : '' }}>
                        {{ $tech->name }}
                    </label>
                @endforeach
            </div>
        </div>
        @endif

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 16px;">
            <div>
                <label for="project_date" style="display: block; margin-bottom: 6px; font-weight: 500; font-size: 14px; color: #0f172a;">Project Date</label>
                <input type="date" id="project_date" name="project_date" value="{{ old('project_date', $project->project_date) }}" class="form-control">
            </div>
            <div style="display: flex; align-items: center; padding-top: 24px;">
                <label style="display: inline-flex; align-items: center; gap: 8px; font-weight: 500; font-size: 14px; color: #0f172a; cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}>
                    Featured Project (Tampilkan di Home)
                </label>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 16px;">
            <div>
                <label for="project_url" style="display: block; margin-bottom: 6px; font-weight: 500; font-size: 14px; color: #0f172a;">Demo / Project URL</label>
                <input type="url" id="project_url" name="project_url" value="{{ old('project_url', $project->project_url) }}" class="form-control" placeholder="https://...">
            </div>
            <div>
                <label for="repository_url" style="display: block; margin-bottom: 6px; font-weight: 500; font-size: 14px; color: #0f172a;">Repository URL</label>
                <input type="url" id="repository_url" name="repository_url" value="{{ old('repository_url', $project->repository_url) }}" class="form-control" placeholder="https://github.com/...">
            </div>
        </div>

        <div class="form-group" style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 6px; padding: 16px; margin-bottom: 24px;">
            <label style="display: block; margin-bottom: 6px; font-weight: 500; font-size: 14px; color: #0f172a;">
                Current Thumbnail:
            </label>
            @if ($project->thumbnail)
                <div style="margin-bottom: 12px;">
                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" style="max-width: 220px; height: auto; border-radius: 4px; border: 1px solid #e2e8f0;">
                </div>
            @else
                <p style="color: #94a3b8; font-size: 13px; margin-bottom: 10px;">Belum ada thumbnail.</p>
            @endif

            <label for="thumbnail" style="display: block; margin-bottom: 4px; font-weight: 500; font-size: 14px; color: #0f172a;">
                Ganti Thumbnail (Opsional):
            </label>
            <p style="font-size: 12px; color: #64748b; margin-bottom: 10px;">
                Jika diupload, gambar thumbnail lama akan otomatis diganti. Minimal dimensi 400x300 px.
            </p>
            <input type="file" id="thumbnail" name="thumbnail" accept="image/*" class="form-control" style="padding: 6px 10px;">
            @error('thumbnail')
                <p style="color: #ef4444; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
            @enderror
        </div>
        
        <div style="margin-top: 24px;">
            <button type="submit" class="btn btn-warning">Update Project</button>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary" style="margin-left: 8px;">Cancel</a>
        </div>
    </form>
@endsection
