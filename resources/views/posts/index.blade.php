@extends('layouts.app')

@section('title', 'Posts - Ariq Muhammad')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 14px;">
        <div>
            <h1 style="margin: 0 0 4px 0;">Posts</h1>
            <p style="color: #64748b; font-size: 13px; margin: 0;">
                Kelola artikel, dokumentasi, dan status publikasi
            </p>
        </div>
        <div style="display: flex; gap: 8px;">
            @if (request('status') === 'published')
                <a href="{{ route('posts.index') }}" class="btn btn-secondary">Show All</a>
            @else
                <a href="{{ route('posts.index', ['status' => 'published']) }}" class="btn btn-secondary">Published Only</a>
            @endif
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('posts.trash') }}" class="btn btn-secondary">Trash</a>
                    <a href="{{ route('posts.create') }}" class="btn btn-primary">+ Add New Post</a>
                @endif
            @endauth
        </div>
    </div>

    {{-- Flash message for success --}}
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th style="width: 32%;">Title</th>
                <th>Description</th>
                <th style="width: 120px;">Status</th>
                <th style="width: 170px; text-align: center;">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($posts as $post)
            <tr>
                <td>
                    <strong style="color: #0f172a;">{{ $post->title }}</strong>
                </td>
                <td style="color: #475569; font-size: 13.5px;">
                    {{ Str::limit($post->description, 85) }}
                </td>
                <td>
                    @if (strtolower($post->status) === 'published')
                        <span class="status-tag published">Published</span>
                    @else
                        <span class="status-tag">Draft</span>
                    @endif
                </td>
                <td style="text-align: center;">
                    <div style="display: inline-flex; gap: 6px; justify-content: center;">
                        <a href="{{ route('posts.show', $post->id) }}" class="btn btn-secondary" style="padding: 4px 8px; font-size: 12px;">View</a>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning" style="padding: 4px 8px; font-size: 12px;">Edit</a>
                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                                    onsubmit="return confirmDelete()" style="margin: 0; display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 4px 8px; font-size: 12px;">Delete</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center; color: #94a3b8; padding: 24px;">
                    Belum ada postingan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        {{ $posts->links() }}
    </div>

    <script>
        function confirmDelete() {
            return confirm('Yakin ingin menghapus postingan ini?');
        }
    </script>
@endsection
