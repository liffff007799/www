<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">Form Data Mahasiswa</h3>
            <a href="daftar-mahasiswa.php" class="btn btn-light btn-sm fw-bold">Lihat Daftar</a>
        </div>

        <div class="card-body">
            <form action="insert.php" method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama" required>
                </div>

                <div class="mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control" id="nim" name="nim" placeholder="Masukkan NIM" required>
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Gender</label>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="laki" value="Laki-laki" required>
                        <label class="form-check-label" for="laki">Laki-laki</label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" id="perempuan" value="Perempuan" required>
                        <label class="form-check-label" for="perempuan">Perempuan</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                </div>

                <div class="mb-3">
                    <label for="agama" class="form-label">Agama</label>
                    <select class="form-select" id="agama" name="agama" required>
                        <option value="" selected disabled>Pilih Agama</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Katolik">Katolik</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Buddha">Buddha</option>
                        <option value="Konghucu">Konghucu</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="prodi" class="form-label">Program Studi</label>
                    <select class="form-select" id="prodi" name="prodi" required>
                        <option value="" selected disabled>Pilih Program Studi</option>
                        <option value="Ilmu Komputer">Ilmu Komputer</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                        <option value="Matematika">Matematika</option>
                        <option value="Sains Data">Sains Data</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">UKM (Pilihan Peminatan)</label>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ukm[]" id="seni" value="Seni">
                        <label class="form-check-label" for="seni">Seni</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ukm[]" id="olahraga" value="Olahraga">
                        <label class="form-check-label" for="olahraga">Olahraga</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ukm[]" id="robotika" value="Robotika">
                        <label class="form-check-label" for="robotika">Robotika</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ukm[]" id="pemrograman" value="Pemrograman">
                        <label class="form-check-label" for="pemrograman">Pemrograman</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ukm[]" id="kerohanian" value="Kerohanian">
                        <label class="form-check-label" for="kerohanian">Kerohanian</label>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="kota" class="form-label">Kota / Kabupaten</label>
                        <select class="form-select" id="kota" name="kota" required>
                            <option value="" selected disabled>Pilih Kota</option>
                            <?php
                            // Mengambil data kota langsung dari database
                            include 'connection.php';
                            $sql_kota = mysqli_query($conn, "SELECT * FROM kota ORDER BY nama_kota ASC");
                            while ($k = mysqli_fetch_assoc($sql_kota)) {
                                echo "<option value='".$k['id_kota']."'>".$k['nama_kota']."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="kecamatan" class="form-label">Kecamatan</label>
                        <select class="form-select" id="kecamatan" name="kecamatan" required disabled>
                            <option value="" selected disabled>Pilih Kota Terlebih Dahulu</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Penghasilan Orang Tua</label>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="penghasilan" id="p1" value="< Rp 2.000.000" required>
                        <label class="form-check-label" for="p1">Kurang dari Rp 2.000.000</label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="penghasilan" id="p2" value="Rp 2.000.000 - Rp 5.000.000">
                        <label class="form-check-label" for="p2">Rp 2.000.000 - Rp 5.000.000</label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="penghasilan" id="p3" value="Rp 5.000.001 - Rp 10.000.000">
                        <label class="form-check-label" for="p3">Rp 5.000.001 - Rp 10.000.000</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="penghasilan" id="p4" value="> Rp 10.000.000">
                        <label class="form-check-label" for="p4">Lebih dari Rp 10.000.000</label>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="foto" class="form-label">Upload Pass Foto</label>
                    <input class="form-control" type="file" id="foto" name="foto" accept="image/*">
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-success me-2">Simpan Data</button>
                    <button type="reset" class="btn btn-secondary" id="btnReset">Reset Form</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById('kota').addEventListener('change', function() {
    const idKota = this.value;
    const selectKecamatan = document.getElementById('kecamatan');

    // Beri indikasi loading saat mengambil data
    selectKecamatan.innerHTML = '<option value="" selected disabled>Memuat kecamatan...</option>';
    selectKecamatan.disabled = true;

    if (idKota) {
        // Mengirimkan request AJAX ke file get_kecamatan.php membawa id_kota yang dipilih
        fetch('get_kecamatan.php?id_kota=' + idKota)
            .then(response => response.text())
            .then(data => {
                // Mengisi dropdown kecamatan dengan tag <option> hasil cetakan file PHP
                selectKecamatan.innerHTML = data;
                selectKecamatan.disabled = false; // Buka kunci dropdown kecamatan
            })
            .catch(error => {
                console.error('Error AJAX:', error);
                selectKecamatan.innerHTML = '<option value="" selected disabled>Gagal memuat data kecamatan</option>';
            });
    }
});

// Mengembalikan dropdown kecamatan ke tampilan semula saat tombol reset diklik
document.getElementById('btnReset').addEventListener('click', function() {
    const selectKecamatan = document.getElementById('kecamatan');
    selectKecamatan.innerHTML = '<option value="" selected disabled>Pilih Kota Terlebih Dahulu</option>';
    selectKecamatan.disabled = true;
});
</script>

</body>
</html>