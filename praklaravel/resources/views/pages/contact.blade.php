@extends('layouts.app')

@section('content')

<style>
    body {
        background: radial-gradient(circle at top, #0a0a14, #000000 80%) !important;
        color: #fff;
    }

    .cyber-box {
        max-width: 800px;
        margin: 70px auto;
        padding: 45px;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 134, 229, 0.4);
        box-shadow:
            0 0 15px #00306cff,
            0 0 40px rgba(0, 255, 255, 0.25);
    }

    .cyber-title {
        font-size: 38px;
        font-weight: 900;
        text-transform: uppercase;
        color: #ffffffff;
        text-shadow: 
            0 0 10px #00eaff,
            0 0 20px #00eaff;
        border-bottom: 3px solid #00ffee;
        display: inline-block;
        padding-bottom: 8px;
        margin-bottom: 25px;
    }

    .cyber-list {
        font-size: 20px;
        color: #e0faff;
        line-height: 1.8;
        list-style: none;
        padding-left: 0;
    }

    .cyber-label {
        color: #00ffe1;
        font-weight: bold;
    }

    .cyber-link {
        color: #00eaff;
        text-decoration: underline;
        text-shadow: 0 0 8px #00eaff;
    }
</style>

<div class="cyber-box">

    <h1 class="cyber-title">Contact</h1>

    <ul class="cyber-list">
        <li><span class="cyber-label">Nama:</span>Rifat Jibran Hudaya</li>
        <li><span class="cyber-label">NIM:</span> G.211.23.0001</li>
        <li>
            <span class="cyber-label">Email:</span> 
            <a class="cyber-link" href="mailto:rifatjibranhudaya@gmail.com">
                rifatjibranhudaya@gmail.com
            </a>
        </li>
        <li>
            <span class="cyber-label">WhatsApp:</span> 
            <a class="cyber-link" href="https://wa.me/087777994896" target="_blank">
                0877-7799-4896
            </a>
        </li>
    </ul>

</div>

@endsection
