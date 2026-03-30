<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AGMS — Enter The Grand Line</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Special+Elite&family=Crimson+Text:wght@400;600;700&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    min-height: 100vh;
    background: #04080f;
    font-family: 'Crimson Text', Georgia, serif;
    overflow: hidden;
    color: #f5e6c8;
}

#bg-canvas {
    position: fixed; inset: 0;
    z-index: 0; pointer-events: none;
}

.overlay {
    position: fixed; inset: 0; z-index: 1; pointer-events: none;
    background: linear-gradient(135deg,
        rgba(4,8,15,0.55) 0%,
        rgba(10,20,40,0.45) 50%,
        rgba(4,8,15,0.65) 100%);
}

.rain { position: fixed; inset: 0; z-index: 2; pointer-events: none; overflow: hidden; }
.raindrop {
    position: absolute; top: -20px; width: 1px;
    background: linear-gradient(180deg, transparent, rgba(100,180,255,0.25));
    animation: fall linear infinite;
}
@keyframes fall { to { transform: translateY(110vh); } }

.wanted-strip {
    position: fixed; z-index: 3; pointer-events: none;
    font-family: 'Pirata One', cursive;
    writing-mode: vertical-rl;
    font-size: .75rem; letter-spacing: .3em;
    color: rgba(245,200,66,0.12);
    text-transform: uppercase; user-select: none;
}
.ws-left  { left: 1.5rem; top: 50%; transform: translateY(-50%); }
.ws-right { right: 1.5rem; top: 50%; transform: translateY(-50%) rotate(180deg); }

.coin {
    position: fixed; z-index: 4; pointer-events: none;
    font-size: 1.1rem; animation: float-coin linear infinite; opacity: 0;
}
@keyframes float-coin {
    0%   { transform: translateY(110vh) rotate(0deg);   opacity: 0; }
    5%   { opacity: .7; }
    95%  { opacity: .5; }
    100% { transform: translateY(-10vh) rotate(720deg); opacity: 0; }
}

/* ── Layout ── */
.login-wrapper {
    position: relative; z-index: 10;
    min-height: 100vh;
    display: flex; align-items: center; justify-content: center;
    padding: 1rem;
}

/* ── Two column layout ── */
.login-outer {
    display: flex; align-items: stretch;
    width: 100%; max-width: 860px;
    gap: 0;
    filter: drop-shadow(0 30px 80px rgba(0,0,0,0.8));
}

/* ── Left: Wanted Poster Image ── */
.poster-image-side {
    width: 340px; flex-shrink: 0;
    position: relative; overflow: hidden;
    border: 3px solid #c4a46a;
    border-right: none;
    border-radius: 4px 0 0 4px;
    background: #0a0500;
}

.poster-image-side::before {
    content: 'WANTED';
    position: absolute; top: 0; left: 0; right: 0;
    background: #1a0800;
    font-family: 'Pirata One', cursive;
    font-size: 2.2rem; letter-spacing: .25em;
    color: #f5c842; text-align: center;
    padding: .6rem 0;
    border-bottom: 3px solid #c4a46a;
    text-shadow: 0 0 20px rgba(245,200,66,0.5);
    z-index: 2;
}

.poster-image-side img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: top center;
    display: block;
    filter: sepia(20%) contrast(1.05) brightness(0.95);
    padding-top: 58px; /* space for WANTED header */
}

/* Aged paper overlay on image */
.poster-image-side::after {
    content: '';
    position: absolute; inset: 0;
    background:
        radial-gradient(ellipse at 20% 80%, rgba(196,164,106,0.12) 0%, transparent 60%),
        radial-gradient(ellipse at 80% 20%, rgba(196,164,106,0.08) 0%, transparent 50%),
        linear-gradient(180deg, transparent 55%, rgba(4,2,0,0.6) 100%);
    z-index: 1; pointer-events: none;
}

/* Dead or Alive text over image bottom */
.poster-image-caption {
    position: absolute; bottom: 0; left: 0; right: 0;
    z-index: 3;
    background: linear-gradient(0deg, #1a0800 0%, rgba(26,8,0,0.85) 60%, transparent 100%);
    padding: 1.5rem 1rem .8rem;
    text-align: center;
}
.dead-or-alive-img {
    font-family: 'Special Elite', cursive;
    font-size: .6rem; letter-spacing: .3em;
    color: #c4a46a; text-transform: uppercase;
}
.luffy-name {
    font-family: 'Pirata One', cursive;
    font-size: 1.1rem; color: #f5c842;
    letter-spacing: .08em;
    text-shadow: 0 0 15px rgba(245,200,66,0.6);
}
.luffy-bounty {
    font-family: 'Special Elite', cursive;
    font-size: .78rem; color: #e8a020;
    letter-spacing: .06em; margin-top: .1rem;
}

/* ── Right: Login Form ── */
.wanted-poster {
    flex: 1;
    background: rgba(255,248,220,0.06);
    border: 3px solid #c4a46a;
    border-radius: 0 4px 4px 0;
    position: relative; overflow: hidden;
    backdrop-filter: blur(24px) saturate(1.6);
    -webkit-backdrop-filter: blur(24px) saturate(1.6);
}

.wanted-poster::before {
    content: '';
    position: absolute; inset: 6px;
    border: 1px solid rgba(196,164,106,0.15);
    border-radius: 2px; pointer-events: none; z-index: 1;
}

.poster-texture {
    position: absolute; inset: 0; z-index: 0; pointer-events: none;
    background-image:
        repeating-linear-gradient(0deg,
            transparent 0px, transparent 28px,
            rgba(196,164,106,0.03) 28px, rgba(196,164,106,0.03) 29px);
}

.poster-header {
    background: #1a0800;
    padding: 1.3rem 1.8rem 1rem;
    text-align: center;
    border-bottom: 3px solid #c4a46a;
    position: relative; z-index: 2;
}

.garage-name {
    font-family: 'Pirata One', cursive;
    font-size: 2.4rem; color: #f5c842;
    letter-spacing: .1em; line-height: 1;
    text-shadow: 0 0 30px rgba(245,200,66,0.6), 0 3px 8px rgba(0,0,0,0.9);
}

.garage-sub {
    font-family: 'Special Elite', cursive;
    font-size: .58rem; letter-spacing: .28em;
    color: #8B6914; text-transform: uppercase; margin-top: .3rem;
}

.bounty-row {
    display: flex; align-items: center; justify-content: center;
    gap: .5rem; margin-top: .8rem;
    padding: .35rem .8rem;
    background: rgba(245,200,66,0.08);
    border: 1px solid rgba(245,200,66,0.2);
    border-radius: 4px;
}
.bounty-label {
    font-family: 'Special Elite', cursive;
    font-size: .55rem; letter-spacing: .2em; color: #8B6914; text-transform: uppercase;
}
.bounty-amount {
    font-family: 'Pirata One', cursive;
    font-size: 1rem; color: #f5c842;
    text-shadow: 0 0 12px rgba(245,200,66,0.5);
}

.skull-divider {
    display: flex; align-items: center; gap: .8rem;
    padding: 0 1.8rem; margin: .7rem 0;
    position: relative; z-index: 2;
}
.skull-line { flex: 1; height: 1px; background: rgba(196,164,106,0.3); }
.skull-icon { color: #c4a46a; font-size: .9rem; }

.poster-body {
    padding: 1.2rem 1.8rem 1.4rem;
    position: relative; z-index: 2;
}

.section-label {
    font-family: 'Special Elite', cursive;
    font-size: .58rem; letter-spacing: .28em;
    color: #8B6914; text-transform: uppercase; margin-bottom: .4rem;
}

.form-group { margin-bottom: 1rem; }

.input-wrap { position: relative; }
.input-wrap i {
    position: absolute; left: .85rem; top: 50%;
    transform: translateY(-50%);
    color: #8B6914; font-size: .9rem; pointer-events: none; transition: color .2s;
}

.form-control {
    background: rgba(245,200,66,0.05);
    border: 1px solid rgba(196,164,106,0.3);
    color: #f5e6c8 !important;
    border-radius: 4px;
    padding: .6rem .9rem .6rem 2.5rem;
    font-family: 'Crimson Text', serif; font-size: 1rem;
    transition: all .22s; width: 100%;
}
.form-control:focus {
    background: rgba(245,200,66,0.09);
    border-color: #f5c842; color: #fff !important;
    box-shadow: 0 0 0 3px rgba(245,200,66,0.12);
    outline: none;
}
.input-wrap:focus-within i { color: #f5c842; }
.form-control::placeholder { color: rgba(196,164,106,0.4); }
.form-control.is-invalid { border-color: #c0392b !important; }

.form-check-input {
    background: rgba(245,200,66,0.05);
    border-color: rgba(196,164,106,0.4);
}
.form-check-input:checked { background-color: #c4a46a; border-color: #c4a46a; }
.form-check-label {
    font-family: 'Special Elite', cursive;
    font-size: .75rem; color: #8B6914; letter-spacing: .06em;
}
.forgot-link {
    font-family: 'Special Elite', cursive;
    font-size: .75rem; color: #8B6914; text-decoration: none; transition: color .2s;
}
.forgot-link:hover { color: #f5c842; }

.btn-board {
    width: 100%;
    background: linear-gradient(135deg, #3d1f0a, #6b3a1f, #3d1f0a);
    background-size: 200% 100%;
    border: 2px solid #c4a46a; border-radius: 4px;
    color: #f5c842 !important;
    font-family: 'Pirata One', cursive;
    font-size: 1.1rem; letter-spacing: .12em;
    padding: .7rem; cursor: pointer; transition: all .3s;
    position: relative; overflow: hidden; text-transform: uppercase;
    box-shadow: 0 4px 20px rgba(196,164,106,0.2); margin-top: .4rem;
}
.btn-board::before {
    content: '';
    position: absolute; top: 0; left: -100%;
    width: 60%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(245,200,66,0.15), transparent);
    transition: left .4s;
}
.btn-board:hover {
    border-color: #f5c842;
    box-shadow: 0 6px 30px rgba(245,200,66,0.4);
    transform: translateY(-2px); color: #fff !important;
}
.btn-board:hover::before { left: 150%; }
.btn-board:active { transform: translateY(0) scale(.98); }

.alert-pirate {
    background: rgba(192,57,43,0.12);
    border: 1px solid rgba(192,57,43,0.35);
    border-radius: 4px; color: #ff8070;
    padding: .65rem .9rem;
    font-family: 'Special Elite', cursive;
    font-size: .8rem; letter-spacing: .06em; margin-bottom: .9rem;
}

.poster-footer {
    border-top: 2px dashed rgba(196,164,106,0.25);
    padding: .8rem 1.8rem;
    display: flex; justify-content: space-between; align-items: center;
    position: relative; z-index: 2;
}
.footer-jolly { font-size: 1.1rem; color: rgba(196,164,106,0.5); }
.footer-text {
    font-family: 'Special Elite', cursive;
    font-size: .55rem; letter-spacing: .18em;
    color: rgba(196,164,106,0.4); text-transform: uppercase;
}

.stamp {
    position: absolute; bottom: 3.5rem; right: 1.2rem;
    font-family: 'Pirata One', cursive;
    font-size: .5rem; letter-spacing: .18em;
    color: rgba(192,57,43,0.25);
    border: 2px solid rgba(192,57,43,0.2);
    border-radius: 4px; padding: .3rem .55rem;
    transform: rotate(-12deg); text-transform: uppercase;
    pointer-events: none; z-index: 3; line-height: 1.4; text-align: center;
}

/* ── Responsive ── */
@media (max-width: 680px) {
    .login-outer { flex-direction: column; max-width: 400px; }
    .poster-image-side {
        width: 100%; height: 280px;
        border-right: 3px solid #c4a46a;
        border-bottom: none;
        border-radius: 4px 4px 0 0;
    }
    .wanted-poster { border-radius: 0 0 4px 4px; }
    .ws-left, .ws-right { display: none; }
}
</style>
</head>
<body>

<canvas id="bg-canvas"></canvas>
<div class="overlay"></div>
<div class="rain" id="rain"></div>
<div class="wanted-strip ws-left">⚓ Grand Line · Pirates Welcome · Treasure Awaits ⚓</div>
<div class="wanted-strip ws-right">☠ Auto Garage Management System · Black Pearl Fleet ☠</div>
<div id="coins"></div>

<div class="login-wrapper">
    <div class="login-outer">

        {{-- Left: Wanted Poster Image --}}
        <div class="poster-image-side">
            <img src="{{ asset('images/luffy.png') }}" alt="Wanted">
            <div class="poster-image-caption">
                <div class="dead-or-alive-img">Dead or Alive</div>
                <div class="luffy-name">☠ Monkey D. Luffy</div>
                <div class="luffy-bounty">¥ 3,000,000,000 Berry</div>
            </div>
        </div>

        {{-- Right: Login Form --}}
        <div class="wanted-poster">
            <div class="poster-texture"></div>
            <div class="stamp">Marine<br>Approved<br>☠</div>

            <div class="poster-header">
                <div class="garage-name">☠ AGMS ☠</div>
                <div class="garage-sub">Auto Garage Management System</div>
                <div class="bounty-row">
                    <span class="bounty-label">Bounty</span>
                    <span class="bounty-amount">KES ∞,000,000</span>
                    <span class="bounty-label">Berry</span>
                </div>
            </div>

            <div class="skull-divider">
                <div class="skull-line"></div>
                <span class="skull-icon">☠</span>
                <div class="skull-line"></div>
            </div>

            <div class="poster-body">

                @if($errors->any())
                <div class="alert-pirate">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    {{ $errors->first() }}
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <div class="section-label">⚓ Captain's Identity</div>
                        <div class="input-wrap">
                            <input type="email" name="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="captain@blackpearl.sea"
                                   required autofocus>
                            <i class="bi bi-person-fill"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="section-label">🗝 Secret Passcode</div>
                        <div class="input-wrap">
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="••••••••••••"
                                   required>
                            <i class="bi bi-lock-fill"></i>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="remember" id="remember">
                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>
                        @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">
                            Forgot passcode?
                        </a>
                        @endif
                    </div>

                    <button type="submit" class="btn-board">
                        ⚓ Board The Ship
                    </button>
                </form>
            </div>

            <div class="poster-footer">
                <span class="footer-jolly">☠</span>
                <span class="footer-text">© {{ date('Y') }} AGMS · The Black Pearl</span>
                <span class="footer-jolly">⚓</span>
            </div>
        </div>

    </div>
</div>

<script>
/* Rain */
const rain = document.getElementById('rain');
for(let i = 0; i < 60; i++){
    const d = document.createElement('div');
    d.className = 'raindrop';
    d.style.cssText = `
        left:${Math.random()*100}%;
        height:${Math.random()*80+40}px;
        animation-duration:${Math.random()*1.5+0.8}s;
        animation-delay:${Math.random()*3}s;
        opacity:${Math.random()*0.35+0.1};
    `;
    rain.appendChild(d);
}

/* Coins */
const coinsEl = document.getElementById('coins');
['🪙','⚓','💰','☠'].forEach((e,i) => {
    for(let j = 0; j < 3; j++){
        const c = document.createElement('div');
        c.className = 'coin'; c.textContent = e;
        c.style.cssText = `
            left:${Math.random()*100}%;
            animation-duration:${Math.random()*8+6}s;
            animation-delay:${Math.random()*10}s;
            font-size:${Math.random()*0.7+0.7}rem;
        `;
        coinsEl.appendChild(c);
    }
});

/* Ocean Canvas */
(function(){
    const cv = document.getElementById('bg-canvas');
    const cx = cv.getContext('2d');
    let W, H, T = 0;
    const rand = (a,b) => Math.random()*(b-a)+a;
    function resize(){ W = cv.width = window.innerWidth; H = cv.height = window.innerHeight; }
    resize(); window.addEventListener('resize', resize);

    const stars = Array.from({length:200}, () => ({
        x:rand(0,1), y:rand(0,.5), r:rand(.3,1.8),
        ph:rand(0,Math.PI*2), sp:rand(.3,1.5),
        col:['#ffffff','#ffe8a0','#ffd870','#c8f0ff'][0|rand(0,4)],
    }));

    const waves = [
        {y:.62,amp:20,freq:.010,spd:.014,col:'rgba(0,35,70,0.82)'},
        {y:.67,amp:15,freq:.014,spd:.018,col:'rgba(0,50,100,0.78)'},
        {y:.72,amp:11,freq:.018,spd:.024,col:'rgba(2,65,125,0.74)'},
        {y:.77,amp: 8,freq:.023,spd:.030,col:'rgba(5,85,150,0.70)'},
        {y:.82,amp: 5,freq:.028,spd:.038,col:'rgba(8,105,170,0.65)'},
        {y:.87,amp: 3,freq:.034,spd:.048,col:'rgba(12,125,190,0.60)'},
    ];

    const moon = {x:.15, y:.12, r:48};

    function drawShip(sx,sy,sc,al){
        cx.save(); cx.translate(sx,sy); cx.scale(sc,sc); cx.globalAlpha=al;
        cx.beginPath();
        cx.moveTo(-75,5); cx.lineTo(-85,30); cx.quadraticCurveTo(0,40,85,30); cx.lineTo(75,5); cx.closePath();
        cx.fillStyle='#060400'; cx.fill();
        cx.strokeStyle='rgba(245,200,66,0.3)'; cx.lineWidth=1.5; cx.stroke();
        cx.beginPath(); cx.moveTo(-15,5); cx.lineTo(-15,-110); cx.strokeStyle='#120900'; cx.lineWidth=4; cx.stroke();
        cx.beginPath(); cx.moveTo(18,5); cx.lineTo(18,-78); cx.stroke();
        cx.beginPath(); cx.moveTo(-15,-98); cx.quadraticCurveTo(18,-68,-15,-22); cx.closePath();
        cx.fillStyle='rgba(200,165,90,0.65)'; cx.fill();
        cx.beginPath(); cx.moveTo(18,-68); cx.quadraticCurveTo(58,-44,18,-10); cx.closePath();
        cx.fillStyle='rgba(185,150,80,0.60)'; cx.fill();
        cx.restore();
    }

    function draw(){
        cx.clearRect(0,0,W,H); T += .008;
        const sky = cx.createLinearGradient(0,0,0,H);
        sky.addColorStop(0,'#000508'); sky.addColorStop(.2,'#000d1a');
        sky.addColorStop(.4,'#001830'); sky.addColorStop(.6,'#002850');
        sky.addColorStop(1,'#001e3c');
        cx.fillStyle=sky; cx.fillRect(0,0,W,H);

        const mx=moon.x*W, my=moon.y*H, mr=moon.r;
        const mg=cx.createRadialGradient(mx,my,0,mx,my,mr*4);
        mg.addColorStop(0,'rgba(255,248,180,0.18)');
        mg.addColorStop(.3,'rgba(255,240,140,0.08)');
        mg.addColorStop(1,'transparent');
        cx.fillStyle=mg; cx.beginPath(); cx.arc(mx,my,mr*4,0,Math.PI*2); cx.fill();

        const mb=cx.createRadialGradient(mx-mr*.3,my-mr*.25,mr*.1,mx,my,mr);
        mb.addColorStop(0,'#fffef0'); mb.addColorStop(.5,'#fff4b0'); mb.addColorStop(1,'#d4a830');
        cx.beginPath(); cx.arc(mx,my,mr,0,Math.PI*2); cx.fillStyle=mb; cx.fill();

        stars.forEach(s=>{
            const tw=.4+.6*Math.sin(T*s.sp+s.ph);
            cx.globalAlpha=.3+.7*tw;
            cx.fillStyle=s.col;
            cx.beginPath(); cx.arc(s.x*W,s.y*H,s.r*(0.7+.3*tw),0,Math.PI*2); cx.fill();
        });
        cx.globalAlpha=1;

        drawShip(W*.72, H*.595, .38, .45);

        waves.forEach(wv=>{
            const baseY=wv.y*H;
            cx.beginPath(); cx.moveTo(0,H);
            for(let x=0;x<=W;x+=3){
                const y=baseY
                    +Math.sin(x*wv.freq+T*wv.spd*55)*wv.amp
                    +Math.cos(x*wv.freq*.5+T*wv.spd*38)*wv.amp*.4;
                cx.lineTo(x,y);
            }
            cx.lineTo(W,H); cx.closePath();
            cx.fillStyle=wv.col; cx.fill();
        });

        for(let i=0;i<6;i++){
            const rx=mx+(Math.sin(T*1.6+i*.8)*28);
            const ryl=H*.63+i*13;
            cx.fillStyle=`rgba(255,240,120,${(.22-.03*i)*(0.5+0.5*Math.sin(T*2+i))})`;
            cx.fillRect(rx-2,ryl-14,4,28);
        }

        requestAnimationFrame(draw);
    }
    draw();
})();
</script>

</body>
</html>