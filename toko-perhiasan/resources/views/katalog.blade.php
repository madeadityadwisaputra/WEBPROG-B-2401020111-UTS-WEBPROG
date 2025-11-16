@extends('layout')

@section('content')

<h1 style="
    text-align:center;
    font-family:'Playfair Display',serif;
    margin-top:40px;
    color:#6a4e00;
    font-size:40px;
">
    Koleksi Perhiasan Mewah
</h1>

<style>
    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 40px;
        padding: 50px;
    }

    .item {
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        transition: .3s;
        border: 2px solid #f3e4bb;
        box-shadow: 0 5px 15px rgba(0,0,0,.1);
    }

    .item:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 25px rgba(0,0,0,.15);
        border-color: gold;
    }

    .item img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: .3s;
    }

    .item:hover img {
        transform: scale(1.05);
    }

    .info {
        padding: 20px;
        text-align: center;
    }

    .info h3 {
        font-family: 'Playfair Display', serif;
        color: #6a4e00;
        margin-bottom: 10px;
        font-size: 22px;
    }

    .price {
        font-size: 18px;
        color: #b68d0d;
        font-weight: bold;
    }
</style>

<div class="grid">

    @foreach ($perhiasan as $p)
        <div class="item">
            <img src="/images/{{ $p['gambar'] }}" alt="">
            <div class="info">
                <h3>{{ $p['nama'] }}</h3>
                <p style="color:#7a5c00; font-size:15px; margin-bottom:10px;">
                {{ $p['deskripsi'] }}
            </p>
                <p class="price">Rp {{ number_format($p['harga'], 0, ',', '.') }}</p>
            </div>
        </div>
    @endforeach

</div>

@endsection
