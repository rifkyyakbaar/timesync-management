<?php

function getJadwalGambarByUkmId($conn, $ukm_id)
{
    $sql = "SELECT jg.* FROM jadwal_gambar jg
            JOIN kegiatan k ON jg.kegiatan_id = k.kegiatan_id
            WHERE k.ukm_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $ukm_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getKegiatanByUkmId($conn, $ukm_id)
{
    $stmt = $conn->prepare("SELECT nama_kegiatan, deadline_pendaftaran, link_pendaftaran FROM kegiatan WHERE ukm_id = ? ORDER BY deadline_pendaftaran DESC");
    $stmt->bind_param("i", $ukm_id);
    $stmt->execute();
    return $stmt->get_result();
}
