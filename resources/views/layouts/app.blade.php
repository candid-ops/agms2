<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
  <title>AGMS — @yield('title','The Black Pearl')</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400&family=Special+Elite&display=swap" rel="stylesheet">
  <style>
    /* =============================================
   AGMS — PIRATES OF THE CARIBBEAN THEME
   Bright text, warm gold + ocean palette
   ============================================= */
    :root {
      --gold: #f5c842;
      --gold2: #e8a020;
      --gold3: #fde68a;
      --rum: #c0392b;
      --rum2: #e74c3c;
      --ocean: #0a2a4a;
      --deep: #04080f;
      --wood: #3d1f0a;
      --wood2: #6b3a1f;
      --teal: #00b4d8;
      --txt: #f5e6c8;
      /* bright parchment */
      --txt2: #ffe8a0;
      /* bright gold text */
      --muted: #c4a46a;
      /* readable muted */
      --border: rgba(245, 200, 66, 0.32);
      --sw: 268px;
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html,
    body {
      height: 100%;
    }

    body {
      min-height: 100vh;
      background: var(--deep);
      color: var(--txt);
      font-family: 'Crimson Text', Georgia, serif;
      font-size: 16px;
      overflow-x: hidden;
    }

    /* ── CANVAS ── */
    #bg-canvas {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
    }

    /* Very light overlay — scene shows clearly */
    #bg-overlay {
      position: fixed;
      inset: 0;
      z-index: 1;
      pointer-events: none;
      background: linear-gradient(180deg,
          rgba(4, 8, 15, 0.12) 0%,
          transparent 18%,
          transparent 68%,
          rgba(4, 8, 15, 0.5) 100%);
    }

    ::-webkit-scrollbar {
      width: 6px;
    }

    ::-webkit-scrollbar-track {
      background: rgba(61, 31, 10, 0.4);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--gold2);
      border-radius: 4px;
    }

    /* ════════════════════════════════
   SIDEBAR
════════════════════════════════ */
    #sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: var(--sw);
      height: 100vh;
      z-index: 500;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      background: rgba(4, 10, 20, 0.48);
      border-right: 1px solid var(--border);
      backdrop-filter: blur(32px) saturate(1.6) brightness(1.1);
      -webkit-backdrop-filter: blur(32px) saturate(1.6) brightness(1.1);
    }

    /* Wood plank texture */
    #sidebar::before {
      content: '';
      position: absolute;
      inset: 0;
      background-image:
        repeating-linear-gradient(180deg,
          transparent 0px, transparent 32px,
          rgba(61, 31, 10, 0.2) 32px, rgba(61, 31, 10, 0.2) 34px);
      pointer-events: none;
    }

    /* Gold animated left edge */
    #sidebar::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 3px;
      height: 100%;
      background: linear-gradient(180deg,
          transparent 0%, var(--gold3) 18%,
          var(--gold) 45%, var(--gold2) 72%, transparent 100%);
      background-size: 100% 300%;
      animation: gold-flow 4.5s ease-in-out infinite;
      box-shadow: 0 0 18px var(--gold2), 0 0 36px rgba(245, 200, 66, 0.25);
    }

    @keyframes gold-flow {
      0% {
        background-position: 0 0%;
        opacity: .7;
      }

      50% {
        background-position: 0 100%;
        opacity: 1;
      }

      100% {
        background-position: 0 0%;
        opacity: .7;
      }
    }

    /* ── Brand ── */
    .sb-brand {
      padding: 1.5rem 1.4rem 1.1rem;
      border-bottom: 1px solid var(--border);
      display: block;
      text-decoration: none;
      position: relative;
      z-index: 1;
    }

    .sb-logo {
      font-family: 'Pirata One', cursive;
      font-size: 2.1rem;
      letter-spacing: .07em;
      color: var(--gold);
      text-shadow: 0 0 24px var(--gold2), 0 0 50px rgba(245, 200, 66, 0.4), 0 2px 6px rgba(0, 0, 0, 0.9);
    }

    .sb-tagline {
      font-family: 'Special Elite', cursive;
      font-size: .6rem;
      letter-spacing: .24em;
      color: var(--muted);
      text-transform: uppercase;
      margin-top: .45rem;
    }

    /* Gold rope bar */
    .rope-bar {
      display: flex;
      gap: 3px;
      margin-top: .9rem;
    }

    .rope-bar span {
      flex: 1;
      height: 4px;
      border-radius: 2px;
      background: rgba(255, 255, 255, 0.07);
    }

    .rope-bar span.ra {
      background: var(--gold);
      box-shadow: 0 0 6px var(--gold);
    }

    .rope-bar span.rb {
      background: var(--gold2);
      box-shadow: 0 0 6px var(--gold2);
    }

    .rope-bar span.rc {
      background: var(--rum);
      box-shadow: 0 0 6px var(--rum);
    }

    .sb-section-label {
      padding: .95rem 1.4rem .3rem;
      font-family: 'Special Elite', cursive;
      font-size: .6rem;
      letter-spacing: .28em;
      text-transform: uppercase;
      color: rgba(245, 200, 66, 0.45);
      position: relative;
      z-index: 1;
    }

    .sb-link {
      display: flex;
      align-items: center;
      gap: .85rem;
      padding: .74rem 1.4rem .74rem 1.55rem;
      color: rgba(245, 230, 200, 0.65);
      font-family: 'Special Elite', cursive;
      font-size: .92rem;
      letter-spacing: .04em;
      text-decoration: none;
      border-left: 3px solid transparent;
      transition: all .28s cubic-bezier(.4, 0, .2, 1);
      position: relative;
      overflow: hidden;
      margin: 1px 0;
      z-index: 1;
    }

    .sb-link .ico {
      font-size: 1.05rem;
      width: 1.3rem;
      transition: all .3s;
      flex-shrink: 0;
    }

    .sb-link::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 0;
      background: linear-gradient(90deg, rgba(245, 200, 66, 0.13), transparent);
      transition: width .3s;
    }

    .sb-link:hover {
      color: var(--gold3);
      border-left-color: var(--gold);
      transform: translateX(5px);
    }

    .sb-link:hover .ico {
      color: var(--gold);
      filter: drop-shadow(0 0 7px var(--gold));
      transform: scale(1.2);
    }

    .sb-link:hover::before {
      width: 100%;
    }

    .sb-link.active {
      color: var(--gold3);
      border-left-color: var(--gold);
      background: linear-gradient(90deg, rgba(245, 200, 66, 0.12), transparent);
    }

    .sb-link.active::before {
      width: 100%;
    }

    .sb-link.active .ico {
      color: var(--gold);
      filter: drop-shadow(0 0 9px var(--gold));
    }

    .sb-bottom {
      margin-top: auto;
      padding: 1rem 1.4rem;
      border-top: 1px solid var(--border);
      position: relative;
      z-index: 1;
    }

    .status-row {
      display: flex;
      align-items: center;
      gap: .6rem;
      margin-bottom: .5rem;
    }

    .status-orb {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      flex-shrink: 0;
      animation: orb-pulse 2.4s ease-in-out infinite;
    }

    @keyframes orb-pulse {

      0%,
      100% {
        box-shadow: 0 0 4px currentColor;
      }

      50% {
        box-shadow: 0 0 14px currentColor, 0 0 28px currentColor;
      }
    }

    .status-txt {
      font-family: 'Special Elite', cursive;
      font-size: .62rem;
      letter-spacing: .16em;
      color: var(--muted);
      text-transform: uppercase;
    }

    .btn-logout {
      width: 100%;
      display: flex;
      align-items: center;
      gap: .75rem;
      padding: .65rem 1rem;
      background: rgba(192, 57, 43, 0.15);
      border: 1px solid rgba(192, 57, 43, 0.4);
      border-radius: 8px;
      color: #ff8070;
      font-family: 'Special Elite', cursive;
      font-size: .88rem;
      letter-spacing: .06em;
      cursor: pointer;
      transition: all .25s;
      text-align: left;
      margin-top: .8rem;
    }

    .btn-logout:hover {
      background: rgba(192, 57, 43, 0.3);
      box-shadow: 0 0 20px rgba(192, 57, 43, 0.3);
      transform: translateX(3px);
    }

    /* ════════════════════════════════
   TOPBAR
════════════════════════════════ */
    #main {
      margin-left: var(--sw);
      min-height: 100vh;
      position: relative;
      z-index: 2;
    }

    .topbar {
      position: sticky;
      top: 0;
      z-index: 400;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: .72rem 1.75rem;
      background: rgba(4, 8, 18, 0.45);
      border-bottom: 1px solid var(--border);
      backdrop-filter: blur(30px) saturate(1.8);
      -webkit-backdrop-filter: blur(30px) saturate(1.8);
    }

    .topbar::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 2px;
      background: linear-gradient(90deg,
          transparent, var(--rum) 10%, var(--gold) 35%,
          var(--gold3) 58%, var(--gold) 78%, var(--teal) 92%, transparent);
      background-size: 220% 100%;
      animation: gold-bar 5s linear infinite;
    }

    @keyframes gold-bar {
      from {
        background-position: 0 0;
      }

      to {
        background-position: 220% 0;
      }
    }

    .topbar-title {
      font-family: 'Pirata One', cursive;
      font-size: 1.1rem;
      color: var(--gold);
      letter-spacing: .18em;
      text-transform: uppercase;
      text-shadow: 0 0 22px var(--gold2), 0 2px 6px rgba(0, 0, 0, 0.9);
    }

    .topbar-right {
      display: flex;
      align-items: center;
      gap: .85rem;
    }

    .tb-clock {
      font-family: 'Special Elite', cursive;
      font-size: .82rem;
      color: var(--gold3);
      letter-spacing: .12em;
      text-shadow: 0 0 10px var(--gold2);
    }

    .tb-user {
      display: flex;
      align-items: center;
      gap: .5rem;
      background: rgba(245, 200, 66, 0.09);
      border: 1px solid rgba(245, 200, 66, 0.3);
      border-radius: 50px;
      padding: .3rem .9rem .3rem .4rem;
    }

    .tb-avatar {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--rum), var(--gold2));
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Pirata One', cursive;
      font-size: .9rem;
      color: #fff;
      box-shadow: 0 0 12px rgba(245, 200, 66, 0.4);
    }

    .tb-name {
      font-family: 'Special Elite', cursive;
      font-size: .82rem;
      color: var(--gold3);
      letter-spacing: .06em;
    }

    .tb-btn {
      background: rgba(245, 200, 66, 0.08);
      border: 1px solid rgba(245, 200, 66, 0.22);
      border-radius: 8px;
      padding: .3rem .65rem;
      color: var(--muted);
      font-size: .95rem;
      cursor: pointer;
      transition: all .22s;
      line-height: 1;
    }

    .tb-btn:hover {
      background: rgba(245, 200, 66, 0.16);
      border-color: var(--gold);
      color: var(--gold);
      box-shadow: 0 0 14px rgba(245, 200, 66, 0.3);
    }

    /* ── Content ── */
    .content {
      padding: 1.6rem 1.75rem;
    }

    .content>* {
      animation: rise .5s cubic-bezier(.4, 0, .2, 1) both;
    }

    .content>*:nth-child(1) {
      animation-delay: .04s;
    }

    .content>*:nth-child(2) {
      animation-delay: .1s;
    }

    .content>*:nth-child(3) {
      animation-delay: .16s;
    }

    @keyframes rise {
      from {
        opacity: 0;
        transform: translateY(22px) scale(.97);
      }

      to {
        opacity: 1;
        transform: none;
      }
    }

    /* ════════════════════════════════
   STAT CARDS — Treasure Chests
   Very translucent — canvas shows through
════════════════════════════════ */
    .stat-card {
      border-radius: 18px;
      padding: 1.5rem 1.6rem;
      position: relative;
      overflow: hidden;
      cursor: default;
      transform-style: preserve-3d;
      transform: perspective(700px);
      transition: transform .45s cubic-bezier(.4, 0, .2, 1), box-shadow .45s;
      backdrop-filter: blur(14px) saturate(1.9) brightness(1.15);
      -webkit-backdrop-filter: blur(14px) saturate(1.9) brightness(1.15);
      border: 1px solid rgba(255, 255, 255, 0.25);
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 55%;
      background: linear-gradient(180deg, rgba(255, 255, 255, 0.22) 0%, transparent 100%);
      border-radius: 18px 18px 0 0;
      pointer-events: none;
      z-index: 1;
    }

    .stat-card::after {
      content: '';
      position: absolute;
      top: 0;
      left: -90%;
      width: 55%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
      transform: skewX(-12deg);
      animation: chest-shine 5.5s ease-in-out infinite;
    }

    @keyframes chest-shine {
      0% {
        left: -90%;
      }

      100% {
        left: 200%;
      }
    }

    .stat-val {
      font-family: 'Pirata One', cursive;
      font-size: 2.2rem;
      color: #fff;
      line-height: 1;
      position: relative;
      z-index: 2;
      text-shadow: 0 2px 20px rgba(0, 0, 0, 0.7), 0 0 30px rgba(0, 0, 0, 0.5);
    }

    .stat-lbl {
      font-family: 'Special Elite', cursive;
      font-size: .62rem;
      letter-spacing: .22em;
      text-transform: uppercase;
      color: rgba(255, 255, 255, 0.95);
      margin-top: .45rem;
      position: relative;
      z-index: 2;
      text-shadow: 0 1px 10px rgba(0, 0, 0, 0.8);
    }

    .stat-ico {
      position: absolute;
      right: 1rem;
      bottom: .8rem;
      font-size: 3.2rem;
      opacity: .18;
      color: #fff;
      transition: all .45s;
      pointer-events: none;
      z-index: 1;
    }

    .stat-card:hover .stat-ico {
      opacity: .35;
      transform: scale(1.18) rotate(-8deg);
    }

    /* ════════════════════════════════
   PANEL CARDS — Ship's Log
   Very transparent — scene bleeds through
════════════════════════════════ */
    .card {
      background: rgba(4, 12, 24, 0.30);
      border: 1px solid rgba(245, 200, 66, 0.25);
      border-radius: 16px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35), inset 0 1px 0 rgba(245, 200, 66, 0.08);
      color: var(--txt);
      backdrop-filter: blur(24px) saturate(1.7) brightness(1.1);
      -webkit-backdrop-filter: blur(24px) saturate(1.7) brightness(1.1);
      transition: border-color .3s, box-shadow .3s;
    }

    .card:hover {
      border-color: rgba(245, 200, 66, 0.45);
      box-shadow: 0 14px 50px rgba(0, 0, 0, 0.4), 0 0 28px rgba(245, 200, 66, 0.09);
    }

    .card-header {
      background: rgba(245, 200, 66, 0.08);
      border-bottom: 1px solid rgba(245, 200, 66, 0.18);
      border-radius: 16px 16px 0 0 !important;
      color: var(--gold3) !important;
      font-family: 'Special Elite', cursive;
      font-size: .9rem;
      letter-spacing: .08em;
      padding: .95rem 1.3rem;
    }

    .card-body {
      color: var(--txt);
      background: transparent;
    }

    .card-footer {
      background: rgba(0, 0, 0, 0.08);
      border-top: 1px solid rgba(245, 200, 66, 0.12);
      border-radius: 0 0 16px 16px;
    }

    /* ════════════════════════════════
   TABLES — bright, readable text
════════════════════════════════ */
    .table {
      color: var(--txt) !important;
      --bs-table-bg: transparent;
      --bs-table-hover-bg: rgba(245, 200, 66, 0.07);
      --bs-table-color: var(--txt);
      --bs-table-striped-color: var(--txt);
      --bs-table-active-color: var(--txt);
    }

    .table thead th {
      background: rgba(245, 200, 66, 0.1) !important;
      color: var(--gold2) !important;
      font-family: 'Special Elite', cursive;
      font-size: .65rem;
      letter-spacing: .2em;
      text-transform: uppercase;
      border-bottom: 1px solid rgba(245, 200, 66, 0.22) !important;
      border-top: none;
      padding: .85rem 1.1rem;
    }

    .table td {
      border-color: rgba(245, 200, 66, 0.09) !important;
      padding: .78rem 1.1rem;
      vertical-align: middle;
      color: var(--txt) !important;
      font-size: .98rem;
    }

    .table tfoot th {
      color: var(--gold3) !important;
      border-top: 1px solid rgba(245, 200, 66, 0.22) !important;
      background: rgba(245, 200, 66, 0.07) !important;
    }

    .table-borderless td,
    .table-borderless th {
      border: none !important;
    }

    .table> :not(caption)>*>* {
      color: var(--txt) !important;
    }

    .table-hover>tbody>tr:hover>* {
      color: var(--txt) !important;
      background-color: rgba(245, 200, 66, 0.06) !important;
    }

    th {
      color: var(--gold2) !important;
    }

    /* Override Bootstrap's default color on table cells */
    * {
      --bs-body-color: var(--txt);
    }

    /* ── Forms ── */
    .form-control,
    .form-select {
      background: rgba(245, 200, 66, 0.06);
      border: 1px solid rgba(245, 200, 66, 0.25);
      color: var(--txt) !important;
      border-radius: 8px;
      font-family: 'Crimson Text', serif;
      font-size: 1rem;
      transition: all .22s;
    }

    .form-control:focus,
    .form-select:focus {
      background: rgba(245, 200, 66, 0.1);
      border-color: var(--gold);
      color: #fff !important;
      box-shadow: 0 0 0 3px rgba(245, 200, 66, 0.14), 0 0 20px rgba(245, 200, 66, 0.14);
    }

    .form-control::placeholder {
      color: rgba(160, 128, 80, 0.7);
    }

    .form-label {
      font-family: 'Special Elite', cursive;
      color: var(--gold2);
      font-size: .7rem;
      letter-spacing: .16em;
      text-transform: uppercase;
    }

    .form-select option {
      background: #0a1522;
      color: var(--txt);
    }

    .form-text {
      color: var(--muted) !important;
    }

    /* ── Buttons ── */
    .btn-accent {
      background: linear-gradient(135deg, var(--gold2), var(--gold), var(--gold3));
      background-size: 200% 100%;
      color: #1a0800 !important;
      border: none;
      font-family: 'Special Elite', cursive;
      letter-spacing: .08em;
      border-radius: 8px;
      transition: all .3s;
      box-shadow: 0 4px 22px rgba(245, 200, 66, 0.45);
      position: relative;
      overflow: hidden;
    }

    .btn-accent:hover {
      background-position: 100% 0;
      transform: translateY(-2px);
      box-shadow: 0 8px 32px rgba(245, 200, 66, 0.6);
    }

    .btn-accent:active {
      transform: translateY(0) scale(.97);
    }

    .btn-outline-secondary {
      border: 1px solid rgba(245, 200, 66, 0.28);
      color: var(--gold3) !important;
      border-radius: 8px;
      background: rgba(245, 200, 66, 0.05);
      transition: all .22s;
    }

    .btn-outline-secondary:hover {
      background: rgba(245, 200, 66, 0.12);
      border-color: var(--gold);
      color: var(--gold) !important;
    }

    .btn-outline-primary {
      border-color: var(--teal);
      color: var(--teal) !important;
      border-radius: 8px;
      background: transparent;
    }

    .btn-outline-primary:hover {
      background: rgba(0, 180, 216, 0.12);
      color: var(--teal) !important;
    }

    .btn-outline-danger {
      border-color: var(--rum2);
      color: #ff7060 !important;
      border-radius: 8px;
      background: transparent;
    }

    .btn-outline-danger:hover {
      background: rgba(231, 76, 60, 0.12);
    }

    .btn-light {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(245, 200, 66, 0.2);
      color: var(--txt) !important;
      border-radius: 8px;
    }

    .btn-light:hover {
      background: rgba(255, 255, 255, 0.14);
      color: #fff !important;
    }

    /* ── Badges ── */
    .badge {
      font-family: 'Special Elite', cursive;
      font-weight: 400;
      letter-spacing: .06em;
      font-size: .72rem;
      border-radius: 5px;
    }

    .bg-success {
      background: linear-gradient(135deg, #0d4a20, #27ae60) !important;
      color: #fff !important;
      box-shadow: 0 0 10px rgba(39, 174, 96, 0.55);
    }

    .bg-warning {
      background: linear-gradient(135deg, #7d5200, #f39c12) !important;
      color: #fff !important;
      box-shadow: 0 0 10px rgba(243, 156, 18, 0.55);
    }

    .bg-danger {
      background: linear-gradient(135deg, #6b0e0e, #e74c3c) !important;
      color: #fff !important;
      box-shadow: 0 0 10px rgba(231, 76, 60, 0.55);
    }

    .bg-info {
      background: linear-gradient(135deg, #005070, #00b4d8) !important;
      color: #fff !important;
      box-shadow: 0 0 10px rgba(0, 180, 216, 0.55);
    }

    .bg-primary {
      background: linear-gradient(135deg, #18407a, #3498db) !important;
      color: #fff !important;
      box-shadow: 0 0 10px rgba(52, 152, 219, 0.45);
    }

    .bg-secondary {
      background: linear-gradient(135deg, #2a1600, #6b3a1f) !important;
      color: var(--gold3) !important;
    }

    .bg-dark {
      background: linear-gradient(135deg, #04080f, #0a1522) !important;
      color: var(--txt) !important;
    }

    /* ── Alerts ── */
    .alert-success {
      background: rgba(39, 174, 96, 0.12);
      border: 1px solid rgba(39, 174, 96, 0.38);
      color: #4cd97a;
      border-radius: 10px;
    }

    .alert-danger {
      background: rgba(231, 76, 60, 0.12);
      border: 1px solid rgba(231, 76, 60, 0.38);
      color: #ff7060;
      border-radius: 10px;
    }

    /* ── List group ── */
    .list-group-item {
      background: rgba(245, 200, 66, 0.05);
      border-color: rgba(245, 200, 66, 0.14);
      color: var(--txt) !important;
      transition: background .18s;
    }

    .list-group-item:hover {
      background: rgba(245, 200, 66, 0.1);
    }

    /* ── Misc ── */
    .text-muted {
      color: var(--muted) !important;
    }

    a {
      color: rgba(245, 220, 100, 0.8);
      transition: color .2s;
    }

    a:hover {
      color: var(--gold);
    }

    strong {
      color: var(--gold3);
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
      color: var(--gold3);
      font-family: 'Special Elite', cursive;
    }

    small {
      color: var(--muted);
    }

    .fw-bold,
    .fw-semibold {
      color: var(--gold3) !important;
    }

    .fs-5 {
      color: var(--txt) !important;
    }

    /* ── LIGHT MODE ── */
    body.light-mode {
      background: #b89060;
      color: #2c1200;
      --txt: #2c1200;
      --muted: #5c3a10;
      --gold3: #6b3500;
    }

    body.light-mode #bg-overlay {
      background: linear-gradient(180deg, rgba(184, 144, 96, 0.45) 0%, transparent 20%, rgba(184, 144, 96, 0.65) 100%);
    }

    body.light-mode #sidebar {
      background: rgba(200, 150, 70, 0.52);
    }

    body.light-mode .topbar {
      background: rgba(200, 150, 70, 0.48);
    }

    body.light-mode .card {
      background: rgba(255, 240, 200, 0.5);
      border-color: rgba(160, 100, 20, 0.3);
      color: #2c1200;
    }

    body.light-mode .card-header {
      color: #5c2000 !important;
    }

    body.light-mode .card-body {
      color: #2c1200;
    }

    body.light-mode .table {
      color: #2c1200 !important;
    }

    body.light-mode .table td {
      color: #2c1200 !important;
    }

    body.light-mode .table thead th {
      color: #5c2000 !important;
    }

    body.light-mode .sb-link {
      color: #4a2000;
    }

    body.light-mode .topbar-title {
      color: #3d1800;
    }

    body.light-mode .tb-name {
      color: #3d1800;
    }

    body.light-mode .text-muted {
      color: #5c3a10 !important;
    }

    body.light-mode a {
      color: #6b3000;
    }

    body.light-mode .form-control,
    body.light-mode .form-select {
      background: rgba(255, 245, 220, 0.7);
      color: #2c1200 !important;
    }

    @media(max-width:768px) {
      #sidebar {
        transform: translateX(-100%);
        transition: transform .3s;
      }

      #sidebar.open {
        transform: translateX(0);
      }

      #main {
        margin-left: 0;
      }
    }
  </style>
  @stack('styles')
</head>

<body>

  <canvas id="bg-canvas"></canvas>
  <div id="bg-overlay"></div>

  {{-- ══ SIDEBAR ══ --}}
  <nav id="sidebar">
    <a href="{{ route('dashboard') }}" class="sb-brand">
      <div class="sb-logo">☠ AGMS ☠</div>
      <div class="sb-tagline">⚓ The Black Pearl · v2.0</div>
      <div class="rope-bar" id="ropeBar">
        @for($i=0;$i<16;$i++)<span class="{{ $i<6?'ra':($i<10?'rb':'rc') }}"></span>@endfor
      </div>
    </a>

    <div class="sb-section-label">⚓ Navigation</div>
    <a href="{{ route('dashboard') }}" class="sb-link @if(request()->routeIs('dashboard')) active @endif">
      <i class="bi bi-compass ico"></i> Captain's Bridge
    </a>

    <div class="sb-section-label">⚓ Ship's Log</div>
    <a href="{{ route('customers.index') }}" class="sb-link @if(request()->routeIs('customers.*')) active @endif">
      <i class="bi bi-people ico"></i> Crew Members
    </a>
    <a href="{{ route('vehicles.index') }}" class="sb-link @if(request()->routeIs('vehicles.*')) active @endif">
      <i class="bi bi-car-front ico"></i> The Fleet
    </a>
    <a href="{{ route('services.index') }}" class="sb-link @if(request()->routeIs('services.*')) active @endif">
      <i class="bi bi-wrench-adjustable ico"></i> Repairs & Cargo
    </a>
    <a href="{{ route('payments.index') }}" class="sb-link @if(request()->routeIs('payments.*')) active @endif">
      <i class="bi bi-cash-stack ico"></i> Treasury
    </a>

    <div class="sb-bottom">

      <div class="sb-bottom">
        <div class="status-row">
          <span class="status-orb" style="background:#27ae60;color:#27ae60"></span>
          <span class="status-txt">Ship Seaworthy</span>
        </div>
        <div class="status-row">
          <span class="status-orb" style="background:var(--gold);color:var(--gold);animation-delay:.8s"></span>
          <span class="status-txt">Treasure Mapped</span>
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn-logout">
            <i class="bi bi-box-arrow-left" style="font-size:1rem"></i> Abandon Ship
          </button>
        </form>
      </div>
  </nav>

  {{-- ══ MAIN ══ --}}
  <div id="main">
    <header class="topbar">
      <div class="topbar-title">⚓ @yield('title','Dashboard')</div>
      <div class="topbar-right">
        <button class="tb-btn" onclick="toggleTheme()" title="Toggle theme">
          <i class="bi bi-sun-fill" id="themeIcon"></i>
        </button>
        <div class="tb-clock" id="tbClock">00:00:00</div>
        <div class="tb-user">
          <div class="tb-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}</div>
          <span class="tb-name">{{ auth()->user()->name ?? 'CAPTAIN' }}</span>
        </div>
      </div>
    </header>

    <div class="content">
      @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show mb-3">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      @endif
      @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show mb-3">
        <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      @endif
      @yield('content')
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    /* ── THEME ── */
    (function() {
      if (localStorage.getItem('agms_theme') === 'light') document.body.classList.add('light-mode');
    })();

    function toggleTheme() {
      const l = document.body.classList.toggle('light-mode');
      document.getElementById('themeIcon').className = l ? 'bi bi-moon-fill' : 'bi bi-sun-fill';
      localStorage.setItem('agms_theme', l ? 'light' : 'dark');
    }
    window.addEventListener('DOMContentLoaded', () => {
      if (document.body.classList.contains('light-mode'))
        document.getElementById('themeIcon').className = 'bi bi-moon-fill';
    });

    /* ── CLOCK ── */
    let secs = 0;
    setInterval(() => {
      secs++;
      const el = document.getElementById('tbClock');
      if (el) el.textContent = [Math.floor(secs / 3600), Math.floor((secs % 3600) / 60), secs % 60]
        .map(v => String(v).padStart(2, '0')).join(':');
    }, 1000);

    /* ── ROPE BAR ── */
    const rbars = [...document.querySelectorAll('.rope-bar span')];
    const rcls = ['ra', 'ra', 'ra', 'ra', 'ra', 'ra', 'rb', 'rb', 'rb', 'rb', 'rc', 'rc', 'rc', 'rc', 'rc', 'rc'];
    let ri = 0;
    setInterval(() => {
      rbars.forEach((b, i) => b.className = i <= ri ? rcls[i] : '');
      ri = (ri + 1) % rbars.length;
    }, 70);

    /* ── 3D TILT ── */
    document.querySelectorAll('.stat-card').forEach(c => {
      c.addEventListener('mousemove', e => {
        const r = c.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - .5,
          y = (e.clientY - r.top) / r.height - .5;
        c.style.transform = `perspective(700px) rotateX(${-y*13}deg) rotateY(${x*13}deg) translateY(-10px) scale(1.06)`;
        c.style.boxShadow = `${-x*20}px ${-y*20}px 40px rgba(0,0,0,0.5), 0 0 35px rgba(245,200,66,0.35)`;
      });
      c.addEventListener('mouseleave', () => {
        c.style.transform = '';
        c.style.boxShadow = '';
      });
    });

    /* ════════════════════════════════════════════════
       PIRATES CANVAS — Ocean Night Scene
       Moon · Stars · Waves · Ship · Fish · Clouds
    ════════════════════════════════════════════════ */
    (function() {
      const cv = document.getElementById('bg-canvas');
      const cx = cv.getContext('2d');
      let W, H, T = 0;
      const rand = (a, b) => Math.random() * (b - a) + a;
      const pick = a => a[0 | rand(0, a.length)];

      function resize() {
        W = cv.width = window.innerWidth;
        H = cv.height = window.innerHeight;
      }
      resize();
      window.addEventListener('resize', () => {
        resize();
      });

      /* Stars */
      const stars = Array.from({
        length: 320
      }, () => ({
        x: rand(0, 1),
        y: rand(0, .52),
        r: rand(.3, 2.2),
        col: pick(['#ffffff', '#ffe8a0', '#ffd870', '#fff4d0', '#c8f0ff', '#ffe0b0']),
        ph: rand(0, Math.PI * 2),
        sp: rand(.3, 1.6),
      }));

      /* Moon */
      const moon = {
        x: .78,
        y: .14,
        r: 62
      };

      /* Clouds */
      const clouds = Array.from({
        length: 7
      }, () => ({
        x: rand(-.2, 1.2),
        y: rand(.04, .22),
        w: rand(90, 220),
        h: rand(30, 60),
        spd: rand(.00006, .00020),
        alpha: rand(.10, .22),
      }));

      /* Waves — 7 layers */
      const waves = [{
          y: .62,
          amp: 22,
          freq: .010,
          spd: .016,
          col: 'rgba(0,40,80,0.75)',
          foam: 'rgba(100,200,255,0.28)'
        },
        {
          y: .66,
          amp: 18,
          freq: .013,
          spd: .020,
          col: 'rgba(0,55,105,0.72)',
          foam: 'rgba(140,215,255,0.24)'
        },
        {
          y: .70,
          amp: 14,
          freq: .016,
          spd: .025,
          col: 'rgba(2,70,130,0.68)',
          foam: 'rgba(170,230,255,0.22)'
        },
        {
          y: .74,
          amp: 11,
          freq: .020,
          spd: .031,
          col: 'rgba(5,90,155,0.64)',
          foam: 'rgba(190,240,255,0.20)'
        },
        {
          y: .78,
          amp: 8,
          freq: .025,
          spd: .038,
          col: 'rgba(8,110,175,0.60)',
          foam: 'rgba(210,248,255,0.18)'
        },
        {
          y: .82,
          amp: 6,
          freq: .030,
          spd: .046,
          col: 'rgba(12,130,195,0.56)',
          foam: 'rgba(230,252,255,0.16)'
        },
        {
          y: .86,
          amp: 4,
          freq: .036,
          spd: .055,
          col: 'rgba(15,150,215,0.52)',
          foam: 'rgba(248,255,255,0.14)'
        },
      ];

      /* Ship */
      function drawShip(sx, sy, sc, al) {
        cx.save();
        cx.translate(sx, sy);
        cx.scale(sc, sc);
        cx.globalAlpha = al;
        /* Hull */
        cx.beginPath();
        cx.moveTo(-85, 5);
        cx.lineTo(-95, 35);
        cx.quadraticCurveTo(0, 45, 95, 35);
        cx.lineTo(85, 5);
        cx.closePath();
        cx.fillStyle = '#0d0700';
        cx.fill();
        cx.strokeStyle = `rgba(245,200,66,0.45)`;
        cx.lineWidth = 1.5;
        cx.stroke();
        /* Gun ports */
        for (let i = -2; i <= 2; i++) {
          cx.fillStyle = 'rgba(245,200,66,0.2)';
          cx.fillRect(i * 25 - 4, 18, 8, 6);
        }
        /* Mast 1 */
        cx.beginPath();
        cx.moveTo(-18, 5);
        cx.lineTo(-18, -130);
        cx.strokeStyle = '#1a0f00';
        cx.lineWidth = 5;
        cx.stroke();
        /* Mast 2 */
        cx.beginPath();
        cx.moveTo(22, 5);
        cx.lineTo(22, -95);
        cx.stroke();
        /* Sail 1 */
        cx.beginPath();
        cx.moveTo(-18, -118);
        cx.quadraticCurveTo(22, -82, -18, -28);
        cx.closePath();
        cx.fillStyle = 'rgba(210,180,110,0.72)';
        cx.fill();
        cx.strokeStyle = 'rgba(160,120,50,0.4)';
        cx.lineWidth = 1;
        cx.stroke();
        /* Sail 2 */
        cx.beginPath();
        cx.moveTo(22, -84);
        cx.quadraticCurveTo(68, -55, 22, -14);
        cx.closePath();
        cx.fillStyle = 'rgba(195,165,95,0.68)';
        cx.fill();
        cx.stroke();
        /* Bowsprit */
        cx.beginPath();
        cx.moveTo(85, 5);
        cx.lineTo(145, -25);
        cx.strokeStyle = '#1a0f00';
        cx.lineWidth = 3;
        cx.stroke();
        /* Jolly Roger */
        cx.beginPath();
        cx.moveTo(-18, -130);
        cx.lineTo(-18, -108);
        cx.lineTo(-2, -119);
        cx.closePath();
        cx.fillStyle = 'rgba(240,240,240,0.88)';
        cx.fill();
        /* Skull text */
        cx.font = 'bold 11px serif';
        cx.fillStyle = '#111';
        cx.fillText('☠', -19, -114);
        cx.restore();
      }

      /* Fish */
      const fish = Array.from({
        length: 10
      }, () => ({
        x: rand(0, 1),
        y: rand(.62, .85),
        vx: rand(.0008, .0025),
        size: rand(7, 16),
        col: pick(['#f5c842', '#00b4d8', '#ff8c60', '#a8e6cf', '#ffd700', '#80deea']),
        ph: rand(0, Math.PI * 2),
      }));

      /* Floating coins / debris */
      const coins = Array.from({
        length: 14
      }, () => ({
        x: rand(0, 1),
        y: rand(.68, .88),
        size: rand(3, 7),
        col: pick(['#f5c842', '#e8a020', '#8B6914']),
        spd: rand(.0001, .00028),
        bob: rand(0, Math.PI * 2),
      }));

      /* Lightning */
      let lightningTimer = 0;

      function draw() {
        cx.clearRect(0, 0, W, H);
        T += .01;

        /* Deep ocean night sky */
        const sky = cx.createLinearGradient(0, 0, 0, H);
        sky.addColorStop(0, '#000610');
        sky.addColorStop(.18, '#001428');
        sky.addColorStop(.38, '#002050');
        sky.addColorStop(.58, '#003878');
        sky.addColorStop(.72, '#004c96');
        sky.addColorStop(1, '#002858');
        cx.fillStyle = sky;
        cx.fillRect(0, 0, W, H);

        /* Moon outer glow */
        const mx = moon.x * W,
          my = moon.y * H,
          mr = moon.r;
        for (let i = 5; i >= 1; i--) {
          const g = cx.createRadialGradient(mx, my, 0, mx, my, mr * 3.5);
          g.addColorStop(0, `rgba(255,248,180,${.055/i})`);
          g.addColorStop(1, 'transparent');
          cx.fillStyle = g;
          cx.beginPath();
          cx.arc(mx, my, mr * 3.5, 0, Math.PI * 2);
          cx.fill();
        }
        /* Moon body */
        const mg = cx.createRadialGradient(mx - mr * .3, my - mr * .28, mr * .08, mx, my, mr);
        mg.addColorStop(0, '#fffef0');
        mg.addColorStop(.45, '#fff4b0');
        mg.addColorStop(1, '#d4a830');
        cx.beginPath();
        cx.arc(mx, my, mr, 0, Math.PI * 2);
        cx.fillStyle = mg;
        cx.fill();
        /* Craters */
        [
          [-.28, -.22, .16],
          [.18, .08, .11],
          [-.08, .28, .08],
          [.30, -.15, .07]
        ].forEach(([dx, dy, cr]) => {
          cx.beginPath();
          cx.arc(mx + dx * mr, my + dy * mr, cr * mr, 0, Math.PI * 2);
          cx.fillStyle = 'rgba(180,140,30,0.32)';
          cx.fill();
        });
        /* Moon shimmer on water */
        const shimY = H * .64;
        for (let i = 0; i < 8; i++) {
          const rx = mx + (Math.sin(T * 1.8 + i * 0.7) * 35);
          const ryl = shimY + i * 14;
          const alpha = (.28 - .03 * i) * (0.6 + 0.4 * Math.sin(T * 2.2 + i));
          cx.fillStyle = `rgba(255,240,130,${alpha})`;
          cx.fillRect(rx - 2.5, ryl - 18, 5, 36);
        }

        /* Stars — bright & twinkling */
        stars.forEach(s => {
          const tw = .42 + .58 * Math.sin(T * s.sp + s.ph);
          cx.globalAlpha = .35 + .65 * tw;
          cx.fillStyle = s.col;
          cx.shadowColor = s.col;
          cx.shadowBlur = tw > 0.8 ? 6 : 0;
          cx.beginPath();
          cx.arc(s.x * W, s.y * H, s.r * (.65 + .35 * tw), 0, Math.PI * 2);
          cx.fill();
          cx.shadowBlur = 0;
        });
        cx.globalAlpha = 1;

        /* Clouds */
        clouds.forEach(cl => {
          cl.x += cl.spd;
          if (cl.x > 1.25) cl.x = -.25;
          cx.save();
          cx.globalAlpha = cl.alpha;
          cx.filter = 'blur(20px)';
          cx.fillStyle = '#6090b8';
          cx.beginPath();
          cx.ellipse(cl.x * W, cl.y * H, cl.w, cl.h, 0, 0, Math.PI * 2);
          cx.fill();
          cx.restore();
        });

        /* Distant ship silhouette */
        drawShip(W * .65, H * .60, .42, .52);

        /* Waves */
        waves.forEach((wv, wi) => {
          const baseY = wv.y * H;
          cx.beginPath();
          cx.moveTo(0, H);
          for (let x = 0; x <= W; x += 4) {
            const y = baseY +
              Math.sin(x * wv.freq + T * wv.spd * 60) * wv.amp +
              Math.cos(x * wv.freq * .55 + T * wv.spd * 42) * wv.amp * .38;
            cx.lineTo(x, y);
          }
          cx.lineTo(W, H);
          cx.closePath();
          cx.fillStyle = wv.col;
          cx.fill();
          /* Foam crests */
          cx.beginPath();
          for (let x = 0; x <= W; x += 4) {
            const y = baseY +
              Math.sin(x * wv.freq + T * wv.spd * 60) * wv.amp +
              Math.cos(x * wv.freq * .55 + T * wv.spd * 42) * wv.amp * .38;
            x === 0 ? cx.moveTo(x, y) : cx.lineTo(x, y);
          }
          cx.strokeStyle = wv.foam;
          cx.lineWidth = 1.5 + wi * .25;
          cx.globalAlpha = 0.55 + 0.45 * Math.sin(T + wi * .7);
          cx.stroke();
          cx.globalAlpha = 1;
        });

        /* Fish */
        fish.forEach(f => {
          f.x += f.vx;
          if (f.x > 1.08) f.x = -.04;
          const fy = f.y * H + Math.sin(T * 2.8 + f.ph) * 10;
          cx.save();
          cx.translate(f.x * W, fy);
          const al = 0.55 + 0.45 * Math.abs(Math.sin(T * 1.8 + f.ph));
          cx.globalAlpha = al;
          cx.fillStyle = f.col;
          cx.beginPath();
          cx.ellipse(0, 0, f.size, f.size * .42, 0, 0, Math.PI * 2);
          cx.fill();
          cx.beginPath();
          cx.moveTo(-f.size, 0);
          cx.lineTo(-f.size * 1.6, -f.size * .75);
          cx.lineTo(-f.size * 1.6, f.size * .75);
          cx.closePath();
          cx.fill();
          cx.restore();
        });

        /* Gold coins floating */
        coins.forEach(d => {
          d.x += d.spd;
          if (d.x > 1.06) d.x = -.02;
          const dy = d.y * H + Math.sin(T * 1.4 + d.bob) * 5;
          cx.globalAlpha = 0.72;
          cx.fillStyle = d.col;
          cx.shadowColor = d.col;
          cx.shadowBlur = 6;
          cx.beginPath();
          cx.arc(d.x * W, dy, d.size, 0, Math.PI * 2);
          cx.fill();
          cx.shadowBlur = 0;
          cx.globalAlpha = 1;
        });

        /* Occasional lightning */
        lightningTimer++;
        if (lightningTimer > 500 && Math.random() < .015) {
          lightningTimer = 0;
          cx.strokeStyle = 'rgba(255,255,200,0.92)';
          cx.lineWidth = 2.5;
          cx.shadowColor = 'rgba(255,255,180,0.9)';
          cx.shadowBlur = 18;
          const lx = rand(.2, .8) * W;
          cx.beginPath();
          cx.moveTo(lx, rand(.03, .15) * H);
          cx.lineTo(lx + rand(-25, 25), rand(.15, .28) * H);
          cx.lineTo(lx + rand(-12, 12), rand(.28, .45) * H);
          cx.globalAlpha = 0.9;
          cx.stroke();
          cx.shadowBlur = 0;
          cx.globalAlpha = 1;
        }

        requestAnimationFrame(draw);
      }
      draw();
    })();
  </script>
  @stack('scripts')
</body>

</html>