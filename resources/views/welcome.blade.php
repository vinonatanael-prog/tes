<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RiceBowl Delivery</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #fff;
            color: #333;
        }

        /* HEADER */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
            background: white;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        header .logo {
            font-size: 22px;
            font-weight: bold;
        }

        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #333;
            font-size: 16px;
        }

        .phone {
            font-size: 15px;
            color: #555;
        }

        /* HERO SECTION */
        .hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 60px;
            background: #fff8f0;
        }

        .hero-text {
            width: 50%;
        }

        .badge {
            display: inline-block;
            background: #ffdcb4;
            color: #e05600;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .hero-text h1 {
            font-size: 40px;
            margin: 20px 0 10px;
        }

        .hero-text p {
            font-size: 17px;
            color: #555;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        /* BUTTONS */
        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }

        .primary {
            background: #ff6b00;
            color: white;
            margin-right: 10px;
        }

        .secondary {
            background: white;
            border: 2px solid #ddd;
            color: #333;
        }

        .info {
            display: flex;
            gap: 50px;
            margin-top: 30px;
            font-size: 14px;
            color: #444;
        }

        /* IMAGE RIGHT SIDE */
        .hero-image {
            width: 45%;
            text-align: right;
        }

        .hero-image img {
            width: 100%;
            border-radius: 12px;
            object-fit: cover;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <header>
        <div class="logo">🍱 RiceBowl</div>
        <nav>
            <a href="#beranda">Beranda</a>
            <a href="#menu">Menu</a>
            <a href="#tentang">Tentang</a>
            <a href="#kontak">Kontak</a>
        </nav>
        <div class="phone">📞 0812-3456-789</div>
    </header>

    <!-- HERO SECTION -->
    <section id="beranda" class="hero">
        <div class="hero-text">
            <span class="badge">⚡ Delivery Cepat & Higienis</span>

            <h1>Nikmati Rice Bowl<br>Lezat Setiap Hari</h1>
            <p>
                Pesan rice Bowl favorit kamu dengan mudah dan cepat. 
                Kami menghadirkan makanan berkualitas dengan harga terjangkau, 
                siap diantar ke lokasi Anda.
            </p>

            <div class="buttons">
                <a href="#" class="btn primary">Pesan Sekarang</a>
                <a href="#" class="btn secondary">Lihat Menu</a>
            </div>

            <div class="info">
                <div>
                    <strong>⏰ Jam Operasional</strong><br>
                    08:00 - 21:00
                </div>
                <div>
                    <strong>📍 Area Pengiriman</strong><br>
                    Semarang & Sekitarnya
                </div>
            </div>
        </div>

        <div class="hero-image">
            <!-- Ganti gambar sesuai kebutuhan -->
            <img src="" alt="Rice Box Image">
        </div>
    </section>

</body>
</html>
<section id="menu" class="menu-section">
    <div class="menu-header">
        <span class="menu-badge">Menu Kami</span>
        <h2>Pilihan Rice Bowl Favorit</h2>
        <p>
            Berbagai pilihan rice Bowl dengan cita rasa yang menggugah selera, 
            dibuat dengan bahan berkualitas dan bumbu pilihan.
        </p>
    </div>

    <!-- FILTER BUTTONS -->
    <div class="menu-filter">
        <button class="filter active">Semua</button>
        <button class="filter">Ayam</button>
        <button class="filter">Sapi</button>
        <button class="filter">Seafood</button>
        <button class="filter">Vegetarian</button>
    </div>

    <!-- MENU GRID -->
    <div class="menu-grid">

        <!-- CARD 1 -->
        <div class="menu-card">
            <div class="card-img">
                <img src="images/geprek.jpg" alt="Rice Box Ayam Geprek">
                <span class="rating">⭐ 4.8</span>
                <span class="badge">Popular</span>
            </div>
            <h3>Rice Bowl Ayam Geprek</h3>
            <p class="price">Rp 22.000</p>
        </div>

        <!-- CARD 2 -->
        <div class="menu-card">
            <div class="card-img">
                <img src="images/teriyaki.jpg" alt="Rice Box Teriyaki">
                <span class="rating">⭐ 4.7</span>
                <span class="badge">Popular</span>
            </div>
            <h3>Rice Bowl Teriyaki</h3>
            <p class="price">Rp 25.000</p>
        </div>

        <!-- CARD 3 -->
        <div class="menu-card">
            <div class="card-img">
                <img src="images/beef.jpg" alt="Rice Box Rendang">
                <span class="rating">⭐ 4.9</span>
                <span class="badge">Popular</span>
            </div>
            <h3>Rice Bowl Beef</h3>
            <p class="price">Rp 27.000</p>
        </div>

        <!-- CARD 4 -->
        <div class="menu-card">
            <div class="card-img">
                <img src="images/katsu.jpg" alt="Rice Box Ayam Katsu">
                <span class="rating">⭐ 4.6</span>
                <span class="badge">Popular</span>
            </div>
            <h3>Rice Bowl Ayam Katsu</h3>
            <p class="price">Rp 24.000</p>
        </div>

    </div>
</section>
<style>
/* MENU SECTION */
.menu-section {
    padding: 60px;
    text-align: center;
}

.menu-header h2 {
    font-size: 28px;
    margin-top: 10px;
}

.menu-header p {
    width: 60%;
    margin: auto;
    color: #666;
    font-size: 15px;
    line-height: 1.6;
}

.menu-badge {
    display: inline-block;
    background: #ffe7c5;
    color: #ff7a00;
    padding: 8px 18px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 14px;
}

/* FILTER */
.menu-filter {
    margin-top: 30px;
}

.menu-filter .filter {
    padding: 10px 18px;
    border-radius: 8px;
    background: white;
    border: 2px solid #ddd;
    margin-right: 8px;
    cursor: pointer;
    font-weight: 600;
}

.menu-filter .active {
    background: #ff7a00;
    color: white;
    border-color: #ff7a00;
}

/* GRID */
.menu-grid {
    margin-top: 40px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

/* CARD */
.menu-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    text-align: left;
    padding-bottom: 15px;
}

.card-img {
    position: relative;
}

.card-img img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

/* Rating badge */
.rating {
    position: absolute;
    top: 10px;
    left: 10px;
    background: white;
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: bold;
}

/* Popular badge */
.badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #ff7a00;
    padding: 5px 10px;
    border-radius: 8px;
    color: white;
    font-size: 13px;
    font-weight: bold;
}

.menu-card h3 {
    margin: 15px;
    font-size: 18px;
}

.price {
    margin: 0 15px;
    color: #ff6b00;
    font-weight: bold;
}
</style>
<section class="menu-list">
    <div class="menu-grid">

        <!-- CARD 1 -->
        <div class="menu-card2">
            <div class="menu-img">
                <img src="images/bulgogi.jpg" alt="Rice Box Beef Bulgogi">
                <span class="rating2">⭐ 4.8</span>
            </div>

            <h3>Rice Box Beef Bulgogi</h3>
            <p class="desc">Daging sapi bulgogi khas Korea</p>

            <div class="price-row">
                <span class="price2">Rp 28.000</span>
                <button class="add-btn"><span>+</span> Tambah</button>
            </div>
        </div>

        <!-- CARD 2 -->
        <div class="menu-card2">
            <div class="menu-img">
                <img src="images/capcay.jpg" alt="Rice Box Capcay">
                <span class="rating2">⭐ 4.5</span>
            </div>

            <h3>Rice Box Capcay</h3>
            <p class="desc">Sayuran segar dengan kuah yang lezat</p>

            <div class="price-row">
                <span class="price2">Rp 15.000</span>
                <button class="add-btn"><span>+</span> Tambah</button>
            </div>
        </div>

        <!-- CARD 3 -->
        <div class="menu-card2">
            <div class="menu-img">
                <img src="images/udang.jpg" alt="Rice Box Udang Asam Manis">
                <span class="rating2">⭐ 4.7</span>
                <span class="popular2">Popular</span>
            </div>

            <h3>Rice Box Udang Asam Manis</h3>
            <p class="desc">Udang goreng dengan saus asam manis</p>

            <div class="price-row">
                <span class="price2">Rp 30.000</span>
                <button class="add-btn"><span>+</span> Tambah</button>
            </div>
        </div>

        <!-- CARD 4 -->
        <div class="menu-card2">
            <div class="menu-img">
                <img src="images/kecombrang.jpg" alt="Rice Box Ayam Kecombrang">
                <span class="rating2">⭐ 4.6</span>
            </div>

            <h3>Rice Box Ayam Kecombrang</h3>
            <p class="desc">Ayam dengan bumbu kecombrang khas Bali</p>

            <div class="price-row">
                <span class="price2">Rp 19.000</span>
                <button class="add-btn"><span>+</span> Tambah</button>
            </div>
        </div>

    </div>
</section>
<style>

/* GRID */
.menu-list {
    padding: 40px 60px;
}

.menu-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

/* CARD STYLE */
.menu-card2 {
    background: white;
    border-radius: 18px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    padding-bottom: 20px;
    overflow: hidden;
}

/* IMAGE */
.menu-img {
    position: relative;
}

.menu-img img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-top-left-radius: 18px;
    border-top-right-radius: 18px;
}

/* Rating badge */
.rating2 {
    position: absolute;
    top: 12px;
    left: 12px;
    background: white;
    padding: 6px 12px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

/* Popular badge */
.popular2 {
    position: absolute;
    top: 12px;
    right: 12px;
    background: #ff7a00;
    padding: 6px 12px;
    border-radius: 8px;
    color: white;
    font-weight: 600;
    font-size: 13px;
}

/* TEXT */
.menu-card2 h3 {
    margin: 15px;
    font-size: 18px;
}

.desc {
    margin: -5px 15px 15px;
    color: #777;
    font-size: 14px;
}

/* PRICE + BUTTON */
.price-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 15px;
}

.price2 {
    color: #ff6b00;
    font-weight: bold;
}

/* ADD BUTTON */
.add-btn {
    display: flex;
    align-items: center;
    gap: 5px;
    background: #ff6b00;
    color: white;
    border: none;
    padding: 8px 14px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
}

.add-btn span {
    font-size: 18px;
    font-weight: bold;
}

</style>
