<?php
include 'connection.php';


if (!isset($_GET['nim']) || empty($_GET['nim'])) {
    echo "<script>alert('NIM tidak ditemukan di URL!'); window.location.href='daftar-mahasiswa.php';</script>";
    exit();
}

$nim = $_GET['nim'];


$query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim = '$nim' OR NIM = '$nim'");
$data = mysqli_fetch_assoc($query);


if (!$data) {
    echo "<script>alert('Data mahasiswa tidak ditemukan di database!'); window.location.href='daftar-mahasiswa.php';</script>";
    exit();
}


$db_nim = isset($data['NIM']) ? $data['NIM'] : (isset($data['nim']) ? $data['nim'] : $nim);


if (isset($_POST['update'])) {
    $nama          = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $agama         = $_POST['agama'];
    $prodi         = $_POST['prodi'];
    $ukm           = $_POST['ukm'];
    
    $foto_lama     = isset($data['foto_profil']) ? $data['foto_profil'] : '';
    $nama_foto_baru = $foto_lama; // Jika tidak ganti foto, tetap pakai yang lama

    
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === 0) {
        $nama_file = $_FILES['foto_profil']['name'];
        $tmp_name  = $_FILES['foto_profil']['tmp_name'];
        
        $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
        $ekstensi_valid = ['jpg', 'jpeg', 'png'];
        
        if (in_array($ekstensi, $ekstensi_valid)) {        
            $nama_foto_baru = time() . '_' . $nama_file;
            
            if (move_uploaded_file($tmp_name, 'uploads/' . $nama_foto_baru)) {
                if (!empty($foto_lama) && file_exists("uploads/" . $foto_lama)) {
                    unlink("uploads/" . $foto_lama);
                }
            }
        } else {
            echo "<script>alert('Format foto wajib JPG, JPEG, atau PNG!');</script>";
        }
    }

   
    $sql_update = "UPDATE mahasiswa SET 
                    nama = '$nama', 
                    jenis_kelamin = '$jenis_kelamin', 
                    tanggal_lahir = '$tanggal_lahir', 
                    agama = '$agama', 
                    prodi = '$prodi', 
                    ukm = '$ukm', 
                    foto_profil = '$nama_foto_baru' 
                  WHERE nim = '$db_nim' OR NIM = '$db_nim'";

    if (mysqli_query($conn, $sql_update)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location.href='daftar-mahasiswa.php';</script>";
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui data: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .preview-foto { width: 100px; height: 100px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5 mb-5">
    <div class="card shadow" style="max-width: 700px; margin: 0 auto;">
        <div class="card-header bg-warning text-dark fw-bold">
            <h4 class="mb-0">Form Edit Mahasiswa</h4>
        </div>
        <div class="card-body">
            <form action="" method="POST" enctype="multipart/form-data">
                
                <div class="mb-3">
                    <label class="form-label fw-bold">NIM</label>
                    <input type="text" class="form-control bg-secondary-subtle" value="<?= $db_nim; ?>" disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= isset($data['nama']) ? $data['nama'] : ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Jenis Kelamin</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="l" value="Laki-laki" <?= (isset($data['jenis_kelamin']) && $data['jenis_kelamin'] == 'Laki-laki') ? 'checked' : ''; ?> required>
                            <label class="form-check-label" for="l">Laki-laki</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="p" value="Perempuan" <?= (isset($data['jenis_kelamin']) && $data['jenis_kelamin'] == 'Perempuan') ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="p">Perempuan</label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="<?= isset($data['tanggal_lahir']) ? $data['tanggal_lahir'] : ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Agama</label>
                    <?php $agama_mhs = isset($data['agama']) ? $data['agama'] : ''; ?>
                    <select name="agama" class="form-select" required>
                        <option value="Islam" <?= ($agama_mhs == 'Islam') ? 'selected' : ''; ?>>Islam</option>
                        <option value="Kristen" <?= ($agama_mhs == 'Kristen') ? 'selected' : ''; ?>>Kristen</option>
                        <option value="Katolik" <?= ($agama_mhs == 'Katolik') ? 'selected' : ''; ?>>Katolik</option>
                        <option value="Hindu" <?= ($agama_mhs == 'Hindu') ? 'selected' : ''; ?>>Hindu</option>
                        <option value="Buddha" <?= ($agama_mhs == 'Buddha') ? 'selected' : ''; ?>>Buddha</option>
                        <option value="Khonghucu" <?= ($agama_mhs == 'Khonghucu') ? 'selected' : ''; ?>>Khonghucu</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Program Studi</label>
                    <input type="text" name="prodi" class="form-control" value="<?= isset($data['prodi']) ? $data['prodi'] : ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">UKM yang Diikuti</label>
                    <input type="text" name="ukm" class="form-control" value="<?= isset($data['ukm']) ? $data['ukm'] : ''; ?>">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Foto Profil</label>
                    <div class="mb-2">
                        <?php if(!empty($foto_lama) && file_exists("uploads/" . $foto_lama)) { ?>
                            <img src="uploads/<?= $foto_lama; ?>" class="preview-foto border" alt="Foto">
                        <?php } else { ?>
                            <span class="badge bg-secondary p-2 d-inline-block">Tidak ada foto lama</span>
                        <?php } ?>
                    </div>
                    <input type="file" name="foto_profil" class="form-control">
                    <div class="form-text text-muted">Kosongkan saja jika tidak ingin mengubah foto.</div>
                </div>

                <div class="d-flex gap-2 justify-content-end border-top pt-3">
                    <a href="daftar-mahasiswa.php" class="btn btn-secondary px-4">Batal</a>
                    <button type="submit" name="update" class="btn btn-primary px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>