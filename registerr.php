<?php
session_start();
include "config/koneksi.php";

if(isset($_POST['register']))
{
    $nama = mysqli_real_escape_string($conn,$_POST['nama']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $hp = mysqli_real_escape_string($conn,$_POST['hp']);
    $password = md5($_POST['password']);

    $cek = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($cek) > 0)
    {
        echo "<script>
        alert('Email sudah digunakan');
        window.location='register.php';
        </script>";
        exit;
    }

    mysqli_query($conn,"
        INSERT INTO users
        (
            nama_lengkap,
            email,
            no_hp,
            password,
            role
        )
        VALUES
        (
            '$nama',
            '$email',
            '$hp',
            '$password',
            'user'
        )
    ");

    echo "<script>
    alert('Registrasi Berhasil');
    window.location='loginn.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register VISIT</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: #ffffff !important;
        font-family: 'Inter', sans-serif !important;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 10px;
    }

    .register-container {
        width: 100%;
        max-width: 400px;
        margin: 0 auto;
    }

    .register-card {
        background: #ffffff;
        border: 1px solid #e8e8e8;
        border-radius: 16px;
        padding: 30px 28px 25px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        animation: fadeInUp 0.6s ease;
    }

    .register-card:hover {
        box-shadow: 0 15px 50px rgba(0,0,0,0.08);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .register-header {
        text-align: center;
        margin-bottom: 22px;
    }

    .register-header .logo-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        margin-bottom: 4px;
    }

    .register-header .logo-container img {
        width: 95px;
        height: 95px;
        object-fit: cover;
        border-radius: 50%;
        padding: 8px;
        border: 2px solid #e8e8e8;
        background: #ffffff;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }

    .register-header .logo-container img:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        border-color: #000000;
    }

    .register-header .logo {
        font-size: 26px;
        font-weight: 800;
        color: #000000;
        letter-spacing: -1px;
        margin: 0;
    }

    .register-header .subtitle {
        color: #666666;
        font-size: 14px;
        font-weight: 400;
        margin: 2px 0 0 0;
    }

    .form-group {
        margin-bottom: 14px;
    }

    .form-group label {
        display: block;
        color: #000000;
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 5px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-wrapper .input-icon {
        position: absolute;
        left: 12px;
        color: #000000;
        font-size: 14px;
        opacity: 0.4;
        transition: all 0.3s ease;
        pointer-events: none;
        z-index: 1;
    }

    .input-wrapper .input-icon i {
        font-size: 14px;
    }

    .input-wrapper input {
        width: 100%;
        padding: 10px 38px 10px 38px;
        border: 2px solid #e8e8e8;
        border-radius: 10px;
        font-size: 13px;
        font-family: 'Inter', sans-serif;
        color: #000000;
        background: #ffffff;
        transition: all 0.3s ease;
        outline: none;
    }

    .input-wrapper input:focus {
        border-color: #000000;
        box-shadow: 0 0 0 3px rgba(0,0,0,0.05);
        background: #ffffff;
    }

    .input-wrapper input::placeholder {
        color: #aaaaaa;
        font-weight: 300;
        font-size: 12px;
    }

    /* Toggle Password Button */
    .toggle-password {
        position: absolute;
        right: 12px;
        background: transparent;
        border: none;
        color: #000000;
        font-size: 15px;
        cursor: pointer;
        padding: 0;
        opacity: 0.4;
        transition: all 0.3s ease;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .toggle-password:hover {
        opacity: 0.8;
    }

    .toggle-password:active {
        transform: scale(0.95);
    }

    .toggle-password.active {
        opacity: 0.8;
    }

    .btn-register {
        width: 100%;
        padding: 12px;
        background: #000000;
        color: #ffffff;
        border: 2px solid #000000;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        margin-bottom: 10px;
    }

    .btn-register:hover {
        background: #ffffff;
        color: #000000;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }

    .btn-register:active {
        transform: translateY(0);
    }

    .btn-login-link {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 11px;
        background: #ffffff;
        color: #444444;
        border: 2px solid #e8e8e8;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-login-link:hover {
        background: #f8f9fa;
        border-color: #000000;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        text-decoration: none;
        color: #000000;
    }

    .btn-login-link:active {
        transform: translateY(0);
    }

    .btn-login-link i {
        font-size: 14px;
        opacity: 0.6;
    }

    .divider {
        display: flex;
        align-items: center;
        margin: 16px 0 16px;
        gap: 12px;
    }

    .divider-line {
        flex: 1;
        height: 1px;
        background: #e8e8e8;
    }

    .divider-text {
        color: #999999;
        font-size: 11px;
        font-weight: 400;
        white-space: nowrap;
    }

    .login-link {
        text-align: center;
        margin-top: 14px;
    }

    .login-link p {
        color: #666666;
        font-size: 12px;
        font-weight: 400;
        margin: 0;
    }

    .login-link a {
        color: #000000;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border-bottom: 2px solid transparent;
    }

    .login-link a:hover {
        border-bottom-color: #000000;
    }

    @media (max-width: 480px) {
        .register-card {
            padding: 22px 16px 18px;
            border-radius: 14px;
        }

        .register-header .logo-container img {
            width: 80px;
            height: 80px;
        }

        .register-header .logo {
            font-size: 24px;
        }

        .register-header .subtitle {
            font-size: 13px;
        }

        .input-wrapper input {
            padding: 9px 34px 9px 34px;
            font-size: 12px;
        }

        .input-wrapper .input-icon {
            font-size: 13px;
            left: 10px;
        }

        .toggle-password {
            font-size: 14px;
            right: 10px;
        }

        .btn-register {
            padding: 11px;
            font-size: 13px;
        }

        .btn-login-link {
            padding: 10px;
            font-size: 12px;
        }

        .form-group {
            margin-bottom: 12px;
        }
    }
</style>
</head>
<body>

<div class="register-container">
    <div class="register-card">

        <!-- Header dengan Logo Lingkaran di Atas -->
        <div class="register-header">
            <div class="logo-container">
                <img src="images/logo2..png" alt="Logo VISIT">
                <h1 class="logo">✦ VISIT</h1>
            </div>
            <p class="subtitle">Buat akun baru</p>
        </div>

        <!-- Form -->
        <form method="POST">

            <!-- Nama Lengkap -->
            <div class="form-group">
                <label>Nama Lengkap</label>
                <div class="input-wrapper">
                    <input 
                        type="text" 
                        name="nama" 
                        id="nama"
                        placeholder="Masukkan nama lengkap" 
                        required
                    >
                    <span class="input-icon"><i class="fas fa-user"></i></span>
                </div>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label>Email</label>
                <div class="input-wrapper">
                    <input 
                        type="email" 
                        name="email" 
                        id="email"
                        placeholder="Masukkan email" 
                        required
                    >
                    <span class="input-icon"><i class="fas fa-envelope"></i></span>
                </div>
            </div>

            <!-- No HP -->
            <div class="form-group">
                <label>No HP</label>
                <div class="input-wrapper">
                    <input 
                        type="text" 
                        name="hp" 
                        id="hp"
                        placeholder="Masukkan nomor HP" 
                        required
                    >
                    <span class="input-icon"><i class="fas fa-phone"></i></span>
                </div>
            </div>

            <!-- Password dengan Toggle -->
            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <input 
                        type="password" 
                        name="password" 
                        id="password"
                        placeholder="Masukkan password" 
                        required
                    >
                    <span class="input-icon"><i class="fas fa-lock"></i></span>
                    <button 
                        type="button" 
                        class="toggle-password" 
                        id="togglePassword"
                        aria-label="Toggle password visibility"
                    >
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <!-- Register Button -->
            <button type="submit" name="register" class="btn-register">
                DAFTAR
            </button>

            <!-- Divider -->
            <div class="divider">
                <div class="divider-line"></div>
                <span class="divider-text">atau</span>
                <div class="divider-line"></div>
            </div>

            <!-- Login Button Link -->
            <a href="loginn.php" class="btn-login-link">
                <i class="fas fa-sign-in-alt"></i>
                Sudah punya akun? Login
            </a>

            <!-- Login Link -->
            <div class="login-link">
                <p>Kembali ke <a href="loginn.php">Halaman Login</a></p>
            </div>

        </form>

    </div>
</div>

<script>
    // Toggle Password Visibility
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const icon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function() {
            // Toggle the type attribute
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle the icon
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
            
            // Toggle active class
            this.classList.toggle('active');
        });

        // Optional: Auto focus on first input
        document.getElementById('nama').focus();
    });
</script>

</body>
</html>