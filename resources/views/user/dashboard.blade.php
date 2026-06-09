<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard - {{ env('APP_NAME') }}</title>

<!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body {
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#0d47a1,#6a1b9a);
    color:white;
    min-height:100vh;
}
.container { padding:16px; }
.header { display:flex; align-items:center; gap:15px; margin-bottom:20px; }
.avatar-circle { width:56px; height:56px; border-radius:50%; border:2px solid rgba(255,255,255,0.3); display:flex; align-items:center; justify-content:center; background: rgba(255,255,255,0.15); }
.hero { padding:25px; margin:16px 0; border-radius:30px; border:1.5px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.05); text-align:center; }
.hero-icon { width:100px; height:100px; border-radius:50%; display:flex; align-items:center; justify-content:center; border:2px solid rgba(255,255,255,0.3); margin:0 auto 15px auto; }
.hero h2 { font-size:24px; font-weight:bold; margin-bottom:8px; }
.hero p { font-size:15px; color: rgba(255,255,255,0.85); line-height:1.5; }
.features { display:grid; grid-template-columns: repeat(2, 1fr); gap:16px; margin-bottom:20px; }
.feature-card { padding:16px; border-radius:24px; border:1.5px solid rgba(255,255,255,0.15); background: rgba(255,255,255,0.05); text-align:center; cursor:pointer; }
.feature-icon { width:56px; height:56px; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 12px auto; border:1.5px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.05); font-size:24px; }
.feature-card h4 { font-size:16px; font-weight:bold; margin-bottom:4px; }
.feature-card p { font-size:11px; color: rgba(255,255,255,0.7); }
.stats, .tips { padding:20px; border-radius:25px; border:1.5px solid rgba(255,255,255,0.15); background: rgba(255,255,255,0.05); margin-bottom:20px; }
.stats-row { display:flex; justify-content:space-around; }
.stat-item { text-align:center; }
.stat-item i { font-size:24px; margin-bottom:6px; }
.stat-item .value { font-size:20px; font-weight:bold; }
.stat-item .label { font-size:12px; color: rgba(255,255,255,0.6); }
.tips-row { display:flex; gap:16px; align-items:flex-start; }
.tips-icon { width:44px; height:44px; border-radius:50%; display:flex; justify-content:center; align-items:center; background: linear-gradient(135deg,#ffc107,#ff9800); margin-top:4px; font-size:20px; }
.tips-content p { font-size:14px; color: rgba(255,255,255,0.85); line-height:1.5; }
button.start-btn { width:100%; height:50px; border:none; border-radius:18px; background:white; color:#0d47a1; font-weight:bold; margin-top:16px; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px; }

/* Responsive */
@media (max-width: 768px) {
    .features { grid-template-columns: 1fr; gap:12px; }
    .stats-row { flex-direction: column; gap:12px; }
    .stat-item { margin-bottom:12px; }
    .hero { padding:16px; }
    button.start-btn { font-size:14px; height:45px; }
    .tips-row { flex-direction: column; gap:12px; }
    .tips-icon { width:40px; height:40px; font-size:18px; }
    .avatar-circle { width:48px; height:48px; }
    .hero h2 { font-size:20px; }
    .hero p { font-size:13px; }
    .feature-icon { width:48px; height:48px; font-size:20px; }
    .feature-card h4 { font-size:14px; }
    .feature-card p { font-size:10px; }
}
</style>
</head>
<body>
<div class="container">

    <!-- Header -->
    <div class="header">
        <div class="avatar-circle">
            <i class="bi bi-person" style="font-size:28px;"></i>
        </div>
        <div>
            <div style="font-size:14px; color:rgba(255,255,255,0.7)">Selamat Pagi</div>
            <div style="font-size:22px; font-weight:bold;">Selamat Datang!</div>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <div class="hero-icon">
            <i class="bi bi-hand-thumbs-up" style="color:white;"></i>
        </div>
        <div style="display:flex;justify-content:center;align-items:center;margin-bottom:10px;">
            <i class="bi bi-check-circle" style="margin-right:8px;"></i>
            <span>SIBI</span>
        </div>
        <h2>Sistem Isyarat Bahasa Indonesia</h2>
        <p>Deteksi dan terjemahkan bahasa isyarat SIBI secara real-time menggunakan teknologi kecerdasan buatan</p>
        <button class="start-btn" onclick="window.location='{{ route('user.detect') }}'">
            <i class="bi bi-camera" style="margin-right:8px;"></i> Mulai Deteksi
        </button>
    </div>

    <!-- Fitur Utama -->
    <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <span style="font-size:22px;font-weight:bold;">Fitur Utama</span>
            <span style="font-size:12px;color:rgba(255,255,255,0.8)">4 Fitur</span>
        </div>
        <div class="features">
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-camera"></i></div>
                <h4>Penerjemah</h4>
                <p>Deteksi isyarat SIBI real-time</p>
            </div>
            <div class="feature-card" onclick="window.location='{{ route('user.kamus') }}'">
                <div class="feature-icon"><i class="bi bi-book"></i></div>
                <h4>Kamus SIBI</h4>
                <p>Panduan lengkap isyarat A-Z</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-clock-history"></i></div>
                <h4>Riwayat</h4>
                <p>Lihat history deteksi</p>
            </div>
            <div class="feature-card" onclick="window.location='{{ route('user.settings') }}'">
                <div class="feature-icon"><i class="bi bi-gear"></i></div>
                <h4>Pengaturan</h4>
                <p>Atur preferensi aplikasi</p>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="stats">
        <div class="stats-row">
            <div class="stat-item">
                <i class="bi bi-type"></i>
                <div class="value">26</div>
                <div class="label">Huruf</div>
            </div>
            <div class="stat-item">
                <i class="bi bi-tags"></i>
                <div class="value">2</div>
                <div class="label">Kategori</div>
            </div>
            <div class="stat-item">
                <i class="bi bi-lightning"></i>
                <div class="value">Real-time</div>
                <div class="label">Deteksi</div>
            </div>
        </div>
    </div>

    <!-- Tips -->
    <div class="tips">
        <div class="tips-row">
            <div class="tips-icon">
                <i class="bi bi-lightbulb"></i>
            </div>
            <div class="tips-content">
                <p>Pastikan tangan terlihat jelas dengan latar belakang polos dan pencahayaan yang cukup untuk hasil deteksi yang optimal</p>
            </div>
        </div>
    </div>

</div>
</body>
</html>