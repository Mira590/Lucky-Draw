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

let spinning = false;
let angle = 0;
let spinSpeed = 0;
let centerText = '';
let firstSpin = true;

// wheel look
const colors = ['#042a63', 'white', '#000'];
const segments = 12;
const arc = 2 * Math.PI / segments;

/* ================= DRAW ================= */
function drawWheel() {
    for (let i = 0; i < segments; i++) {
        ctx.beginPath();
        ctx.moveTo(200,200);
        ctx.arc(
            200,200,200,
            angle + i * arc,
            angle + (i + 1) * arc
        );
        ctx.fillStyle = colors[i % colors.length];
        ctx.fill();
    }

    // pointer
    ctx.fillStyle = '#fff';
    ctx.beginPath();
    ctx.moveTo(200,10);
    ctx.lineTo(190,40);
    ctx.lineTo(210,40);
    ctx.fill();

    // winner name
    if (centerText) {
        ctx.beginPath();
        ctx.arc(200,200,75,0,Math.PI*2);
        ctx.fillStyle = 'rgba(0,0,0,.75)';
        ctx.fill();

        ctx.fillStyle = '#fff';
        ctx.font = 'bold 22px Arial';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(centerText,200,200);
    }
}

/* ================= ANIMATE ================= */
function animate() {
    ctx.clearRect(0,0,400,400);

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
    return data.map(w => ({
        position: w.position,
        name: w.participant.name,
        account: w.participant.phone
    }));
}

/* ================= MANUAL SPIN LOGIC ================= */
let winnersList = [];
let currentIndex = 0;
let isAnimating = false;

document.getElementById('spinBtn').onclick = async () => {

    // Fetch winners only on first click
    if (winnersList.length === 0) {
        winnersList = await fetchWinners();
        if (winnersList.length === 0) return;
    }

    // Stop if all winners shown or animation is running
    if (currentIndex >= winnersList.length || isAnimating) return;

    isAnimating = true;

    const w = winnersList[currentIndex];

    // Timing rules: first winner = 5s, others = 1s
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

        document.getElementById('winners').innerHTML += `
            <tr>
                <td>${w.position}</td>
                <td><strong>${w.name}</strong></td>
                <td>${w.account}</td>
                <td><strong>${prize}</strong></td>
            </tr>
        `;

        setTimeout(() => {
            centerText = '';
            currentIndex++;
            isAnimating = false;
        }, 1000);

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
