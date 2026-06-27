<?php
// Hubungkan ke file koneksi database Anda
include 'connection.php';

// Pastikan data dikirim melalui metode POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. TANGKAP DAN BERSIHKAN DATA INPUT BIASA
    $nama           = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $nim            = mysqli_real_escape_string($conn, trim($_POST['nim']));
    $gender         = mysqli_real_escape_string($conn, $_POST['gender']);
    $tanggal_lahir  = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $agama          = mysqli_real_escape_string($conn, $_POST['agama']);
    $prodi          = mysqli_real_escape_string($conn, $_POST['prodi']);
    $penghasilan    = mysqli_real_escape_string($conn, $_POST['penghasilan']);
    
    // Tangkap ID Kota dan ID Kecamatan hasil pilihan Dropdown AJAX
    $id_kota        = mysqli_real_escape_string($conn, $_POST['kota']);
    $id_kecamatan   = mysqli_real_escape_string($conn, $_POST['kecamatan']);

    // 2. PROSES INPUT CHECKBOX UKM (Gabungkan array menjadi string)
    if (isset($_POST['ukm']) && !empty($_POST['ukm'])) {
        // Jika memilih lebih dari satu, digabung dengan koma. Contoh: "Seni, Olahraga"
        $ukm = implode(", ", $_POST['ukm']);
    } else {
        $ukm = "Tidak Mengikuti";
    }

    // 3. PROSES VALIDASI VALIDASI DATA KEMBAR (Mencegah NIM Duplikat)
    $cek_nim = mysqli_query($conn, "SELECT nim FROM mahasiswa WHERE nim = '$nim'");
    if (mysqli_num_rows($cek_nim) > 0) {
        echo "<script>alert('Error: NIM $nim sudah terdaftar di sistem!'); window.history.back();</script>";
        exit();
    }

    // 4. PROSES UPLOAD FILE PASS FOTO
    $nama_foto_db = "Kosong"; // Nilai bawaan jika user tidak upload foto

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $file_name = $_FILES['foto']['name'];
        $file_tmp  = $_FILES['foto']['tmp_name'];
        $file_size = $_FILES['foto']['size'];
        
        // Ambil ekstensi file (jpg, jpeg, png)
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = array('jpg', 'jpeg', 'png');

        // Validasi Ekstensi File
        if (in_array($file_ext, $allowed_ext)) {
            // Batasi ukuran file (Maksimal 2MB = 2097152 bytes)
            if ($file_size <= 2097152) {
                
                // Pastikan folder 'uploads' sudah ada, jika belum buat otomatis
                if (!file_exists('uploads')) {
                    mkdir('uploads', 0777, true);
                }

                // Ubah nama file menjadi unik menggunakan NIM agar tidak saling tindih
                $nama_foto_db = "FOTO_" . $nim . "_" . time() . "." . $file_ext;
                $target_dir    = "uploads/" . $nama_foto_db;

                // Pindahkan file dari penyimpanan sementara ke folder tujuan
                if (!move_uploaded_file($file_tmp, $target_dir)) {
                    echo "<script>alert('Gagal mengunggah gambar ke server, tetapi data teks akan tetap diproses.');</script>";
                    $nama_foto_db = "Kosong";
                }

            } else {
                echo "<script>alert('Gagal: Ukuran foto terlalu besar! Maksimal beralokasi 2MB.'); window.history.back();</script>";
                exit();
            }
        } else {
            echo "<script>alert('Gagal: Format file harus JPG, JPEG, atau PNG!'); window.history.back();</script>";
            exit();
        }
    }

    // 5. EKSEKUSI QUERY INSERT KE DATABASE
    // PENTING: Urutan kolom di dalam tanda kurung pertama harus sama persis dengan urutan kolom di tabel MySQL Anda.
    $sql = "INSERT INTO mahasiswa (nama, nim, jenis_kelamin, tanggal_lahir, agama, prodi, ukm, id_kota, id_kecamatan, Penghasilan_Orang_tua, foto_profil) 
            VALUES ('$nama', '$nim', '$gender', '$tanggal_lahir', '$agama', '$prodi', '$ukm', '$id_kota', '$id_kecamatan', '$penghasilan', '$nama_foto_db')";

    $eksekusi = mysqli_query($conn, $sql);

    // 6. RESPONS KE USER
    if ($eksekusi) {
        echo "<script>alert('Data mahasiswa berhasil disimpan!'); window.location.href='daftar-mahasiswa.php';</script>";
    } else {
        // Tampilkan pesan error jika query SQL gagal dijalankan
        echo "Gagal menyimpan data ke database. Error: " . mysqli_error($conn);
    }

} else {
    // Jika file ini diakses langsung tanpa submit form
    header("Location: index.php");
    exit();
}
?>