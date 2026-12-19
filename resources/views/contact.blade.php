@extends('layouts.app')

@section('title', 'Kontak - Ariq Muhammad')

@section('content')
<div>
    <!-- Header Section -->
    <div style="border-bottom: 1px solid #e2e8f0; padding-bottom: 20px; margin-bottom: 28px;">
        <h1 style="font-size: 1.85rem; font-weight: 700; color: #0f172a; margin: 0 0 6px 0;">
            Hubungi Saya
        </h1>
        <p style="font-size: 14.5px; color: #2563eb; font-weight: 500; margin-bottom: 6px;">
            Kontak & Pesan Masuk
        </p>
        <p style="font-size: 14px; color: #64748b; margin: 0; line-height: 1.6; max-width: 650px;">
            Punya pertanyaan mengenai proyek, modul praktikum, atau peluang kolaborasi? Silakan kirimkan pesan melalui formulir di bawah ini.
        </p>
    </div>

    {{-- Pesan Sukses --}}
    @if (session('success'))
        <div class="alert-success" style="margin-bottom: 24px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 28px; align-items: start;">
        <!-- Left: Info Card -->
        <div style="display: flex; flex-direction: column; gap: 16px;">
            <div style="padding: 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
                <h2 style="font-size: 15px; font-weight: 600; color: #0f172a; margin: 0 0 8px 0;">
                    Informasi Kontak
                </h2>
                <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin-bottom: 16px;">
                    Anda dapat menghubungi saya untuk keperluan akademik, diskusi teknis Laravel, atau proyek pengembangan web.
                </p>

                <div style="display: flex; flex-direction: column; gap: 12px; font-size: 13.5px;">
                    <div>
                        <span style="display: block; font-size: 11.5px; font-weight: 600; text-transform: uppercase; color: #64748b;">
                            Institusi
                        </span>
                        <span style="color: #0f172a; font-weight: 500;">
                            Universitas Gadjah Mada (UGM)
                        </span>
                    </div>

                    <div>
                        <span style="display: block; font-size: 11.5px; font-weight: 600; text-transform: uppercase; color: #64748b;">
                            Program Studi
                        </span>
                        <span style="color: #0f172a; font-weight: 500;">
                            Teknologi Rekayasa Perangkat Lunak
                        </span>
                    </div>

                    <div>
                        <span style="display: block; font-size: 11.5px; font-weight: 600; text-transform: uppercase; color: #64748b;">
                            Keamanan Formulir
                        </span>
                        <span style="color: #16a34a; font-weight: 500;">
                            Dilindungi Rate Limiting (Maks. 3 pesan/menit)
                        </span>
                    </div>
                </div>
            </div>

            <div style="padding: 16px 20px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px;">
                <span style="font-size: 13px; color: #64748b;">
                    Ingin melihat hasil karya saya terlebih dahulu?
                </span>
                <div style="margin-top: 6px;">
                    <a href="{{ route('projects') }}" style="color: #2563eb; text-decoration: none; font-size: 13.5px; font-weight: 500;">
                        Lihat Katalog Proyek &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Right: Form Card -->
        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 24px;">
            <form action="{{ route('contact.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">
                        Nama Lengkap <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required class="form-control" placeholder="Masukkan nama Anda">
                    @error('name')
                        <small style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">
                        Alamat Email <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required class="form-control" placeholder="nama@email.com">
                    @error('email')
                        <small style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="subject">
                        Subjek Pesan
                    </label>
                    <input type="text" name="subject" id="subject" value="{{ old('subject') }}" class="form-control" placeholder="Topik diskusi atau pesan (opsional)">
                    @error('subject')
                        <small style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 6px;">
                        <label for="message" style="margin: 0;">
                            Isi Pesan <span style="color: #ef4444;">*</span>
                        </label>
                        <span style="font-size: 12px; color: #94a3b8;">
                            Min. 10 karakter
                        </span>
                    </div>
                    <textarea name="message" id="message" rows="5" required class="form-control" placeholder="Tuliskan pesan detail Anda di sini...">{{ old('message') }}</textarea>
                    @error('message')
                        <small style="color: #ef4444; font-size: 12px; margin-top: 4px; display: block;">{{ $message }}</small>
                    @enderror
                </div>

                <div style="margin-top: 24px; display: flex; align-items: center; justify-content: space-between;">
                    <button type="submit" class="btn btn-primary" style="padding: 8px 22px; font-size: 14px;">
                        Kirim Pesan
                    </button>
                    <span style="font-size: 12px; color: #94a3b8;">
                        * Wajib diisi
                    </span>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
