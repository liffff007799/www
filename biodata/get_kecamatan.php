<?php
include 'connection.php';

// Ambil ID Kota dari URL parameter AJAX
$id_kota = isset($_GET['id_kota']) ? mysqli_real_escape_string($conn, $_GET['id_kota']) : '';

if (!empty($id_kota)) {
    // Mengambil data kecamatan berdasarkan id_kota (K01 / K02)
    $query = mysqli_query($conn, "SELECT * FROM kecamatan WHERE id_kota = '$id_kota' ORDER BY nama_kecamatan ASC");

    if (mysqli_num_rows($query) > 0) {
        echo '<option value="" selected disabled>Pilih Kecamatan</option>';
        while ($row = mysqli_fetch_assoc($query)) {
            echo '<option value="' . $row['id_kecamatan'] . '">' . $row['nama_kecamatan'] . '</option>';
        }
    } else {
        echo '<option value="" selected disabled>Kecamatan tidak ditemukan</option>';
    }
} else {
    echo '<option value="" selected disabled>Pilih Kota Terlebih Dahulu</option>';
}
?>