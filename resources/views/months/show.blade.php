@extends('layouts.app')

@section('content')
<h3>{{ $month->name }}</h3>

<div class="row">
    <div class="col-md-6">
        <div class="card p-3">
            <h5>Upload Participants</h5>
            <form method="POST" action="/participants/upload" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="month_id" value="{{ $month->id }}">
                <input type="file" name="file" class="form-control mb-2">
                <button class="btn btn-primary">Upload Excel</button>
            </form>
            <p class="mt-2">Total Participants: <b>{{ $month->participants_count }}</b></p>
        </div>
        <img src="{{ asset('logo.JPG') }}" class="img-fluid" style="width:800px;height:400px;">
    </div>

    <div class="col-md-6">
        <div class="card p-3 text-center">
            <h5>AziPay Lucky Draw</h5>

            <p id="shuffleMsg" style="display:none;color:#0d6efd;font-weight:600;">
                Please wait, we are shuffling the customers...
            </p>

            <canvas id="wheelCanvas" width="400" height="400" style="margin:20px auto;display:block;"></canvas>

            <div class="mt-2">
                <button id="spinBtn" class="btn btn-danger">Spin</button>
                <button id="fullscreenBtn" class="btn btn-dark">Full Screen</button>
            </div>
        </div>
    </div>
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
    for (let i = 0; i < segments; i++) {
        ctx.beginPath();
        ctx.moveTo(cx, cy);
        ctx.arc(cx, cy, radius, angle + i * arc, angle + (i + 1) * arc);
        ctx.closePath();
        ctx.fillStyle = colors[i % colors.length];
        ctx.fill();
        ctx.stroke();
    }

    ctx.beginPath();
    ctx.arc(cx, cy, radius, 0, Math.PI * 2);
    ctx.lineWidth = 5;
    ctx.stroke();

    ctx.fillStyle = '#e63946';
    ctx.beginPath();
    ctx.moveTo(cx, 5);
    ctx.lineTo(cx - 15, 45);
    ctx.lineTo(cx + 15, 45);
    ctx.closePath();
    ctx.fill();

    if (centerText) {
        ctx.beginPath();
        ctx.arc(cx, cy, 80, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(0,0,0,0.75)';
        ctx.fill();

        ctx.fillStyle = '#fff';
        ctx.font = 'bold 22px Arial';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(centerText, cx, cy);
    }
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

    const alHajWinnerIndex = winnersList.length >= 101 ? 100 : winnersList.length - 1;
    const isAlHajWinner = currentIndex === alHajWinnerIndex;
    const prize = isAlHajWinner ? 'AL-HAJ-Umrah 🕋' : 'Mobile Phone';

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
