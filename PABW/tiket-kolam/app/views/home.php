<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Waterbom Tirta Indah Majalengka</title>
<link rel="stylesheet" href="theme.css">
</head>
<body>
<div class="site" id="home">

<header class="topbar">
    <a class="brand" href="#home">
        <span class="brand-mark">≋</span>
        <span>
            WATERBOM
            <small>TIRTA INDAH · MAJALENGKA</small>
        </span>
    </a>

    <nav class="nav">
        <a href="#tentang">Tentang</a>
        <a href="#wahana">Wahana</a>
        <a href="#kunjungan">Kunjungan</a>
        <a href="index.php?page=tiket">Cek tiket</a>
        <a href="index.php?page=admin">Admin</a>
        <a class="nav-cta" href="#pesan">Pesan tiket</a>
    </nav>
</header>

<main>

<!-- HALAMAN UTAMA -->
<section class="hero">
    <div class="hero-copy">
        <div class="eyebrow">
            <i></i>
            Liburan seru di Majalengka
        </div>

        <h1>
            Saatnya basah-basahan,
            <span>lupakan rutinitas.</span>
        </h1>

        <p>
            Temukan keseruan bermain air, bersantai, dan menghabiskan
            waktu bersama orang-orang tersayang di Waterbom Tirta Indah.
        </p>

        <div class="actions">
            <a class="btn btn-light" href="#wahana">
                Jelajahi wahana ↓
            </a>

            <a class="btn btn-ghost" href="#kunjungan">
                Info kunjungan ↗
            </a>
        </div>

        <div class="hero-note">
            <div class="avatars">
                <span>☀</span>
                <span>🌊</span>
                <span>☺</span>
            </div>

            <span>
                Tempat untuk tertawa, bermain, dan bikin kenangan.
            </span>
        </div>
    </div>

    <!-- Ilustrasi wisata air -->
    <div class="hero-art">
        <div class="scene">
            <div class="sun"></div>

            <div class="palm">
                <div class="trunk"></div>
                <div class="leaf l1"></div>
                <div class="leaf l2"></div>
                <div class="leaf l3"></div>
                <div class="leaf l4"></div>
            </div>

            <div class="slide">
                <div class="slide-track"></div>
                <div class="slide-support"></div>
            </div>

            <div class="pool">
                <div class="wave"></div>
                <div class="wave w2"></div>
            </div>

            <div class="tube"></div>
            <div class="spark s1">✦</div>
            <div class="spark s2">✧</div>
            <div class="spark s3">✦</div>

            <div class="float-card">
                <small>WAKTUNYA</small>
                <b>Water fun!</b>
                <strong>∞ seru</strong>
            </div>
        </div>
    </div>
</section>

<!-- STATISTIK -->
<div class="stats">
    <div class="stat">
        <strong>🌊 Main air</strong>
        <span>Segarkan hari liburmu</span>
    </div>

    <div class="stat">
        <strong>👨‍👩‍👧‍👦 Bareng keluarga</strong>
        <span>Seru dinikmati bersama</span>
    </div>

    <div class="stat">
        <strong>📍 Majalengka</strong>
        <span>Destinasi rekreasi lokal</span>
    </div>
</div>

<!-- TENTANG DAN WAHANA -->
<section class="section" id="tentang">
    <div class="section-head">
        <div>
            <div class="kicker">Tentang destinasi</div>
            <h2>
                Liburan sederhana,<br>
                kenangan luar biasa.
            </h2>
        </div>

        <p>
            Waterbom Tirta Indah menjadi ide destinasi untuk menikmati
            waktu santai dengan suasana bermain air. Ajak teman, pasangan,
            atau keluarga untuk membuat hari libur lebih berwarna.
        </p>
    </div>

    <div class="cards" id="wahana">

        <article class="card">
            <img class="card-foto" src="assets/img/kartu-1.jpg" alt="Kolam dengan stroberi raksasa">
            <div class="card-body">
                <h3>Wahana stroberi</h3>
                <p>Main air di bawah stroberi raksasa dan meluncur di seluncuran yang ada di tepi kolam.</p>
                <span class="tag">SERU & MENYEGARKAN</span>
            </div>
        </article>

        <article class="card">
            <img class="card-foto" src="assets/img/kartu-2.jpg" alt="Kolam melengkung dengan latar gunung">
            <div class="card-body">
                <h3>Berenang dengan pemandangan gunung</h3>
                <p>Nikmati kolam luas berbentuk melengkung dengan deretan pohon palem dan gunung di kejauhan.</p>
                <span class="tag">PEMANDANGAN INDAH</span>
            </div>
        </article>

        <article class="card">
            <img class="card-foto" src="assets/img/kartu-3.jpg" alt="Kolam luas dengan latar perbukitan">
            <div class="card-body">
                <h3>Santai di tepi kolam</h3>
                <p>Berenang di kolam lebar, lalu beristirahat di saung sambil memandang perbukitan hijau.</p>
                <span class="tag">WAKTUNYA HEALING</span>
            </div>
        </article>

    </div>
</section>

<section class="section" id="pesan"><div class="pesan">
  <h2>Pesan tiket online</h2>
  <form method="post" action="index.php#pesan" class="kartu">
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <?= csrf() ?>
    <label>Kolam renang<select name="kolam" id="kolam">
      <?php foreach ($kolam as $id => $k): ?>
      <option value="<?= $id ?>" <?= ($_POST['kolam'] ?? 1) == $id ? 'selected' : '' ?>><?= e($k['nama']) ?> (<?= e($k['jam']) ?> WIB)</option>
      <?php endforeach; ?>
    </select></label>
    <label>Nama pemesan<input name="nama" required maxlength="100" value="<?= e($_POST['nama'] ?? '') ?>"></label>
    <label>Nomor HP<input name="hp" type="tel" required pattern="[0-9]{9,15}" value="<?= e($_POST['hp'] ?? '') ?>"></label>
    <label>Tanggal berkunjung<input name="tanggal" id="tanggal" type="date" required min="<?= date('Y-m-d') ?>" value="<?= e($_POST['tanggal'] ?? '') ?>"></label>
    <label>Dewasa<input name="dewasa" id="dewasa" type="number" min="0" max="50" value="<?= e($_POST['dewasa'] ?? 1) ?>"></label>
    <label>Anak<input name="anak" id="anak" type="number" min="0" max="50" value="<?= e($_POST['anak'] ?? 0) ?>"></label>
    <p class="total">Total: <strong id="total"></strong></p>
    <button>Pesan tiket</button>
  </form>
</div></section>

<!-- INFORMASI KUNJUNGAN -->
<section class="section" id="kunjungan" style="padding-top:0">
    <div class="visit">

        <div>
            <div class="kicker">Rencanakan kunjungan</div>

            <h2>Siapkan hari liburmu dari sekarang.</h2>

            <p>
                Yuk, rencanakan liburanmu! Berikut informasi harga tiket
                dan jam operasional berdasarkan informasi yang tersedia.
                Harga dapat berubah, jadi pastikan kembali kepada
                pengelola sebelum berkunjung.
            </p>

            <div class="visit-list">

                <div class="visit-item">
                    <b>🎟️ Tiket dewasa · Senin–Jumat</b>
                    <span>Rp20.000 per orang</span>
                </div>

                <div class="visit-item">
                    <b>🎟️ Tiket anak · Senin–Jumat</b>
                    <span>Rp15.000 per anak</span>
                </div>

                <div class="visit-item">
                    <b>🎉 Tiket dewasa · Weekend/libur</b>
                    <span>Rp25.000 per orang</span>
                </div>

                <div class="visit-item">
                    <b>🎉 Tiket anak · Weekend/libur</b>
                    <span>Rp20.000 per anak</span>
                </div>

                <div class="visit-item">
                    <b>🕘 Jam operasional</b>
                    <span>Setiap hari, 08.00–16.00 WIB</span>
                </div>

                <div class="visit-item">
                    <b>📍 Lokasi</b>
                    <span>Waterbom Tirta Indah, Rajagaluh, Majalengka</span>
                </div>

                <div class="visit-item">
                    <b>☎️ Kontak WhatsApp</b>
                    <span>
                        <a href="https://wa.me/6289504756490"
                           target="_blank"
                           rel="noopener noreferrer"
                           style="color:#087eaa;font-weight:800">
                            Hubungi pengelola ↗
                        </a>
                    </span>
                </div>

            </div>

            <a class="btn btn-light"
               style="background:#087eaa;color:#fff"
               href="https://www.google.com/maps/search/?api=1&query=Waterbom+Tirta+Indah+Majalengka"
               target="_blank"
               rel="noopener noreferrer">
                Lihat lokasi di Google Maps ↗
            </a>
        </div>

        <div class="map-card">
            <div>
                <div class="pin">📍</div>
                <h3>Waterbom Tirta Indah</h3>
                <p>Rajagaluh, Majalengka, Jawa Barat</p>

                <a class="map-button"
                   href="https://www.google.com/maps/search/?api=1&query=Waterbom+Tirta+Indah+Majalengka"
                   target="_blank"
                   rel="noopener noreferrer"
                   style="display:inline-block">
                    Buka petunjuk lokasi ↗
                </a>
            </div>
        </div>

    </div>
</section>

<!-- GALERI FOTO -->
<section class="section" id="galeri"
         style="padding-top:0;padding-bottom:45px">

    <div class="section-head">
        <div>
            <div class="kicker">Galeri lokasi</div>
            <h2>Lihat suasana Tirta Indah.</h2>
        </div>

        <p>
            Foto kolam renang dan suasana di sekitar lokasi.
        </p>
    </div>

    <div class="photo-gallery">

        <!-- FOTO PERTAMA: SUASANA ALAM DAN JEMBATAN -->
        <img
            src="assets/img/tirta-1.jpg"
            alt="Suasana alam dan jembatan di Waterbom Tirta Indah"
            onerror="this.onerror=null;this.alt='Foto jembatan tidak ditemukan. Periksa folder images.'"
        >

        <!-- FOTO KEDUA: KOLAM RENANG -->
        <img
            src="assets/img/tirta-2.jpg"
            alt="Foto kolam renang Waterbom Tirta Indah"
            onerror="this.onerror=null;this.alt='Foto kolam tidak ditemukan. Periksa folder images.'"
        >

    </div>
</section>

<!-- VIDEO WISATA -->
<section class="video-section" id="video">
    <div class="section-head">
        <div>
            <div class="kicker">Video wisata</div>
            <h2>Intip keseruannya lewat video.</h2>
        </div>

        <p>Video YouTube Waterbom Tirta Indah Majalengka.</p>
    </div>

    <div class="video-box">
        <div>
            <div style="font-size:54px;margin-bottom:10px">▶</div>

            <h3 style="font-size:clamp(20px,3vw,30px);margin:0 0 10px">
                Tonton Video Waterbom Tirta Indah
            </h3>

            <p>
                Klik tombol di bawah untuk membuka video di YouTube.
                Cara ini menghindari error pemutar video di halaman lokal.
            </p>

            <a class="video-button"
               href="https://www.youtube.com/watch?v=vcvzcXnyb2E"
               target="_blank"
               rel="noopener noreferrer">
                ▶ Buka video di YouTube ↗
            </a>
        </div>
    </div>
</section>

<!-- PESAN PENUTUP -->
<section class="quote">
    <div class="quote-mark">“</div>

    <blockquote>
        Karena momen terbaik sering dimulai dari hal sederhana:
        bermain air dan tertawa bersama.
    </blockquote>

    <p>WATERBOM TIRTA INDAH · MAJALENGKA</p>
</section>

</main>

<!-- FOOTER -->
<footer>
    <div>
        <b>WATERBOM TIRTA INDAH</b><br>
        Konsep website promosi wisata
    </div>

    <div>
        © 2026 · Demo desain HTML · Informasi wisata perlu diverifikasi
    </div>
</footer>

</div>
<script>const kolam = <?= json_encode($kolam, JSON_HEX_TAG) ?>;
const libur = <?= json_encode($libur) ?>;</script>
<script src="script.js"></script>
</body>
</html>
