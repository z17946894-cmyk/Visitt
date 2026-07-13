<?php
session_start();
include "config/koneksi.php";

if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = md5($_POST['password']);

    $query = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE email='$email'
    AND password='$password'
    ");

    if(mysqli_num_rows($query) > 0)
{
    $data = mysqli_fetch_array($query);

    $_SESSION['id']   = $data['id'];
    $_SESSION['nama'] = $data['nama_lengkap'];
    $_SESSION['role'] = $data['role'];

    if($data['role'] == 'admin')
    {
        header("Location: admin/dashboard.php");
        exit;
    }
    else
    {
        $_SESSION['new_login'] = true;   // <-- INI YANG HILANG, penyebab utama popup tidak muncul
        header("Location: index.php");
        exit;                            // <-- WAJIB, hentikan eksekusi setelah redirect
    }
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login VISIT</title>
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
        overflow: hidden;
    }

    .login-container {
        width: 100%;
        max-width: 400px;
        margin: 0 auto;
    }

    .login-card {
        background: #ffffff;
        border: 1px solid #e8e8e8;
        border-radius: 16px;
        padding: 35px 30px 30px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        animation: fadeInUp 0.6s ease;
    }

    .login-card:hover {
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

    .login-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .login-header .logo-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 14px;
        margin-bottom: 6px;
    }

    .login-header .logo-container img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        padding: 10px;
        border: 2px solid #e8e8e8;
        background: #ffffff;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }

    .login-header .logo-container img:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        border-color: #000000;
    }

    .login-header .logo {
        font-size: 28px;
        font-weight: 800;
        color: #000000;
        letter-spacing: -1px;
        margin: 0;
    }

    .login-header .subtitle {
        color: #666666;
        font-size: 14px;
        font-weight: 400;
        margin: 4px 0 0 0;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        color: #000000;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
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
        font-size: 15px;
        opacity: 0.4;
        transition: all 0.3s ease;
        pointer-events: none;
        z-index: 1;
    }

    .input-wrapper .input-icon i {
        font-size: 15px;
    }

    .input-wrapper input {
        width: 100%;
        padding: 11px 40px 11px 40px;
        border: 2px solid #e8e8e8;
        border-radius: 10px;
        font-size: 14px;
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
        font-size: 13px;
    }

    /* Toggle Password Button */
    .toggle-password {
        position: absolute;
        right: 12px;
        background: transparent;
        border: none;
        color: #000000;
        font-size: 16px;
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

    .options-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 16px 0 20px;
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    .checkbox-wrapper input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #000000;
        cursor: pointer;
        margin: 0;
    }

    .checkbox-wrapper label {
        color: #444444;
        font-size: 13px;
        font-weight: 400;
        cursor: pointer;
        margin: 0;
    }

    .forgot-link {
        color: #000000;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .forgot-link:hover {
        text-decoration: underline;
        color: #333333;
    }

    .btn-login {
        width: 100%;
        padding: 13px;
        background: #000000;
        color: #ffffff;
        border: 2px solid #000000;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        margin-bottom: 0;
    }

    .btn-login:hover {
        background: #ffffff;
        color: #000000;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    /* Google Login Button */
    .btn-google {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 12px;
        background: #ffffff;
        color: #444444;
        border: 2px solid #e8e8e8;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-google:hover {
        background: #f8f9fa;
        border-color: #dd4b39;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(221, 75, 57, 0.15);
        text-decoration: none;
        color: #444444;
    }

    .btn-google .google-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    .btn-google .google-icon svg {
        width: 100%;
        height: 100%;
    }

    .btn-google:active {
        transform: translateY(0);
    }

    .divider {
        display: flex;
        align-items: center;
        margin: 20px 0 18px;
        gap: 12px;
    }

    .divider-line {
        flex: 1;
        height: 1px;
        background: #e8e8e8;
    }

    .divider-text {
        color: #999999;
        font-size: 12px;
        font-weight: 400;
        white-space: nowrap;
    }

    .register-link {
        text-align: center;
        margin-top: 0;
    }

    .register-link p {
        color: #666666;
        font-size: 13px;
        font-weight: 400;
        margin: 0;
    }

    .register-link a {
        color: #000000;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border-bottom: 2px solid transparent;
    }

    .register-link a:hover {
        border-bottom-color: #000000;
    }

    @media (max-width: 480px) {
        .login-card {
            padding: 25px 18px 22px;
            border-radius: 14px;
        }

        .login-header .logo-container img {
            width: 100px;
            height: 100px;
        }

        .login-header .logo {
            font-size: 24px;
        }

        .login-header .subtitle {
            font-size: 13px;
        }

        .input-wrapper input {
            padding: 10px 36px 10px 36px;
            font-size: 13px;
        }

        .input-wrapper .input-icon {
            font-size: 14px;
            left: 10px;
        }

        .toggle-password {
            font-size: 15px;
            right: 10px;
        }

        .options-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            margin: 14px 0 18px;
        }

        .btn-login {
            padding: 12px;
            font-size: 14px;
        }

        .btn-google {
            padding: 10px;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 15px;
        }
    }
</style>
</head>
<body>

<div class="login-container">
    <div class="login-card">

        <!-- Header dengan Logo Lingkaran di Atas -->
        <div class="login-header">
            <div class="logo-container">
                <img src="images/logo2..png" alt="Logo VISIT">
                <h1 class="logo">✦ VISIT</h1>
            </div>
            <p class="subtitle">Selamat datang kembali!</p>
        </div>

        <!-- Form -->
        <form method="POST">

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

            <!-- Options -->
            <div class="options-row">
                <div class="checkbox-wrapper">
                    <input type="checkbox" id="remember">
                    <label for="remember">Ingat saya</label>
                </div>
                <a href="#" class="forgot-link">Lupa password?</a>
            </div>

            <!-- Login Button -->
            <button type="submit" name="login" class="btn-login">
                LOGIN
            </button>

            <!-- Divider -->
            <div class="divider">
                <div class="divider-line"></div>
                <span class="divider-text">atau</span>
                <div class="divider-line"></div>
            </div>

            <!-- Google Login Button -->
            <a href="auth/google_loginn.php" class="btn-google">
                <span class="google-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                        <path fill="none" d="M0 0h48v48H0z"/>
                    </svg>
                </span>
                Login Dengan Google
            </a>

            <!-- Register Link -->
            <div class="register-link" style="margin-top: 18px;">
                <p>Belum punya akun? <a href="registerr.php">Daftar sekarang</a></p>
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

        // Optional: Auto focus on email input
        document.getElementById('email').focus();
    });
</script>

</body>
</html>