<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kamus SIBI - {{ env('APP_NAME') }}</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#0d47a1,#6a1b9a);
    color:white;
    min-height: 100vh;
    padding:16px;
}

h2 {
    margin-bottom:20px;
    text-align:center;
}

.grid {
    display:grid;
    grid-template-columns: repeat(auto-fit,minmax(80px,1fr));
    gap:12px;
    max-width: 900px;
    margin: 0 auto;
}

.grid-item {
    text-align:center;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius:12px;
    padding:10px 8px;
    cursor:pointer;
    transition: transform 0.2s, background 0.2s;
}

.grid-item:hover {
    transform: scale(1.05);
    background: rgba(255,255,255,0.16);
}

.grid-item img {
    width:60px;
    height:60px;
    object-fit:contain;
}

.grid-item div {
    margin-top: 6px;
    font-weight: bold;
    font-size: 14px;
}

/* Wrapper tombol kembali */
.back-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 28px;
    margin-bottom: 20px;
}

/* Tombol kembali */
.back-btn {
    padding: 12px 22px;
    border: none;
    border-radius: 14px;
    background: rgba(255,255,255,0.95);
    color: #0d47a1;
    font-weight: bold;
    font-size: 15px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.25);
    transition: all 0.2s ease;
}

.back-btn:hover {
    transform: translateY(-2px);
    background: white;
    box-shadow: 0 8px 20px rgba(0,0,0,0.35);
}

.back-btn:active {
    transform: scale(0.97);
}
</style>
</head>

<body>

<h2>Kamus SIBI</h2>

@php
$letters = array_merge(range('A','Z'), ['Delete', 'Space']);
@endphp

<div class="grid">
    @foreach($letters as $letter)
        <div class="grid-item">
            <img src="{{ asset('alphabet/' . $letter . '.JPG') }}" alt="{{ $letter }}">
            <div>{{ $letter }}</div>
        </div>
    @endforeach
</div>

<div class="back-wrapper">
    <button class="back-btn" onclick="window.location='{{ route('user.dashboard') }}'">
        <i class="bi bi-arrow-left-circle-fill"></i>
        Kembali ke Dashboard
    </button>
</div>

</body>
</html>