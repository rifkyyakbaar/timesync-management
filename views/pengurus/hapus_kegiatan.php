<?php
include_once dirname(__DIR__, 2) . '/config/config.php';

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM kegiatan WHERE kegiatan_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: index.php?page=kelola_kalender");
exit;
