<?php
include_once dirname(__DIR__, 2) . '/config/helper.php';
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="utf-8" />
    <title>TimeSync - Manajemen Jadwal Kegiatan UKM</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/global.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('assets/css/styleHome.css') ?>" />
  </head>
  <body>
    <header class="main-header">
      <nav class="main-nav">
        <div class="logo">
          <h1>TimeSync</h1>
        </div>
        <ul class="nav-links">
          <li><a href="#about">About</a></li>
          <li><a href="#ukm">UKM</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </nav>
    </header>
    <main>
      <section class="hero">
        <div class="hero-content">
          <h2>HALO SELAMAT DATANG</h2>
          <h1>Solusi Cerdas untuk Manajemen Jadwal Kegiatan UKM</h1>
          <p>Kelola jadwal kegiatan berbagai UKM dengan mudah, efisien, dan terorganisir</p>
          <a href="index.php?page=login" class="cta-button">Login</a>
        </div>
        <div class="hero-image">
          <img src="assets/images/TIMESYNC LOGO.png" alt="TimeSync Logo" />
        </div>
      </section>
      <section id="about" class="about">
        <h2>TENTANG WEBSITE</h2>
        <p>
          TIMESYNC adalah platform digital inovatif yang dirancang untuk membantu pengurus UKM dalam mengelola kegiatan,
          jadwal, dan komunikasi secara lebih efisien. Dengan sistem terpusat dan terstruktur, TIMESYNC memastikan
          setiap agenda UKM dapat berjalan lancar, mengurangi gangguan teknis, serta mengoptimalkan waktu sehingga semua
          kegiatan terlaksana sesuai rencana.
        </p>
        <div class="features">
          <div class="feature">
            <h3>Manajemen Jadwal</h3>
            <img src="assets/images/calendar.png" width="240px"/>
            <p>Menghindari bentrok jadwal</p>
          </div>
          <div class="feature">
            <h3>Kolaborasi UKM</h3>
            <img src="assets/images/team.png" width="240px"/>
            <p>Meningkatkan koordinasi</p>
          </div>
          <div class="feature">
            <h3>Efisiensi Waktu</h3>
            <img src="assets/images/clock.png" width="240px"/>
            <p>Menjaga alur komunikasi</p>
          </div>
        </div>
      </section>
      <br>
      <section id="ukm" class="ukm-list">
        <h2>UKM TERDAFTAR</h2>
        <div class="ukm-grid">
          <?php foreach ($ukm_list as $ukm): ?>
            <article class="ukm-card">
              <img src="assets/images/<?= $ukm['logo_url'] ?? 'default.jpg' ?>" alt="Logo <?= $ukm['nama_ukm'] ?>">
              <h3><?= strtoupper($ukm['nama_ukm']) ?></h3>
              <a href="index.php?page=detail_ukm&id=<?= $ukm['ukm_id'] ?>" class="more-info">MORE INFORMATION</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    </main>
    <footer id="contact">
      <h2>CONTACT</h2>
      <div class="contact-info">
        <a href="mailto:info@timesync.com">info@timesync.com</a>
        <a href="tel:+6281234567890">+62 812 3456 7890</a>
      </div>
      <p>&copy; 2023 TimeSync. All rights reserved.</p>
    </footer>
  </body>
</html>

