@extends('layout')

@section('content')

<style>
    /* HERO */
    .hero {
        height: 550px;
        background: url('/images/hero.jpg') center/cover no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        position: relative;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.45);
    }

    .hero-content {
        position: relative;
        z-index: 2;
        animation: fadeIn 1.5s ease-in-out;
    }

    .hero h1 {
        font-size: 65px;
        font-family: 'Playfair Display', serif;
        text-shadow: 0 0 10px black;
        margin-bottom: 20px;
    }

    .hero p {
        font-size: 20px;
        margin-bottom: 25px;
        text-shadow: 0 0 8px black;
    }

    .btn-gold-big {
        padding: 15px 35px;
        font-size: 20px;
        background: linear-gradient(45deg, #e6c15a, gold);
        color: #4a3800;
        border-radius: 10px;
        text-decoration: none;
        transition: .3s;
        font-weight: bold;
        box-shadow: 0 4px 12px rgba(0,0,0,.3);
    }

    .btn-gold-big:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 18px rgba(0,0,0,.4);
    }

    /* FEATURES */
    .features {
        display: flex;
        justify-content: center;
        gap: 40px;
        padding: 60px 40px;
        animation: fadeIn 2s ease-in-out;
    }

    .feature-box {
        background: white;
        padding: 30px;
        border-radius: 15px;
        width: 300px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,.1);
        border: 2px solid #f2e4c2;
        transition: .3s;
    }

    .feature-box:hover {
        transform: translateY(-10px);
        border-color: gold;
        box-shadow: 0 15px 25px rgba(0,0,0,.15);
    }

    .feature-box h3 {
        font-family: 'Playfair Display', serif;
        color: #6a4e00;
        margin-bottom: 10px;
        font-size: 24px;
    }

    .feature-box p {
        font-size: 15px;
        color: #5c4a00;
    }

    /* ANIMATION */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<!-- HERO SECTION -->
<div class="hero">
    <div class="hero-overlay"></div>

    <div class="hero-content">
        <h1>Koleksi Perhiasan Mewah</h1>
        <p>Elegan Berkualitas Didesain untuk Anda yang istimewa.</p>
        <a href="/katalog" class="btn-gold-big">Lihat Katalog</a>
    </div>
</div>

<!-- FEATURES SECTION -->
<div class="features">

    <div class="feature-box">
        <h3>Desain Eksklusif</h3>
        <p>Setiap produk dibuat dengan detail dan sentuhan estetika mewah.</p>
    </div>

    <div class="feature-box">
        <h3>Kualitas Premium</h3>
        <p>Material emas & berlian terbaik, bersertifikat resmi.</p>
    </div>

    <div class="feature-box">
        <h3>Harga Terjangkau</h3>
        <p>Koleksi berkualitas tinggi dengan harga kompetitif.</p>
    </div>

</div>

@endsection
