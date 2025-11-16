<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Perhiasan</title>

    <!-- GOOGLE FONT ELEGANT -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #fffaf3;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: center;
            gap: 50px;
            padding: 20px;
            font-size: 22px;
            background: #fff5d7;
            border-bottom: 2px solid gold;
        }
        .navbar a {
            text-decoration: none;
            color: #6a4e00;
            font-weight: bold;
            transition: 0.3s;
        }
        .navbar a:hover {
            color: gold;
            transform: scale(1.1);
        }

        /* HERO SECTION */
        .hero {
            height: 400px;
            background: url('/images/hero.jpg') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            font-family: 'Playfair Display', serif;
        }
        .hero h1 {
            font-size: 60px;
            text-shadow: 0 0 10px black;
        }

        /* BUTTON */
        .btn-gold {
            margin-top: 20px;
            padding: 12px 25px;
            font-size: 18px;
            background: linear-gradient(45deg, #e9c46a, gold);
            color: #4a3800;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-gold:hover {
            transform: scale(1.1);
        }

        /* KATALOG GRID */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill,minmax(250px,1fr));
            gap: 25px;
            padding: 40px;
        }

        .item {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
            border: 1px solid #f0e6c9;
        }
        .item img {
            width: 100%;
            border-radius: 10px;
        }
        .item h3 {
            margin-top: 15px;
            font-family: 'Playfair Display', serif;
            color: #6a4e00;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="/">HOME</a>
        <a href="/katalog">KATALOG</a>
    </nav>

    @yield('content')

</body>
</html>
