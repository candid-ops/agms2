@extends('layouts.app')
@section('title', 'Pay with M-Pesa')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-5 col-md-7">

  {{-- Progress Steps --}}
  <div class="d-flex justify-content-center align-items-center gap-0 mb-4" id="stepBar">
    <div class="step-bubble active" id="bubble1">1</div>
    <div class="step-line" id="line1"></div>
    <div class="step-bubble" id="bubble2">2</div>
    <div class="step-line" id="line2"></div>
    <div class="step-bubble" id="bubble3">3</div>
  </div>
  <div class="d-flex justify-content-between mb-4 px-1" style="font-family:'Special Elite',cursive;font-size:.62rem;letter-spacing:.14em;color:var(--muted,#c4a46a);text-transform:uppercase">
    <span style="width:33%;text-align:center">Enter Details</span>
    <span style="width:33%;text-align:center">Confirm</span>
    <span style="width:33%;text-align:center">Waiting</span>
  </div>

  {{-- Service Summary Card --}}
  <div class="card mb-3">
    <div class="card-header">
      <i class="bi bi-receipt me-2" style="color:var(--gold,#f5c842)"></i>
      Service #{{ $service->id }} — {{ $service->vehicle->registration_number ?? '—' }}
    </div>
    <div class="card-body">
      <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Customer</span>
        <strong>{{ $service->vehicle->customer->name ?? '—' }}</strong>
      </div>
      <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Service Type</span>
        <span class="badge bg-primary">{{ $service->service_type }}</span>
      </div>
      <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Total Bill</span>
        <span>KES {{ number_format($service->total_cost ?? 0, 2) }}</span>
      </div>
      <div class="d-flex justify-content-between mb-2">
        <span class="text-muted">Already Paid</span>
        <span style="color:#4ade80">KES {{ number_format($service->total_paid ?? 0, 2) }}</span>
      </div>
      <hr style="border-color:rgba(245,200,66,0.18)">
      <div class="d-flex justify-content-between">
        <span class="text-muted fw-bold">Balance Due</span>
        <strong style="color:var(--gold,#f5c842);font-family:'Pirata One',cursive;font-size:1.15rem">
          KES {{ number_format($service->balance ?? 0, 2) }}
        </strong>
      </div>
    </div>
  </div>

  {{-- Main Card --}}
  <div class="card">
    <div class="card-header">
      <i class="bi bi-phone me-2" style="color:var(--gold,#f5c842)"></i>
      ⚓ Lipa Na M-Pesa
    </div>
    <div class="card-body">

      {{-- M-Pesa Branding --}}
      <div class="text-center mb-4">
        <div style="display:inline-flex;align-items:center;gap:.7rem;
                    background:rgba(0,158,76,0.12);border:1px solid rgba(0,158,76,0.3);
                    border-radius:12px;padding:.55rem 1.3rem">
          <svg width="34" height="34" viewBox="0 0 60 60">
            <circle cx="30" cy="30" r="30" fill="#009E4C"/>
            <text x="50%" y="56%" font-family="Arial Black" font-size="18" fill="white"
                  text-anchor="middle" dominant-baseline="middle" font-weight="900">M</text>
          </svg>
          <div style="font-family:'Special Elite',cursive">
            <div style="color:#00e676;font-size:.7rem;letter-spacing:.18em">SAFARICOM</div>
            <div style="color:#fff;font-size:.88rem">M-PESA</div>
          </div>
        </div>
      </div>

      {{-- STEP 1 --}}
      <div id="step1">
        <div style="font-family:'Pirata One',cursive;color:var(--gold,#f5c842);
                    font-size:.95rem;letter-spacing:.1em;margin-bottom:1.2rem;text-align:center">
          ☠ Step 1 of 3 — Enter Payment Details
        </div>

        <div class="mb-3">
          <label class="form-label">M-Pesa Phone Number</label>
          <div style="position:relative">
            <span style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);
                         color:var(--gold,#f5c842);font-family:'Special Elite',cursive;
                         font-size:.85rem;pointer-events:none">
              🇰🇪 +254
            </span>
            <input type="tel" id="mpesaPhone" class="form-control"
                   placeholder="712 345 678"
                   style="padding-left:5.5rem"
                   value="{{ preg_replace('/^\+?254|^0/', '', $service->vehicle->customer->phone ?? '') }}">
          </div>
          <div class="form-text">Format: 07XX XXX XXX or 01XX XXX XXX</div>
        </div>

        <div class="mb-4">
          <label class="form-label">Amount to Pay (KES)</label>
          <input type="number" id="mpesaAmount" class="form-control"
                 value="{{ intval($service->balance ?? $service->total_cost ?? 0) }}"
                 min="1" step="1" placeholder="Enter amount">
          <div class="form-text">Balance due: KES {{ number_format($service->balance ?? 0, 2) }}</div>
        </div>

        <button class="btn btn-accent w-100 py-2" onclick="goToStep2()">
          <i class="bi bi-arrow-right me-2"></i>Continue to Review
        </button>
      </div>

      {{-- STEP 2 --}}
      <div id="step2" style="display:none">
        <div style="font-family:'Pirata One',cursive;color:var(--gold,#f5c842);
                    font-size:.95rem;letter-spacing:.1em;margin-bottom:1.2rem;text-align:center">
          ☠ Step 2 of 3 — Confirm Payment
        </div>

        <div style="background:rgba(245,200,66,0.07);border:1px solid rgba(245,200,66,0.25);
                    border-radius:14px;padding:1.3rem 1.4rem;margin-bottom:1.3rem">
          <div style="text-align:center;margin-bottom:1.2rem">
            <div style="font-size:2.8rem">🏴‍☠️</div>
            <div style="font-family:'Special Elite',cursive;font-size:.72rem;
                        letter-spacing:.2em;color:var(--muted,#c4a46a);text-transform:uppercase;margin-top:.3rem">
              Review before sending
            </div>
          </div>

          <table style="width:100%;font-family:'Special Elite',cursive">
            <tr style="border-bottom:1px solid rgba(245,200,66,0.1)">
              <td style="padding:.55rem 0;color:var(--muted,#c4a46a);font-size:.78rem;letter-spacing:.1em">CUSTOMER</td>
              <td style="padding:.55rem 0;text-align:right;color:#fff;font-size:.88rem">{{ $service->vehicle->customer->name ?? '—' }}</td>
            </tr>
            <tr style="border-bottom:1px solid rgba(245,200,66,0.1)">
              <td style="padding:.55rem 0;color:var(--muted,#c4a46a);font-size:.78rem;letter-spacing:.1em">PHONE</td>
              <td style="padding:.55rem 0;text-align:right;color:#fff;font-size:.88rem" id="confirmPhone">—</td>
            </tr>
            <tr style="border-bottom:1px solid rgba(245,200,66,0.1)">
              <td style="padding:.55rem 0;color:var(--muted,#c4a46a);font-size:.78rem;letter-spacing:.1em">SERVICE</td>
              <td style="padding:.55rem 0;text-align:right;color:#fff;font-size:.88rem">#{{ $service->id }} — {{ $service->service_type }}</td>
            </tr>
            <tr style="border-bottom:1px solid rgba(245,200,66,0.1)">
              <td style="padding:.55rem 0;color:var(--muted,#c4a46a);font-size:.78rem;letter-spacing:.1em">VEHICLE</td>
              <td style="padding:.55rem 0;text-align:right;color:#fff;font-size:.88rem">{{ $service->vehicle->registration_number ?? '—' }}</td>
            </tr>
            <tr>
              <td style="padding:.7rem 0 .2rem;color:var(--muted,#c4a46a);font-size:.78rem;letter-spacing:.1em">AMOUNT</td>
              <td style="padding:.7rem 0 .2rem;text-align:right;
                         color:var(--gold,#f5c842);font-family:'Pirata One',cursive;
                         font-size:1.4rem;text-shadow:0 0 20px rgba(245,200,66,0.5)"
                  id="confirmAmount">—</td>
            </tr>
          </table>
        </div>

        <div style="background:rgba(231,76,60,0.08);border:1px solid rgba(231,76,60,0.25);
                    border-radius:10px;padding:.7rem 1rem;margin-bottom:1.3rem;
                    font-family:'Special Elite',cursive;font-size:.75rem;color:#ff9080;
                    letter-spacing:.06em;line-height:1.5;text-align:center">
          ⚠ An STK Push will be sent to this number.<br>
          The customer must enter their M-Pesa PIN to complete payment.
        </div>

        <div class="d-flex gap-2">
          <button class="btn btn-outline-secondary flex-fill" onclick="goToStep1()">
            <i class="bi bi-arrow-left me-1"></i> Back
          </button>
          <button class="btn w-100 flex-fill py-2" id="payBtn" onclick="sendStkPush()" style="
            background:linear-gradient(135deg,#005530,#00c853);
            color:#fff !important; border:none; border-radius:8px;
            font-family:'Special Elite',cursive; font-weight:700;
            letter-spacing:.07em;
            box-shadow:0 4px 22px rgba(0,200,83,0.45);
            transition:all .3s;">
            <i class="bi bi-phone me-2"></i>Send STK Push
          </button>
        </div>
      </div>

      {{-- STEP 3 --}}
      <div id="step3" style="display:none;text-align:center;padding:1rem 0">
        <div style="font-family:'Pirata One',cursive;color:var(--gold,#f5c842);
                    font-size:.95rem;letter-spacing:.1em;margin-bottom:1.5rem">
          ☠ Step 3 of 3 — Awaiting Payment
        </div>

        <div class="mpesa-pulse"></div>

        <div style="font-family:'Pirata One',cursive;font-size:1.1rem;
                    color:var(--gold,#f5c842);margin:1.2rem 0 .4rem">
          Check Yer Phone!
        </div>
        <div style="font-family:'Special Elite',cursive;font-size:.72rem;
                    color:var(--muted,#c4a46a);letter-spacing:.14em;margin-bottom:.5rem">
          Enter M-Pesa PIN to complete payment
        </div>

        <div style="background:rgba(0,200,83,0.08);border:1px solid rgba(0,200,83,0.25);
                    border-radius:10px;padding:.6rem 1rem;margin:.8rem auto;
                    max-width:220px;font-family:'Special Elite',cursive">
          <div style="font-size:.65rem;letter-spacing:.14em;color:rgba(0,230,118,0.7)">SENDING TO</div>
          <div style="color:#fff;font-size:.88rem;margin-top:.2rem" id="waitPhone">—</div>
        </div>

        {{-- Polling status indicator --}}
        <div id="pollStatus" style="font-family:'Special Elite',cursive;
                    font-size:.7rem;color:rgba(196,164,106,0.6);
                    letter-spacing:.1em;margin-top:.4rem">
          Checking status…
        </div>

        <div id="countdown" style="font-family:'Special Elite',cursive;
                                   color:var(--gold,#f5c842);font-size:.88rem;margin-top:.6rem"></div>

        <div style="margin-top:1rem;font-size:1.2rem" id="dots">⚓</div>

        <button class="btn btn-outline-secondary btn-sm mt-3" onclick="cancelWait()">
          <i class="bi bi-x me-1"></i>Cancel
        </button>
      </div>

      {{-- SUCCESS --}}
      <div id="successSection" style="display:none;text-align:center;padding:1.5rem 0">
        <div style="font-size:4rem;margin-bottom:.8rem;
                    animation:bounce .6s ease infinite alternate">💰</div>
        <div style="font-family:'Pirata One',cursive;font-size:1.4rem;
                    color:#4ade80;margin-bottom:.4rem;
                    text-shadow:0 0 20px rgba(74,222,128,0.5)">
          Treasure Received!
        </div>
        <div style="font-family:'Special Elite',cursive;font-size:.8rem;
                    color:var(--muted,#c4a46a);margin-bottom:1.5rem">
          Payment confirmed. The gold has been counted, Captain!
        </div>
        <div style="background:rgba(74,222,128,0.08);border:1px solid rgba(74,222,128,0.25);
                    border-radius:10px;padding:.8rem 1rem;margin-bottom:1.4rem">
          <div style="font-family:'Special Elite',cursive;font-size:.7rem;
                      letter-spacing:.14em;color:rgba(74,222,128,0.7)">AMOUNT PAID</div>
          <div style="font-family:'Pirata One',cursive;font-size:1.5rem;color:#4ade80;margin-top:.2rem"
               id="successAmount">—</div>
        </div>
        <a href="{{ route('services.show', $service) }}" class="btn btn-accent w-100 py-2">
          <i class="bi bi-arrow-right me-2"></i>View Service Log
        </a>
      </div>

      {{-- ERROR --}}
      <div id="errorSection" style="display:none;text-align:center;padding:1.5rem 0">
        <div style="font-size:3.5rem;margin-bottom:.8rem">⚓</div>
        <div style="font-family:'Pirata One',cursive;font-size:1.1rem;
                    color:#ff7060;margin-bottom:.4rem">
          The Ship Sank!
        </div>
        <div style="font-family:'Special Elite',cursive;font-size:.82rem;
                    color:#ff8070;margin-bottom:1.5rem;line-height:1.5" id="errorMsg"></div>
        <button class="btn btn-outline-secondary w-100" onclick="resetToStep1()">
          <i class="bi bi-arrow-counterclockwise me-1"></i>Try Again
        </button>
      </div>

    </div>
  </div>

  <div class="text-center mt-3">
    <a href="{{ route('services.show', $service) }}" class="btn btn-light btn-sm">
      <i class="bi bi-arrow-left me-1"></i>Back to Service
    </a>
  </div>

</div>
</div>

@push('styles')
<style>
.step-bubble {
  width: 36px; height: 36px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-family: 'Pirata One', cursive; font-size: .9rem;
  border: 2px solid rgba(245,200,66,0.25);
  color: rgba(245,200,66,0.35);
  transition: all .4s;
  position: relative; z-index: 1;
  flex-shrink: 0;
}
.step-bubble.active {
  border-color: var(--gold, #f5c842);
  color: var(--gold, #f5c842);
  background: rgba(245,200,66,0.12);
  box-shadow: 0 0 18px rgba(245,200,66,0.3);
}
.step-bubble.done {
  border-color: #4ade80;
  color: #4ade80;
  background: rgba(74,222,128,0.12);
  box-shadow: 0 0 14px rgba(74,222,128,0.25);
}
.step-line {
  flex: 1; height: 2px;
  background: rgba(245,200,66,0.15);
  transition: background .4s;
}
.step-line.done { background: rgba(74,222,128,0.45); }
.mpesa-pulse {
  width: 72px; height: 72px; border-radius: 50%;
  background: rgba(0,158,76,0.14); border: 2px solid #00e676;
  margin: 0 auto; position: relative;
  display: flex; align-items: center; justify-content: center;
  animation: mp-pulse 1.5s ease-in-out infinite;
}
.mpesa-pulse::before { content:'📱'; font-size:2.2rem; }
.mpesa-pulse::after {
  content:''; position:absolute; inset:-14px; border-radius:50%;
  border:2px solid rgba(0,230,118,0.28);
  animation:mp-ring 1.5s ease-in-out infinite;
}
@keyframes mp-pulse { 0%,100%{box-shadow:0 0 0 0 rgba(0,230,118,0.4);}50%{box-shadow:0 0 0 18px rgba(0,230,118,0);} }
@keyframes mp-ring  { 0%{transform:scale(1);opacity:1;}100%{transform:scale(1.55);opacity:0;} }
@keyframes bounce   { from{transform:translateY(0);}to{transform:translateY(-10px);} }
</style>
@endpush

@push('scripts')
<script>
let pollInterval   = null;
let countdownTimer = null;
let secondsLeft    = 120; // ✅ increased from 90
let currentCheckoutId = null;
let pollCount = 0;

/* ── STEP NAVIGATION ── */
function goToStep1(){
  show('step1'); hide('step2'); hide('step3');
  hide('successSection'); hide('errorSection');
  setBubble(1);
}

function goToStep2(){
  const phone  = document.getElementById('mpesaPhone').value.trim();
  const amount = document.getElementById('mpesaAmount').value.trim();

  if(!phone){ flash('⚠ Enter a phone number!'); return; }
  if(!phone.match(/^[71][0-9]{8}$/) && !phone.match(/^0[17][0-9]{8}$/)){
    flash('⚠ Invalid phone format. Use 07XXXXXXXX'); return;
  }
  if(!amount || isNaN(amount) || Number(amount)<1){ flash('⚠ Enter a valid amount!'); return; }

  let displayPhone = phone.startsWith('0') ? '+254'+phone.slice(1) : '+254'+phone;

  document.getElementById('confirmPhone').textContent  = displayPhone;
  document.getElementById('confirmAmount').textContent = 'KES ' + Number(amount).toLocaleString();
  document.getElementById('waitPhone').textContent     = displayPhone;

  hide('step1'); show('step2'); hide('step3');
  setBubble(2);
}

/* ── SEND STK PUSH ── */
async function sendStkPush(){
  const phone  = document.getElementById('mpesaPhone').value.trim();
  const amount = document.getElementById('mpesaAmount').value.trim();
  const btn    = document.getElementById('payBtn');

  btn.disabled = true;
  btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending…';

  try {
    const res  = await fetch('{{ route("mpesa.initiate", $service) }}', {
      method:  'POST',
      headers:{
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept':       'application/json',
      },
      body: JSON.stringify({ phone, amount }),
    });
    const data = await res.json();

    if(data.success){
      currentCheckoutId = data.checkout_id;
      pollCount = 0;
      document.getElementById('successAmount').textContent = 'KES '+Number(amount).toLocaleString();
      hide('step2'); show('step3');
      setBubble(3);
      startPolling();
      startCountdown();
      startDots();
    } else {
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-phone me-2"></i>Send STK Push';
      showError(data.message || 'STK Push failed. Try again.');
    }
  } catch(e){
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-phone me-2"></i>Send STK Push';
    showError('Network error. Check your connection.');
  }
}

/* ── POLLING (every 10s to avoid Safaricom rate limiting) ── */
function startPolling(){
  // Wait 10s before first poll to give user time to enter PIN
  setTimeout(() => {
    doPoll();
    pollInterval = setInterval(doPoll, 10000); // ✅ every 10s
  }, 10000);
}

async function doPoll(){
  if(!currentCheckoutId) return;
  pollCount++;

  const pollEl = document.getElementById('pollStatus');
  if(pollEl) pollEl.textContent = 'Checking status… (attempt '+pollCount+')';

  try {
    const res  = await fetch('{{ route("mpesa.status") }}', {
      method:  'POST',
      headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},
      body: JSON.stringify({checkout_id: currentCheckoutId}),
    });
    const data = await res.json();

    if(data.status==='completed'||data.status==='paid'){
      stopAll(); hide('step3'); show('successSection');
    } else if(data.status==='failed'){
      stopAll(); showError(data.message||'Payment failed.');
    } else if(data.status==='cancelled'){
      stopAll(); showError('Payment was cancelled. Please try again.');
    }
  } catch(e){
    console.warn('Poll error:', e);
  }
}

function startCountdown(){
  secondsLeft = 120;
  updateCD();
  countdownTimer = setInterval(()=>{
    secondsLeft--;
    updateCD();
    if(secondsLeft<=0){ stopAll(); showError('Payment timed out. Please try again.'); }
  },1000);
}

function updateCD(){
  const el=document.getElementById('countdown');
  if(el) el.textContent='Expires in '+secondsLeft+'s';
}

let dotsInterval=null;
const dotFrames=['⚓','⚓ .','⚓ ..','⚓ ...'];
let dotIdx=0;
function startDots(){
  dotsInterval=setInterval(()=>{
    const el=document.getElementById('dots');
    if(el){el.textContent=dotFrames[dotIdx%dotFrames.length];dotIdx++;}
  },500);
}

function stopAll(){
  if(pollInterval)   {clearInterval(pollInterval);   pollInterval=null;}
  if(countdownTimer) {clearInterval(countdownTimer); countdownTimer=null;}
  if(dotsInterval)   {clearInterval(dotsInterval);   dotsInterval=null;}
}
function cancelWait(){stopAll();resetToStep1();}

/* ── HELPERS ── */
function show(id){document.getElementById(id).style.display='block';}
function hide(id){document.getElementById(id).style.display='none';}

function showError(msg){
  ['step1','step2','step3','successSection'].forEach(hide);
  document.getElementById('errorMsg').textContent=msg;
  show('errorSection');
}

function resetToStep1(){
  stopAll();
  currentCheckoutId=null;
  pollCount=0;
  ['step2','step3','successSection','errorSection'].forEach(hide);
  show('step1');
  setBubble(1);
  const btn=document.getElementById('payBtn');
  if(btn){btn.disabled=false;btn.innerHTML='<i class="bi bi-phone me-2"></i>Send STK Push';}
}

function setBubble(active){
  for(let i=1;i<=3;i++){
    const b=document.getElementById('bubble'+i);
    const l=document.getElementById('line'+i);
    b.classList.remove('active','done');
    if(l) l.classList.remove('done');
    if(i<active){b.classList.add('done');b.innerHTML='✓';}
    else if(i===active){b.classList.add('active');}
    else {b.innerHTML=i;}
    if(l&&i<active) l.classList.add('done');
  }
}

function flash(msg){
  const d=document.createElement('div');
  d.style.cssText='position:fixed;top:1rem;right:1rem;z-index:9999;padding:.7rem 1.2rem;'+
    'background:rgba(192,57,43,0.92);color:#fff;border-radius:10px;'+
    'font-family:Special Elite,cursive;font-size:.85rem;letter-spacing:.06em;'+
    'box-shadow:0 4px 20px rgba(0,0,0,0.4);animation:rise .3s ease';
  d.textContent=msg;
  document.body.appendChild(d);
  setTimeout(()=>d.remove(),3000);
}
</script>
@endpush
@endsection