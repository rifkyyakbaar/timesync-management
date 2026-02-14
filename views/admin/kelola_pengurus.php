<?php include_once dirname(__DIR__, 2) . '/config/helper.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pengurus - Admin</title>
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
                <h1>Kelola Pengurus</h1>
                <p>Manajemen struktur pengurus UKM</p>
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
            <h2 class="mb-0">Daftar Pengurus</h2>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#pengurusModal">
                <i class="bi bi-plus-circle"></i> Tambah Pengurus
            </button>
        </div>

        <?php foreach ($ukms as $ukm): ?>
            <h4 class="mt-4"><?= htmlspecialchars($ukm['nama_ukm']) ?></h4>

            <?php
            // Cek apakah UKM ini punya pengurus yang ditambahkan dalam 7 hari terakhir
            $showDownload = false;
            foreach ($pengurus[$ukm['ukm_id']] ?? [] as $p) {
                $createdAt = new DateTime($p['created_at']);
                $now = new DateTime();
                $interval = $createdAt->diff($now);
                if ($interval->days <= 7) {
                    $showDownload = true;
                    break;
                }
            }
            ?>

            <?php if ($showDownload): ?>
                <div class="mb-2">
                    <a href="controllers/pdf/generate_pengurus_pdf.php?ukm_id=<?= $ukm['ukm_id'] ?>"
                       class="btn btn-outline-primary btn-sm" target="_blank">
                        <i class="bi bi-file-earmark-pdf"></i> Unduh PDF Pengurus (UKM Ini)
                    </a>
                </div>
            <?php endif; ?>

            <?php if (!empty($pengurus[$ukm['ukm_id']])): ?>
                <table class="table table-bordered pengurus-table display" style="width:100%">
                    <thead class="table-success">
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Jabatan</th>
                            <th>Divisi</th>
                            <th>Periode</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pengurus[$ukm['ukm_id']] as $p): ?>
                            <tr>
                                <td><?= htmlspecialchars($p['nama']) ?></td>
                                <td><?= htmlspecialchars($p['email']) ?></td>
                                <td><?= htmlspecialchars($p['jabatan']) ?></td>
                                <td><?= htmlspecialchars($p['divisi']) ?></td>
                                <td><?= htmlspecialchars($p['periode_kepengurusan']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning edit-btn"
                                        data-id="<?= $p['pengurus_id'] ?>"
                                        data-nama="<?= htmlspecialchars($p['nama']) ?>"
                                        data-email="<?= htmlspecialchars($p['email']) ?>"
                                        data-jabatan="<?= htmlspecialchars($p['jabatan']) ?>"
                                        data-divisi="<?= htmlspecialchars($p['divisi']) ?>"
                                        data-periode="<?= htmlspecialchars($p['periode_kepengurusan']) ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <a href="index.php?page=hapus_pengurus&id=<?= $p['pengurus_id'] ?>"
                                       onclick="return confirm('Hapus pengurus ini?')"
                                       class="btn btn-sm btn-danger">
                                       <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="text-muted fst-italic">Belum ada pengurus untuk UKM ini.</p>
            <?php endif; ?>
            <hr>
        <?php endforeach; ?>
    </div>

    <footer class="footer"></footer>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="pengurusModal" tabindex="-1" aria-labelledby="pengurusModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="index.php?page=simpan_pengurus" method="POST" class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="pengurusModalLabel">Tambah/Edit Pengurus</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="pengurus_id" id="pengurus_id">
            <div class="mb-3">
                <label for="ukm_id" class="form-label">UKM</label>
                <select class="form-select" name="ukm_id" id="ukm_id" required>
                    <option value="">-- Pilih UKM --</option>
                    <?php foreach ($ukms as $ukm): ?>
                        <option value="<?= $ukm['ukm_id'] ?>"><?= htmlspecialchars($ukm['nama_ukm']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" id="nama" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email Pengurus</label>
                <input type="email" class="form-control" name="email" id="email" required>
            </div>
            <div class="mb-3">
                <label for="jabatan" class="form-label">Jabatan</label>
                <input type="text" class="form-control" name="jabatan" id="jabatan" required>
            </div>
            <div class="mb-3">
                <label for="divisi" class="form-label">Divisi</label>
                <input type="text" class="form-control" name="divisi" id="divisi">
            </div>
            <div class="mb-3">
                <label for="periode" class="form-label">Periode</label>
                <input type="text" class="form-control" name="periode" id="periode" required>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url('assets/js/kelola_pengurus.js') ?>"></script>
</body>
</html>
