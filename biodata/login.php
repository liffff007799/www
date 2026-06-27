<?php
session_start();
include 'connection.php';

// Jika user sudah login, langsung arahkan ke halaman daftar mahasiswa
if (isset($_SESSION['status_login']) && $_SESSION['status_login'] == true) {
    header("Location: daftar-mhs.php");
    exit();
}

$error = '';

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']); 

    // Mencari berdasarkan Username, Email, atau No HP sekaligus
    $cek = mysqli_query($conn, "SELECT * FROM user WHERE (username = '$username' OR email = '$username' OR no_hp = '$username') AND password = '$password'");

    if (mysqli_num_rows($cek) > 0) {
        $data = mysqli_fetch_assoc($cek);
        
        $_SESSION['status_login'] = true;
        $_SESSION['username'] = $data['username'];
        
        echo "<script>
                alert('Login Berhasil!');
                window.location.href = 'daftar-mhs.php';
              </script>";
    } else {
        $error = "Username, Email, No. HP, atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Projek</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #ff8c00; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card-login { background: #ffffff; width: 100%; max-width: 400px; padding: 35px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); text-align: center; }
        .card-header i { font-size: 3rem; color: #ff8c00; margin-bottom: 10px; }
        .card-header h2 { font-weight: 700; color: #333; margin-bottom: 5px; }
        .card-header p { font-size: 0.85rem; color: #777; margin-bottom: 25px; }
        .error-msg { background: #ffe6e6; color: #d93025; padding: 10px; border-radius: 8px; font-size: 0.85rem; margin-bottom: 20px; text-align: left; }
        .input-group { position: relative; margin-bottom: 18px; text-align: left; }
        .input-group label { display: block; font-size: 0.85rem; font-weight: 600; color: #555; margin-bottom: 5px; }
        .input-group input { width: 100%; padding: 12px 40px 12px 15px; border: 1px solid #ddd; background: #f9f9f9; border-radius: 10px; outline: none; font-size: 0.9rem; transition: 0.3s; }
        .input-group input:focus { border-color: #ff8c00; background: #fff; }
        .icon-inside { position: absolute; right: 15px; bottom: 14px; color: #aaa; font-size: 1rem; }
        .cursor-pointer { cursor: pointer; }
        .btn-submit { width: 100%; background: #ff8c00; color: #fff; border: none; padding: 12px; border-radius: 10px; font-size: 1rem; font-weight: 600; cursor: pointer; margin-top: 10px; transition: 0.3s; }
        .btn-submit:hover { background: #e07b00; }
        .form-footer { margin-top: 25px; font-size: 0.85rem; color: #666; }
        .form-footer a { color: #ff8c00; text-decoration: none; font-weight: 600; }
        .form-footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="card-login">
    <div class="card-header">
        <i class="fa-solid fa-circle-user"></i>
        <h2>Selamat Datang</h2>
        <p>Silakan masuk ke dalam akun Anda</p>
    </div>

    <?php if($error != ''): ?>
        <div class="error-msg"><i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?></div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="input-group">
            <label>Username / Email / No. HP</label>
            <input type="text" name="username" placeholder="Masukkan akun..." required autofocus>
            <i class="fa-regular fa-user icon-inside"></i>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" id="password" placeholder="••••••••" required>
            <i class="fa-regular fa-eye icon-inside cursor-pointer" id="togglePassword"></i>
        </div>

        <button type="submit" name="submit" class="btn-submit">Masuk</button>
    </form>

    <div class="form-footer">
        Belum punya akun? <a href="register.php">Daftar Akun Baru</a>
    </div>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    togglePassword.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>