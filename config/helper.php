<?php
function base_url($path = '') {
    return 'http://' . $_SERVER['HTTP_HOST'] . '/TIMESYNC/' . ltrim($path, '/');
}

function koneksi() {
    $host = "localhost";
    $user = "root";
    $password = "";
    $dbname = "timesync";

    $conn = new mysqli($host, $user, $password, $dbname);

    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    return $conn;
}
?>
