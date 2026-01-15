@extends('layouts.app')

@section('content')

<style>
    body {
        /* Background abu-abu sangat muda agar kartu putih terlihat kontras */
        background: #f8fafc !important;
        color: #1e293b;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    .cyber-box {
        max-width: 700px;
        margin: 80px auto;
        padding: 50px;
        border-radius: 24px;
        background: #ffffff;
        /* Shadow lembut profesional tanpa efek glow neon */
        border: 1px solid #e2e8f0;
        box-shadow: 
            0 10px 25px -5px rgba(0, 0, 0, 0.04),
            0 8px 10px -6px rgba(0, 0, 0, 0.04);
    }

    .cyber-title {
        font-size: 32px;
        font-weight: 800;
        color: #0f172a;
        /* Garis bawah tipis dan elegan */
        border-bottom: 4px solid #3b82f6; 
        display: inline-block;
        padding-bottom: 4px;
        margin-bottom: 30px;
        letter-spacing: -0.5px;
    }

    .cyber-text {
        font-size: 18px;
        line-height: 1.6;
        color: #475569;
    }

    .cyber-text p {
        margin-bottom: 12px;
        display: flex;
        align-items: center;
    }

    .cyber-label {
        color: #64748b;
        font-weight: 600;
        width: 80px; /* Memberikan jarak sejajar antara label dan isi */
        display: inline-block;
    }

    .cyber-value {
        color: #1e293b;
        font-weight: 500;
    }
</style>

<div class="cyber-box">

    <h1 class="cyber-title">Tentang Saya</h1>

    <div class="cyber-text">
        <p>
            <span class="cyber-label">Nama:</span> 
            <span class="cyber-value">Rifat Jibran Hudaya</span>
        </p>
        <p>
            <span class="cyber-label">NIM:</span> 
            <span class="cyber-value">G.211.23.0005</span>
        </p>
    </div>

</div>

@endsection