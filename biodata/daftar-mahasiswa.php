<?php
// Sesuaikan nama file koneksi Anda, misal: connection.php atau koneksi.php
include 'connection.php';

// --- PROSES MENGHAPUS DATA SECARA AMAN ---
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    if (isset($_GET['nim']) && !empty(trim($_GET['nim']))) {
        
        $nim_hapus = mysqli_real_escape_string($conn, trim($_GET['nim']));
        
        // Ambil nama file foto terlebih dahulu untuk dihapus dari folder uploads
        $query_foto = mysqli_query($conn, "SELECT foto_profil FROM mahasiswa WHERE nim='$nim_hapus'");
        if ($query_foto && mysqli_num_rows($query_foto) > 0) {
            $data_foto = mysqli_fetch_assoc($query_foto);
            if (!empty($data_foto['foto_profil']) && $data_foto['foto_profil'] != 'Kosong') {
                if (file_exists("uploads/" . $data_foto['foto_profil'])) {
                    unlink("uploads/" . $data_foto['foto_profil']); 
                }
            }
        }

        // Eksekusi perintah hapus
        $sql_hapus = "DELETE FROM mahasiswa WHERE nim='$nim_hapus'";
        $eksekusi_hapus = mysqli_query($conn, $sql_hapus);
        
        if ($eksekusi_hapus) {
            echo "<script>alert('Data berhasil dihapus!'); window.location.href='daftar-mahasiswa.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data!'); window.location.href='daftar-mahasiswa.php';</script>";
        }
        exit();
    }
}

// --- AMBIL DATA DENGAN PAKSAAN COLLATION (SOLUSI ANTI ILLEGAL MIX OF COLLATIONS) ---
$query = "SELECT m.*, k.nama_kota, kc.nama_kecamatan 
          FROM mahasiswa m
          LEFT JOIN kota k ON m.id_kota COLLATE utf8mb4_general_ci = k.id_kota COLLATE utf8mb4_general_ci
          LEFT JOIN kecamatan kc ON m.id_kecamatan COLLATE utf8mb4_general_ci = kc.id_kecamatan COLLATE utf8mb4_general_ci";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .foto-mhs { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5 mb-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Daftar Mahasiswa</h4>
            <a href="index.php" class="btn btn-light btn-sm fw-bold">Tambah Data</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Gender</th>
                            <th>Tanggal Lahir</th>
                            <th>Agama</th>
                            <th>Prodi</th>
                            <th>UKM</th>
                            <th>Kota</th>
                            <th>Kecamatan</th>
                            <th>Penghasilan Ortu</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            $no = 1;
                            while($row = mysqli_fetch_assoc($result)) {
                                // Menghindari ketidaksamaan nama kolom di DB
                                $val_nim = isset($row['nim']) ? $row['nim'] : (isset($row['NIM']) ? $row['NIM'] : '-');
                                $val_gender = isset($row['jenis_kelamin']) ? $row['jenis_kelamin'] : (isset($row['gender']) ? $row['gender'] : '-');
                                $val_penghasilan = isset($row['Penghasilan_Orang_tua']) ? $row['Penghasilan_Orang_tua'] : (isset($row['penghasilan']) ? $row['penghasilan'] : '-');
                                
                                // Set data string kota dan kecamatan hasil join
                                $val_kota = !empty($row['nama_kota']) ? $row['nama_kota'] : '-';
                                $val_kecamatan = !empty($row['nama_kecamatan']) ? $row['nama_kecamatan'] : '-';
                                $val_foto = isset($row['foto_profil']) ? $row['foto_profil'] : (isset($row['foto']) ? $row['foto'] : '');
                        ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td><?= $row['nama']; ?></td>
                                <td class="text-center fw-bold"><?= $val_nim; ?></td>
                                <td class="text-center"><?= $val_gender; ?></td>
                                <td class="text-center"><?= $row['tanggal_lahir']; ?></td>
                                <td><?= $row['agama']; ?></td>
                                <td><?= $row['prodi']; ?></td>
                                <td><?= $row['ukm']; ?></td>
                                <td><?= $val_kota; ?></td>
                                <td><?= $val_kecamatan; ?></td>
                                <td><?= $val_penghasilan; ?></td>
                                <td class="text-center">
                                    <?php if(!empty($val_foto) && $val_foto != 'Kosong') { ?>
                                        <img src="uploads/<?= $val_foto; ?>" class="foto-mhs border" alt="Foto">
                                    <?php } else { ?>
                                        <span class="text-muted small">Kosong</span>
                                    <?php } ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="edit.php?nim=<?= $val_nim; ?>" class="btn btn-warning btn-sm fw-bold text-dark px-3">Edit</a>
                                        <a href="?aksi=hapus&nim=<?= $val_nim; ?>" 
                                           class="btn btn-danger btn-sm fw-bold px-3" 
                                           onclick="return confirm('Apakah Anda yakin ingin menghapus data <?= $row['nama']; ?>?');">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='13' class='text-center text-danger fw-bold py-3'>Belum ada data mahasiswa atau terjadi gangguan database.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>