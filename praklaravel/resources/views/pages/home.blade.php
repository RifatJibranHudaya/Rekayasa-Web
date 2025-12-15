@extends('layouts.app')

@section('content')

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
    body {
        background: radial-gradient(circle at top, #0f0f1a, #000000 80%);
    }

    .cyber-container {
        padding: 80px 20px;
        min-height: 90vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #fff;
        text-align: center;
    }

    .glow-title {
        font-size: 70px;
        font-weight: 900;
        letter-spacing: 5px;
        text-transform: uppercase;
        color: #00eaff;
        text-shadow: 
            0 0 10px #00eaff,
            0 0 25px #00eaff,
            0 0 40px #00eaff;
    }

    .cyber-button {
        margin-top: 40px;
        padding: 16px 38px;
        font-size: 22px;
        font-weight: 700;
        color: #000;
        background: #00ffe1;
        border-radius: 12px;
        transition: 0.25s;
        box-shadow: 0 0 18px #00ffe1;
    }

    .cyber-button:hover {
        background: #00a3ff;
        box-shadow: 0 0 30px #00a3ff;
        transform: scale(1.07);
        color: #fff;
    }
</style>


<div class="cyber-container">

    <h1 class="glow-title" data-aos="zoom-in">
        Rekayasa Web
    </h1>

    <a href="/dashboard" class="cyber-button" data-aos="fade-up" data-aos-delay="300">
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
