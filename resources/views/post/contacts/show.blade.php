@extends('layouts.app')

@section('title', 'Detail Pesan — ' . $contact->name)

@section('content')
<div>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid #e2e8f0; padding-bottom: 14px;">
        <div>
            <h1 style="margin: 0 0 4px 0;">Detail Pesan Masuk</h1>
            <p style="color: #64748b; font-size: 13px; margin: 0;">
                Pesan dari {{ $contact->name }} &bull; Diterima pada {{ $contact->created_at ? $contact->created_at->format('d F Y, H:i:s') : '-' }}
            </p>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="mailto:{{ $contact->email }}?subject=Re: {{ urlencode($contact->subject ?: 'Tanggapan Pesan') }}" class="btn btn-primary" style="font-size: 13px;">
                Balas via Email &rarr;
            </a>
            <a href="{{ route('post.contacts.index') }}" class="btn btn-secondary" style="font-size: 13px;">
                &larr; Kembali ke Daftar Pesan
            </a>
        </div>
    </div>

    <!-- Info Pengirim Card -->
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 20px; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
        <div>
            <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">
                Nama Pengirim
            </div>
            <div style="font-size: 15px; font-weight: 600; color: #0f172a;">
                {{ $contact->name }}
            </div>
        </div>

        <div>
            <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">
                Alamat Email
            </div>
            <div style="font-size: 14px; color: #2563eb; font-weight: 500;">
                <a href="mailto:{{ $contact->email }}" style="color: #2563eb; text-decoration: none;">
                    {{ $contact->email }}
                </a>
            </div>
        </div>

        <div>
            <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">
                Waktu Kirim
            </div>
            <div style="font-size: 14px; color: #334155;">
                {{ $contact->created_at ? $contact->created_at->format('d M Y, H:i:s') : '-' }}
            </div>
        </div>

        <div>
            <div style="font-size: 11px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">
                Status Pesan
            </div>
            <div>
                <span class="status-tag published" style="background: #dcfce7; color: #166534;">
                    Sudah Dibaca
                </span>
            </div>
        </div>
    </div>

    <!-- Isi Pesan Card -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px; margin-bottom: 24px;">
        <div style="margin-bottom: 16px; border-bottom: 1px solid #f1f5f9; padding-bottom: 12px;">
            <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">
                Subjek
            </div>
            <div style="font-size: 17px; font-weight: 700; color: #0f172a;">
                {{ $contact->subject ?: '(Tidak ada subjek)' }}
            </div>
        </div>

        <div>
            <div style="font-size: 12px; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 8px;">
                Isi Pesan
            </div>
            <div style="color: #334155; line-height: 1.8; font-size: 14.5px; white-space: pre-line; background: #f8fafc; padding: 18px; border-radius: 6px; border: 1px solid #f1f5f9;">
                {{ $contact->message }}
            </div>
        </div>
    </div>

    <!-- Action buttons -->
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <a href="{{ route('post.contacts.index') }}" class="btn btn-secondary">
            &larr; Kembali ke Daftar
        </a>

        <form action="{{ route('post.contacts.destroy', $contact->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini secara permanen?');" style="margin: 0;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" style="font-size: 13px;">
                Hapus Pesan Ini
            </button>
        </form>
    </div>
</div>
@endsection
