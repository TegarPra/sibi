<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Deteksi SIBI - {{ env('APP_NAME') }}</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
body {
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg,#0d47a1,#6a1b9a);
    color:white;
    min-height:100vh;
    display:flex;
    flex-direction:column;
    align-items:center;
}
.container {
    padding:16px;
    width:100%;
    max-width:800px;
    text-align:center;
}
h2 { margin-bottom:20px; }
.video-wrapper {
    position: relative;
    width: 100%;
    max-width: 800px;
    margin: 0 auto;
}
video {
    width: 100%;
    border-radius:12px;
    border:2px solid rgba(255,255,255,0.3);
    object-fit: cover;
}
#overlayCanvas {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
}
#predictionText {
    margin-top:10px;
    font-weight:bold;
    font-size:18px;
}
button.back-btn, button.control-btn {
    margin-top:10px;
    padding:10px 20px;
    border:none;
    border-radius:12px;
    background:white;
    color:#0d47a1;
    font-weight:bold;
    cursor:pointer;
    display:inline-flex;
    align-items:center;
    gap:8px;
}
button.stop-btn {
    background:#ff4d4d;
    color:white;
}
</style>
</head>
<body>

<div class="container">
    <h2>Deteksi Bahasa Isyarat SIBI</h2>

    <div class="video-wrapper">
        <video id="video" autoplay playsinline></video>
        <canvas id="overlayCanvas"></canvas>
    </div>

    <canvas id="captureCanvas" style="display:none;"></canvas>

    <div id="predictionText">Menunggu deteksi...</div>

    <div style="margin-top:10px;">
        <button id="startBtn" class="control-btn">Mulai Deteksi</button>
        <button id="stopBtn" class="control-btn stop-btn">Stop Deteksi</button>
    </div>

    <button class="back-btn" onclick="window.location='{{ route('user.dashboard') }}'">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </button>
</div>

<script>
const video = document.getElementById('video');
const captureCanvas = document.getElementById('captureCanvas');
const overlayCanvas = document.getElementById('overlayCanvas');
const predictionText = document.getElementById('predictionText');

let isDetecting = false;
let detectionTimeout = null;
let wordBuffer = '';
let lastDetected = '';
let letterTimer = null;

// Start camera dengan pengecekan
async function startCamera() {
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        predictionText.innerText = "Browser tidak mendukung kamera";
        return;
    }

    try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: true });
        video.srcObject = stream;
        video.onloadedmetadata = () => video.play();
    } catch(e) {
        predictionText.innerText = "Kamera tidak dapat diakses atau ditolak";
        console.error(e);
    }
}

// Gambar bounding box merah + label + akurasi di overlay
function drawBoundingBox(box, label='', confidence=0, handDetected=true) {
    const ctx = overlayCanvas.getContext('2d');
    overlayCanvas.width = video.clientWidth;
    overlayCanvas.height = video.clientHeight;
    ctx.clearRect(0, 0, overlayCanvas.width, overlayCanvas.height);

    if (!box) {
        // Tetap gambar bounding box default di tengah video jika box null
        const defaultBox = {
            x: video.videoWidth*0.2,
            y: video.videoHeight*0.2,
            width: video.videoWidth*0.6,
            height: video.videoHeight*0.6
        };
        drawBoundingBox(defaultBox, '', 0, false);
        return;
    }

    const scaleX = overlayCanvas.width / video.videoWidth;
    const scaleY = overlayCanvas.height / video.videoHeight;

    const x = box.x * scaleX;
    const y = box.y * scaleY;
    const w = box.width * scaleX;
    const h = box.height * scaleY;

    ctx.strokeStyle = handDetected ? 'red' : 'rgba(255,0,0,0.3)'; // merah transparan jika tidak terdeteksi
    ctx.lineWidth = 3;
    ctx.strokeRect(x, y, w, h);

    // Label + akurasi jika tangan terdeteksi
    if(handDetected && label) {
        ctx.fillStyle = 'red';
        ctx.font = '18px Arial';
        ctx.fillText(`${label} ${(confidence*100).toFixed(2)}%`, x, y - 8);
    }
}

// Tambahkan huruf ke kata setelah 4 detik
function handleLetter(letter) {
    if (letter === lastDetected) return;
    lastDetected = letter;
    if (letterTimer) clearTimeout(letterTimer);

    letterTimer = setTimeout(() => {
        wordBuffer += letter;
        predictionText.innerText = `Kata: ${wordBuffer}`;
        lastDetected = '';
    }, 4000);
}

// Loop frame
async function sendFrame() {
    if (!isDetecting) return;
    if (!video.videoWidth || !video.videoHeight) {
        detectionTimeout = setTimeout(sendFrame, 500);
        return;
    }

    captureCanvas.width = video.videoWidth;
    captureCanvas.height = video.videoHeight;
    const ctx = captureCanvas.getContext('2d');
    ctx.drawImage(video, 0, 0, captureCanvas.width, captureCanvas.height);
    const imageData = captureCanvas.toDataURL('image/jpeg');

    try {
        const res = await fetch('http://127.0.0.1:5000/predict', {
            method: 'POST',
            headers: { 'Content-Type':'application/json' },
            body: JSON.stringify({ image: imageData })
        });
        const result = await res.json();
        if(result.success){
            if(result.hand_detected){
                drawBoundingBox(result.box, result.label, result.confidence);
                handleLetter(result.label);
            } else {
                drawBoundingBox(null);
            }
        }
    } catch(e){
        console.error(e);
        predictionText.innerText = "Gagal terhubung ke server Flask";
    }

    detectionTimeout = setTimeout(sendFrame, 500);
}

// Tombol Start/Stop
document.getElementById('startBtn').addEventListener('click', () => {
    if (!isDetecting) {
        isDetecting = true;
        wordBuffer = '';
        lastDetected = '';
        predictionText.innerText = "Menunggu deteksi...";
        sendFrame();
    }
});
document.getElementById('stopBtn').addEventListener('click', () => {
    isDetecting = false;
    if(detectionTimeout) clearTimeout(detectionTimeout);
    if(letterTimer) clearTimeout(letterTimer);
    drawBoundingBox(null);
    predictionText.innerText = "Deteksi dihentikan";
});

// Start kamera otomatis
startCamera();
</script>

</body>
</html>