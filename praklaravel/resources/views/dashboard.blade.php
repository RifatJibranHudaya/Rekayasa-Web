@extends('layouts.app')

@section('content')
<style>
/* ======== GLOBAL DASHBOARD PROFESSIONAL LIGHT STYLE ======== */
.dashboard-wrapper {
    background: #ffffff;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: 1px solid #eef2f7;
}

/* Title */
.dashboard-title {
    font-size: 1.8rem;
    font-weight: 800;
    color: #1e293b; /* Dark Slate */
    margin-bottom: 8px;
}

/* Paragraph */
.dashboard-text {
    color: #64748b; /* Muted Slate */
    font-size: 1.1rem;
}

/* ======== CARD MODERN WHITE ======== */
.cyber-card {
    background: #ffffff;
    padding: 24px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
    transition: all 0.3s ease;
}

.cyber-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.06);
    border-color: #3b82f6; /* Blue accent on hover */
}

/* Card titles */
.cyber-title {
    font-size: 1.25em;
    font-weight: 700;
    margin-bottom: 12px;
    color: #0f172a;
}

/* Card links */
.cyber-link {
    color: #3b82f6 !important; /* Professional Blue */
    text-decoration: none;
    font-weight: 600;
    transition: 0.2s;
    display: inline-block;
}

.cyber-link:hover {
    color: #1d4ed8 !important;
    padding-left: 5px;
}

/* Card text */
.cyber-desc {
    color: #475569;
    line-height: 1.6;
}

/* Role text colors */
.role-admin {
    color: #dc2626; /* Professional Red */
    background: #fef2f2;
    padding: 2px 8px;
    border-radius: 4px;
}

.role-user {
    color: #2563eb; /* Professional Blue */
    background: #eff6ff;
    padding: 2px 8px;
    border-radius: 4px;
}

/* Footnote */
.cyber-note {
    margin-top: 15px;
    font-size: 0.85em;
    color: #94a3b8;
    font-style: italic;
}

/* Grid */
.cyber-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

/* Background Page Adjustment */
body {
    background-color: #f8fafc !important;
}
</style>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="dashboard-wrapper">

            <h1 class="dashboard-title">
                Selamat Datang, {{ Auth::user()->name }}!
            </h1>

            <p class="dashboard-text" style="margin-bottom: 30px;">
                Anda berhasil login ke sistem. Berikut adalah ringkasan akses fitur Anda:
            </p>

            <div class="cyber-grid">

                {{-- ================= KARTU 1 ================= --}}
                <div class="cyber-card">
                    <h2 class="cyber-title">Status Akun</h2>

                    <p class="cyber-desc">
                        Role akses sistem:
                        @if (Auth::user()->is_admin)
                            <strong class="role-admin">Administrator</strong>
                        @else
                            <strong class="role-user">Standard User</strong>
                        @endif
                    </p>

                    <p class="cyber-note">
                        *Hak akses diatur sesuai dengan kebijakan sistem keamanan perusahaan.
                    </p>
                </div>

                {{-- ================= KARTU 2 ================= --}}
                <div class="cyber-card">
                    <h2 class="cyber-title">Konten Blog</h2>

                    <p class="cyber-desc">
                        Kelola publikasi dan artikel Anda melalui modul manajemen konten.
                    </p>

                    <p style="margin-top: 16px;">
                        <a href="{{ route('posts.index') }}" class="cyber-link">Buka Daftar Artikel →</a>
                    </p>
                </div>

                {{-- ================= KARTU 3 ================= --}}
                <div class="cyber-card">
                    <h2 class="cyber-title">Data Mahasiswa</h2>

                    <p class="cyber-desc">
                        Akses database mahasiswa untuk keperluan administrasi dan pelaporan.
                    </p>

                    <p style="margin-top: 16px;">
                        <a href="{{ route('mahasiswas.index') }}" class="cyber-link">Kelola Database →</a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection