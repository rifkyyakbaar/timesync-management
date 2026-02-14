<?php

function getKalenderKegiatanByUkmId($conn, $ukm_id)
{
    $sql = "SELECT k.nama_kegiatan, k.tanggal_mulai 
            FROM kalender_kegiatan kk
            JOIN kegiatan k ON kk.kegiatan_id = k.kegiatan_id
            WHERE kk.ukm_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $ukm_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}
