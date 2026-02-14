<?php include_once dirname(__DIR__, 2) . '/config/helper.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola UKM - Admin</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/styleadmin.css') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
</head>
<body>
<div class="dashboard-admin">
    <div class="header">
        <div class="info">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin" />
            <div class="greeting">
                <h1>Kelola UKM</h1>
                <p>Manajemen data UKM</p>
            </div>
        </div>
        <div class="header-actions">
            <a class="icon-btn" href="index.php?page=dashboard_admin">
                <img src="<?= base_url('assets/images/back.png') ?>" width="40px" alt="Kembali">
            </a>
            <a class="icon-btn" href="index.php?page=logout" onclick="return confirm('Yakin ingin logout?')">
                <img src="<?= base_url('assets/images/logout.png') ?>" width="40px" alt="Logout">
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Daftar UKM</h2>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#ukmModal">
                <i class="bi bi-plus-circle"></i> Tambah UKM
            </button>
        </div>

        <table class="table table-bordered display" id="ukmTable">
            <thead class="table-success">
                <tr>
                    <th>Logo</th>
                    <th>Nama UKM</th>
                    <th>Tentang</th>
                    <th>Visi</th>
                    <th>Misi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ukms as $u): ?>
                <tr>
                    <td>
                        <?php if (!empty($u['logo_url'])): ?>
                            <img src="<?= base_url('assets/images/' . $u['logo_url']) ?>" alt="Logo UKM" width="60">
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($u['nama_ukm']) ?></td>
                    <td>
                        <?php $tentangFull = htmlspecialchars($u['tentang'] ?? '', ENT_QUOTES); ?>
                        <span class="short-text"><?= mb_strimwidth($tentangFull, 0, 50, '...') ?></span>
                        <?php if (mb_strlen($u['tentang']) > 50): ?>
                            <a href="#" class="see-more" data-full="<?= $tentangFull ?>">Lihat Selengkapnya</a>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php $visiFull = htmlspecialchars($u['visi'] ?? '', ENT_QUOTES); ?>
                        <span class="short-text"><?= mb_strimwidth($visiFull, 0, 50, '...') ?></span>
                        <?php if (mb_strlen($u['visi']) > 50): ?>
                            <a href="#" class="see-more" data-full="<?= $visiFull ?>">Lihat Selengkapnya</a>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php $misiFull = htmlspecialchars($u['misi'] ?? '', ENT_QUOTES); ?>
                        <span class="short-text"><?= mb_strimwidth($misiFull, 0, 50, '...') ?></span>
                        <?php if (mb_strlen($u['misi']) > 50): ?>
                            <a href="#" class="see-more" data-full="<?= $misiFull ?>">Lihat Selengkapnya</a>
                        <?php endif; ?>
                    </td>
                    <td>
                        <button 
                            class="btn btn-sm btn-warning edit-ukm-btn"
                            data-id="<?= $u['ukm_id'] ?>"
                            data-nama="<?= htmlspecialchars($u['nama_ukm']) ?>"
                            data-tentang="<?= htmlspecialchars($u['tentang']) ?>"
                            data-visi="<?= htmlspecialchars($u['visi']) ?>"
                            data-misi="<?= htmlspecialchars($u['misi']) ?>"
                        >
                            <i class="bi bi-pencil"></i>
                        </button>
                        <a href="index.php?page=hapus_ukm&id=<?= $u['ukm_id'] ?>" 
                           class="btn btn-sm btn-danger" 
                           onclick="return confirm('Hapus UKM ini?')">
                           <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah/Edit UKM -->
<div class="modal fade" id="ukmModal" tabindex="-1" aria-labelledby="ukmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="index.php?page=simpan_ukm" method="POST" class="modal-content" enctype="multipart/form-data">
        <div class="modal-header">
            <h5 class="modal-title" id="ukmModalLabel">Tambah/Edit UKM</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="ukm_id" id="ukm_id">
            <div class="mb-3">
                <label for="nama_ukm" class="form-label">Nama UKM</label>
                <input type="text" class="form-control" name="nama_ukm" id="nama_ukm" required>
            </div>
            <div class="mb-3">
                <label for="tentang" class="form-label">Tentang</label>
                <textarea class="form-control" name="tentang" id="tentang" rows="2"></textarea>
            </div>
            <div class="mb-3">
                <label for="visi" class="form-label">Visi</label>
                <textarea class="form-control" name="visi" id="visi" rows="2"></textarea>
            </div>
            <div class="mb-3">
                <label for="misi" class="form-label">Misi</label>
                <textarea class="form-control" name="misi" id="misi" rows="2"></textarea>
            </div>
            <div class="mb-3">
                <label for="logo" class="form-label">Logo (Opsional)</label>
                <input type="file" class="form-control" name="logo" id="logo" accept="image/*">
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
  </div>
</div>

<!-- Modal Lihat Selengkapnya -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="detailModalLabel">Detail Teks</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body" id="detailContent" style="white-space: pre-line;"></div>
    </div>
  </div>
</div>


<!-- Script -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url('assets/js/kelola_ukm.js') ?>"></script>
</body>
</html>
