@extends('layouts.app')

@section('content')

<style>
    body {
        /* Background abu-abu sangat muda agar elemen putih terlihat menonjol */
        background: #f4f7f6 !important;
        color: #333;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    .cyber-box {
        max-width: 650px;
        margin: 80px auto;
        padding: 40px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        /* Border halus dan shadow profesional */
        border: 1px solid rgba(0, 0, 0, 0.05);
        box-shadow: 
            0 10px 25px rgba(0, 0, 0, 0.05),
            0 20px 48px rgba(0, 0, 0, 0.05);
    }

    .cyber-title {
        font-size: 32px;
        font-weight: 700;
        color: #1a1a1a;
        letter-spacing: -0.5px;
        border-bottom: 4px solid #007bff; /* Aksen biru profesional */
        display: inline-block;
        padding-bottom: 5px;
        margin-bottom: 30px;
    }

    .cyber-list {
        font-size: 18px;
        color: #444;
        line-height: 2;
        list-style: none;
        padding-left: 0;
    }

    .cyber-label {
        color: #666;
        font-weight: 600;
        width: 100px;
        display: inline-block;
    }

    .cyber-link {
        color: #007bff;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s ease;
    }

    .cyber-link:hover {
        color: #0056b3;
        text-decoration: underline;
    }

    /* Penyesuaian list item */
    .cyber-list li {
        margin-bottom: 12px;
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 8px;
    }

    .cyber-list li:last-child {
        border-bottom: none;
    }
</style>

<div class="cyber-box">
    <h1 class="cyber-title">Contact Information</h1>

    <ul class="cyber-list">
        <li>
            <span class="cyber-label">Nama</span> 
            <span style="color: #1a1a1a;">Rifat Jibran Hudaya</span>
        </li>
        <li>
            <span class="cyber-label">NIM</span> 
            <span style="color: #1a1a1a;">G.211.23.0001</span>
        </li>
        <li>
            <span class="cyber-label">Email</span> 
            <a class="cyber-link" href="mailto:rifatjibranhudaya@gmail.com">
                rifatjibranhudaya@gmail.com
            </a>
        </li>
        <li>
            <span class="cyber-label">WhatsApp</span> 
            <a class="cyber-link" href="https://wa.me/087777994896" target="_blank">
                0877-7799-4896
            </a>
        </li>
    </ul>
</div>

@endsection