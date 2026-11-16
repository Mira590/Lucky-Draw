@extends('layouts.app')

@section('content')
<style>
    .draw-heading {
        color: #042a63;
        font-weight: 800;
        letter-spacing: .02em;
    }

    .brand-logo {
        display: block;
        width: min(100%, 300px);
        height: auto;
        margin: 0 auto 1.25rem;
    }

    .prize-panel {
        border: 0;
        border-radius: 1rem;
        box-shadow: 0 12px 32px rgba(4, 42, 99, .10);
    }

    .prize-card {
        height: 100%;
        padding: 1rem .75rem;
        border: 1px solid #e8edf5;
        border-radius: .9rem;
        background: linear-gradient(160deg, #fff, #f7f9fc);
        text-align: center;
    }

    .prize-art {
        display: block;
        width: 100%;
        height: 105px;
        margin: 0 auto .5rem;
    }

    .prize-card h6 {
        margin: 0;
        color: #042a63;
        font-weight: 700;
    }

    .wheel-card {
        border: 0;
        border-radius: 1.25rem;
        background: radial-gradient(circle at 50% 35%, #fff 0, #f6f8fc 70%);
        box-shadow: 0 16px 40px rgba(4, 42, 99, .13);
    }

    .wheel-frame {
        width: min(100%, 440px);
        margin: 0 auto;
        padding: 10px;
        border: 1px solid #d5dbe5;
        border-radius: 50%;
        background: linear-gradient(145deg, #fff, #c9d0dc 45%, #fff 72%, #aeb8c8);
        box-shadow: 0 14px 24px rgba(0, 0, 0, .18), inset 0 2px 5px #fff;
    }

    #wheelCanvas {
        display: block;
        width: 100%;
        height: auto;
        margin: 0 auto;
        border-radius: 50%;
    }

    @media (max-width: 767.98px) {
        .brand-logo { width: min(70%, 250px); }
        .prize-art { height: 85px; }
    }
</style>

<h3 class="draw-heading mb-4">{{ $month->name }}</h3>

<div class="row g-4 align-items-start">
    <div class="col-md-6">
        <img src="{{ asset('logo.jpg') }}" class="brand-logo" alt="AziPay logo">

        <div class="card prize-panel p-3 p-lg-4">
            <h4 class="draw-heading text-center mb-3">Our Prizes</h4>
            <div class="row g-3">
                <div class="col-4">
                    <div class="prize-card">
                        <svg class="prize-art" viewBox="0 0 120 110" role="img" aria-label="Mobile phone illustration">
                            <defs>
                                <linearGradient id="phoneBody" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#424b5a"/><stop offset="1" stop-color="#111827"/>
                                </linearGradient>
                                <linearGradient id="phoneScreen" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#dcecff"/><stop offset="1" stop-color="#6c9ed8"/>
                                </linearGradient>
                            </defs>
                            <ellipse cx="60" cy="99" rx="33" ry="6" fill="#042a63" opacity=".12"/>
                            <rect x="37" y="5" width="46" height="91" rx="9" fill="url(#phoneBody)"/>
                            <rect x="41" y="13" width="38" height="72" rx="4" fill="url(#phoneScreen)"/>
                            <path d="M43 69 Q60 45 77 25 V81 H43Z" fill="#fff" opacity=".24"/>
                            <rect x="53" y="8" width="14" height="2" rx="1" fill="#aeb8c8"/>
                            <circle cx="60" cy="90" r="2.5" fill="#aeb8c8"/>
                        </svg>
                        <h6>Mobile Phone <small class="d-block text-muted fw-normal">10 winners</small></h6>
                    </div>
                </div>
                <div class="col-4">
                    <div class="prize-card">
                        <svg class="prize-art" viewBox="0 0 140 110" role="img" aria-label="Laptop illustration">
                            <defs>
                                <linearGradient id="laptopScreen" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#162c52"/><stop offset="1" stop-color="#4f83c2"/>
                                </linearGradient>
                                <linearGradient id="laptopBase" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0" stop-color="#e7ebf1"/><stop offset="1" stop-color="#9ba7b8"/>
                                </linearGradient>
                            </defs>
                            <ellipse cx="70" cy="94" rx="55" ry="7" fill="#042a63" opacity=".12"/>
                            <rect x="27" y="12" width="86" height="61" rx="5" fill="#303b4b"/>
                            <rect x="32" y="17" width="76" height="51" rx="2" fill="url(#laptopScreen)"/>
                            <path d="M37 61 Q67 20 104 24 V65 H37Z" fill="#fff" opacity=".18"/>
                            <path d="M18 76 Q70 81 122 76 L133 87 Q134 91 128 92 H12 Q6 91 8 87Z" fill="url(#laptopBase)" stroke="#7c8797" stroke-width="1.5"/>
                            <path d="M57 79 H83 L87 84 H53Z" fill="#7c8797" opacity=".75"/>
                        </svg>
                        <h6>Laptop <small class="d-block text-muted fw-normal">5 winners</small></h6>
                    </div>
                </div>
                <div class="col-4">
                    <div class="prize-card">
                        <svg class="prize-art" viewBox="0 0 120 110" role="img" aria-label="Al-Haj-Kaba illustration">
                            <defs>
                                <linearGradient id="kabaSide" x1="0" y1="0" x2="1" y2="1">
                                    <stop offset="0" stop-color="#222"/><stop offset="1" stop-color="#050505"/>
                                </linearGradient>
                                <linearGradient id="kabaFront" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0" stop-color="#303030"/><stop offset="1" stop-color="#090909"/>
                                </linearGradient>
                            </defs>
                            <ellipse cx="61" cy="98" rx="43" ry="6" fill="#042a63" opacity=".12"/>
                            <path d="M28 34 57 20 92 31 63 47Z" fill="#464646"/>
                            <path d="M28 34 63 47 63 91 28 79Z" fill="url(#kabaFront)"/>
                            <path d="M63 47 92 31 92 76 63 91Z" fill="url(#kabaSide)"/>
                            <path d="M29 43 63 55 91 40 91 49 63 65 29 53Z" fill="#c79b42"/>
                            <path d="M36 47 62 56 84 44" fill="none" stroke="#f5d47a" stroke-width="2" opacity=".9"/>
                            <path d="M45 58 54 61 54 72 45 69Z" fill="#c79b42"/>
                            <circle cx="49.5" cy="64.5" r="1.3" fill="#fff0b5"/>
                        </svg>
                        <h6>Al-Haj-Kaba <small class="d-block text-muted fw-normal">1 grand prize</small></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card wheel-card p-3 p-lg-4 text-center">
            <h4 class="draw-heading">AziPay Lucky Draw</h4>

            <p id="shuffleMsg" style="display:none;color:#0d6efd;font-weight:600;">
                Please wait, we are shuffling the customers...
            </p>

            <div class="wheel-frame my-3">
                <canvas id="wheelCanvas" width="400" height="400" aria-label="Lucky draw wheel"></canvas>
            </div>

            <div class="mt-2">
                <button id="spinBtn" class="btn btn-danger">Spin</button>
                <button id="fullscreenBtn" class="btn btn-dark">Full Screen</button>
            </div>
        </div>
    </div>
</div>

<div class="card p-3 mt-4">
    <h5>Upload Participants</h5>
    <form method="POST" action="/participants/upload" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="month_id" value="{{ $month->id }}">
        <input type="file" name="file" class="form-control mb-2">
        <button class="btn btn-primary">Upload Excel</button>
    </form>
    <p class="mt-2 mb-0">Total Participants: <b>{{ $month->participants_count }}</b></p>
</div>

<div class="card p-4 mt-4">
    <h4>Winners</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Position</th>
                <th>Name</th>
                <th>Account / Phone</th>
                <th>Prize</th>
            </tr>
        </thead>
        <tbody id="winners"></tbody>
    </table>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<script>
const canvas = document.getElementById('wheelCanvas');
const ctx = canvas.getContext('2d');

const cx = 200, cy = 200, radius = 190;
let spinning = false, angle = 0, spinSpeed = 0;
let centerText = '';

const colors = ['#042a63', '#ffffff', '#000000'];
const segments = 12;
const arc = 2 * Math.PI / segments;

/* ================== STORAGE ================== */
const monthId = {{ $month->id }};
const storageKeyIndex = `spin_month_${monthId}_index`;
const storageKeyRows  = `spin_month_${monthId}_rows`;

let winnersList = [];
let currentIndex = parseInt(localStorage.getItem(storageKeyIndex)) || 0;
let isAnimating = false;
let hasShownShuffleMsg = localStorage.getItem('shuffle_msg_shown') === '1';

/* ================= DRAW WHEEL ================= */
function drawWheel() {
    ctx.save();
    ctx.beginPath();
    ctx.arc(cx, cy, radius, 0, Math.PI * 2);
    ctx.shadowColor = 'rgba(0, 0, 0, .28)';
    ctx.shadowBlur = 14;
    ctx.shadowOffsetY = 7;
    ctx.fillStyle = '#fff';
    ctx.fill();
    ctx.restore();

    for (let i = 0; i < segments; i++) {
        ctx.beginPath();
        ctx.moveTo(cx, cy);
        ctx.arc(cx, cy, radius, angle + i * arc, angle + (i + 1) * arc);
        ctx.closePath();
        ctx.fillStyle = colors[i % colors.length];
        ctx.fill();
        ctx.strokeStyle = 'rgba(255,255,255,.65)';
        ctx.lineWidth = 2;
        ctx.stroke();
    }

    // Layered rim and fine inner ring add depth without changing the wheel palette.
    ctx.beginPath();
    ctx.arc(cx, cy, radius - 2, 0, Math.PI * 2);
    ctx.strokeStyle = '#d7dce5';
    ctx.lineWidth = 9;
    ctx.stroke();
    ctx.beginPath();
    ctx.arc(cx, cy, radius - 9, 0, Math.PI * 2);
    ctx.strokeStyle = 'rgba(4,42,99,.35)';
    ctx.lineWidth = 2;
    ctx.stroke();

    // Small metallic fasteners make the outer ring feel like a physical wheel.
    for (let i = 0; i < 12; i++) {
        const boltAngle = (i * Math.PI * 2) / 12 - Math.PI / 2;
        const boltX = cx + Math.cos(boltAngle) * (radius - 5);
        const boltY = cy + Math.sin(boltAngle) * (radius - 5);
        ctx.beginPath();
        ctx.arc(boltX, boltY, 2.5, 0, Math.PI * 2);
        ctx.fillStyle = '#fff';
        ctx.fill();
        ctx.strokeStyle = 'rgba(4,42,99,.5)';
        ctx.lineWidth = 1;
        ctx.stroke();
    }

    ctx.save();
    ctx.shadowColor = 'rgba(0,0,0,.3)';
    ctx.shadowBlur = 6;
    ctx.shadowOffsetY = 2;
    ctx.fillStyle = '#e63946';
    ctx.beginPath();
    ctx.moveTo(cx, 5);
    ctx.lineTo(cx - 15, 45);
    ctx.lineTo(cx + 15, 45);
    ctx.closePath();
    ctx.fill();
    ctx.restore();

    // Raised center hub with a metallic rim.
    ctx.beginPath();
    ctx.arc(cx, cy, 77, 0, Math.PI * 2);
    ctx.fillStyle = '#c9d0dc';
    ctx.fill();
    ctx.strokeStyle = '#fff';
    ctx.lineWidth = 3;
    ctx.stroke();
    ctx.beginPath();
    ctx.arc(cx, cy, 68, 0, Math.PI * 2);
    ctx.fillStyle = 'rgba(0,0,0,.82)';
    ctx.fill();

    ctx.fillStyle = '#fff';
    ctx.font = `bold ${centerText.length > 12 ? 15 : 21}px Arial`;
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(centerText || 'AZiPay', cx, cy);
}

/* ================= ANIMATE ================= */
function animate() {
    ctx.clearRect(0, 0, 400, 400);
    if (spinning) angle += spinSpeed;
    drawWheel();
    requestAnimationFrame(animate);
}

/* ================= FETCH ================= */
async function fetchWinners() {
    const res = await fetch('/spin/{{ $month->id }}');
    return await res.json();
}

/* ================= RESTORE TABLE ================= */
window.onload = () => {
    const saved = localStorage.getItem(storageKeyRows);
    if (saved) document.getElementById('winners').innerHTML = saved;
};

/* ================= SPIN ================= */
document.getElementById('spinBtn').onclick = async () => {

    // ✅ Clear previous name ONLY when new spin starts
    centerText = '';

    if (isAnimating) return;
    isAnimating = true;

    const shuffleMsg = document.getElementById('shuffleMsg');

    if (!hasShownShuffleMsg && winnersList.length === 0) {
        shuffleMsg.style.display = 'block';
    }

    if (winnersList.length === 0) {
        winnersList = await fetchWinners();
        shuffleMsg.style.display = 'none';
        hasShownShuffleMsg = true;
        localStorage.setItem('shuffle_msg_shown', '1');
    }

    if (currentIndex >= winnersList.length) {
        alert('This month already spun');
        isAnimating = false;
        return;
    }

    const w = winnersList[currentIndex];
    spinning = true;
    spinSpeed = currentIndex === 0 ? 0.15 : 0.30;

    setTimeout(() => {
        spinning = false;
        centerText = w.participant.name;

        confetti({ particleCount: 250, spread: 120 });

        const prize = w.position <= 10
            ? 'Mobile Phone'
            : w.position <= 15
                ? 'Laptop'
                : 'Al-Haj-Kaba 🕋';

        const tbody = document.getElementById('winners');
        tbody.innerHTML += `
            <tr>
                <td>${w.position}</td>
                <td><strong>${w.participant.name}</strong></td>
                <td>${w.participant.phone}</td>
                <td><strong>${prize}</strong></td>
            </tr>
        `;

        localStorage.setItem(storageKeyRows, tbody.innerHTML);
        localStorage.setItem(storageKeyIndex, ++currentIndex);
        isAnimating = false;

    }, currentIndex === 0 ? 60000 : 10000);
};

/* ================= FULLSCREEN ================= */
document.getElementById('fullscreenBtn').onclick = async () => {
    if (!document.fullscreenElement) {
        await document.documentElement.requestFullscreen();
    } else {
        await document.exitFullscreen();
    }
};

animate();
</script>
@endsection
