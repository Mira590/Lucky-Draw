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
        <img src="{{ asset('logo.JPG') }}" alt="Image" class="img-fluid" style="width:800px; height:400px;" >
    </div>
    
    <div class="col-md-6">
        <div class="card p-3 text-center">
            <h5>AziPay Lucky Draw</h5>
            <canvas id="wheelCanvas" width="400" height="400" style="margin:20px auto; display:block;"></canvas>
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

const cx = 200;
const cy = 200;
const radius = 190;

let spinning = false;
let angle = 0;
let spinSpeed = 0;
let centerText = '';

const colors = ['#042a63', '#ffffff', '#000000'];
const segments = 12;
const arc = 2 * Math.PI / segments;

/* ================== PERSISTENCE ================== */
const monthId = {{ $month->id }};
const storageKeyIndex = `spin_month_${monthId}_index`;
const storageKeyRows  = `spin_month_${monthId}_rows`;

let winnersList = [];
let currentIndex = parseInt(localStorage.getItem(storageKeyIndex)) || 0;
let isAnimating = false;

/* ================= DRAW REAL WHEEL ================= */
function drawWheel() {

    // shadow
    ctx.save();
    ctx.shadowColor = 'rgba(0,0,0,0.3)';
    ctx.shadowBlur = 10;
    ctx.shadowOffsetX = 3;
    ctx.shadowOffsetY = 3;

    for (let i = 0; i < segments; i++) {
        ctx.beginPath();
        ctx.moveTo(cx, cy);
        ctx.arc(
            cx,
            cy,
            radius,
            angle + i * arc,
            angle + (i + 1) * arc
        );
        ctx.closePath();
        ctx.fillStyle = colors[i % colors.length];
        ctx.fill();

        ctx.strokeStyle = '#ccc';
        ctx.lineWidth = 2;
        ctx.stroke();
    }

    ctx.restore();

    // outer ring
    ctx.beginPath();
    ctx.arc(cx, cy, radius, 0, Math.PI * 2);
    ctx.lineWidth = 6;
    ctx.strokeStyle = '#111';
    ctx.stroke();

    // center hub
    ctx.beginPath();
    ctx.arc(cx, cy, 35, 0, Math.PI * 2);
    ctx.fillStyle = '#666';
    ctx.fill();
    ctx.lineWidth = 4;
    ctx.strokeStyle = '#222';
    ctx.stroke();

    // pointer
    ctx.fillStyle = '#e63946';
    ctx.beginPath();
    ctx.moveTo(cx, 5);
    ctx.lineTo(cx - 15, 45);
    ctx.lineTo(cx + 15, 45);
    ctx.closePath();
    ctx.fill();

    // winner overlay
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

/* ================= ANIMATION LOOP ================= */
function animate() {
    ctx.clearRect(0, 0, 400, 400);

    if (spinning) {
        angle += spinSpeed;
    }

    drawWheel();
    requestAnimationFrame(animate);
}

/* ================= FETCH WINNERS ================= */
async function fetchWinners() {
    const res = await fetch('/spin/{{ $month->id }}');
    const data = await res.json();

    if (data.error) {
        alert(data.error);
        return [];
    }

    return data.map(w => ({
        position: w.position,
        name: w.participant.name,
        account: w.participant.phone
    }));
}

/* ================= RESTORE ON LOAD ================= */
window.addEventListener('load', () => {
    const savedRows = localStorage.getItem(storageKeyRows);
    if (savedRows) {
        document.getElementById('winners').innerHTML = savedRows;
    }
});

/* ================= MANUAL SPIN ================= */
document.getElementById('spinBtn').onclick = async () => {

    if (winnersList.length === 0) {
        winnersList = await fetchWinners();
    }

    // ✅ Finished condition
    if (currentIndex >= winnersList.length) {
        alert('This month already spun');
        return;
    }

    if (isAnimating) return;
    isAnimating = true;

    const w = winnersList[currentIndex];

    const duration = currentIndex === 0 ? 5000 : 1000;
    spinSpeed = currentIndex === 0 ? 0.25 : 0.55;
    spinning = true;

    setTimeout(() => {
        spinning = false;
        centerText = w.name;

        confetti({
            particleCount: 250,
            spread: 120,
            origin: { y: 0.6 }
        });

        const prize = currentIndex === 0 ? 'iPhone 17 Pro' : 'NOKIA';

        const tbody = document.getElementById('winners');
        tbody.innerHTML += `
            <tr>
                <td>${w.position}</td>
                <td><strong>${w.name}</strong></td>
                <td>${w.account}</td>
                <td><strong>${prize}</strong></td>
            </tr>
        `;

        // ✅ SAVE PROGRESS
        localStorage.setItem(storageKeyRows, tbody.innerHTML);
        localStorage.setItem(storageKeyIndex, currentIndex + 1);

        setTimeout(() => {
            centerText = '';
            currentIndex++;
            isAnimating = false;
        }, 800);

    }, duration);
};

/* ================= FULL SCREEN ================= */
const fullscreenBtn = document.getElementById('fullscreenBtn');

fullscreenBtn.onclick = async () => {
    if (!document.fullscreenElement) {
        await document.documentElement.requestFullscreen();
        fullscreenBtn.innerText = 'Exit Full Screen';
    } else {
        await document.exitFullscreen();
        fullscreenBtn.innerText = 'Full Screen';
    }
};

document.addEventListener('fullscreenchange', () => {
    if (!document.fullscreenElement) {
        fullscreenBtn.innerText = 'Full Screen';
    }
});

animate();
</script>

@endsection
