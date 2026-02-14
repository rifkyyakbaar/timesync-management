<?php
include_once dirname(__DIR__, 2) . '/config/helper.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($ukm['nama_ukm'] ?? 'Detail UKM') ?> - TimeSync</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/global.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/styleDetail.css') ?>">
</head>
<body>
  <header class="header">
    <div class="container header-container">
      <!-- Non-clickable logo with adjusted size -->
      <img src="assets/images/TIMESYNC LOGO.png" alt="TimeSync Logo" class="header-logo" />
      
      <nav class="nav">
        <!-- Updated Home link structure -->
        <a href="index.php?page=home" class="nav-link home">Home</a>
        <a href="#footer-contact" class="nav-link">Contact</a>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- UKM Profile Card -->
      <section class="ukm-profile-card">
        <div class="ukm-logo-container">
          <img src="<?= base_url('assets/images/' . ($ukm['logo_url'] ?? 'default-logo.png')) ?>" alt="Logo UKM" class="ukm-logo" with="70">
        </div>
        <div class="ukm-info">
          <h1 class="ukm-name"><?= htmlspecialchars($ukm['nama_ukm']) ?></h1>
          <h2 class="ukm-university">Universitas Mataram</h2>
        </div>
      </section>

      <!-- About Section -->
      <section class="content-section">
        <h3 class="section-title">Deskripsi</h3>
        <p class="section-text"><?= nl2br(htmlspecialchars($ukm['tentang'])) ?></p>
      </section>

      <!-- Vision & Mission -->
      <section class="content-section">
        <h3 class="section-title">Visi dan Misi</h3>
        <div class="vision-mission-grid">
          <div class="vision-card">
            <h4 class="vm-title">Visi</h4>
            <p class="vm-text"><?= htmlspecialchars($ukm['visi']) ?></p>
          </div>
          <div class="mission-card">
            <h4 class="vm-title">Misi</h4>
            <p class="vm-text"><?= htmlspecialchars($ukm['misi']) ?></p>
          </div>
        </div>
      </section>

      <!-- Management Structure -->
      <section class="content-section">
        <h3 class="section-title">Struktur Kepengurusan</h3>
        <?php if (!empty($pengurus)): ?>
          <div class="management-table-container">
            <table class="management-table">
              <thead>
                <tr>
                  <th>Nama</th>
                  <th>Jabatan</th>
                  <th>Divisi</th>
                  <th>Periode</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($pengurus as $p): ?>
                  <tr>
                    <td><?= htmlspecialchars($p['nama_pengurus']) ?></td>
                    <td><?= htmlspecialchars($p['jabatan']) ?></td>
                    <td><?= htmlspecialchars($p['divisi']) ?></td>
                    <td><?= htmlspecialchars($p['periode']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="no-data-message">Belum ada data kepengurusan.</p>
        <?php endif; ?>
      </section>
    </div>
  </main>

  <!-- Footer -->
  <footer id="footer-contact" class="footer">
    <div class="container">
      <p class="footer-title">CONTACT</p>
      <p class="footer-info">Email: timesync@unram.ac.id | Instagram: @timesync.unram | Telepon: 08 111 01 999 91</p>
      <p class="footer-copyright">&copy; 2025 TimeSync - Universitas Mataram</p>
    </div>
  </footer>
</body>
</html>