<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalakost</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #e8e8e8;
        }

        .hero {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            position: relative;
            overflow: hidden;
        }

        .hero-text {
            flex: 1 1 300px;
            z-index: 2;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5);
        }

        .hero img {
            flex: 1 1 300px;
            max-width: 100%;
            height: auto;
            border-radius: 10px;
        }

        .hero h2 {
            margin-top: 20px;
            font-weight: bold;
        }

        .hero-banner {
            position: relative;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            border-radius: 15px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 400px;
        }

        .hero-banner img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 10px;
        }

      .banner-text {
            position: absolute;
            top: 189px;
            left: 350px;
            color: #000000;
            font-size: 40px;
            font-family: 'Motena Golden', sans-serif;
            white-space: nowrap;
            z-index: 10;
        }

        @media (max-width: 768px) {
            .banner-text {
                font-size: 24px;
                padding: 0 10px;
            }
            .hero-banner {
                padding: 20px;
                min-height: 300px;
            }
        }

        .section {
            background-color: #ffffff;
            padding: 30px;
            margin-top: 20px;
            border-radius: 10px;
        }

        .icon-area {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin-top: 20px;
        }

        .icon-box {
            text-align: center;
            margin: 15px;
        }

        .icon-box img {
            width: 50px;
            height: 50px;
            margin-bottom: 10px;
        }

        .map-container {
            width: 100%;
            height: 350px;
            border-radius: 10px;
            overflow: hidden;
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
    </style>
</head>
<body>

<div class="container mt-4 mb-4">

    <!-- HERO -->
    <div class="hero-banner">
        <img src="assets/banner1.png" alt="Kalakost" />
        <div class="banner-text">
            Selamat datang di Kalakost
        </div>
    </div>

    <!-- TENTANG KAMI -->
    <div class="section">
        <h4>Kost Kala</h4>
        <h5 class="mt-3">Mengapa Harus Memilih Kost Kala?</h5>
        <p>
            Kost Kala merupakan pilihan ideal bagi mahasiswa yang mencari hunian nyaman, modern, dan terjangkau di Jogja. 
            Dengan konsep mezanine yang fungsional dan estetik, Kost Kala menghadirkan pengalaman tinggal yang berbeda dari kost pada umumnya. 
            Berlokasi strategis di Jalan Kaliurang, hanya beberapa menit dari kampus UII, pusat kuliner, minimarket, dan akses transportasi umum, 
            Kost Kala menawarkan kemudahan hidup di tengah kota. Didukung harga yang bersahabat dan fasilitas yang lengkap, Kost Kala memberikan keseimbangan sempurna antara kenyamanan, efisiensi, dan gaya hidup urban masa kini.
        </p>

    </div>

   <!-- TEMPAT TERDEKAT -->
<section class="section mt-4">
    <h5 class="mb-3 fw-bold">Tempat Terdekat</h5>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 text-center">
        <div class="col">
            <div class="icon-box">
                <img src="assets/tempat_makan.png" alt="Tempat Makan" class="img-fluid mb-2" />
                <div>Tempat Makan</div>
            </div>
        </div>
        <div class="col">
            <div class="icon-box">
                <img src="assets/apotek.png" alt="Apotek" class="img-fluid mb-2" />
                <div>Apotek</div>
            </div>
        </div>
        <div class="col">
            <div class="icon-box">
                <img src="assets/rs.png" alt="Rumah Sakit" class="img-fluid mb-2" />
                <div>Rumah Sakit</div>
            </div>
        </div>
        <div class="col">
            <div class="icon-box">
                <img src="assets/mushola.png" alt="Mushola" class="img-fluid mb-2" />
                <div>Mushola</div>
            </div>
        </div>
        <div class="col">
            <div class="icon-box">
                <img src="assets/supermarket.png" alt="Supermarket" class="img-fluid mb-2" />
                <div>Supermarket</div>
            </div>
        </div>
    </div>
</section>

   <!-- Lokasi -->
<div class="section">
    <h5 class="section-title">Lokasi Kos</h5>
    <div class="map-container">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.76723962437!2d110.41272777501845!3d-7.708107676354292!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a5f28782028f7%3A0x6a536f03baeb763f!2sKost%20Kala!5e0!3m2!1sid!2sid!4v1753185638112!5m2!1sid!2sid" 
            width="100%" 
            height="450" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>
</div>

</body>
</html>