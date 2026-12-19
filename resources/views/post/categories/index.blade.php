@extends('layouts.app')

@section('title', 'Kategori Project — MyPortofolio.')

@section('content')
<div class="projects-page" style="max-width: 1056px; margin: 0 auto; padding: 42px 24px;">
<header class="page-heading">
    <p class="page-kicker">PANEL ADMIN</p>
    <div class="page-heading-row">
        <div>
            <h1>Kategori project</h1>
            <p>Kelola kategori yang digunakan untuk mengelompokkan project portofolio.</p>
        </div>
        <a href="{{ route('post.dashboard') }}" class="btn btn-secondary">Kembali ke dashboard</a>
    </div>
</header>

@if (session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert-danger">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 22px;">
    <h2>Tambah kategori</h2>
    <form method="POST" action="{{ route('post.categories.store') }}" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px; align-items: end;">
        @csrf
        <label class="form-group" style="margin: 0;">
            Nama kategori
            <input class="form-control" type="text" name="name" value="{{ old('name') }}" required maxlength="255">
        </label>
        <label class="form-group" style="margin: 0;">
            Slug (opsional)
            <input class="form-control" type="text" name="slug" value="{{ old('slug') }}" maxlength="255" placeholder="Dibuat otomatis dari nama">
        </label>
        <button type="submit" class="btn btn-primary">Simpan kategori</button>
    </form>
</section>

<section style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px;">
    <h2>Daftar kategori</h2>
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th>Jumlah project</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    @php($formId = 'category-edit-' . $category->id)
                    <tr>
                        <td>
                            <form id="{{ $formId }}" method="POST" action="{{ route('post.categories.update', $category) }}">
                                @csrf
                                @method('PUT')
                            </form>
                            <label class="visually-hidden" for="category-name-{{ $category->id }}">Nama kategori</label>
                            <input form="{{ $formId }}" id="category-name-{{ $category->id }}" class="form-control" type="text" name="name" value="{{ $category->name }}" required maxlength="255">
                        </td>
                        <td>
                            <label class="visually-hidden" for="category-slug-{{ $category->id }}">Slug kategori</label>
                            <input form="{{ $formId }}" id="category-slug-{{ $category->id }}" class="form-control" type="text" name="slug" value="{{ $category->slug }}" maxlength="255">
                        </td>
                        <td>{{ $category->projects_count }}</td>
                        <td><button form="{{ $formId }}" type="submit" class="btn btn-secondary">Simpan</button></td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $categories->links() }}
</section>
</div>
@endsection
