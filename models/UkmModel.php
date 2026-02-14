<?php
function getAllUkm($conn) {
    $result = $conn->query("SELECT * FROM ukm");
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    return $data;
}

function getUkmById($conn, $id) {
    $id = intval($id);
    $sql = "SELECT * FROM ukm WHERE ukm_id = $id LIMIT 1";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result);
}

function tambahUkm($conn, $nama, $tentang, $visi, $misi, $logo) {
    $stmt = $conn->prepare("INSERT INTO ukm (nama_ukm, tentang, visi, misi, logo_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nama, $tentang, $visi, $misi, $logo);
    return $stmt->execute();
}

function updateUkm($conn, $id, $nama, $tentang, $visi, $misi, $logo = null) {
    if ($logo) {
        $stmt = $conn->prepare("UPDATE ukm SET nama_ukm=?, tentang=?, visi=?, misi=?, logo_url=? WHERE ukm_id=?");
        $stmt->bind_param("sssssi", $nama, $tentang, $visi, $misi, $logo, $id);
    } else {
        $stmt = $conn->prepare("UPDATE ukm SET nama_ukm=?, tentang=?, visi=?, misi=? WHERE ukm_id=?");
        $stmt->bind_param("ssssi", $nama, $tentang, $visi, $misi, $id);
    }
    return $stmt->execute();
}

function hapusUkm($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM ukm WHERE ukm_id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
?>
