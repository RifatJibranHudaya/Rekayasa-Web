@extends('layouts.app')

@section('content')

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    body {
        /* Latar belakang putih bersih dengan gradien abu-abu sangat muda */
        background: radial-gradient(circle at top, #ffffff, #f0f4f8 100%) !important;
        font-family: 'Inter', -apple-system, sans-serif;
    }

    .cyber-container {
        padding: 80px 20px;
        min-height: 85vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #1e293b; /* Warna teks Slate gelap */
        text-align: center;
    }

    .glow-title {
        font-size: 64px;
        font-weight: 800;
        letter-spacing: -1px; /* Tracking lebih rapat untuk kesan modern */
        text-transform: none; /* Menghilangkan uppercase agar lebih elegan */
        color: #0f172a;
        /* Menghilangkan text-shadow neon */
        margin-bottom: 10px;
    }

    /* Subtitle tambahan untuk mempermanis tampilan */
    .sub-title {
        font-size: 20px;
        color: #64748b;
        max-width: 600px;
        margin-bottom: 20px;
    }

    .cyber-button {
        margin-top: 30px;
        padding: 14px 40px;
        font-size: 18px;
        font-weight: 600;
        color: #fff;
        background: #2563eb; /* Biru Profesional */
        border-radius: 50px; /* Rounded pill style */
        transition: all 0.3s ease;
        text-decoration: none;
        box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.2);
        display: inline-block;
    }

    .cyber-button:hover {
        background: #1d4ed8;
        box-shadow: 0 20px 25px -5px rgba(37, 99, 235, 0.3);
        transform: translateY(-3px);
        color: #fff;
        text-decoration: none;
    }
</style>


<div class="cyber-container">

    <h1 class="glow-title" data-aos="fade-down">
        Rekayasa Web
    </h1>

    <p class="sub-title" data-aos="fade-up" data-aos-delay="200">
        Membangun platform digital masa depan dengan standar industri yang modern dan profesional.
    </p>

    <a href="/dashboard" class="cyber-button" data-aos="zoom-in" data-aos-delay="400">
        Mulai Sekarang
    </a>

</div>


<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
    });
</script>

@endsection