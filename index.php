<?php
session_start(); // <-- TAMBAHKAN INI! PENTING UNTUK SESSION

include "config/koneksi.php";
include "includes/header.php";

// ========================================== //
// CEK SESSION UNTUK POPUP SELAMAT DATANG
// ========================================== //
// Cek apakah user baru login (dari login_proses.php)
if (isset($_SESSION['new_login']) && $_SESSION['new_login'] === true) {
    $show_welcome = true;
    // Hapus flag setelah ditampilkan agar tidak muncul lagi
    unset($_SESSION['new_login']);
} else {
    $show_welcome = false;
}

// DEBUG: Cek apakah session berhasil
// error_log("Show Welcome: " . ($show_welcome ? 'YES' : 'NO'));
// error_log("Session data: " . print_r($_SESSION, true));

// ========================================== //
// AMBIL DATA FEATURED
// ========================================== //
$featured_news = [];
$query_featured_news = "SELECT * FROM news WHERE is_featured = 1 ORDER BY created_at DESC LIMIT 5";
$result_featured_news = mysqli_query($conn, $query_featured_news);
if ($result_featured_news) {
    while ($row = mysqli_fetch_array($result_featured_news)) {
        $featured_news[] = $row;
    }
}

$featured_events = [];
$q_featured_events = mysqli_query($conn, "SELECT * FROM events WHERE is_featured = 1 ORDER BY tanggal DESC LIMIT 6");
if ($q_featured_events) {
    while ($row = mysqli_fetch_array($q_featured_events)) {
        $featured_events[] = $row;
    }
}

$featured_guides = [];
$q_featured_guides = mysqli_query($conn, "SELECT * FROM guides WHERE is_featured = 1 ORDER BY created_at DESC LIMIT 5");
if ($q_featured_guides) {
    while ($row = mysqli_fetch_array($q_featured_guides)) {
        $featured_guides[] = $row;
    }
}

$featured_business = [];
$sql_business = "SELECT * FROM business_directory 
                  WHERE is_featured = 1 
                  AND LOWER(TRIM(status)) IN ('active', 'aktif') 
                  ORDER BY id DESC LIMIT 5";
$q_featured_business = mysqli_query($conn, $sql_business);
if ($q_featured_business) {
    while ($row = mysqli_fetch_array($q_featured_business)) {
        $featured_business[] = $row;
    }
}
if (count($featured_business) === 0) {
    $q_fallback = mysqli_query($conn, "SELECT * FROM business_directory WHERE is_featured = 1 ORDER BY id DESC LIMIT 5");
    if ($q_fallback) {
        while ($row = mysqli_fetch_array($q_fallback)) {
            $featured_business[] = $row;
        }
    }
}

$featured_marketplace = [];
$q_featured_marketplace = mysqli_query($conn, "SELECT * FROM marketplace_posts WHERE is_featured = 1 AND status = 'approved' ORDER BY id DESC LIMIT 5");
if ($q_featured_marketplace) {
    while ($row = mysqli_fetch_array($q_featured_marketplace)) {
        $featured_marketplace[] = $row;
    }
}

$featured_lostfound = [];
$q_featured_lostfound = mysqli_query($conn, "SELECT * FROM lost_found WHERE is_featured = 1 AND status = 'approved' ORDER BY id DESC LIMIT 5");
if ($q_featured_lostfound) {
    while ($row = mysqli_fetch_array($q_featured_lostfound)) {
        $featured_lostfound[] = $row;
    }
}

$featured_umkm = [];
$q_featured_umkm = mysqli_query($conn, "SELECT * FROM umkm_brands WHERE is_featured = 1 AND status = 'aktif' ORDER BY id DESC LIMIT 5");
if ($q_featured_umkm) {
    while ($row = mysqli_fetch_array($q_featured_umkm)) {
        $featured_umkm[] = $row;
    }
}

// ========================================== //
// STATISTIK
// ========================================== //
$total_news = 0;
$total_events = 0;
$total_guides = 0;
$total_business = 0;
$total_marketplace = 0;
$total_lostfound = 0;
$total_umkm = 0;

$result = mysqli_query($conn, "SELECT * FROM news");
if ($result) $total_news = mysqli_num_rows($result);
$result = mysqli_query($conn, "SELECT * FROM events");
if ($result) $total_events = mysqli_num_rows($result);
$result = mysqli_query($conn, "SELECT * FROM guides");
if ($result) $total_guides = mysqli_num_rows($result);
$result = mysqli_query($conn, "SELECT * FROM business_directory WHERE status = 'active'");
if ($result) $total_business = mysqli_num_rows($result);
$result = mysqli_query($conn, "SELECT * FROM marketplace_posts WHERE status = 'approved'");
if ($result) $total_marketplace = mysqli_num_rows($result);
$result = mysqli_query($conn, "SELECT * FROM lost_found");
if ($result) $total_lostfound = mysqli_num_rows($result);
$result = mysqli_query($conn, "SELECT * FROM umkm_brands WHERE status = 'aktif'");
if ($result) $total_umkm = mysqli_num_rows($result);

// ========================================== //
// NAMA USER & BASE PATH
// ========================================== //
$user_name = isset($_SESSION['nama']) ? $_SESSION['nama'] : (isset($_SESSION['username']) ? $_SESSION['username'] : 'Pengunjung');
if (!defined('SITE_BASE')) {
    define('SITE_BASE', '/visit');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VISIT Batam</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
          integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,300..900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
    /* ============================================================
       ROOT VARIABLES
       ============================================================ */
    :root{
        --ink: #10302B;
        --teal-deep: #0E4B45;
        --teal-mid: #17685F;
        --sea-foam: #D9EEE8;
        --sand: #FBF6EC;
        --sand-dim: #F3ECDC;
        --coral: #FF6F4D;
        --coral-deep: #E2502F;
        --gold: #F2B705;
        --white: #FFFFFF;
        --line-soft: rgba(16,48,43,0.12);
        --font-display: 'Fraunces', Georgia, serif;
        --font-body: 'Plus Jakarta Sans', -apple-system, sans-serif;
        --radius-lg: 26px;
        --radius-md: 18px;
        --radius-sm: 10px;
        --shadow-soft: 0 18px 40px -18px rgba(16,48,43,0.35);
        --shadow-deep: 0 28px 60px -20px rgba(16,48,43,0.55);
        --ease: cubic-bezier(.22,.9,.32,1);
        --dark-green: #1a5c3a;
        --dark-green-hover: #0f3d26;
    }

    @media (prefers-reduced-motion: reduce){
        *{ animation-duration: .001ms !important; transition-duration: .001ms !important; }
    }

    /* ============================================================
       WELCOME POPUP - BACKGROUND HITAM 95%
       ============================================================ */
    .welcome-popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.95);
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .welcome-popup-overlay.active {
        display: flex;
        pointer-events: auto;
    }

    .welcome-popup-overlay.fade-out {
        animation: fadeOutPopup 0.8s ease forwards;
    }

    @keyframes fadeOutPopup {
        0% { opacity: 1; }
        100% { opacity: 0; }
    }

    .welcome-popup {
        background: transparent;
        max-width: 750px;
        width: 90%;
        padding: 30px 40px 35px;
        position: relative;
        text-align: center;
        pointer-events: auto;
        animation: slideUp 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        border-radius: 0;
        box-shadow: none;
        border: none;
    }

    @keyframes slideUp {
        from {
            transform: translateY(40px) scale(0.95);
            opacity: 0;
        }
        to {
            transform: translateY(0) scale(1);
            opacity: 1;
        }
    }

    .welcome-popup .popup-close-btn {
        position: absolute;
        top: 20px;
        right: 30px;
        background: transparent;
        border: none;
        color: rgba(255, 255, 255, 0.3);
        font-size: 1.5rem;
        cursor: pointer;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        z-index: 5;
    }

    .welcome-popup .popup-close-btn:hover {
        color: #ffffff;
        transform: rotate(90deg);
    }

    .welcome-popup .welcome-title {
        font-family: var(--font-display);
        font-size: 2.8rem;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 10px;
        line-height: 1.2;
        letter-spacing: 1px;
        text-shadow: 0 4px 50px rgba(0, 0, 0, 0.9);
    }

    .welcome-popup .welcome-title .highlight-name {
        color: #FFD700;
        font-style: italic;
        text-shadow: 0 4px 50px rgba(255, 215, 0, 0.4);
    }

    .welcome-popup .welcome-subtitle {
        font-family: var(--font-body);
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.92);
        margin: 0 0 8px;
        line-height: 1.7;
        font-weight: 400;
        text-shadow: 0 2px 40px rgba(0, 0, 0, 0.6);
    }

    .welcome-popup .welcome-divider {
        width: 60px;
        height: 2px;
        background: rgba(255, 255, 255, 0.12);
        margin: 14px auto 18px;
        border-radius: 2px;
    }

    .welcome-popup .welcome-message {
        font-family: var(--font-body);
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.82);
        line-height: 1.8;
        margin-bottom: 18px;
        text-shadow: 0 2px 40px rgba(0, 0, 0, 0.5);
    }

    .welcome-popup .welcome-message .highlight-text {
        color: #FFD700;
        font-weight: 600;
    }

    .welcome-popup .welcome-message i {
        color: #FFD700;
        margin-right: 8px;
    }

    .welcome-popup .cookie-notice {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        padding: 12px 18px;
        margin-bottom: 20px;
        font-size: 0.75rem;
        color: rgba(255, 255, 255, 0.45);
        line-height: 1.7;
        border: 1px solid rgba(255, 255, 255, 0.05);
        text-align: center;
    }

    .welcome-popup .cookie-notice i {
        color: rgba(255, 255, 255, 0.15);
        margin-right: 6px;
    }

    .welcome-popup .cookie-notice a {
        color: #FFD700;
        font-weight: 600;
        text-decoration: underline;
        transition: color 0.2s;
    }

    .welcome-popup .cookie-notice a:hover {
        color: #ffffff;
    }

    .welcome-popup .btn-welcome {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 50px;
        background: transparent;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 50px;
        font-family: var(--font-body);
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        justify-content: center;
        text-shadow: 0 2px 30px rgba(0, 0, 0, 0.4);
    }

    .welcome-popup .btn-welcome:hover {
        background: rgba(255, 255, 255, 0.06);
        transform: translateY(-2px);
        gap: 14px;
        border-color: rgba(255, 255, 255, 0.25);
    }

    .welcome-popup .brand-footer {
        margin-top: 18px;
        font-family: var(--font-body);
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.15);
        letter-spacing: 1px;
    }

    .welcome-popup .brand-footer span {
        font-weight: 700;
        color: rgba(255, 255, 255, 0.35);
    }

    .welcome-popup .brand-footer i {
        color: #FF6B6B;
    }

    /* ============================================================
       RESPONSIVE POPUP
       ============================================================ */
    @media (max-width: 575.98px) {
        .welcome-popup {
            padding: 20px 18px 25px;
            max-width: 95%;
        }
        .welcome-popup .welcome-title {
            font-size: 1.8rem;
        }
        .welcome-popup .welcome-subtitle {
            font-size: 0.9rem;
        }
        .welcome-popup .welcome-message {
            font-size: 0.85rem;
        }
        .welcome-popup .btn-welcome {
            padding: 11px 30px;
            font-size: 0.85rem;
        }
        .welcome-popup .cookie-notice {
            font-size: 0.6rem;
            padding: 8px 12px;
        }
        .welcome-popup .popup-close-btn {
            top: 12px;
            right: 16px;
            font-size: 1.2rem;
        }
    }

    /* ============================================================
       HERO SECTION
       ============================================================ */
    .hero-home {
        background-color: #000000;
        background-image: url('<?php echo SITE_BASE; ?>/images/foto_1.jpg');
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        padding: 80px 0 50px;
        position: relative;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        text-align: center;
        overflow: hidden;
        min-height: 500px;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .hero-home .hero-bg-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(0,0,0,0.75) 0%, rgba(0,0,0,0.35) 100%);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
        z-index: 0;
        pointer-events: none;
    }

    .hero-home .hero-inner {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 40px;
        position: relative;
        z-index: 1;
        width: 100%;
    }

    .hero-home h1 {
        font-size: 4rem;
        font-weight: 900;
        color: #ffffff;
        letter-spacing: -1.5px;
        line-height: 1.15;
        margin: 0 0 0.6rem 0;
        text-align: center;
        text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }

    .hero-home h1 .highlight {
        color: #ffffff;
        background: linear-gradient(135deg, #ffffff 0%, #cccccc 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-home .lead {
        font-size: 1.2rem;
        font-weight: 400;
        color: rgba(255,255,255,0.9);
        max-width: 620px;
        line-height: 1.6;
        margin: 0 auto 1.5rem auto;
        text-align: center;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    .hero-home .search-form {
        display: block;
        width: 100%;
        margin: 0 0 1.5rem 0;
    }

    .hero-home .search-row {
        display: flex;
        flex-direction: row;
        gap: 10px;
        align-items: center;
        max-width: 700px;
        margin: 0 auto;
    }

    .hero-home .search-input {
        flex: 1;
        padding: 0.85rem 1.5rem;
        font-size: 0.95rem;
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: 50px;
        outline: none;
        background-color: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        transition: all 0.3s ease;
        min-width: 0;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .hero-home .search-input::placeholder {
        color: rgba(255,255,255,0.6);
    }

    .hero-home .search-input:focus {
        border-color: #ffffff;
        background-color: rgba(255, 255, 255, 0.2);
        box-shadow: 0 0 0 5px rgba(255,255,255,0.1);
    }

    .hero-home .search-btn {
        flex-shrink: 0;
        padding: 0.85rem 2.2rem;
        font-size: 0.95rem;
        background: #ffffff;
        color: #000000;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        font-weight: 700;
        transition: all 0.3s ease;
        white-space: nowrap;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }

    .hero-home .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.4);
        background: #f0f0f0;
    }

    .hero-home .stats {
        display: flex;
        flex-direction: row;
        justify-content: center;
        gap: 4rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(255,255,255,0.15);
        width: 100%;
        margin: 0;
    }

    .hero-home .stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: #ffffff;
        line-height: 1;
        margin-bottom: 3px;
        display: block;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    .hero-home .stat-label {
        font-size: 0.85rem;
        color: rgba(255,255,255,0.7);
        font-weight: 500;
        display: block;
        letter-spacing: 0.3px;
    }

    .hero-home .stat-label i {
        margin-right: 4px;
    }

    /* ============================================================
       RESPONSIVE HERO
       ============================================================ */
    @media (max-width: 767.98px) {
        .hero-home {
            padding: 50px 0 30px !important;
            min-height: 350px !important;
        }
        .hero-home .hero-inner {
            padding: 0 20px !important;
        }
        .hero-home h1 {
            font-size: 2.2rem !important;
        }
        .hero-home .lead {
            font-size: 1rem !important;
        }
        .hero-home .search-row {
            flex-direction: column !important;
            max-width: 100% !important;
        }
        .hero-home .search-input,
        .hero-home .search-btn {
            width: 100% !important;
        }
        .hero-home .stats {
            gap: 1.5rem !important;
            flex-wrap: wrap !important;
            justify-content: center !important;
        }
        .hero-home .stat-number {
            font-size: 1.3rem !important;
        }
        .hero-home .stat-label {
            font-size: 0.75rem !important;
        }
    }

    @media (max-width: 575.98px) {
        .hero-home {
            padding: 40px 0 25px !important;
            min-height: 300px !important;
        }
        .hero-home h1 {
            font-size: 1.8rem !important;
        }
        .hero-home .lead {
            font-size: 0.9rem !important;
        }
        .hero-home .stat-number {
            font-size: 1.1rem !important;
        }
        .hero-home .stat-label {
            font-size: 0.7rem !important;
        }
        .hero-home .search-input {
            font-size: 0.85rem !important;
            padding: 0.7rem 1.2rem !important;
        }
        .hero-home .search-btn {
            font-size: 0.85rem !important;
            padding: 0.7rem 1.5rem !important;
        }
    }

    /* ============================================================
       SHARED: SECTION HEADERS - DIPERBAIKI
       ============================================================ */
    /* Label / Badge untuk semua section */
    .label-top,
    .guide-label,
    .event-label,
    .biz-label,
    .market-label,
    .lostfound-label,
    .umkm-label,
    .quick-access-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: var(--font-body);
        font-weight: 700;
        font-size: 0.78rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        padding: 7px 16px;
        border-radius: 999px;
        margin-bottom: 18px;
    }

    .label-top { color: var(--coral-deep); background: rgba(255,111,77,0.1); }
    .guide-label { color: var(--gold); background: rgba(242,183,5,0.12); }
    .event-label { color: var(--coral-deep); background: rgba(255,111,77,0.1); }
    .biz-label { color: #A67A2E; background: rgba(242,183,5,0.12); }
    .market-label { color: #2d7a5a; background: rgba(45,122,90,0.1); }
    .lostfound-label { color: #7c3aed; background: rgba(124,58,237,0.1); }
    .umkm-label { color: #f59e6b; background: rgba(245,158,107,0.12); }
    .quick-access-label { color: var(--dark-green); background: rgba(26,92,58,0.1); }

    /* Main title untuk semua section */
    .main-title,
    .guide-header h2,
    .event-header h2,
    .biz-title,
    .market-title,
    .lostfound-title,
    .umkm-title,
    .quick-access-title {
        font-family: var(--font-display);
        font-weight: 600;
        font-size: clamp(1.9rem, 3.6vw, 2.7rem);
        color: var(--ink);
        line-height: 1.12;
        margin: 0 0 10px;
    }

    .main-title span,
    .guide-header h2 span,
    .event-header h2 span,
    .biz-title span,
    .market-title span,
    .lostfound-title span,
    .umkm-title span,
    .quick-access-title span {
        font-style: italic;
        font-weight: 500;
    }

    /* Warna khusus untuk setiap section */
    .guide-header h2 { color: var(--white); }
    .guide-header h2 span { color: var(--gold); }

    .event-header h2 span { color: var(--coral-deep); }
    .biz-title span { color: var(--coral-deep); }
    .market-title span { color: #2d7a5a; }
    .lostfound-title span { color: #7c3aed; }
    .umkm-title span { color: #f59e6b; }
    .quick-access-title span { color: var(--dark-green); }

    /* Subtitle untuk semua section */
    .subtitle,
    .guide-sub,
    .event-sub,
    .biz-sub,
    .market-sub,
    .lostfound-sub,
    .umkm-sub,
    .quick-access-sub {
        font-family: var(--font-body);
        font-size: 1rem;
        color: #5B6C67;
        max-width: 520px;
        margin: 0 auto 22px;
    }

    .guide-sub { color: #BFE0D9; }

    /* Garis dekoratif untuk semua section */
    .header-line,
    .guide-line,
    .event-line,
    .biz-line,
    .market-line,
    .lostfound-line,
    .umkm-line,
    .quick-access-line {
        width: 64px;
        height: 3px;
        margin: 0 auto;
        border-radius: 3px;
    }

    .header-line { background: linear-gradient(90deg, var(--coral), var(--gold)); }
    .guide-line { background: linear-gradient(90deg, var(--gold), #D4A017); }
    .event-line { background: linear-gradient(90deg, var(--gold), var(--coral)); }
    .biz-line { background: linear-gradient(90deg, var(--gold), #c9973f); }
    .market-line { background: linear-gradient(90deg, #2d7a5a, #4ade80); }
    .lostfound-line { background: linear-gradient(90deg, #7c3aed, #a78bfa); }
    .umkm-line { background: linear-gradient(90deg, #f59e6b, #e07b39); }
    .quick-access-line { background: linear-gradient(90deg, var(--dark-green), #2d8a5a); }

    /* Container header untuk semua section */
    .header-wrapper,
    .guide-header,
    .event-header,
    .biz-featured-header,
    .market-featured-header,
    .lostfound-featured-header,
    .umkm-featured-header,
    .quick-access-header {
        text-align: center;
        max-width: 720px;
        margin: 0 auto 46px;
        padding: 0 20px;
    }

    /* Empty state */
    .empty-state {
        padding: 40px;
        color: #999;
    }
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 10px;
        display: block;
    }
    .empty-state h5 {
        font-size: 1.2rem;
        margin: 0 0 5px;
    }
    .empty-state p {
        font-size: 0.9rem;
        margin: 0;
    }

    /* ============================================================
       1) BERITA TERPILIH — 3D coverflow
       ============================================================ */
    .featured-news-section {
        padding: 80px 0;
        background: var(--white);
        position: relative;
        overflow: hidden;
    }
    .featured-news-section::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 80px;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 80'%3E%3Cpath d='M0,40 Q300,0 600,40 T1200,40 L1200,80 L0,80 Z' fill='rgba(16,48,43,0.04)'/%3E%3C/svg%3E") repeat-x bottom;
        background-size: 1200px 80px;
        pointer-events: none;
        z-index: 0;
    }
    .featured-news-container {
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
        z-index: 1;
    }

    .news-carousel-outer {
        position: relative;
        padding: 0 20px;
    }
    .news-carousel-stage {
        overflow: hidden;
        padding: 50px 0 60px;
        perspective: 1400px;
    }
    .news-carousel-track {
        display: flex;
        gap: 0;
        transform-style: preserve-3d;
        transition: transform .55s var(--ease);
        will-change: transform;
    }

    .news-carousel-item {
        flex: 0 0 340px;
        margin: 0 -18px;
        text-decoration: none;
        color: inherit;
        background: var(--white);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-soft);
        transform: scale(.86) rotateY(6deg);
        opacity: .55;
        filter: saturate(.7);
        transition: transform .5s var(--ease), opacity .5s var(--ease), filter .5s var(--ease), box-shadow .5s var(--ease);
    }
    .news-carousel-item.is-active {
        transform: scale(1) rotateY(0deg) translateY(-6px) !important;
        opacity: 1 !important;
        filter: saturate(1) !important;
        box-shadow: var(--shadow-deep) !important;
        z-index: 3 !important;
    }
    .news-carousel-item:not(.is-active) {
        transform: scale(.86) rotateY(6deg) !important;
        opacity: .55 !important;
        filter: saturate(.7) !important;
        box-shadow: var(--shadow-soft) !important;
    }
    .news-carousel-item:not(.is-active):hover {
        opacity: .85;
    }

    .news-carousel-item .item-image {
        position: relative;
        aspect-ratio: 16/10;
        overflow: hidden;
    }
    .news-carousel-item .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .6s var(--ease);
    }
    .news-carousel-item.is-active .item-image img {
        transform: scale(1.06);
    }
    .image-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--sea-foam);
        color: var(--teal-mid);
        font-size: 2rem;
    }

    .featured-tag {
        position: absolute;
        top: 14px;
        left: 14px;
        background: var(--ink);
        color: var(--gold);
        font-family: var(--font-body);
        font-weight: 700;
        font-size: .72rem;
        letter-spacing: .06em;
        padding: 6px 12px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .item-content {
        padding: 22px 24px 26px;
    }
    .item-content .meta {
        display: flex;
        gap: 14px;
        font-family: var(--font-body);
        font-size: .75rem;
        color: #8B9A95;
        margin-bottom: 10px;
    }
    .item-content .meta span {
        display: flex;
        align-items: center;
        gap: 5px;
    }
    .item-content h3 {
        font-family: var(--font-display);
        font-size: 1.18rem;
        font-weight: 600;
        color: var(--ink);
        line-height: 1.32;
        margin: 0 0 8px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .item-content p {
        font-family: var(--font-body);
        font-size: .88rem;
        color: #6B7A75;
        line-height: 1.55;
        margin: 0 0 14px;
    }
    .read-more {
        font-family: var(--font-body);
        font-weight: 700;
        font-size: .82rem;
        color: var(--coral-deep);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .news-carousel-item:hover .read-more {
        gap: 10px;
    }

    @media (max-width: 640px) {
        .news-carousel-item {
            flex-basis: 78vw;
            margin: 0 -8px;
        }
        .news-carousel-item.is-active {
            transform: scale(1) rotateY(0deg) translateY(-4px) !important;
        }
    }

    .carousel-nav-btn-large {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 52px;
        height: 52px;
        border-radius: 50%;
        border: none;
        cursor: pointer;
        background: var(--white);
        color: var(--teal-deep);
        font-size: 1.05rem;
        box-shadow: var(--shadow-soft);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 5;
        transition: background .25s var(--ease), color .25s var(--ease), transform .25s var(--ease);
    }
    .carousel-nav-btn-large:hover {
        background: var(--coral);
        color: var(--white);
        transform: translateY(-50%) scale(1.08);
    }
    .carousel-nav-btn-large.prev {
        left: -4px;
    }
    .carousel-nav-btn-large.next {
        right: -4px;
    }
    @media (max-width: 900px) {
        .carousel-nav-btn-large {
            width: 42px;
            height: 42px;
        }
        .carousel-nav-btn-large.prev {
            left: 2px;
        }
        .carousel-nav-btn-large.next {
            right: 2px;
        }
    }

    /* ============================================================
       2) GUIDE TERPILIH — voyage timeline
       ============================================================ */
    .guide-featured-section.guide-timeline-dark {
        background: radial-gradient(120% 160% at 15% 0%, var(--teal-mid) 0%, var(--teal-deep) 42%, var(--ink) 100%);
        padding: 90px 0 100px;
        position: relative;
    }
    .timeline-wrap {
        max-width: 980px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
    }

    .timeline-line {
        position: absolute;
        left: 50%;
        top: 0;
        bottom: 0;
        width: 3px;
        transform: translateX(-50%);
        background-image: repeating-linear-gradient(to bottom, var(--gold) 0 10px, transparent 10px 20px);
        opacity: .65;
    }
    @media (max-width: 800px) {
        .timeline-line {
            left: 26px;
        }
    }

    .timeline-list {
        display: flex;
        flex-direction: column;
        gap: 64px;
        position: relative;
    }

    .timeline-item {
        display: grid;
        grid-template-columns: 1fr 92px 1fr;
        align-items: center;
        gap: 0;
        text-decoration: none;
        color: inherit;
        position: relative;
    }
    .timeline-item .timeline-content {
        grid-column: 1;
        text-align: right;
        padding-right: 44px;
    }
    .timeline-item .timeline-photo-stack {
        grid-column: 3;
        padding-left: 44px;
    }
    .timeline-item.reverse .timeline-content {
        grid-column: 3;
        text-align: left;
        padding-left: 44px;
        padding-right: 0;
        order: 3;
    }
    .timeline-item.reverse .timeline-photo-stack {
        grid-column: 1;
        padding-right: 44px;
        padding-left: 0;
        order: 1;
    }
    .timeline-item .timeline-marker {
        grid-column: 2;
        order: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        z-index: 2;
    }

    .timeline-dot {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: var(--gold);
        box-shadow: 0 0 0 6px rgba(242,183,5,.18), 0 0 0 1px var(--ink);
    }
    .timeline-day {
        font-family: var(--font-body);
        font-weight: 800;
        font-size: .62rem;
        letter-spacing: .1em;
        color: var(--ink);
        background: var(--gold);
        padding: 4px 9px;
        border-radius: 6px;
        white-space: nowrap;
    }

    .timeline-content {
        background: rgba(255,255,255,.06);
        border: 1px solid rgba(255,255,255,.12);
        backdrop-filter: blur(6px);
        border-radius: var(--radius-md);
        padding: 24px 26px;
        transition: transform .3s var(--ease), background .3s var(--ease);
    }
    .timeline-item:hover .timeline-content {
        transform: translateY(-4px);
        background: rgba(255,255,255,.1);
    }

    .timeline-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
    }
    .timeline-item.reverse .timeline-meta {
        justify-content: flex-start;
    }
    .timeline-item:not(.reverse) .timeline-meta {
        justify-content: flex-end;
    }

    .timeline-category {
        font-family: var(--font-body);
        font-weight: 700;
        font-size: .68rem;
        letter-spacing: .06em;
        color: var(--white);
        background: var(--coral);
        padding: 5px 11px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .timeline-category.kuliner {
        background: #E2502F;
    }
    .timeline-category.budaya {
        background: #8A5CD6;
    }
    .timeline-category.activity {
        background: #1F9E6C;
    }
    .timeline-category.sejarah {
        background: #B08324;
    }
    .timeline-category.wisata {
        background: var(--coral);
    }

    .timeline-location {
        font-family: var(--font-body);
        font-size: .78rem;
        color: #BFE0D9;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .timeline-title {
        font-family: var(--font-display);
        font-size: 1.32rem;
        font-weight: 600;
        color: var(--white);
        margin: 0 0 8px;
        line-height: 1.3;
    }
    .timeline-excerpt {
        font-family: var(--font-body);
        font-size: .88rem;
        color: #C7DEDA;
        line-height: 1.6;
        margin: 0 0 16px;
    }

    .timeline-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,.14);
        padding-top: 14px;
    }
    .timeline-item.reverse .timeline-footer {
        flex-direction: row;
    }
    .timeline-author {
        font-family: var(--font-body);
        font-size: .76rem;
        color: #9FC4BC;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .timeline-link {
        font-family: var(--font-body);
        font-weight: 700;
        font-size: .78rem;
        color: var(--gold);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .timeline-item:hover .timeline-link {
        gap: 10px;
    }

    /* photo stack — polaroid look */
    .timeline-photo-stack {
        position: relative;
        width: 100%;
        max-width: 240px;
        aspect-ratio: 4/5;
        margin: 0 auto;
    }
    .photo-card {
        position: absolute;
        inset: 0;
        border-radius: var(--radius-sm);
        background: var(--white);
        padding: 10px 10px 26px;
        box-shadow: 0 14px 28px -10px rgba(0,0,0,.45);
    }
    .photo-back {
        transform: rotate(-9deg) translate(-8px,4px);
        background: var(--sea-foam);
        z-index: 1;
    }
    .photo-mid {
        transform: rotate(6deg) translate(6px,-2px);
        background: #E9E1CF;
        z-index: 2;
    }
    .photo-front {
        transform: rotate(-2deg);
        z-index: 3;
        overflow: hidden;
    }
    .photo-front img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 6px;
    }
    .timeline-item:hover .photo-front {
        transform: rotate(0deg) scale(1.03);
    }
    .timeline-item:hover .photo-back {
        transform: rotate(-13deg) translate(-14px,8px);
    }
    .timeline-item:hover .photo-mid {
        transform: rotate(10deg) translate(10px,-6px);
    }
    .photo-card {
        transition: transform .35s var(--ease);
    }

    @media (max-width: 800px) {
        .timeline-item,
        .timeline-item.reverse {
            grid-template-columns: 52px 1fr;
        }
        .timeline-item .timeline-marker,
        .timeline-item.reverse .timeline-marker {
            grid-column: 1;
            order: 1;
        }
        .timeline-item .timeline-content,
        .timeline-item.reverse .timeline-content {
            grid-column: 2;
            order: 2;
            text-align: left;
            padding: 20px;
        }
        .timeline-item .timeline-photo-stack,
        .timeline-item.reverse .timeline-photo-stack {
            grid-column: 2;
            order: 3;
            padding: 0;
            margin-top: 18px;
            max-width: 100%;
            aspect-ratio: 16/9;
        }
        .timeline-item:not(.reverse) .timeline-meta {
            justify-content: flex-start;
        }
    }

    /* ============================================================
       3) EVENT TERPILIH — boarding-pass coverflow
       ============================================================ */
    .event-featured-section {
        padding: 80px 0 70px;
        background: #FBFAF7;
        position: relative;
        overflow: hidden;
    }
    .event-featured-section::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 15% 20%, rgba(242,183,5,0.05) 0%, transparent 45%),
                    radial-gradient(ellipse at 85% 80%, rgba(255,111,77,0.04) 0%, transparent 45%);
        pointer-events: none;
        z-index: 0;
    }

    .event-carousel-outer {
        position: relative;
        max-width: 1240px;
        margin: 0 auto;
        padding: 36px 60px;
        z-index: 1;
        background: var(--white);
        border: 1px solid #EFEAE0;
        border-radius: 40px;
        box-shadow: 0 20px 60px -30px rgba(16,48,43,0.18);
    }
    .event-carousel-stage {
        overflow: hidden;
        padding: 20px 0 30px;
    }
    .event-carousel-track {
        display: flex;
        align-items: center;
        gap: 26px;
        transition: transform .55s var(--ease);
    }

    .event-card {
        flex: 0 0 280px;
        text-decoration: none;
        color: inherit;
        position: relative;
        background: var(--white);
        border: 1px solid #EDEDED;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: 0 10px 30px -14px rgba(16,48,43,0.14);
        transform: scale(.88);
        opacity: .55;
        transition: transform .45s var(--ease), opacity .45s var(--ease), box-shadow .45s var(--ease), border-color .45s var(--ease);
    }
    .event-card.is-active {
        transform: scale(1.06) !important;
        opacity: 1 !important;
        box-shadow: 0 30px 60px -20px rgba(16,48,43,0.28) !important;
        z-index: 3 !important;
        border-color: rgba(242,183,5,0.5);
    }
    .event-card:not(.is-active) {
        transform: scale(.88) !important;
        opacity: .55 !important;
    }
    .event-card:not(.is-active):hover {
        opacity: .8;
    }
    .event-card .event-title {
        color: var(--ink);
    }
    .event-card .event-excerpt {
        color: #6B7A75;
    }
    .event-card .event-meta {
        color: #8B9A95;
        border-color: #F0EEE8;
    }
    .event-card .event-days {
        color: var(--coral-deep);
    }

    .event-image-wrap {
        position: relative;
        aspect-ratio: 4/3;
        overflow: hidden;
        background: var(--sea-foam);
    }
    .event-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .5s var(--ease);
    }
    .event-card.is-active .event-img {
        transform: scale(1.05);
    }
    .img-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--sea-foam);
        color: var(--teal-mid);
        font-size: 2.4rem;
    }

    .event-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: var(--ink);
        color: var(--gold);
        font-family: var(--font-body);
        font-weight: 700;
        font-size: .6rem;
        letter-spacing: .07em;
        padding: 5px 11px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .event-status {
        position: absolute;
        top: 12px;
        right: 12px;
        font-family: var(--font-body);
        font-weight: 700;
        font-size: .6rem;
        letter-spacing: .05em;
        padding: 5px 12px;
        border-radius: 999px;
        color: var(--white);
    }
    .event-status.upcoming {
        background: var(--teal-mid);
    }
    .event-status.today {
        background: var(--coral);
    }
    .event-status.past {
        background: #9AA6A2;
    }

    .event-body {
        padding: 18px 20px 20px;
        position: relative;
    }
    .event-days {
        font-family: var(--font-body);
        font-weight: 700;
        font-size: .7rem;
        letter-spacing: .04em;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 4px;
    }
    .event-title {
        font-family: var(--font-display);
        font-size: 1.05rem;
        font-weight: 600;
        line-height: 1.3;
        margin: 0 0 6px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .event-excerpt {
        font-family: var(--font-body);
        font-size: .78rem;
        line-height: 1.55;
        margin: 0 0 12px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .event-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        border-top: 1px solid;
        padding-top: 12px;
        margin-bottom: 14px;
        font-family: var(--font-body);
        font-size: .7rem;
    }
    .event-meta span:first-child {
        display: flex;
        align-items: center;
        gap: 4px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .price {
        font-weight: 800;
        color: var(--ink);
        background: var(--sand-dim);
        padding: 3px 11px;
        border-radius: 6px;
        white-space: nowrap;
        font-size: .72rem;
    }
    .price.free {
        color: #1F9E6C;
        background: #E6F7EF;
    }

    .event-footer {
        text-align: center;
    }
    .detail-link {
        font-family: var(--font-body);
        font-weight: 700;
        font-size: .76rem;
        color: var(--white);
        background: var(--ink);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 0;
        border-radius: 12px;
        transition: background .25s var(--ease), gap .25s var(--ease);
    }
    .event-card:hover .detail-link {
        background: var(--coral-deep);
        gap: 10px;
    }

    @media (max-width: 640px) {
        .event-carousel-outer {
            padding: 24px 20px;
            border-radius: 28px;
        }
        .event-card {
            flex-basis: 72vw;
        }
        .event-card.is-active {
            transform: scale(1) !important;
        }
    }

    .event-view-all-wrapper {
        text-align: center;
        margin-top: 34px;
        padding-top: 6px;
        position: relative;
        z-index: 1;
    }
    .event-view-all {
        display: inline-block;
    }
    .event-view-all .view-all-link {
        border-color: var(--ink);
        color: var(--ink);
    }
    .event-view-all .view-all-link:hover {
        background: var(--ink);
        color: var(--white);
    }

    /* ============================================================
       BUSINESS FEATURED — Kartu Putih, Foto Bersih + Panel Frosted
       ============================================================ */
    .biz-featured-section {
        padding: 70px 0 60px;
        background: #ffffff;
        position: relative;
        overflow: hidden;
    }
    .biz-featured-section::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 70% 20%, rgba(242,183,5,0.04) 0%, transparent 50%),
                    radial-gradient(ellipse at 20% 80%, rgba(23,104,95,0.03) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }

    .biz-masonry-wrapper {
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
        z-index: 1;
    }
    .biz-masonry-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-auto-rows: 280px;
        gap: 22px;
    }
    .biz-masonry-card {
        display: block;
        text-decoration: none;
        color: inherit;
        border-radius: 22px;
        overflow: hidden;
        background: #ffffff;
        border: 1px solid #EFEFEF;
        box-shadow: 0 6px 24px rgba(16,48,43,0.05);
        transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        position: relative;
        grid-column: span 1;
        grid-row: span 1;
    }
    .biz-masonry-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 26px 55px -18px rgba(16,48,43,0.2);
        border-color: rgba(242,183,5,0.4);
    }
    .biz-masonry-card.wide {
        grid-column: span 2;
    }
    .biz-masonry-card.tall {
        grid-row: span 2;
    }

    .biz-masonry-cover {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        background: var(--sea-foam);
    }
    .biz-masonry-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .biz-masonry-card:hover .biz-masonry-cover img {
        transform: scale(1.08);
    }
    .biz-masonry-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--sea-foam);
        font-size: 3rem;
        color: var(--teal-mid);
    }

    .biz-masonry-package {
        position: absolute;
        top: 14px;
        right: 14px;
        font-size: 9px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 20px;
        color: #1a1a1a;
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(6px);
        display: flex;
        align-items: center;
        gap: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        z-index: 3;
    }
    .biz-masonry-package.premium {
        background: rgba(242,183,5,0.92);
        color: #3A2A00;
    }
    .biz-masonry-package.standar {
        background: rgba(23,104,95,0.85);
        color: #ffffff;
    }
    .biz-masonry-package.free {
        background: rgba(255,255,255,0.9);
        color: #555555;
    }

    .biz-masonry-overlay {
        position: absolute;
        top: 14px;
        left: 14px;
        bottom: auto;
        right: auto;
        padding: 0;
        background: none;
        z-index: 3;
    }
    .biz-masonry-logo {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 13px;
        background: #ffffff;
        color: var(--ink);
        font-weight: 800;
        font-size: 15px;
        border: 1px solid rgba(0,0,0,0.06);
        box-shadow: 0 6px 16px rgba(16,48,43,0.18);
    }

    .biz-masonry-body {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 14px 18px 16px;
        background: rgba(255,255,255,0.88);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border-top: 1px solid rgba(255,255,255,0.6);
        z-index: 2;
    }
    .biz-masonry-cat {
        font-family: var(--font-body);
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #A67A2E;
        display: block;
        margin-bottom: 3px;
    }
    .biz-masonry-title {
        font-family: var(--font-display);
        font-size: 16px;
        font-weight: 600;
        color: var(--ink);
        margin: 0 0 6px;
        line-height: 1.2;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .biz-masonry-card.tall .biz-masonry-title {
        font-size: 19px;
    }
    .biz-masonry-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 10px;
        color: #8B9A95;
        margin-bottom: 8px;
    }
    .biz-masonry-rating {
        color: #B8860B;
        font-weight: 700;
    }
    .biz-status-open {
        color: #1F9E6C;
        font-weight: 600;
    }
    .biz-status-closed {
        color: #E2502F;
        font-weight: 600;
    }
    .biz-masonry-loc {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .biz-masonry-cta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: var(--font-body);
        font-weight: 700;
        font-size: 11px;
        color: var(--ink);
        background: var(--sand-dim);
        padding: 5px 12px;
        border-radius: 20px;
        transition: all 0.3s ease;
    }
    .biz-masonry-card:hover .biz-masonry-cta {
        gap: 9px;
        background: var(--ink);
        color: #ffffff;
    }

    .biz-view-all {
        text-align: center;
        margin-top: 45px;
        position: relative;
        z-index: 1;
    }
    .biz-view-all-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 32px;
        border: 1.5px solid var(--ink);
        border-radius: 50px;
        color: var(--ink);
        text-decoration: none;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        background: transparent;
    }
    .biz-view-all-link:hover {
        background: var(--ink);
        color: #ffffff;
        gap: 14px;
    }

    /* ============================================================
       MARKETPLACE FEATURED
       ============================================================ */
    .market-featured-section {
        padding: 70px 0 60px;
        background: linear-gradient(180deg, #f8fafc 0%, #edf2f7 100%);
        position: relative;
        overflow: hidden;
    }
    .market-featured-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(45,122,90,0.04) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .market-showcase-wrapper {
        position: relative;
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 50px;
    }
    .market-showcase-stage {
        overflow: hidden;
        padding: 20px 0 30px;
    }
    .market-showcase-track {
        display: flex;
        gap: 24px;
        transition: transform 0.6s cubic-bezier(0.22,1,0.36,1);
        will-change: transform;
    }
    .market-card {
        flex: 0 0 260px;
        background: #ffffff;
        border-radius: 20px;
        overflow: hidden;
        text-decoration: none;
        color: inherit;
        border: 1px solid #e5e5e5;
        box-shadow: 0 4px 20px rgba(0,0,0,0.04);
        transition: all 0.4s cubic-bezier(0.22,1,0.36,1);
    }
    .market-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        border-color: #2d7a5a;
    }
    .market-card-image {
        position: relative;
        width: 100%;
        height: 200px;
        overflow: hidden;
        background: #f5f5f5;
    }
    .market-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .market-card:hover .market-card-image img {
        transform: scale(1.08);
    }
    .market-card-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg,#f5f5f5,#e8e8e8);
        font-size: 3rem;
        color: #cccccc;
    }
    .market-card-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(0,0,0,0.8);
        color: #ffffff;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 4px 10px;
        border-radius: 20px;
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .market-card-price-tag {
        position: absolute;
        bottom: 12px;
        right: 12px;
        background: rgba(0,0,0,0.85);
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        padding: 6px 14px;
        border-radius: 12px;
        backdrop-filter: blur(4px);
    }
    .market-card-body {
        padding: 16px 18px 18px;
    }
    .market-card-title {
        font-family: var(--font-display);
        font-size: 15px;
        font-weight: 600;
        color: var(--ink);
        margin: 0 0 8px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .market-card-seller {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: #888888;
        margin-bottom: 12px;
    }
    .market-seller-avatar {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 10px;
        color: #555555;
    }
    .market-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-top: 1px solid #f0f0f0;
        padding-top: 12px;
    }
    .market-card-cta {
        font-family: var(--font-body);
        font-weight: 700;
        font-size: 12px;
        color: #2d7a5a;
    }
    .market-card-arrow {
        color: #2d7a5a;
        transition: transform 0.3s ease;
    }
    .market-card:hover .market-card-arrow {
        transform: translateX(6px);
    }
    .market-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #e5e5e5;
        color: #000000;
        font-size: 1rem;
        cursor: pointer;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        z-index: 5;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .market-nav-btn:hover {
        background: #2d7a5a;
        color: #ffffff;
        border-color: #2d7a5a;
    }
    .market-nav-btn.prev {
        left: 6px;
    }
    .market-nav-btn.next {
        right: 6px;
    }
    .market-nav-btn:disabled {
        opacity: 0.3;
        cursor: not-allowed;
        transform: translateY(-50%) scale(0.95);
    }

    .market-view-all {
        text-align: center;
        margin-top: 45px;
    }
    .market-view-all-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 32px;
        border: 1.5px solid #2d7a5a;
        border-radius: 50px;
        color: #2d7a5a;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        background: transparent;
    }
    .market-view-all-link:hover {
        background: #2d7a5a;
        color: #ffffff;
        gap: 14px;
    }

    /* ============================================================
       LOST & FOUND FEATURED
       ============================================================ */
    .lostfound-featured-section {
        padding: 70px 0 60px;
        background: #f5f3f0;
        position: relative;
        overflow: hidden;
    }
    .lostfound-featured-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle at 20% 50%, rgba(124,58,237,0.03) 0%, transparent 50%),
                    radial-gradient(circle at 80% 50%, rgba(124,58,237,0.03) 0%, transparent 50%),
                    repeating-linear-gradient(45deg, transparent, transparent 40px, rgba(124,58,237,0.015) 40px, rgba(124,58,237,0.015) 41px);
        pointer-events: none;
    }

    .lostfound-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
        z-index: 1;
    }
    .lostfound-card {
        display: block;
        text-decoration: none;
        color: inherit;
        border-radius: 20px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        transition: all 0.4s cubic-bezier(0.22,1,0.36,1);
        border: 1px solid #e5e5e5;
    }
    .lostfound-card:hover {
        transform: translateY(-6px) scale(1.01);
        box-shadow: 0 20px 50px rgba(0,0,0,0.1);
    }
    .lostfound-card.large {
        grid-column: span 2;
    }
    .lostfound-card-inner {
        display: flex;
        flex-direction: column;
    }
    .lostfound-card-icon {
        position: absolute;
        top: 12px;
        left: 12px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        z-index: 2;
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(4px);
    }
    .lostfound-card.lost .lostfound-card-icon {
        color: #ef4444;
    }
    .lostfound-card.found .lostfound-card-icon {
        color: #22c55e;
    }
    .lostfound-card-image {
        position: relative;
        width: 100%;
        height: 180px;
        overflow: hidden;
        background: #f0f0f0;
        flex-shrink: 0;
    }
    .lostfound-card.large .lostfound-card-image {
        height: 220px;
    }
    .lostfound-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }
    .lostfound-card:hover .lostfound-card-image img {
        transform: scale(1.05);
    }
    .lostfound-card-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg,#f0f0f0,#e0e0e0);
        font-size: 3rem;
        color: #b5b5b5;
    }
    .lostfound-card-status {
        position: absolute;
        top: 12px;
        right: 12px;
        font-family: var(--font-body);
        font-weight: 700;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 5px 14px;
        border-radius: 20px;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .lostfound-card-status.lost {
        background: rgba(239,68,68,0.9);
    }
    .lostfound-card-status.found {
        background: rgba(34,197,94,0.9);
    }
    .lostfound-card-body {
        padding: 16px 20px 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .lostfound-card-title {
        font-family: var(--font-display);
        font-size: 16px;
        font-weight: 600;
        color: var(--ink);
        margin: 0 0 6px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .lostfound-card.large .lostfound-card-title {
        font-size: 20px;
    }
    .lostfound-card-excerpt {
        font-family: var(--font-body);
        font-size: 13px;
        color: #666666;
        line-height: 1.5;
        margin: 0 0 12px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .lostfound-card.large .lostfound-card-excerpt {
        -webkit-line-clamp: 3;
    }
    .lostfound-card-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 12px;
        color: #888888;
        margin-bottom: 12px;
        margin-top: auto;
    }
    .lostfound-card-location,
    .lostfound-card-date {
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .lostfound-card-cta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: var(--font-body);
        font-weight: 700;
        font-size: 12px;
        color: #7c3aed;
        transition: gap 0.3s ease;
    }
    .lostfound-card:hover .lostfound-card-cta {
        gap: 12px;
    }

    .lostfound-view-all {
        text-align: center;
        margin-top: 45px;
        position: relative;
        z-index: 1;
    }
    .lostfound-view-all-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 32px;
        border: 1.5px solid #7c3aed;
        border-radius: 50px;
        color: #7c3aed;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        background: transparent;
    }
    .lostfound-view-all-link:hover {
        background: #7c3aed;
        color: #ffffff;
        gap: 14px;
    }

    /* ============================================================
       UMKM FEATURED
       ============================================================ */
    .umkm-featured-section {
        padding: 70px 0 60px;
        background: #1a1410;
        position: relative;
        overflow: hidden;
    }
    .umkm-featured-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url('<?php echo SITE_BASE; ?>/images/foto_1.jpg') center/cover no-repeat;
        opacity: 0.08;
        filter: blur(5px) brightness(0.5);
        pointer-events: none;
    }

    .umkm-bento-showcase {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        grid-auto-rows: 180px;
        gap: 20px;
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
        z-index: 1;
    }
    .umkm-bento-item {
        display: block;
        text-decoration: none;
        color: inherit;
        border-radius: 20px;
        overflow: hidden;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.06);
        transition: all 0.4s cubic-bezier(0.22,1,0.36,1);
        position: relative;
        grid-column: span 1;
        grid-row: span 1;
    }
    .umkm-bento-item:hover {
        transform: translateY(-6px);
        border-color: rgba(245,158,107,0.2);
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }
    .umkm-bento-item.bento-hero {
        grid-column: span 2;
        grid-row: span 2;
    }
    .umkm-bento-item.bento-medium {
        grid-column: span 1;
        grid-row: span 2;
    }
    .umkm-bento-item.bento-small {
        grid-column: span 1;
        grid-row: span 1;
    }

    .umkm-bento-content {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .umkm-bento-image {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        background: rgba(255,255,255,0.02);
        flex-shrink: 0;
    }
    .umkm-bento-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
        opacity: 0.6;
        filter: brightness(0.7) saturate(0.8);
    }
    .umkm-bento-item:hover .umkm-bento-image img {
        transform: scale(1.06);
        opacity: 0.8;
    }
    .umkm-bento-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(255,255,255,0.02);
        font-size: 3rem;
        color: rgba(255,255,255,0.06);
    }
    .umkm-bento-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(0,0,0,0.7);
        color: #ffffff;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 4px 10px;
        border-radius: 20px;
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        gap: 4px;
    }
    .umkm-bento-info {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 20px 20px 22px;
        background: linear-gradient(transparent, rgba(0,0,0,0.6) 30%, rgba(0,0,0,0.85));
        z-index: 2;
        transform: translateY(8px);
        transition: transform 0.4s ease;
    }
    .umkm-bento-item:hover .umkm-bento-info {
        transform: translateY(0);
    }
    .umkm-bento-category {
        font-family: var(--font-body);
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: rgba(255,255,255,0.35);
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-bottom: 4px;
    }
    .umkm-bento-name {
        font-family: var(--font-display);
        font-size: 16px;
        font-weight: 600;
        color: #ffffff;
        margin: 0 0 4px;
        line-height: 1.2;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .umkm-bento-item.bento-hero .umkm-bento-name {
        font-size: 24px;
    }
    .umkm-bento-item.bento-medium .umkm-bento-name {
        font-size: 18px;
    }
    .umkm-bento-desc {
        font-family: var(--font-body);
        font-size: 12px;
        color: rgba(255,255,255,0.4);
        line-height: 1.5;
        margin: 0 0 6px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .umkm-bento-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 10px;
        color: rgba(255,255,255,0.25);
        margin-bottom: 8px;
    }
    .umkm-bento-meta span {
        display: flex;
        align-items: center;
        gap: 3px;
    }
    .umkm-bento-cta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: var(--font-body);
        font-weight: 600;
        font-size: 11px;
        color: #f59e6b;
        transition: gap 0.3s ease;
    }
    .umkm-bento-item:hover .umkm-bento-cta {
        gap: 10px;
    }

    .umkm-view-all {
        text-align: center;
        margin-top: 45px;
        position: relative;
        z-index: 1;
    }
    .umkm-view-all-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 32px;
        border: 1.5px solid #f59e6b;
        border-radius: 50px;
        color: #f59e6b;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        background: transparent;
    }
    .umkm-view-all-link:hover {
        background: #f59e6b;
        color: #1a1410;
        gap: 14px;
    }

    /* ============================================================
       VIEW ALL BUTTONS - GLOBAL
       ============================================================ */
    .view-all-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 32px;
        border: 1.5px solid #000000;
        border-radius: 50px;
        color: #000000;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        background: transparent;
    }
    .view-all-link:hover {
        background: #000000;
        color: #ffffff;
        gap: 14px;
        text-decoration: none;
    }

    .guide-view-all {
        text-align: center;
        margin-top: 50px;
        position: relative;
        z-index: 1;
    }
    .guide-view-all-link {
        border-color: var(--gold,#F2B705);
        color: var(--gold,#F2B705);
    }
    .guide-view-all-link:hover {
        background: var(--gold,#F2B705);
        color: var(--ink,#10302B);
    }

    /* ============================================================
       MENU CARDS - QUICK ACCESS (KONSISTEN: IKON, JUDUL, BUTTON = HIJAU GELAP)
       ============================================================ */
    .quick-access-section {
        padding: 50px 0 40px;
        background: linear-gradient(180deg, #ffffff 0%, #f8f9fa 100%);
        position: relative;
    }

    .menu-grid-container {
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .menu-grid-row {
        display: grid;
        gap: 20px;
        margin-bottom: 20px;
    }

    .menu-grid-row.top-row {
        grid-template-columns: repeat(4, 1fr);
    }

    .menu-grid-row.bottom-row {
        grid-template-columns: repeat(3, 1fr);
        max-width: 75%;
        margin: 0 auto 20px;
    }

    .menu-card {
        display: flex !important;
        flex-direction: column !important;
        align-items: center;
        text-align: center;
        background: rgba(255, 255, 255, 0.7) !important;
        backdrop-filter: blur(12px) !important;
        -webkit-backdrop-filter: blur(12px) !important;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.3) !important;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        text-decoration: none !important;
        color: inherit !important;
        cursor: pointer;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.04);
        padding: 0;
        height: 100%;
        position: relative;
    }

    .menu-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.2) 0%, transparent 50%);
        pointer-events: none;
        border-radius: 20px;
    }

    .menu-card:hover {
        transform: translateY(-8px) scale(1.02);
        border-color: var(--dark-green) !important;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        text-decoration: none !important;
    }

    .menu-card .menu-icon {
        width: 100%;
        padding: 2rem 0 1.2rem;
        display: flex;
        justify-content: center;
        align-items: center;
        background: rgba(255, 255, 255, 0.5);
        border-bottom: 1px solid rgba(0, 0, 0, 0.04);
        flex-shrink: 0;
        min-height: 85px;
        transition: all 0.4s ease;
        position: relative;
        z-index: 1;
    }

    .menu-card:hover .menu-icon {
        background: rgba(255, 255, 255, 0.8);
    }

    /* IKON: HIJAU GELAP */
    .menu-card .menu-icon i {
        font-size: 2.8rem;
        color: var(--dark-green);
        transition: all 0.4s ease;
    }

    .menu-card:hover .menu-icon i {
        transform: scale(1.12) rotate(-4deg);
        color: var(--dark-green-hover);
    }

    .menu-card .menu-icon .icon-bg {
        position: absolute;
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: rgba(26, 92, 58, 0.06);
        z-index: -1;
        transition: all 0.4s ease;
    }

    .menu-card:hover .menu-icon .icon-bg {
        background: rgba(26, 92, 58, 0.12);
        transform: scale(1.1);
    }

    .menu-card .menu-body {
        padding: 1rem 1.2rem 1.5rem !important;
        flex: 1;
        display: flex !important;
        flex-direction: column !important;
        align-items: center;
        width: 100%;
        position: relative;
        z-index: 1;
    }

    /* JUDUL: HIJAU GELAP */
    .menu-card .menu-body h5 {
        font-size: 1.05rem !important;
        font-weight: 700 !important;
        margin: 0 0 0.2rem 0 !important;
        color: var(--dark-green) !important;
        line-height: 1.3 !important;
        font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif);
    }

    .menu-card .menu-body p {
        color: #777777 !important;
        margin: 0 0 0.6rem 0 !important;
        font-size: 0.82rem !important;
        line-height: 1.3 !important;
    }

    /* BUTTON/COUNT: HIJAU GELAP */
    .menu-card .menu-body .menu-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(26, 92, 58, 0.08);
        color: var(--dark-green);
        font-size: 0.72rem;
        font-weight: 700;
        padding: 5px 16px;
        border-radius: 30px;
        transition: all 0.3s ease;
        margin-top: 0.2rem;
        border: 1px solid transparent;
    }

    .menu-card:hover .menu-body .menu-count {
        background: var(--dark-green);
        color: #ffffff;
        border-color: var(--dark-green);
        transform: scale(1.05);
    }

    /* ============================================================
       INVESTMENT PROMO
       ============================================================ */
    .investment-promo-section {
        padding: 60px 0 70px;
        background: linear-gradient(135deg, #0a0f0e 0%, #0d1a15 50%, #0a1a15 100%);
        position: relative;
        overflow: hidden;
    }
    .investment-promo-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url('<?php echo SITE_BASE; ?>/images/foto_1.jpg') center/cover no-repeat;
        opacity: 0.08;
        filter: blur(3px) brightness(0.6);
        pointer-events: none;
    }
    .investment-promo-section::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 50% 80%, rgba(242,183,5,0.05) 0%, transparent 60%);
        pointer-events: none;
    }

    .investment-promo-inner {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 24px;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .investment-promo-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif);
        font-weight: 700;
        font-size: .72rem;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--gold, #F2B705);
        background: rgba(242, 183, 5, 0.12);
        padding: 6px 16px;
        border-radius: 999px;
        margin-bottom: 20px;
    }

    .investment-promo-title {
        font-family: var(--font-display, 'Fraunces', serif);
        font-weight: 700;
        font-size: clamp(2.2rem, 4vw, 3.2rem);
        color: #ffffff;
        line-height: 1.12;
        margin: 0 0 16px;
    }

    .investment-promo-title span {
        color: var(--gold, #F2B705);
        font-style: italic;
    }

    .investment-promo-desc {
        font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif);
        font-size: 1.1rem;
        color: rgba(255, 255, 255, 0.7);
        max-width: 600px;
        margin: 0 auto 30px;
        line-height: 1.7;
    }

    .investment-promo-stats {
        display: flex;
        justify-content: center;
        gap: 3rem;
        margin-bottom: 35px;
    }

    .investment-promo-stats .stat-item {
        text-align: center;
    }

    .investment-promo-stats .stat-number {
        display: block;
        font-family: var(--font-display, 'Fraunces', serif);
        font-size: 2rem;
        font-weight: 700;
        color: var(--gold, #F2B705);
        line-height: 1.2;
    }

    .investment-promo-stats .stat-label {
        font-family: var(--font-body, 'Plus Jakarta Sans', sans-serif);
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.4);
    }

    .investment-promo-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 16px 40px;
        background: var(--gold, #F2B705);
        color: var(--ink, #10302B) !important;
        text-decoration: none !important;
        border-radius: 60px;
        font-weight: 800;
        font-size: 1rem;
        letter-spacing: 0.3px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 30px rgba(242, 183, 5, 0.3);
        border: none;
        cursor: pointer;
    }

    .investment-promo-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 40px rgba(242, 183, 5, 0.4);
        background: #ffc107;
        gap: 16px;
        text-decoration: none !important;
        color: var(--ink, #10302B) !important;
    }

    .investment-promo-btn i {
        font-size: 1.1rem;
        transition: transform 0.3s ease;
    }

    .investment-promo-btn:hover i {
        transform: translateX(4px);
    }

    /* ============================================ */
    /* RESET & BASE */
    /* ============================================ */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        background: #ffffff;
        color: #000000;
        line-height: 1.6;
    }

    a {
        text-decoration: none;
        color: inherit;
    }

    img {
        max-width: 100%;
        height: auto;
        display: block;
    }

    /* ============================================ */
    /* RESPONSIVE */
    /* ============================================ */
    @media (max-width: 991.98px) {
        .menu-grid-row.top-row {
            grid-template-columns: repeat(2, 1fr) !important;
        }
        .menu-grid-row.bottom-row {
            grid-template-columns: repeat(2, 1fr) !important;
            max-width: 100% !important;
        }
        .investment-promo-stats {
            gap: 1.5rem;
        }
        .investment-promo-stats .stat-number {
            font-size: 1.6rem;
        }
        .biz-masonry-grid {
            grid-template-columns: repeat(2, 1fr);
            grid-auto-rows: 240px;
        }
        .biz-masonry-card.wide {
            grid-column: span 1;
        }
        .biz-masonry-card.tall {
            grid-row: span 1;
        }
        .lostfound-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .lostfound-card.large {
            grid-column: span 1;
        }
        .umkm-bento-showcase {
            grid-template-columns: repeat(2, 1fr);
            grid-auto-rows: 200px;
        }
        .umkm-bento-item.bento-hero {
            grid-column: span 2;
            grid-row: span 1;
        }
        .umkm-bento-item.bento-medium {
            grid-row: span 1;
        }
        .hero-home {
            padding: 60px 0 40px !important;
            min-height: 400px !important;
            background-size: cover !important;
        }
        .hero-home h1 {
            font-size: 3rem !important;
        }
        .hero-home .stat-number {
            font-size: 1.6rem !important;
        }
        .hero-home .stats {
            gap: 2rem !important;
        }
    }

    @media (max-width: 767.98px) {
        .market-showcase-wrapper {
            padding: 0 14px;
        }
        .market-card {
            flex: 0 0 200px;
        }
        .market-card-image {
            height: 160px;
        }
        .market-nav-btn {
            width: 34px;
            height: 34px;
            font-size: 0.8rem;
        }
        .investment-promo-title {
            font-size: 1.8rem !important;
        }
        .investment-promo-desc {
            font-size: 0.95rem !important;
        }
        .investment-promo-stats {
            flex-wrap: wrap;
            gap: 1rem;
        }
        .investment-promo-stats .stat-number {
            font-size: 1.4rem;
        }
        .investment-promo-btn {
            padding: 14px 28px;
            font-size: 0.9rem;
        }
        .hero-home {
            padding: 50px 0 30px !important;
            min-height: 350px !important;
            background-size: cover !important;
        }
        .hero-home .hero-inner,
        .visit-home {
            padding: 0 20px !important;
        }
        .hero-home h1 {
            font-size: 2.2rem !important;
        }
        .hero-home .lead {
            font-size: 1rem !important;
        }
        .hero-home .search-row {
            flex-direction: column !important;
            max-width: 100% !important;
        }
        .hero-home .search-input,
        .hero-home .search-btn {
            width: 100% !important;
        }
        .hero-home .stats {
            gap: 1.5rem !important;
            flex-wrap: wrap !important;
            justify-content: center !important;
        }
        .hero-home .stat-number {
            font-size: 1.3rem !important;
        }
        .hero-home .stat-label {
            font-size: 0.75rem !important;
        }
    }

    @media (max-width: 575.98px) {
        .menu-grid-row.top-row {
            grid-template-columns: 1fr !important;
        }
        .menu-grid-row.bottom-row {
            grid-template-columns: 1fr !important;
            max-width: 100% !important;
        }
        .biz-masonry-grid {
            grid-template-columns: 1fr;
            grid-auto-rows: 220px;
            gap: 14px;
        }
        .lostfound-grid {
            grid-template-columns: 1fr;
        }
        .lostfound-card-image {
            height: 160px;
        }
        .umkm-bento-showcase {
            grid-template-columns: 1fr;
            grid-auto-rows: 180px;
            gap: 14px;
        }
        .umkm-bento-item.bento-hero {
            grid-column: span 1;
        }
        .investment-promo-title {
            font-size: 1.5rem !important;
        }
        .investment-promo-desc {
            font-size: 0.85rem !important;
        }
        .investment-promo-stats .stat-number {
            font-size: 1.2rem;
        }
        .investment-promo-btn {
            padding: 12px 24px;
            font-size: 0.8rem;
            width: 100%;
            justify-content: center;
        }
        .quick-access-title {
            font-size: 1.5rem !important;
        }
        .hero-home {
            padding: 40px 0 25px !important;
            min-height: 300px !important;
            background-size: cover !important;
        }
        .hero-home h1 {
            font-size: 1.8rem !important;
        }
        .hero-home .lead {
            font-size: 0.9rem !important;
        }
        .hero-home .stat-number {
            font-size: 1.1rem !important;
        }
        .hero-home .stat-label {
            font-size: 0.7rem !important;
        }
        .hero-home .search-input {
            font-size: 0.85rem !important;
            padding: 0.7rem 1.2rem !important;
        }
        .hero-home .search-btn {
            font-size: 0.85rem !important;
            padding: 0.7rem 1.5rem !important;
        }
    }
    </style>
</head>
<body>

<!-- ============================================ -->
<!-- WELCOME POPUP - BACKGROUND HITAM 95% -->
<!-- ============================================ -->
<?php if ($show_welcome): ?>
<div class="welcome-popup-overlay active" id="welcomePopupOverlay">
    <div class="welcome-popup" id="welcomePopup">
        <button class="popup-close-btn" id="welcomeCloseBtn" aria-label="Tutup">
            <i class="fas fa-times"></i>
        </button>
        
        <div class="welcome-title">
            JELAJAH INDONESIA BERSAMA <span class="highlight-name"><?php echo htmlspecialchars($user_name); ?></span>
        </div>
        
        <div class="welcome-subtitle">
            Selamat datang di Indonesia, jelajahi dengan leluasa dan nikmati perjalanan yang nyaman dan berkesan.
        </div>
        
        <div class="welcome-divider"></div>
        
        <p class="welcome-message">
            <i class="fas fa-map-pin"></i> 
            Jelajahi Batam dengan leluasa dan nikmati perjalanan yang nyaman dan berkesan bersama 
            <span class="highlight-text">VISIT Batam</span>.
        </p>

        <div class="cookie-notice">
            <i class="fas fa-cookie"></i>
            Situs web ini menggunakan cookie untuk meningkatkan pengalaman browsing Anda. Dengan terus menggunakan situs ini, Anda menyetujui penggunaan cookie oleh kami.
            <a href="https://www.maiainternational.com/terms-and-conditions" target="_blank">Pelajari lebih lanjut di sini</a>
        </div>

        <button class="btn-welcome" id="welcomeUnderstandBtn">
            Saya mengerti <i class="fas fa-arrow-right"></i>
        </button>

        <div class="brand-footer">
            <i class="fas fa-heart"></i> <span>MaiA</span>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ============================================ -->
<!-- HERO SECTION -->
<!-- ============================================ -->
<section class="hero-home" style="background-image: url('<?php echo SITE_BASE; ?>/images/foto_1.jpg');">
    <div class="hero-bg-overlay"></div>
    <div class="hero-inner">
        <h1>Discover Batam<br>With <span class="highlight">VISIT</span></h1>
        <p class="lead">Portal Informasi, Bisnis, Marketplace dan UMKM Kota Batam</p>

        <form action="search.php" method="GET" class="search-form">
            <div class="search-row">
                <input type="text" name="keyword" class="search-input" placeholder="Cari berita, event, kuliner, bisnis...">
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>

        <div class="stats">
            <div class="stat-item">
                <span class="stat-number"><?php echo number_format($total_news + $total_events + $total_guides); ?>+</span>
                <span class="stat-label"><i class="fas fa-file-alt"></i> Konten & Event</span>
            </div>
            <div class="stat-item">
                <span class="stat-number"><?php echo number_format($total_business + $total_marketplace); ?>+</span>
                <span class="stat-label"><i class="fas fa-building"></i> Bisnis & Marketplace</span>
            </div>
            <div class="stat-item">
                <span class="stat-number"><?php echo number_format($total_umkm); ?>+</span>
                <span class="stat-label"><i class="fas fa-store"></i> UMKM Brand</span>
            </div>
        </div>
    </div>
</section>

<!-- ================================================================ -->
<!-- FEATURED NEWS CAROUSEL -->
<!-- ================================================================ -->
<section class="featured-news-section">
    <div class="featured-news-container">
        <div class="header-wrapper">
            <span class="label-top"><i class="fas fa-star"></i> Pilihan Editor</span>
            <h2 class="main-title">Berita <span>Terpilih</span></h2>
            <p class="subtitle">Informasi terkini dan terpercaya seputar Batam</p>
            <div class="header-line"></div>
        </div>

        <?php if (count($featured_news) > 0): ?>
        <div class="news-carousel-outer">
            <button class="carousel-nav-btn-large prev" id="newsPrevBtn" aria-label="Previous">
                <i class="fas fa-chevron-left"></i>
            </button>

            <div class="news-carousel-stage" id="newsCarouselStage">
                <div class="news-carousel-track" id="newsCarouselTrack">
                    <?php foreach ($featured_news as $index => $news):
                        $excerpt = strip_tags($news['isi']);
                    ?>
                    <a href="discover/news_detail.php?id=<?php echo (int) $news['id']; ?>" class="news-carousel-item">
                        <div class="item-image">
                            <?php if (!empty($news['gambar']) && $news['gambar'] != 'default.jpg'): ?>
                                <img src="uploads/news/<?php echo htmlspecialchars($news['gambar']); ?>" 
                                     alt="<?php echo htmlspecialchars($news['judul']); ?>"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="image-placeholder">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                            <?php endif; ?>
                            <span class="featured-tag"><i class="fas fa-star"></i> #<?php echo $index + 1; ?></span>
                        </div>
                        <div class="item-content">
                            <div class="meta">
                                <span class="category">
                                    <i class="far fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($news['created_at'])); ?>
                                </span>
                                <span class="date">
                                    <i class="far fa-clock"></i> <?php echo date('H:i', strtotime($news['created_at'])); ?>
                                </span>
                            </div>
                            <h3><?php echo htmlspecialchars($news['judul']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($excerpt, 0, 100)) . (strlen($excerpt) > 100 ? '...' : ''); ?></p>
                            <span class="read-more">
                                Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <button class="carousel-nav-btn-large next" id="newsNextBtn" aria-label="Next">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-newspaper"></i>
            <h5>Belum ada berita featured</h5>
            <p>Admin dapat mengatur berita featured di halaman <strong>News Management</strong>.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============================================ -->
<!-- REST OF THE CONTENT -->
<!-- ============================================ -->
<div class="visit-home">

    <!-- ============================================ -->
    <!-- GUIDE TERPILIH -->
    <!-- ============================================ -->
    <?php if (count($featured_guides) > 0): ?>
    <section class="guide-featured-section guide-timeline-dark">
        <div class="guide-header">
            <span class="guide-label"><i class="fas fa-map-marked-alt"></i> Panduan Wisata</span>
            <h2>Guide <span>Terpilih</span></h2>
            <p class="guide-sub">Jelajahi Batam dengan panduan terbaik dari para ahli</p>
            <div class="guide-line"></div>
        </div>

        <div class="timeline-wrap">
            <div class="timeline-line"></div>

            <div class="timeline-list">
                <?php
                $guide_items = array_slice($featured_guides, 0, 5);
                foreach ($guide_items as $index => $g):
                    $kategori_lower = strtolower($g['kategori']);
                    $category_icon = 'tag';
                    if ($kategori_lower == 'wisata') $category_icon = 'umbrella-beach';
                    elseif ($kategori_lower == 'kuliner') $category_icon = 'utensils';
                    elseif ($kategori_lower == 'budaya') $category_icon = 'landmark';
                    elseif ($kategori_lower == 'activity') $category_icon = 'running';
                    elseif ($kategori_lower == 'sejarah') $category_icon = 'monument';

                    $destinasi_number = $index + 1;
                    $isReverse = ($index % 2 === 1);
                ?>
                    <a href="discover/guide_detail.php?id=<?php echo (int) $g['id']; ?>" class="timeline-item <?php echo $isReverse ? 'reverse' : ''; ?>">
                        <div class="timeline-marker">
                            <span class="timeline-dot"></span>
                            <span class="timeline-day">DESTINASI <?php echo $destinasi_number; ?></span>
                        </div>

                        <div class="timeline-content">
                            <div class="timeline-meta">
                                <span class="timeline-category <?php echo $kategori_lower; ?>">
                                    <i class="fas fa-<?php echo $category_icon; ?>"></i>
                                    <?php echo strtoupper($g['kategori']); ?>
                                </span>
                                <?php if (!empty($g['lokasi'])): ?>
                                    <span class="timeline-location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($g['lokasi']); ?></span>
                                <?php endif; ?>
                            </div>

                            <h3 class="timeline-title"><?php echo htmlspecialchars($g['judul']); ?></h3>

                            <p class="timeline-excerpt">
                                <?php
                                $excerpt = strip_tags($g['isi'] ?? '');
                                echo htmlspecialchars(substr($excerpt, 0, 100)) . (strlen($excerpt) > 100 ? '...' : '');
                                ?>
                            </p>

                            <div class="timeline-footer">
                                <span class="timeline-author"><i class="fas fa-user"></i> <?php echo htmlspecialchars($g['author'] ?? 'Admin'); ?></span>
                                <span class="timeline-link">Lihat Detail <i class="fas fa-arrow-right"></i></span>
                            </div>
                        </div>

                        <div class="timeline-photo-stack">
                            <div class="photo-card photo-back"></div>
                            <div class="photo-card photo-mid"></div>
                            <div class="photo-card photo-front">
                                <?php if (!empty($g['gambar']) && $g['gambar'] != 'default.jpg'): ?>
                                    <img src="uploads/guides/<?php echo htmlspecialchars($g['gambar']); ?>"
                                         alt="<?php echo htmlspecialchars($g['judul']); ?>"
                                         loading="lazy">
                                <?php else: ?>
                                    <img src="<?php echo SITE_BASE; ?>/images/foto_1.jpg"
                                         alt="<?php echo htmlspecialchars($g['judul']); ?>"
                                         loading="lazy">
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="guide-view-all">
            <a href="discover/guide.php" class="view-all-link guide-view-all-link">
                Lihat Semua Guide <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>
    <?php endif; ?>

    <!-- ============================================ -->
    <!-- EVENT TERPILIH -->
    <!-- ============================================ -->
    <?php if (count($featured_events) > 0): ?>
    <section class="event-featured-section">
        <div class="event-header">
            <span class="event-label"><i class="fas fa-calendar-alt"></i> Event Pilihan</span>
            <h2>Event <span>Terpilih</span></h2>
            <p class="event-sub">Acara menarik yang tidak boleh Anda lewatkan di Batam</p>
            <div class="event-line"></div>
        </div>

        <div class="event-carousel-outer">
            <button class="carousel-nav-btn-large prev" id="eventPrevBtn" aria-label="Previous">
                <i class="fas fa-chevron-left"></i>
            </button>

            <div class="event-carousel-stage" id="eventCarouselStage">
                <div class="event-carousel-track" id="eventCarouselTrack">
                    <?php
                    $event_items = array_slice($featured_events, 0, 6);
                    foreach ($event_items as $e):
                        $tanggal_event = strtotime($e['tanggal']);
                        $tanggal_sekarang = strtotime(date('Y-m-d'));
                        $selisih = $tanggal_event - $tanggal_sekarang;
                        $hari = floor($selisih / (60 * 60 * 24));

                        if ($hari < 0) {
                            $status = 'past';
                            $status_label = 'Selesai';
                        } elseif ($hari == 0) {
                            $status = 'today';
                            $status_label = 'Hari Ini';
                        } else {
                            $status = 'upcoming';
                            $status_label = 'Segera';
                        }

                        $harga = (int) $e['harga'];
                        $price_class = $harga == 0 ? 'free' : '';
                        $price_label = $harga == 0 ? 'Gratis' : 'Rp ' . number_format($harga, 0, ',', '.');
                    ?>
                        <a href="discover/event_detail.php?id=<?php echo (int) $e['id']; ?>" class="event-card">
                            <div class="event-image-wrap">
                                <?php if (!empty($e['gambar']) && file_exists("uploads/events/" . $e['gambar'])): ?>
                                    <img src="uploads/events/<?php echo htmlspecialchars($e['gambar']); ?>"
                                         alt="<?php echo htmlspecialchars($e['nama_event']); ?>"
                                         class="event-img"
                                         loading="lazy">
                                <?php else: ?>
                                    <div class="img-placeholder">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="event-badge"><i class="fas fa-star"></i> FEATURED</span>
                                <span class="event-status <?php echo $status; ?>"><?php echo $status_label; ?></span>
                            </div>
                            <div class="event-body">
                                <span class="event-days"><i class="far fa-calendar-alt"></i> <?php echo date('d M Y', strtotime($e['tanggal'])); ?></span>
                                <h3 class="event-title"><?php echo htmlspecialchars($e['nama_event']); ?></h3>
                                <p class="event-excerpt">
                                    <?php
                                    $excerpt = strip_tags($e['deskripsi'] ?? '');
                                    echo htmlspecialchars(substr($excerpt, 0, 80)) . (strlen($excerpt) > 80 ? '...' : '');
                                    ?>
                                </p>
                                <div class="event-meta">
                                    <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($e['lokasi']); ?></span>
                                    <span class="price <?php echo $price_class; ?>"><?php echo $price_label; ?></span>
                                </div>
                                <div class="event-footer">
                                    <span class="detail-link">Lihat Detail <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <button class="carousel-nav-btn-large next" id="eventNextBtn" aria-label="Next">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <div class="event-view-all-wrapper">
            <div class="event-view-all">
                <a href="discover/event.php" class="view-all-link">
                    Lihat Semua Event <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ============================================ -->
    <!-- BUSINESS FEATURED -->
    <!-- ============================================ -->
    <?php if (count($featured_business) > 0): ?>
    <section class="biz-featured-section">
        <div class="biz-featured-header">
            <span class="biz-label"><i class="fas fa-crown"></i> Direktori Bisnis</span>
            <h2 class="biz-title">Bisnis <span>Terpilih</span></h2>
            <p class="biz-sub">Temukan bisnis terbaik di Batam</p>
            <div class="biz-line"></div>
        </div>

        <div class="biz-masonry-wrapper">
            <div class="biz-masonry-grid">
                <?php 
                $biz_count = count($featured_business);
                foreach ($featured_business as $index => $b):
                    $kategori_nama = '';
                    if (!empty($b['kategori_id'])) {
                        $kat_id_safe = (int) $b['kategori_id'];
                        $kat_query = mysqli_query($conn, "SELECT nama_kategori FROM business_categories WHERE id = {$kat_id_safe}");
                        if ($kat = mysqli_fetch_assoc($kat_query)) {
                            $kategori_nama = $kat['nama_kategori'];
                        }
                    }
                    if (empty($kategori_nama) && !empty($b['kategori'])) {
                        $kategori_nama = $b['kategori'];
                    }

                    $paket_lower = strtolower($b['paket']);
                    $package_icon = 'gift';
                    $package_class = 'free';
                    if ($paket_lower == 'premium') {
                        $package_icon = 'crown';
                        $package_class = 'premium';
                    } elseif ($paket_lower == 'standar') {
                        $package_icon = 'star';
                        $package_class = 'standar';
                    }

                    $gambar_bisnis = $b['gambar'] ?? '';
                    $inisial_bisnis = strtoupper(substr(trim($b['nama_bisnis']), 0, 1));
                    $rating = isset($b['rating']) && $b['rating'] > 0 ? number_format((float)$b['rating'], 1) : null;

                    $status_buka = null;
                    if (!empty($b['jam_buka']) && !empty($b['jam_tutup'])) {
                        $now = date('H:i:s');
                        $status_buka = ($now >= $b['jam_buka'] && $now <= $b['jam_tutup']);
                    }

                    $masonry_size = 'normal';
                    if ($index === 0) $masonry_size = 'wide';
                    elseif ($index === 2 && $biz_count > 3) $masonry_size = 'tall';
                    elseif ($index === $biz_count - 1 && $biz_count > 4) $masonry_size = 'wide';
                ?>
                    <a href="directory/detail.php?id=<?php echo (int) $b['id']; ?>" class="biz-masonry-card <?php echo $masonry_size; ?>">
                        <div class="biz-masonry-cover">
                            <?php if (!empty($gambar_bisnis) && file_exists("uploads/business/" . $gambar_bisnis)): ?>
                                <img src="uploads/business/<?php echo htmlspecialchars($gambar_bisnis); ?>"
                                     alt="<?php echo htmlspecialchars($b['nama_bisnis']); ?>"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="biz-masonry-placeholder">
                                    <i class="fas fa-building"></i>
                                </div>
                            <?php endif; ?>
                            <span class="biz-masonry-package <?php echo $package_class; ?>">
                                <i class="fas fa-<?php echo $package_icon; ?>"></i> <?php echo ucfirst($b['paket']); ?>
                            </span>
                            <div class="biz-masonry-overlay">
                                <span class="biz-masonry-logo"><?php echo htmlspecialchars($inisial_bisnis ?: 'B'); ?></span>
                            </div>
                        </div>
                        <div class="biz-masonry-body">
                            <span class="biz-masonry-cat"><?php echo htmlspecialchars($kategori_nama ?: 'Bisnis'); ?></span>
                            <h6 class="biz-masonry-title"><?php echo htmlspecialchars($b['nama_bisnis']); ?></h6>
                            <div class="biz-masonry-meta">
                                <?php if ($rating !== null): ?>
                                    <span class="biz-masonry-rating"><i class="fas fa-star"></i> <?php echo $rating; ?></span>
                                <?php endif; ?>
                                <?php if ($status_buka !== null): ?>
                                    <span class="<?php echo $status_buka ? 'biz-status-open' : 'biz-status-closed'; ?>">
                                        <?php echo $status_buka ? '● Buka' : '● Tutup'; ?>
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($b['lokasi'])): ?>
                                    <span class="biz-masonry-loc"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($b['lokasi']); ?></span>
                                <?php endif; ?>
                            </div>
                            <span class="biz-masonry-cta">Lihat Detail <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="biz-view-all">
            <a href="directory/index.php" class="biz-view-all-link">
                Lihat Semua Bisnis <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>
    <?php endif; ?>

    <!-- ============================================ -->
    <!-- MARKETPLACE FEATURED -->
    <!-- ============================================ -->
    <?php if (count($featured_marketplace) > 0): ?>
    <section class="market-featured-section">
        <div class="market-featured-header">
            <span class="market-label"><i class="fas fa-store-alt"></i> Marketplace</span>
            <h2 class="market-title">Produk <span>Unggulan</span></h2>
            <p class="market-sub">Temukan produk lokal terbaik dari Batam</p>
            <div class="market-line"></div>
        </div>

        <div class="market-showcase-wrapper">
            <button class="market-nav-btn prev" id="marketPrevBtn">
                <i class="fas fa-chevron-left"></i>
            </button>
            
            <div class="market-showcase-stage" id="marketShowcaseStage">
                <div class="market-showcase-track" id="marketShowcaseTrack">
                    <?php foreach ($featured_marketplace as $m): ?>
                        <a href="marketplace/detail.php?id=<?php echo (int) $m['id']; ?>" class="market-card">
                            <div class="market-card-image">
                                <?php if (!empty($m['gambar']) && $m['gambar'] != 'default.jpg'): ?>
                                    <img src="uploads/marketplace/<?php echo htmlspecialchars($m['gambar']); ?>"
                                         alt="<?php echo htmlspecialchars($m['judul']); ?>"
                                         loading="lazy">
                                <?php else: ?>
                                    <div class="market-card-placeholder">
                                        <i class="fas fa-shopping-bag"></i>
                                    </div>
                                <?php endif; ?>
                                <span class="market-card-badge"><i class="fas fa-star"></i> Featured</span>
                                <div class="market-card-price-tag">Rp <?php echo number_format($m['harga'], 0, ',', '.'); ?></div>
                            </div>
                            <div class="market-card-body">
                                <h6 class="market-card-title"><?php echo htmlspecialchars($m['judul']); ?></h6>
                                <div class="market-card-seller">
                                    <span class="market-seller-avatar">
                                        <?php echo strtoupper(substr($m['nama_penjual'] ?? 'S', 0, 1)); ?>
                                    </span>
                                    <?php echo htmlspecialchars($m['nama_penjual'] ?? 'Seller'); ?>
                                </div>
                                <div class="market-card-footer">
                                    <span class="market-card-cta">Lihat Produk</span>
                                    <span class="market-card-arrow"><i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <button class="market-nav-btn next" id="marketNextBtn">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <div class="market-view-all">
            <a href="marketplace/index.php" class="market-view-all-link">
                Lihat Semua Produk <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>
    <?php endif; ?>

    <!-- ============================================ -->
    <!-- LOST & FOUND FEATURED -->
    <!-- ============================================ -->
    <?php if (count($featured_lostfound) > 0): ?>
    <section class="lostfound-featured-section">
        <div class="lostfound-featured-header">
            <span class="lostfound-label"><i class="fas fa-search"></i> Lost & Found</span>
            <h2 class="lostfound-title">Barang <span>Hilang & Ditemukan</span></h2>
            <p class="lostfound-sub">Bantu temukan barang yang hilang atau laporkan temuan</p>
            <div class="lostfound-line"></div>
        </div>

        <div class="lostfound-grid">
            <?php 
            $lf_count = count($featured_lostfound);
            foreach ($featured_lostfound as $index => $lf): 
                $jenis_icon = $lf['jenis'] == 'lost' ? 'frown' : 'smile';
                $jenis_label = $lf['jenis'] == 'lost' ? 'Hilang' : 'Ditemukan';
                $jenis_class = $lf['jenis'] == 'lost' ? 'lost' : 'found';
                $is_large = ($index === 0 || $index === $lf_count - 1) ? 'large' : '';
            ?>
                <a href="lostfound/detail.php?id=<?php echo (int) $lf['id']; ?>" class="lostfound-card <?php echo $is_large; ?> <?php echo $jenis_class; ?>">
                    <div class="lostfound-card-inner">
                        <div class="lostfound-card-icon">
                            <i class="fas fa-<?php echo $jenis_icon; ?>"></i>
                        </div>
                        <div class="lostfound-card-image">
                            <?php if (!empty($lf['gambar']) && $lf['gambar'] != ''): ?>
                                <img src="uploads/lost&found/<?php echo htmlspecialchars($lf['gambar']); ?>"
                                     alt="<?php echo htmlspecialchars($lf['judul']); ?>"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="lostfound-card-placeholder">
                                    <i class="fas fa-search"></i>
                                </div>
                            <?php endif; ?>
                            <span class="lostfound-card-status <?php echo $jenis_class; ?>">
                                <i class="fas fa-<?php echo $jenis_icon; ?>"></i> <?php echo $jenis_label; ?>
                            </span>
                        </div>
                        <div class="lostfound-card-body">
                            <h6 class="lostfound-card-title"><?php echo htmlspecialchars($lf['judul']); ?></h6>
                            <p class="lostfound-card-excerpt">
                                <?php
                                $excerpt = strip_tags($lf['deskripsi'] ?? '');
                                echo htmlspecialchars(substr($excerpt, 0, 80)) . (strlen($excerpt) > 80 ? '...' : '');
                                ?>
                            </p>
                            <div class="lostfound-card-meta">
                                <span class="lostfound-card-location">
                                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($lf['lokasi']); ?>
                                </span>
                                <span class="lostfound-card-date">
                                    <i class="far fa-clock"></i> <?php echo date('d M Y', strtotime($lf['created_at'] ?? 'now')); ?>
                                </span>
                            </div>
                            <span class="lostfound-card-cta">Lihat Detail <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="lostfound-view-all">
            <a href="lostfound/index.php" class="lostfound-view-all-link">
                Lihat Semua Laporan <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>
    <?php endif; ?>

    <!-- ============================================ -->
    <!-- UMKM FEATURED -->
    <!-- ============================================ -->
    <?php if (count($featured_umkm) > 0): ?>
    <section class="umkm-featured-section">
        <div class="umkm-featured-header">
            <span class="umkm-label"><i class="fas fa-hand-holding-heart"></i> UMKM Center</span>
            <h2 class="umkm-title">UMKM <span>Pilihan</span></h2>
            <p class="umkm-sub">Dukung produk lokal dan brand unggulan Batam</p>
            <div class="umkm-line"></div>
        </div>

        <div class="umkm-bento-showcase">
            <?php 
            $umkm_count = count($featured_umkm);
            foreach ($featured_umkm as $index => $u):
                $kategori_lower = strtolower($u['kategori']);
                $category_icon = 'store';
                if($kategori_lower == 'kuliner') $category_icon = 'utensils';
                elseif($kategori_lower == 'fashion') $category_icon = 'tshirt';
                elseif($kategori_lower == 'kerajinan') $category_icon = 'paint-brush';
                elseif($kategori_lower == 'elektronik') $category_icon = 'microchip';
                elseif($kategori_lower == 'pertanian') $category_icon = 'seedling';
                elseif($kategori_lower == 'jasa') $category_icon = 'briefcase';

                $bento_class = 'umkm-bento-item';
                if ($index === 0) $bento_class .= ' bento-hero';
                elseif ($index === 1 || $index === 2) $bento_class .= ' bento-medium';
                elseif ($index === 3 || $index === 4) $bento_class .= ' bento-small';
            ?>
                <a href="umkm/detail.php?slug=<?php echo urlencode($u['slug'] ?? $u['id']); ?>" class="<?php echo $bento_class; ?>">
                    <div class="umkm-bento-content">
                        <div class="umkm-bento-image">
                            <?php if (!empty($u['logo']) && $u['logo'] != 'default.jpg'): ?>
                                <img src="uploads/umkm/<?php echo htmlspecialchars($u['logo']); ?>"
                                     alt="<?php echo htmlspecialchars($u['nama_brand']); ?>"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="umkm-bento-placeholder">
                                    <i class="fas fa-store"></i>
                                </div>
                            <?php endif; ?>
                            <?php if ($index === 0): ?>
                                <span class="umkm-bento-badge"><i class="fas fa-crown"></i> #1 Pilihan</span>
                            <?php else: ?>
                                <span class="umkm-bento-badge"><i class="fas fa-star"></i> Pilihan</span>
                            <?php endif; ?>
                        </div>
                        <div class="umkm-bento-info">
                            <span class="umkm-bento-category">
                                <i class="fas fa-<?php echo $category_icon; ?>"></i> <?php echo htmlspecialchars($u['kategori']); ?>
                            </span>
                            <h6 class="umkm-bento-name"><?php echo htmlspecialchars($u['nama_brand']); ?></h6>
                            <?php if ($index === 0 || $index === 1): ?>
                                <p class="umkm-bento-desc">
                                    <?php
                                    $excerpt = strip_tags($u['deskripsi'] ?? '');
                                    echo htmlspecialchars(substr($excerpt, 0, 80)) . (strlen($excerpt) > 80 ? '...' : '');
                                    ?>
                                </p>
                            <?php endif; ?>
                            <div class="umkm-bento-meta">
                                <?php if(!empty($u['alamat'])): ?>
                                    <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars(substr($u['alamat'], 0, 30)) . (strlen($u['alamat']) > 30 ? '...' : ''); ?></span>
                                <?php endif; ?>
                            </div>
                            <span class="umkm-bento-cta">Lihat Detail <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="umkm-view-all">
            <a href="umkm/index.php" class="umkm-view-all-link">
                Lihat Semua UMKM <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>
    <?php endif; ?>

    <!-- ============================================ -->
    <!-- MENU CARDS - QUICK ACCESS (KONSISTEN: IKON, JUDUL, BUTTON = HIJAU GELAP) -->
    <!-- ============================================ -->
    <section class="quick-access-section">
        <div class="quick-access-header">
            <span class="quick-access-label"><i class="fas fa-compass"></i> Navigasi Cepat</span>
            <h2 class="quick-access-title">Jelajahi <span>Fitur</span></h2>
            <p class="quick-access-sub">Temukan berbagai informasi dan layanan yang tersedia di VISIT Batam</p>
            <div class="quick-access-line"></div>
        </div>

        <div class="menu-grid-container">
            <!-- TOP ROW: 4 cards -->
            <div class="menu-grid-row top-row">
                <a href="discover/news.php" class="menu-card">
                    <div class="menu-icon">
                        <span class="icon-bg"></span>
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="menu-body">
                        <h5>News & Update</h5>
                        <p>Berita terbaru seputar Batam</p>
                        <span class="menu-count"><?php echo number_format($total_news); ?> Berita →</span>
                    </div>
                </a>
                <a href="discover/event.php" class="menu-card">
                    <div class="menu-icon">
                        <span class="icon-bg"></span>
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="menu-body">
                        <h5>Events</h5>
                        <p>Event & acara di Batam</p>
                        <span class="menu-count"><?php echo number_format($total_events); ?> Event →</span>
                    </div>
                </a>
                <a href="discover/guide.php" class="menu-card">
                    <div class="menu-icon">
                        <span class="icon-bg"></span>
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <div class="menu-body">
                        <h5>Batam Guide</h5>
                        <p>Panduan wisata Batam</p>
                        <span class="menu-count"><?php echo number_format($total_guides); ?> Guide →</span>
                    </div>
                </a>
                <a href="directory/index.php" class="menu-card">
                    <div class="menu-icon">
                        <span class="icon-bg"></span>
                        <i class="fas fa-building"></i>
                    </div>
                    <div class="menu-body">
                        <h5>Business Directory</h5>
                        <p>Direktori bisnis Batam</p>
                        <span class="menu-count"><?php echo number_format($total_business); ?> Bisnis →</span>
                    </div>
                </a>
            </div>

            <!-- BOTTOM ROW: 3 cards -->
            <div class="menu-grid-row bottom-row">
                <a href="marketplace/index.php" class="menu-card">
                    <div class="menu-icon">
                        <span class="icon-bg"></span>
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="menu-body">
                        <h5>Marketplace</h5>
                        <p>Belanja produk lokal Batam</p>
                        <span class="menu-count"><?php echo number_format($total_marketplace); ?> Produk →</span>
                    </div>
                </a>
                <a href="umkm/index.php" class="menu-card">
                    <div class="menu-icon">
                        <span class="icon-bg"></span>
                        <i class="fas fa-store"></i>
                    </div>
                    <div class="menu-body">
                        <h5>UMKM Center</h5>
                        <p>Pusat UMKM Batam</p>
                        <span class="menu-count"><?php echo number_format($total_umkm); ?> Brand →</span>
                    </div>
                </a>
                <a href="lostfound/index.php" class="menu-card">
                    <div class="menu-icon">
                        <span class="icon-bg"></span>
                        <i class="fas fa-search-plus"></i>
                    </div>
                    <div class="menu-body">
                        <h5>Lost & Found</h5>
                        <p>Informasi barang hilang</p>
                        <span class="menu-count"><?php echo number_format($total_lostfound); ?> Laporan →</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- INVESTMENT PROMO -->
    <!-- ============================================ -->
    <section class="investment-promo-section">
        <div class="investment-promo-inner">
            <span class="investment-promo-badge"><i class="fas fa-rocket"></i> Program Unggulan</span>
            <h2 class="investment-promo-title">UMKM <span>Investment</span> Funding</h2>
            <p class="investment-promo-desc">
                Dukung pertumbuhan UMKM Batam melalui program pendanaan dan investasi. 
                Bergabunglah sekarang dan jadilah bagian dari kemajuan ekonomi lokal.
            </p>
            <div class="investment-promo-stats">
                <div class="stat-item">
                    <span class="stat-number">Rp 5M+</span>
                    <span class="stat-label">Total Pendanaan</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">100+</span>
                    <span class="stat-label">UMKM Terbantu</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">95%</span>
                    <span class="stat-label">Tingkat Keberhasilan</span>
                </div>
            </div>
            <a href="investment.php" class="investment-promo-btn">
                Ajukan Pendanaan <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>
</div>

<!-- ============================================ -->
<!-- SCRIPTS (DIPERBAIKI) -->
<!-- ============================================ -->
<script>
// ============================================ //
// WELCOME POPUP - OTOMATIS HILANG 4 DETIK
// ============================================ //
document.addEventListener('DOMContentLoaded', function() {
    var overlay = document.getElementById('welcomePopupOverlay');
    var closeBtn = document.getElementById('welcomeCloseBtn');
    var understandBtn = document.getElementById('welcomeUnderstandBtn');

    function closePopup() {
        if (overlay) {
            overlay.classList.add('fade-out');
            setTimeout(function() {
                overlay.classList.remove('active', 'fade-out');
                overlay.style.display = 'none';
            }, 800);
        }
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            closePopup();
        });
    }

    if (understandBtn) {
        understandBtn.addEventListener('click', function(e) {
            e.preventDefault();
            closePopup();
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                closePopup();
            }
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && overlay && overlay.classList.contains('active')) {
            closePopup();
        }
    });

    <?php if ($show_welcome): ?>
    // Popup otomatis hilang setelah 4 detik
    setTimeout(function() {
        if (overlay && overlay.classList.contains('active')) {
            closePopup();
        }
    }, 4000); // 4000ms = 4 detik
    <?php endif; ?>
});

// ============================================================ //
// FEATURED NEWS CAROUSEL
// ============================================================ //
document.addEventListener('DOMContentLoaded', function() {
    var track = document.getElementById('newsCarouselTrack');
    var prevBtn = document.getElementById('newsPrevBtn');
    var nextBtn = document.getElementById('newsNextBtn');
    
    if (!track || !prevBtn || !nextBtn) return;
    
    var items = track.querySelectorAll('.news-carousel-item');
    var totalItems = items.length;
    var currentIndex = Math.floor(totalItems / 2);
    var isAnimating = false;
    
    function updateCarousel(instant) {
        if (isAnimating && !instant) return;
        
        var cardWidth = items[0]?.offsetWidth || 340;
        var offset = currentIndex * (cardWidth - 36);
        var containerWidth = track.parentElement.offsetWidth;
        var centerOffset = (containerWidth / 2 - cardWidth / 2);
        
        track.style.transition = instant ? 'none' : 'transform 0.55s cubic-bezier(0.22, 0.9, 0.32, 1)';
        track.style.transform = 'translateX(' + (-offset + centerOffset) + 'px)';
        
        items.forEach(function(item, index) {
            item.classList.remove('is-active');
            if (index === currentIndex) {
                item.classList.add('is-active');
            }
        });
        
        prevBtn.disabled = currentIndex <= 0;
        nextBtn.disabled = currentIndex >= totalItems - 1;
        
        if (!instant) {
            isAnimating = true;
            setTimeout(function() { isAnimating = false; }, 600);
        }
    }
    
    function goTo(index) {
        if (isAnimating) return;
        currentIndex = Math.max(0, Math.min(index, totalItems - 1));
        updateCarousel(false);
    }
    
    function next() {
        if (currentIndex < totalItems - 1) {
            goTo(currentIndex + 1);
        }
    }
    
    function prev() {
        if (currentIndex > 0) {
            goTo(currentIndex - 1);
        }
    }
    
    prevBtn.addEventListener('click', function(e) { e.preventDefault(); prev(); });
    nextBtn.addEventListener('click', function(e) { e.preventDefault(); next(); });
    
    items.forEach(function(item, index) {
        item.addEventListener('click', function(e) {
            if (index !== currentIndex) {
                e.preventDefault();
                goTo(index);
            }
        });
    });
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') prev();
        if (e.key === 'ArrowRight') next();
    });
    
    var touchStartX = 0;
    track.addEventListener('touchstart', function(e) {
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });
    
    track.addEventListener('touchend', function(e) {
        var touchEndX = e.changedTouches[0].screenX;
        var diff = touchStartX - touchEndX;
        if (Math.abs(diff) > 50) {
            diff > 0 ? next() : prev();
        }
    }, { passive: true });
    
    var resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() { updateCarousel(true); }, 200);
    });
    
    setTimeout(function() { updateCarousel(true); }, 100);
});

// ============================================================ //
// FEATURED EVENT CAROUSEL
// ============================================================ //
document.addEventListener('DOMContentLoaded', function() {
    var track = document.getElementById('eventCarouselTrack');
    var prevBtn = document.getElementById('eventPrevBtn');
    var nextBtn = document.getElementById('eventNextBtn');
    
    if (!track || !prevBtn || !nextBtn) return;
    
    var items = track.querySelectorAll('.event-card');
    var totalItems = items.length;
    var currentIndex = Math.floor(totalItems / 2);
    var isAnimating = false;
    
    function updateCarousel(instant) {
        if (isAnimating && !instant) return;
        
        var cardWidth = items[0]?.offsetWidth || 300;
        var gap = 26;
        var offset = currentIndex * (cardWidth + gap);
        var containerWidth = track.parentElement.offsetWidth;
        var maxOffset = Math.max(0, track.scrollWidth - containerWidth);
        var finalOffset = Math.min(offset, maxOffset);
        var translateX = -finalOffset + (containerWidth / 2 - cardWidth / 2);
        
        track.style.transition = instant ? 'none' : 'transform 0.55s cubic-bezier(0.22, 0.9, 0.32, 1)';
        track.style.transform = 'translateX(' + translateX + 'px)';
        
        items.forEach(function(item, index) {
            item.classList.remove('is-active');
            if (index === currentIndex) {
                item.classList.add('is-active');
            }
        });
        
        prevBtn.disabled = currentIndex <= 0;
        nextBtn.disabled = currentIndex >= totalItems - 1;
        
        if (!instant) {
            isAnimating = true;
            setTimeout(function() { isAnimating = false; }, 600);
        }
    }
    
    function goTo(index) {
        if (isAnimating) return;
        currentIndex = Math.max(0, Math.min(index, totalItems - 1));
        updateCarousel(false);
    }
    
    function next() {
        if (currentIndex < totalItems - 1) {
            goTo(currentIndex + 1);
        }
    }
    
    function prev() {
        if (currentIndex > 0) {
            goTo(currentIndex - 1);
        }
    }
    
    prevBtn.addEventListener('click', function(e) { e.preventDefault(); prev(); });
    nextBtn.addEventListener('click', function(e) { e.preventDefault(); next(); });
    
    items.forEach(function(item, index) {
        item.addEventListener('click', function(e) {
            if (index !== currentIndex) {
                e.preventDefault();
                goTo(index);
            }
        });
    });
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') prev();
        if (e.key === 'ArrowRight') next();
    });
    
    var touchStartX = 0;
    track.addEventListener('touchstart', function(e) {
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });
    
    track.addEventListener('touchend', function(e) {
        var touchEndX = e.changedTouches[0].screenX;
        var diff = touchStartX - touchEndX;
        if (Math.abs(diff) > 50) {
            diff > 0 ? next() : prev();
        }
    }, { passive: true });
    
    var resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() { updateCarousel(true); }, 200);
    });
    
    setTimeout(function() { updateCarousel(true); }, 100);
});

// ============================================================ //
// REVEAL ON SCROLL UNTUK TIMELINE GUIDE
// ============================================================ //
(function() {
    function initReveal() {
        var items = document.querySelectorAll('.timeline-item');
        if (!items.length) return;
        
        items.forEach(function(el) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(24px)';
        });
        
        var io = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.style.transition = 'opacity .6s ease, transform .6s ease';
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.2 });
        
        items.forEach(function(el) { io.observe(el); });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initReveal);
    } else {
        initReveal();
    }
})();

// ============================================================ //
// MARKETPLACE SHOWCASE
// ============================================================ //
document.addEventListener('DOMContentLoaded', function() {
    var track = document.getElementById('marketShowcaseTrack');
    var prevBtn = document.getElementById('marketPrevBtn');
    var nextBtn = document.getElementById('marketNextBtn');
    
    if (!track || !prevBtn || !nextBtn) return;
    
    var cards = track.querySelectorAll('.market-card');
    if (!cards.length) return;
    
    var cardWidth = cards[0]?.offsetWidth + 24 || 284;
    var visibleCards = Math.floor(track.parentElement.offsetWidth / cardWidth);
    var maxIndex = Math.max(0, cards.length - visibleCards);
    var currentIndex = 0;
    
    function updateCarousel() {
        var offset = currentIndex * cardWidth;
        track.style.transform = 'translateX(-' + offset + 'px)';
        prevBtn.disabled = currentIndex <= 0;
        nextBtn.disabled = currentIndex >= maxIndex;
    }
    
    function next() {
        if (currentIndex < maxIndex) {
            currentIndex = Math.min(currentIndex + 1, maxIndex);
            updateCarousel();
        }
    }
    
    function prev() {
        if (currentIndex > 0) {
            currentIndex = Math.max(currentIndex - 1, 0);
            updateCarousel();
        }
    }
    
    prevBtn.addEventListener('click', prev);
    nextBtn.addEventListener('click', next);
    
    var resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            var newVisible = Math.floor(track.parentElement.offsetWidth / (cards[0]?.offsetWidth + 24 || 284));
            var newMax = Math.max(0, cards.length - newVisible);
            if (currentIndex > newMax) { currentIndex = newMax; }
            maxIndex = newMax;
            updateCarousel();
        }, 200);
    });
    
    updateCarousel();
});

// ============================================ //
// PARALLAX EFFECT ON HERO
// ============================================ //
document.addEventListener('DOMContentLoaded', function() {
    var hero = document.querySelector('.hero-home');
    if (hero) {
        window.addEventListener('scroll', function() {
            var scrolled = window.pageYOffset;
            var rate = scrolled * 0.3;
            hero.style.backgroundPositionY = 'calc(50% + ' + rate + 'px)';
        });
    }
});
</script>

<?php
include "includes/footer.php";
?>
</body>
</html>