@extends('layouts.app')

@section('title', 'Admin Dashboard — Portfolio')

@section('content')
<div style="margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 14px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <h1 style="margin: 0 0 4px 0; font-size: 24px;">Dashboard</h1>
        <p style="font-size: 13px; color: #64748b; margin: 0;">
            Ringkasan data, statistik proyek, dan pesan masuk
        </p>
    </div>
    <div style="display: flex; gap: 8px;">
        <a href="{{ route('post.contacts.index') }}" class="btn btn-secondary">Lihat Pesan ({{ $unreadMessages }} baru)</a>
        <a href="{{ route('post.categories.index') }}" class="btn btn-secondary">Kelola Kategori</a>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">+ Add Project</a>
    </div>
</div>

{{-- Statistic Cards Row with <x-stat-card> (Slide 36) --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px; margin-bottom: 20px;">
    <x-stat-card label="Total Projects" :value="$totalProjects" color="text-blue-600" />
    <x-stat-card label="Published" :value="$totalPublished" color="text-green-600" />
    <x-stat-card label="Drafts" :value="$totalDraft" color="text-yellow-600" />
    <x-stat-card label="Categories" :value="$totalCategories" color="text-indigo-600" />
    <x-stat-card label="Technologies" :value="$totalTechnologies" color="text-purple-600" />
    <x-stat-card label="Skills" :value="$totalSkills" color="text-pink-600" />
    {{-- Latihan 4: Card Messages & Unread Messages --}}
    <x-stat-card label="Total Messages" :value="$totalMessages" color="text-teal-600" />
    <x-stat-card label="Unread Messages" :value="$unreadMessages" color="text-red-600" />
    {{-- Latihan Mandiri 4: Card Queue Jobs --}}
    <x-stat-card label="Pending Jobs" :value="$pendingJobs" color="text-amber-600" />
    <x-stat-card label="Failed Jobs" :value="$failedJobs" color="text-rose-600" />
</div>

{{-- Validation Check: Published + Draft = Total Projects --}}
<div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 12px 16px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
    <div style="font-size: 13.5px; color: #166534;">
        <strong>Validation Check:</strong>
        Published ({{ $totalPublished }}) + Draft ({{ $totalDraft }}) = Total Projects ({{ $totalProjects }})
    </div>
    @if ($totalPublished + $totalDraft === $totalProjects)
        <span style="background: #16a34a; color: #ffffff; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px;">
            VALID (SYNCED)
        </span>
    @else
        <span style="background: #ef4444; color: #ffffff; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px;">
            OUT OF SYNC
        </span>
    @endif
</div>

{{-- Latihan Mandiri 2 & 4: Cache Status and Queue Monitoring --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; margin-bottom: 24px;">
    {{-- Widget Status Cache (Cache::has) & Pembersih Cache --}}
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 16px;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; margin-bottom: 12px;">
            <h3 style="margin: 0; font-size: 15px; color: #0f172a;">
                Status Cache (Cache::has)
            </h3>
            <form action="{{ route('post.cache.clear') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="btn btn-secondary" style="padding: 4px 10px; font-size: 11px; background: #fee2e2; color: #991b1b; border-color: #fecaca; cursor: pointer;">
                    Bersihkan Semua Cache
                </button>
            </form>
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px;">
            @foreach($cacheStatus as $key => $status)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px;">
                    <div>
                        <div style="font-size: 13px; font-weight: 600; color: #0f172a;">{{ $status['label'] }}</div>
                        <code style="font-size: 11px; color: #64748b;">{{ $key }}</code>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        @if ($status['is_cached'])
                            <span style="background: #16a34a; color: #ffffff; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 4px;">
                                CACHED
                            </span>
                        @else
                            <span style="background: #94a3b8; color: #ffffff; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 4px;">
                                MISS / KOSONG
                            </span>
                        @endif
                        <form action="{{ route('post.cache.clear') }}" method="POST" style="margin: 0;">
                            @csrf
                            <input type="hidden" name="key" value="{{ $key }}">
                            <button type="submit" style="background: none; border: none; color: #ef4444; font-size: 11px; cursor: pointer; text-decoration: underline;" title="Hapus cache key ini">
                                Clear
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Widget Queue Monitoring (Jobs Pending & Failed) --}}
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 16px;">
        <div style="border-bottom: 1px solid #f1f5f9; padding-bottom: 8px; margin-bottom: 12px;">
            <h3 style="margin: 0; font-size: 15px; color: #0f172a;">
                Monitoring Antrean (Queue Database)
            </h3>
            <p style="font-size: 12px; color: #64748b; margin: 4px 0 0 0;">
                Indikator: Angka naik saat worker mati, turun saat jalan
            </p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
            <div style="background: #fefce8; border: 1px solid #fef08a; border-radius: 6px; padding: 12px; text-align: center;">
                <div style="font-size: 11.5px; color: #854d0e; font-weight: 600; text-transform: uppercase;">Pending Jobs</div>
                <div style="font-size: 26px; font-weight: 800; color: #a16207; margin: 4px 0;">{{ $pendingJobs }}</div>
                <div style="font-size: 11px; color: #ca8a04;">Tabel: <code>jobs</code></div>
            </div>

            <div style="background: #fff1f2; border: 1px solid #fecdd3; border-radius: 6px; padding: 12px; text-align: center;">
                <div style="font-size: 11.5px; color: #9f1239; font-weight: 600; text-transform: uppercase;">Failed Jobs</div>
                <div style="font-size: 26px; font-weight: 800; color: #e11d48; margin: 4px 0;">{{ $failedJobs }}</div>
                <div style="font-size: 11px; color: #f43f5e;">Tabel: <code>failed_jobs</code></div>
            </div>
        </div>

        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px; padding: 10px 12px; font-size: 12px; color: #475569; line-height: 1.5;">
            <strong>Perintah Terminal Worker:</strong>
            <div style="margin-top: 4px; font-family: monospace; font-size: 11px; background: #0f172a; color: #f8fafc; padding: 6px 10px; border-radius: 4px;">
                php artisan queue:work
            </div>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 24px;">
    {{-- Top Skills --}}
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 16px;">
        <h3 style="margin: 0 0 12px 0; font-size: 15px; color: #0f172a; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
            Top Skills
        </h3>
        <div style="display: flex; flex-direction: column; gap: 10px;">
            @forelse($topSkills as $skill)
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 12.5px; margin-bottom: 3px;">
                        <span>{{ $skill->name }}</span>
                        <span style="color: #2563eb; font-weight: 600;">{{ $skill->level }}%</span>
                    </div>
                    <div style="background: #f1f5f9; height: 6px; border-radius: 3px; overflow: hidden;">
                        <div style="background: #2563eb; height: 100%; width: {{ $skill->level }}%;"></div>
                    </div>
                </div>
            @empty
                <div style="color: #94a3b8; font-size: 12px;">No skills data available.</div>
            @endforelse
        </div>
    </div>

    {{-- Projects per Category --}}
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 16px;">
        <h3 style="margin: 0 0 12px 0; font-size: 15px; color: #0f172a; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
            Projects per Category (withCount)
        </h3>
        <div style="display: flex; flex-direction: column; gap: 8px;">
            @forelse($categories as $category)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 12px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px;">
                    <span style="font-size: 13px; color: #334155;">{{ $category->name }}</span>
                    <span style="font-size: 12px; font-weight: 600; color: #2563eb; background: #eff6ff; padding: 2px 8px; border-radius: 4px;">
                        {{ $category->projects_count }} projects
                    </span>
                </div>
            @empty
                <div style="color: #94a3b8; font-size: 12px;">No categories available.</div>
            @endforelse
        </div>
    </div>
</div>

{{-- 5 Latest Projects --}}
<div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 16px;">
    <h3 style="margin: 0 0 12px 0; font-size: 15px; color: #0f172a; border-bottom: 1px solid #f1f5f9; padding-bottom: 8px;">
        Latest Projects
    </h3>
    <table>
        <thead>
            <tr>
                <th style="width: 70px;">Thumbnail</th>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th style="text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($latestProjects as $item)
                <tr>
                    <td>
                        @if ($item->thumbnail)
                            <img src="{{ asset('storage/' . $item->thumbnail) }}" alt="{{ $item->title }}" style="width: 45px; height: 32px; object-fit: cover; border-radius: 3px; border: 1px solid #e2e8f0;">
                        @else
                            <span style="font-size: 11px; color: #94a3b8;">-</span>
                        @endif
                    </td>
                    <td><strong style="color: #0f172a;">{{ $item->title }}</strong></td>
                    <td style="color: #475569; font-size: 13px;">{{ $item->category->name ?? '-' }}</td>
                    <td>
                        @if($item->status === 'published')
                            <span class="status-tag published">PUBLISHED</span>
                        @else
                            <span class="status-tag">DRAFT</span>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        <a href="{{ route('projects.show', $item->id) }}" class="btn btn-secondary" style="padding: 3px 8px; font-size: 11px;">Gallery & Details</a>
                        <a href="{{ route('projects.public.show', $item->id) }}" target="_blank" class="btn btn-primary" style="padding: 3px 8px; font-size: 11px;">View Public</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #94a3b8; padding: 16px;">No projects available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
