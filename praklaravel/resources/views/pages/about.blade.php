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
        padding: 50px;
        border-radius: 18px;
        background: rgba(20, 20, 35, 0.6);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 255, 255, 0.4);
        box-shadow:
            0 0 15px #00eaff,
            0 0 40px rgba(0, 255, 255, 0.3);
    }

    .cyber-title {
        font-size: 40px;
        font-weight: 900;
        text-transform: uppercase;
        color: #00eaff;
        text-shadow: 
            0 0 10px #00eaff,
            0 0 20px #00eaff;
        border-bottom: 3px solid #00ffee;
        display: inline-block;
        padding-bottom: 8px;
        margin-bottom: 30px;
    }

    .cyber-text {
        font-size: 20px;
        line-height: 1.8;
        color: #e0faff;
    }

    .cyber-label {
        color: #00ffe1;
        font-weight: bold;
    }
</style>

<div class="cyber-box">

    <h1 class="cyber-title">Tentang Saya</h1>

    <div class="cyber-text">
        <p><span class="cyber-label">Nama:</span> Rifat Jibran Hudaya</p>
        <p><span class="cyber-label">NIM:</span> G.211.23.0005</p>
    </div>

</div>

@endsection
