<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pengaturan - SIBI</title>
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
body {
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#0d47a1,#6a1b9a);
    color:white;
    min-height:100vh;
}
.container {
    max-width:800px;
    margin:0 auto;
}
.header {
    background: linear-gradient(135deg, #0d47a1, #6a1b9a);
    padding: 20px;
    display: flex;
    align-items: center;
    border-bottom-left-radius: 20px;
    border-bottom-right-radius: 20px;
}
.header .icon-circle {
    background: rgba(255,255,255,0.2);
    padding: 12px;
    border-radius: 50%;
    border: 1.5px solid rgba(255,255,255,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
}
.header h2 {
    margin-left: 15px;
    font-size:24px;
    font-weight:bold;
    color:white;
}
.profile-card {
    margin: 20px;
    padding: 20px;
    border-radius:25px;
    border:1.5px solid rgba(255,255,255,0.2);
    background: linear-gradient(135deg, rgba(255,255,255,0.12), rgba(255,255,255,0.05));
    display: flex;
    align-items: center;
}
.profile-card .avatar {
    width:76px;
    height:76px;
    border-radius:50%;
    background: rgba(255,255,255,0.15);
    border:2px solid rgba(255,255,255,0.3);
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:bold;
    font-size:28px;
}
.profile-info {
    margin-left: 18px;
    flex:1;
}
.profile-info h3 {
    margin:0;
    font-size:20px;
    font-weight:bold;
}
.profile-info p {
    margin:2px 0;
    font-size:13px;
    color:rgba(255,255,255,0.6);
}
.verified {
    margin-top:4px;
    display:inline-flex;
    align-items:center;
    padding:2px 8px;
    border-radius:20px;
    border:1px solid rgba(0,255,0,0.3);
    background: rgba(0,255,0,0.2);
    font-size:11px;
    font-weight:500;
}
.settings-list {
    margin:20px;
}
.settings-item {
    display:flex;
    align-items:center;
    justify-content: space-between;
    background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.05));
    border-radius:18px;
    border:1px solid rgba(255,255,255,0.15);
    padding:10px 15px;
    margin-bottom:10px;
    cursor:pointer;
}
.settings-item .info {
    display:flex;
    align-items:center;
}
.settings-item .info i {
    font-size:22px;
    margin-right:12px;
}
.settings-item .info div {
    display:flex;
    flex-direction:column;
}
.settings-item .info div span {
    font-size:15px;
    font-weight:600;
    color:white;
}
.settings-item .info div small {
    font-size:12px;
    color: rgba(255,255,255,0.5);
}
</style>
</head>
<body>

<div class="container">

    <!-- Header -->
    <div class="header">
        <div class="icon-circle">
            <i class="bi bi-gear-fill" style="color:white; font-size:28px;"></i>
        </div>
        <h2>Pengaturan</h2>
    </div>

    <!-- Profile Section -->
    <div class="profile-card">
        <div class="avatar">{{ strtoupper(substr($userName ?? 'P',0,1)) }}</div>
        <div class="profile-info">
            <h3>{{ $userName ?? 'Pengguna' }}</h3>
            @if(!empty($username))
            <p>@{{ $username }}</p>
            @endif
            @if(!empty($userEmail))
            <p>{{ $userEmail }}</p>
            @endif
            <div class="verified">
                <i class="bi bi-patch-check-fill" style="font-size:12px; margin-right:4px;"></i> Verified
            </div>
        </div>
        <button onclick="alert('Edit Profil')" style="background:rgba(255,255,255,0.1); border:none; padding:8px; border-radius:50%; color:white;">
            <i class="bi bi-pencil-fill"></i>
        </button>
    </div>

    <!-- Settings List -->
    <div class="settings-list">

    <!-- Informasi & Bantuan -->
    <div class="settings-item" onclick="alert('Privasi & Keamanan: Data Anda aman bersama kami')">
        <div class="info">
            <i class="bi bi-shield-lock-fill"></i>
            <div>
                <span>Privasi & Keamanan</span>
                <small>Kelola data pribadi</small>
            </div>
        </div>
        <i class="bi bi-chevron-right"></i>
    </div>

    <div class="settings-item" onclick="alert('Bantuan & Dukungan: Hubungi support@sibi.id')">
        <div class="info">
            <i class="bi bi-question-circle-fill"></i>
            <div>
                <span>Bantuan & Dukungan</span>
                <small>FAQ dan panduan</small>
            </div>
        </div>
        <i class="bi bi-chevron-right"></i>
    </div>

    <div class="settings-item" onclick="alert('Tentang Aplikasi: SIBI Recognition Versi 1.0.0')">
        <div class="info">
            <i class="bi bi-info-circle-fill"></i>
            <div>
                <span>Tentang Aplikasi</span>
                <small>Versi 1.0.0</small>
            </div>
        </div>
        <i class="bi bi-chevron-right"></i>
    </div>

    <!-- Logout -->
    <div class="settings-item" onclick="if(confirm('Apakah Anda yakin ingin keluar?')){ window.location='{{ route('login') }}'; }">
        <div class="info">
            <i class="bi bi-box-arrow-right"></i>
            <div>
                <span>Keluar</span>
                <small>Logout dari akun</small>
            </div>
        </div>
        <i class="bi bi-chevron-right"></i>
    </div>

</div>

</div>

</body>
</html>