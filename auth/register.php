<?php
session_start();
require_once __DIR__ . '/../config/koneksi.php';
require __DIR__ . '/../class/Login.php';
$login = new Login($conn);
$error = '';



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi.';
    } else {
        if ($login->register($email, $password)) {
            $_SESSION['success'] = "Register Berhasil";
            header('Location: ./../index.php');
            exit;
        } else {
            $error = 'Email atau password salah.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../styles/style.css?v=<?= filemtime('../styles/style.css') ?>">
    <link rel="stylesheet" href="../styles/form.css?v=<?= filemtime('../styles/form.css') ?>">
</head>

<body>
    <main class="main">
        <?php if (!empty($error)): ?>
            <div class="">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <div class="card card-login">
            <h1>Register</h1>
            <form action="" method="post">
                <div class="input-group">
                    <label for="email">Email: </label>
                    <input type="email" name="email" id="email" placeholder="Masukkan email">
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="masukkan password">
                </div>
                <button type="submit" name="register">Register</button>
            </form>
            <a href="login.php" class="login-link">Sudah Punya akun? Login</a>
        </div>
    </main>
</body>

</html>