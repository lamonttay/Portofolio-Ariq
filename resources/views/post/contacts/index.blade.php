@extends('layouts.app')

@section('title', 'Admin Contacts — Daftar Pesan Masuk')

@section('content')
<div>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 14px;">
        <div>
            <h1 style="margin: 0 0 4px 0;">Pesan Masuk (Contacts)</h1>
            <p style="color: #64748b; font-size: 13px; margin: 0;">
                Kelola pesan dan pertanyaan yang dikirimkan pengunjung melalui formulir kontak
            </p>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('post.dashboard') }}" class="btn btn-secondary">Dashboard</a>
            <a href="{{ route('contact') }}" target="_blank" class="btn btn-secondary">Buka Form Publik &rarr;</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success" style="margin-bottom: 16px;">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th style="width: 25%;">Pengirim</th>
                <th style="width: 30%;">Subjek</th>
                <th style="width: 18%;">Waktu Kirim</th>
                <th style="width: 14%; text-align: center;">Status</th>
                <th style="width: 13%; text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contacts as $contact)
            <tr style="{{ !$contact->is_read ? 'background-color: #fefce8;' : '' }}">
                <td>
                    <strong style="color: #0f172a; display: block;">{{ $contact->name }}</strong>
                    <span style="font-size: 12px; color: #64748b;">{{ $contact->email }}</span>
                </td>
                <td>
                    <div style="color: #334155; font-size: 13.5px; font-weight: {{ !$contact->is_read ? '600' : 'normal' }};">
                        {{ $contact->subject ?: '(Tanpa Subjek)' }}
                    </div>
                    <span style="font-size: 12px; color: #94a3b8;">
                        {{ Str::limit($contact->message, 50) }}
                    </span>
                </td>
                <td style="color: #64748b; font-size: 13px;">
                    {{ $contact->created_at ? $contact->created_at->format('d M Y, H:i') : '-' }}
                </td>
                <td style="text-align: center;">
                    @if($contact->is_read)
                        <span class="status-tag published" style="background: #dcfce7; color: #166534;">
                            Sudah Dibaca
                        </span>
                    @else
                        <span class="status-tag" style="background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">
                            Belum Dibaca
                        </span>
                    @endif
                </td>
                <td style="text-align: center;">
                    <a href="{{ route('post.contacts.show', $contact->id) }}" class="btn btn-primary" style="padding: 4px 10px; font-size: 12px;">
                        Lihat Pesan
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #94a3b8; padding: 32px;">
                    Belum ada pesan masuk dari formulir kontak.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        {{ $contacts->links() }}
    </div>
</div>
@endsection
