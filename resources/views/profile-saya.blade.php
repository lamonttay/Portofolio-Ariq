@extends('layouts.app')

@section('title', 'My Profile — ' . Auth::user()->name)

@section('content')
<div>
    <div style="border-bottom: 1px solid #e2e8f0; padding-bottom: 16px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <h1 style="margin: 0 0 6px 0;">My Profile</h1>
            <p style="color: #64748b; font-size: 13px; margin: 0;">
                Area pengguna terautentikasi (/post/profile-saya)
            </p>
        </div>
        <span style="display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: 600; text-transform: uppercase; background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe;">
            {{ Auth::user()->role === 'admin' ? 'Administrator' : 'Regular User' }}
        </span>
    </div>

    <!-- User Header -->
    <div style="display: flex; align-items: center; gap: 18px; margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid #e2e8f0;">
        @if(Auth::user()->avatar)
            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}" style="width: 56px; height: 56px; border-radius: 50%; object-fit: cover; border: 1px solid #cbd5e1;">
        @else
            <div style="width: 56px; height: 56px; border-radius: 50%; background: #2563eb; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 700;">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
        @endif
        <div>
            <h2 style="margin: 0 0 4px 0; font-size: 1.15rem; color: #0f172a;">{{ Auth::user()->name }}</h2>
            <div style="font-size: 13px; color: #64748b;">{{ Auth::user()->email }}</div>
        </div>
    </div>

    <!-- User Details Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px;">
        <div style="padding: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
            <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">User ID</div>
            <div style="font-size: 16px; font-weight: 600; color: #0f172a;">#{{ Auth::user()->id }}</div>
        </div>

        <div style="padding: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
            <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">Role</div>
            <div style="font-size: 16px; font-weight: 600; color: #2563eb;">
                {{ ucfirst(Auth::user()->role ?? 'user') }}
            </div>
        </div>

        <div style="padding: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
            <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">Tanggal Terdaftar</div>
            <div style="font-size: 14px; font-weight: 500; color: #0f172a;">
                {{ Auth::user()->created_at ? Auth::user()->created_at->format('d M Y') : '-' }}
            </div>
        </div>

        <div style="padding: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
            <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">Akses Modul Projects</div>
            <div style="font-size: 13.5px; font-weight: 600; color: {{ Auth::user()->role === 'admin' ? '#16a34a' : '#ef4444' }};">
                {{ Auth::user()->role === 'admin' ? 'Akses Penuh (Admin)' : 'Terbatas (User)' }}
            </div>
        </div>
    </div>

    <!-- Quick Navigation Actions -->
    <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #e2e8f0; display: flex; flex-wrap: wrap; gap: 10px;">
        @if(Auth::user()->role === 'admin')
            <a href="{{ route('projects.index') }}" class="btn btn-primary">Buka Project Manager</a>
        @endif
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Buka Posts</a>
        <a href="{{ route('profile.edit') }}" class="btn btn-secondary">Pengaturan Akun</a>
        <a href="{{ route('home') }}" class="btn btn-secondary">Kembali ke Beranda</a>
    </div>
</div>
@endsection
