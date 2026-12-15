<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link rel="stylesheet" type="text/css" href="{{ asset('style.css') }}">
  <link rel="icon" href="{{ asset('great.png') }}" type="image/x-icon">
  <link rel="stylesheet" href="{{ asset('template') }}/dist/css/adminlte.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DynaPuff&display=swap" rel="stylesheet">

  @php
    // Isi dengan gambar pertama (disarankan .webp, lebar 1920px, di bawah 250 KB) agar langsung di-preload.
    // Biarkan null untuk tetap memakai gambar bawaan dari style.css (.bg-image).
    $firstSlide = null; // contoh: asset('images/bg-1.webp')

    // Musik latar Natal: taruh file MP3 di public/audio/christmas.mp3 (disarankan di bawah 3 MB).
    // Jika file tidak ditemukan, halaman memainkan melodi music-box bawaan.
    $musicFile = asset('audio/christmas.mp3');

    $alert = null;
    if ($errors->first('invalid')) {
      $alert = ['title' => 'Invalid username & password', 'text' => 'Make sure your input is correctly !!!'];
    } elseif ($errors->first('credentials')) {
      $alert = ['title' => 'Invalid credentials', 'text' => 'Make sure you login first !!!'];
    } elseif ($errors->first('username')) {
      $alert = ['title' => 'Username is required !!!', 'text' => ''];
    } elseif ($errors->first('password')) {
      $alert = ['title' => 'Password is required !!!', 'text' => ''];
    }
  @endphp
  @if ($firstSlide)
    <link rel="preload" as="image" href="{{ $firstSlide }}" fetchpriority="high">
  @endif
  <link rel="preload" as="image" href="{{ asset('images/logo-school.png') }}">

  <title>SIAMIK Great Crystal School</title>

  <style>
    :root {
      --red: #c8102e;
      --red-light: #e0243f;
      --green: #1b7a45;
      --green-deep: #0f5a37;
      --gold: #f4c542;
      --snow: #fffaf0;
      --night: #0b1d3a;
    }

    body {
      font-family: "DynaPuff", system-ui !important;
      font-weight: 400;
      font-style: normal;
      background-color: var(--night);
      overflow-x: hidden;
    }

    /* ================= CAROUSEL BACKGROUND (zoom in) ================= */
    .gc-bg, .gc-shade, .gc-orn { position: fixed; inset: 0; }
    .gc-bg { z-index: 0; overflow: hidden; background: var(--night); }

    .gc-bg .slide {
      position: absolute; inset: 0;
      height: 100% !important;
      background-size: cover !important;
      background-position: center !important;
      background-repeat: no-repeat !important;
      opacity: 0;
      transition: opacity 1.6s ease;
      will-change: transform, opacity;
    }
    .gc-bg .slide.active, .gc-bg .slide.leaving { animation: zoomIn 9s ease-out forwards; }
    .gc-bg .slide.active { opacity: 1; }
    .gc-bg.solo .slide.active { animation: zoomIn 14s ease-in-out infinite alternate; }

    @keyframes zoomIn {
      from { transform: scale(1); }
      to   { transform: scale(1.18); }
    }

    /* lapisan warna malam Natal: hijau-biru tua + cahaya emas & merah */
    .gc-shade {
      z-index: 1; pointer-events: none;
      background:
        radial-gradient(circle at 14% 22%, rgba(244, 197, 66, .2), transparent 38%),
        radial-gradient(circle at 86% 78%, rgba(200, 16, 46, .26), transparent 42%),
        linear-gradient(165deg, rgba(6, 32, 26, .86), rgba(11, 29, 58, .7) 55%, rgba(120, 12, 30, .45));
    }

    /* titik indikator carousel */
    .gc-dots {
      position: fixed; z-index: 5; left: 50%; bottom: 14px; transform: translateX(-50%);
      display: flex; gap: 8px; padding: 6px 10px; border-radius: 999px; background: rgba(11, 29, 58, .6);
    }
    .gc-dots:empty { display: none; }
    .gc-dots button {
      width: 10px; height: 10px; padding: 0; border: 0; border-radius: 999px;
      background: rgba(255, 255, 255, .6); cursor: pointer;
      transition: width .3s, background .3s;
    }
    .gc-dots button.on { width: 26px; background: var(--gold); }
    .gc-dots button:focus-visible { outline: 2px solid #fff; outline-offset: 2px; }

    /* ================= SALJU ================= */
    .gc-snow { position: fixed; inset: 0; z-index: 2; pointer-events: none; overflow: hidden; }

    .flake {
      position: absolute; top: -30px; left: var(--x, 50%);
      width: var(--s, 8px); height: var(--s, 8px); border-radius: 50%;
      background: radial-gradient(circle, #fff 0, rgba(255, 255, 255, .85) 45%, rgba(255, 255, 255, 0) 72%);
      filter: blur(var(--b, 0px));
      opacity: 0;
      animation: snowFall var(--t, 12s) linear var(--delay, 0s) infinite;
    }
    @keyframes snowFall {
      0%   { transform: translate(0, -5vh); opacity: 0; }
      8%   { opacity: var(--o, .9); }
      30%  { transform: translate(var(--dx), 30vh); }
      60%  { transform: translate(calc(var(--dx) * -1), 62vh); }
      100% { transform: translate(calc(var(--dx) * .5), 108vh); opacity: .15; }
    }

    /* salju di dalam kartu */
    .card-snow { position: absolute; inset: 0; border-radius: inherit; overflow: hidden; pointer-events: none; z-index: 0; }
    .card-snow .flake {
      top: -20px;
      background: radial-gradient(circle, #d7ecff 0, rgba(150, 205, 255, .75) 45%, rgba(150, 205, 255, 0) 72%);
      animation-name: cardSnow;
    }
    @keyframes cardSnow {
      0%   { transform: translate(0, 0); opacity: 0; }
      10%  { opacity: .85; }
      50%  { transform: translate(var(--dx), 340px); }
      100% { transform: translate(calc(var(--dx) * -1), 760px); opacity: 0; }
    }
    .card-login > :not(.card-snow) { position: relative; z-index: 1; }

    /* tumpukan salju di dasar layar */
    .gc-ground { position: fixed; left: 0; right: 0; bottom: 0; height: 92px; z-index: 2; pointer-events: none; filter: drop-shadow(0 -6px 14px rgba(180, 220, 255, .35)); }
    .gc-ground svg { display: block; width: 100%; height: 100%; }

    /* ================= LAMPU NATAL ================= */
    .lights {
      position: fixed; z-index: 4; top: 0; left: 0; right: 0; height: 46px;
      display: flex; justify-content: space-around; pointer-events: none;
      list-style: none; margin: 0; padding: 0;
    }
    .lights::before {
      content: ""; position: absolute; top: 7px; left: 0; right: 0; height: 3px; background: #0b231b;
    }
    .lights li {
      position: relative; width: 13px; height: 20px; margin-top: 9px;
      border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
      background: var(--c);
      box-shadow: 0 0 12px 3px var(--c);
      animation: bulb 1.8s ease-in-out var(--d, 0s) infinite alternate;
    }
    .lights li:nth-child(even) { margin-top: 15px; }
    .lights li::before {
      content: ""; position: absolute; top: -7px; left: 50%; width: 8px; height: 8px;
      transform: translateX(-50%); border-radius: 2px; background: #0b231b;
    }
    @keyframes bulb {
      from { filter: brightness(.5); box-shadow: 0 0 4px 1px var(--c); }
      to   { filter: brightness(1.3); box-shadow: 0 0 18px 6px var(--c); }
    }

    /* ================= KEMBANG API ================= */
    .fw {
      position: fixed; z-index: 1; pointer-events: none; width: 5px; height: 5px; border-radius: 50%;
      background: var(--c); box-shadow: 0 0 8px 2px var(--c);
      animation: fwOut var(--t) ease-out forwards;
    }
    @keyframes fwOut {
      0%   { transform: translate(0, 0) scale(1); opacity: 1; }
      70%  { opacity: 1; }
      100% { transform: translate(var(--dx), var(--dy)) scale(.3); opacity: 0; }
    }

    /* ================= ORNAMEN ================= */
    .gc-orn { z-index: 2; pointer-events: none; overflow: hidden; }

    .orn {
      position: absolute;
      width: var(--s, 90px);
      rotate: var(--r, 0deg);
      transform: translate(calc(var(--mx, 0) * var(--d, 14) * 1px), calc(var(--my, 0) * var(--d, 14) * 1px));
      transition: transform .3s ease-out;
      animation: ornPop .7s cubic-bezier(.2, 1.5, .4, 1) var(--pd, .3s) both;
    }
    .orn svg {
      display: block; width: 100%; height: auto; overflow: visible;
      filter: drop-shadow(0 8px 8px rgba(0, 0, 0, .35));
      animation: ornFloat var(--t, 6s) ease-in-out var(--delay, 0s) infinite;
    }
    .orn.still svg { animation: none; }
    .orn.glow svg { filter: drop-shadow(0 0 8px rgba(255, 210, 63, .85)); animation: twinkleO 2.4s ease-in-out var(--delay, 0s) infinite; }
    .orn.hang svg { transform-origin: 50% 0; animation: swing 3.6s ease-in-out var(--delay, 0s) infinite; }

    @keyframes ornPop   { from { opacity: 0; scale: .3; } to { opacity: 1; scale: 1; } }
    @keyframes ornFloat { 0%, 100% { transform: translateY(0) rotate(-3deg); } 50% { transform: translateY(-14px) rotate(3deg); } }
    @keyframes swing    { 0%, 100% { transform: rotate(-7deg); } 50% { transform: rotate(7deg); } }
    @keyframes twinkleO { 0%, 100% { transform: scale(.85); opacity: .7; } 50% { transform: scale(1.1); opacity: 1; } }

    /* ================= FORM ================= */
    .gc-stage {
      position: relative; z-index: 3;
      min-height: 100vh;
      display: flex; align-items: center; justify-content: center;
      padding: 56px 0 90px;
    }

    .card-login {
      position: relative;
      border: 5px solid transparent;
      border-radius: 24px;
      padding: 20px;
      /* bingkai bergaris permen natal */
      background:
        linear-gradient(var(--snow), var(--snow)) padding-box,
        repeating-linear-gradient(45deg, var(--red) 0 14px, #fff 14px 28px) border-box;
      box-shadow: 0 4px 8px rgba(0, 0, 0, .15), 0 24px 60px rgba(0, 0, 0, .45);
      animation: cardIn .7s cubic-bezier(.2, .9, .3, 1.1) both;
    }
    @keyframes cardIn { from { opacity: 0; transform: translateY(30px) scale(.97); } to { opacity: 1; transform: none; } }

    .card-login > .fest-banner {
      position: absolute; top: -24px; left: 50%; translate: -50% 0; z-index: 3;
      white-space: nowrap; padding: 7px 20px; border-radius: 999px;
      background: linear-gradient(var(--green), var(--green-deep));
      color: #ffe9a8; border: 3px solid var(--gold);
      font-size: .95rem; letter-spacing: .02em;
      box-shadow: 0 6px 14px rgba(0, 0, 0, .35);
    }
    .card-login > .img-fluid { margin-top: 10px; }
    .card-login .divider p { color: var(--green-deep) !important; }

    /* ================= HOVER / INTERAKSI FORM ================= */
    .card-login {
      transition: translate .4s cubic-bezier(.3, 1.5, .5, 1), scale .4s cubic-bezier(.3, 1.5, .5, 1), box-shadow .4s ease;
    }
    .card-login:hover {
      translate: 0 -6px;
      scale: 1.012;
      box-shadow: 0 4px 8px rgba(0, 0, 0, .15), 0 36px 70px rgba(0, 0, 0, .5), 0 0 46px rgba(244, 197, 66, .55);
    }

    .card-login .img-fluid { transition: transform .4s cubic-bezier(.3, 1.6, .5, 1); }
    .card-login .img-fluid:hover { animation: wiggle .7s ease; }
    @keyframes wiggle {
      0%, 100% { transform: rotate(0) scale(1); }
      25% { transform: rotate(-2deg) scale(1.03); }
      50% { transform: rotate(2deg) scale(1.03); }
      75% { transform: rotate(-1deg) scale(1.02); }
    }

    .card-login .form-label { display: inline-block; transition: transform .25s ease, color .25s ease; }
    .card-login .form-outline:focus-within .form-label { transform: translateX(6px); color: var(--red) !important; }

    .card-login .form-control {
      border: 2px solid #e3d5b3;
      transition: transform .25s cubic-bezier(.3, 1.6, .5, 1), box-shadow .25s ease, border-color .25s ease;
    }
    .card-login .form-control:hover {
      transform: translateY(-2px);
      border-color: var(--red);
      box-shadow: 0 8px 16px rgba(200, 16, 46, .18);
    }
    .card-login .form-control:focus {
      transform: translateY(-2px);
      border-color: var(--green);
      box-shadow: 0 0 0 .25rem rgba(27, 122, 69, .28), 0 8px 16px rgba(27, 122, 69, .22);
      animation: focusRing .6s ease-out;
    }
    @keyframes focusRing {
      from { box-shadow: 0 0 0 0 rgba(27, 122, 69, .75); }
      to   { box-shadow: 0 0 0 14px rgba(27, 122, 69, 0); }
    }

    .card-login .form-outline button { transition: transform .25s cubic-bezier(.3, 1.8, .5, 1); background: transparent; }
    .card-login .form-outline button:hover { transform: scale(1.25) rotate(-10deg); }

    .card-login .form-check-input { transition: transform .2s cubic-bezier(.3, 1.8, .5, 1); cursor: pointer; accent-color: var(--green); }
    .card-login .form-check:hover .form-check-input { transform: scale(1.2); }
    .card-login .form-check-label { cursor: pointer; }

    .card-login .btn-warning {
      position: relative; overflow: hidden;
      background-color: var(--red); border-color: #9e0b23; color: #fff;
      text-shadow: 0 1px 2px rgba(0, 0, 0, .25);
      transition: transform .25s cubic-bezier(.3, 1.8, .5, 1), box-shadow .25s ease, background-color .2s;
    }
    .card-login .btn-warning:hover {
      background-color: var(--red-light); border-color: #9e0b23; color: #fff;
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 10px 22px rgba(200, 16, 46, .5);
    }
    .card-login .btn-warning:focus { background-color: var(--red); color: #fff; box-shadow: 0 0 0 .25rem rgba(200, 16, 46, .35); }
    .card-login .btn-warning:not(:disabled):not(.disabled):active {
      background-color: #a50d25; border-color: #7e0a1c; color: #fff;
      transform: translateY(1px) scale(.97); box-shadow: 0 2px 6px rgba(200, 16, 46, .5);
    }
    .card-login .btn-warning::after {
      content: ""; position: absolute; top: 0; left: -70%; width: 50%; height: 100%;
      background: linear-gradient(100deg, transparent, rgba(255, 233, 168, .75), transparent);
      transform: skewX(-20deg); pointer-events: none;
    }
    .card-login .btn-warning:hover::after { animation: shine .8s ease; }
    @keyframes shine { to { left: 130%; } }

    .ripple {
      position: absolute; border-radius: 50%; background: rgba(255, 233, 168, .7);
      transform: scale(0); pointer-events: none; animation: ripple .6s ease-out forwards;
    }
    @keyframes ripple { to { transform: scale(4); opacity: 0; } }

    /* konfeti saat hover / klik tombol */
    .burst {
      position: fixed; z-index: 9; pointer-events: none;
      width: var(--s); height: calc(var(--s) * .6); border-radius: 2px; background: var(--c);
      animation: burstUp var(--t) ease-out forwards;
    }
    @keyframes burstUp {
      from { transform: translate(0, 0) rotate(0) scale(.6); opacity: 1; }
      to   { transform: translate(var(--dx), var(--dy)) rotate(var(--rot)) scale(1.1); opacity: 0; }
    }

    /* ================= MUSIK ================= */
    .music-btn {
      position: fixed; z-index: 6; left: 16px; bottom: 16px; width: 52px; height: 52px;
      display: grid; place-items: center; padding: 0; border-radius: 50%;
      border: 3px solid var(--gold); color: #ffe9a8; cursor: pointer;
      background: linear-gradient(var(--green), var(--green-deep));
      box-shadow: 0 6px 16px rgba(0, 0, 0, .4);
      transition: transform .25s cubic-bezier(.3, 1.8, .5, 1);
    }
    .music-btn:hover { transform: scale(1.1) rotate(-6deg); }
    .music-btn:focus-visible { outline: 3px solid #fff; outline-offset: 3px; }
    .music-btn svg { width: 26px; height: 26px; }
    .music-btn .slash { display: none; }
    .music-btn:not(.on) .slash { display: block; }
    .music-btn.on { animation: musicPulse 1.8s ease-out infinite; }
    .music-btn.on .note { animation: noteBounce .9s ease-in-out infinite alternate; transform-box: fill-box; transform-origin: center; }
    @keyframes musicPulse {
      0%   { box-shadow: 0 6px 16px rgba(0, 0, 0, .4), 0 0 0 0 rgba(244, 197, 66, .6); }
      100% { box-shadow: 0 6px 16px rgba(0, 0, 0, .4), 0 0 0 16px rgba(244, 197, 66, 0); }
    }
    @keyframes noteBounce {
      from { transform: translateY(1.5px) rotate(-5deg); }
      to   { transform: translateY(-1.5px) rotate(5deg); }
    }
    .music-hint {
      position: fixed; z-index: 6; left: 78px; bottom: 26px; max-width: calc(100vw - 100px);
      padding: 7px 14px; border-radius: 14px; border: 2px solid var(--gold);
      background: var(--snow); color: var(--green-deep); font-size: .82rem;
      box-shadow: 0 6px 16px rgba(0, 0, 0, .35);
      opacity: 0; transform: translateX(-8px); pointer-events: none;
      transition: opacity .35s ease, transform .35s ease;
    }
    .music-hint.show { opacity: 1; transform: none; animation: hintNudge 1.6s ease-in-out infinite; }
    @keyframes hintNudge { 0%, 100% { translate: 0 0; } 50% { translate: 4px 0; } }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 991px) {
      .md-hide { display: none; }
    }
    @media (max-width: 575px) {
      .orn { --s: 52px !important; }
      .card-login > .fest-banner { font-size: .78rem; padding: 5px 12px; top: -20px; }
      .gc-ground { height: 60px; }
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { animation: none !important; transition-duration: .01ms !important; }
      .gc-bg .slide.active { opacity: 1; }
    }

    .rounded-swal { border-radius: 24px !important; }
  </style>
</head>

<body>

  {{-- ===== Carousel background. Slide pertama memakai gambar bawaan dari style.css (.bg-image) ===== --}}
  @php
    // Tambahkan gambar lain di sini (taruh di public/images). Gambar yang tidak ditemukan otomatis dilewati.
    $slides = [
      asset('images/bg-2.jpg'),
      asset('images/bg-3.jpg'),
      asset('images/bg-4.jpg'),
    ];
  @endphp
  <div class="gc-bg" id="slides" data-slides="{{ json_encode($slides) }}" aria-hidden="true">
    <div class="slide active {{ $firstSlide ? '' : 'bg-image' }}"@if ($firstSlide) style="background-image:url('{{ $firstSlide }}')" @endif></div>
  </div>
  <div class="gc-shade"></div>
  <div class="gc-dots" id="dots" role="group" aria-label="Background slides"></div>

  {{-- Salju --}}
  <div class="gc-snow" id="snow" aria-hidden="true"></div>

  {{-- ===== Ornamen Natal & Tahun Baru ===== --}}
  <div class="gc-orn" id="orn" aria-hidden="true">

    {{-- Topi Santa --}}
    <div class="orn" style="left:6%; top:13%; --s:clamp(70px,8vw,120px); --r:-14deg; --d:22; --t:6.5s; --pd:.3s;">
      <svg viewBox="0 0 80 80"><g stroke="#3a0a12" stroke-width="3" stroke-linejoin="round" stroke-linecap="round">
        <path d="M12 58 C16 24 40 12 62 26 C68 30 70 36 70 44 L68 58 Z" fill="#d7263d"/>
        <rect x="6" y="54" width="64" height="17" rx="8.5" fill="#fff"/>
        <circle cx="70" cy="44" r="8.5" fill="#fff"/></g></svg>
    </div>

    {{-- Pohon Natal --}}
    <div class="orn still" style="left:2.5%; bottom:4%; --s:clamp(86px,10vw,150px); --r:0deg; --d:12; --pd:.45s;">
      <svg viewBox="0 0 80 100"><g stroke="#0b2a1f" stroke-width="3" stroke-linejoin="round" stroke-linecap="round">
        <rect x="34" y="82" width="12" height="14" rx="2" fill="#8b5a2b"/>
        <path d="M40 44 L68 82 H12 Z" fill="#1b7a45"/>
        <path d="M40 26 L62 58 H18 Z" fill="#23a05a"/>
        <path d="M40 10 L56 36 H24 Z" fill="#2cbc6a"/>
        <polygon points="40,-2 43.5,4.5 51,5.5 45.5,10.5 47,18 40,14 33,18 34.5,10.5 29,5.5 36.5,4.5" fill="#ffd23f"/>
        <circle cx="34" cy="50" r="4" fill="#d7263d"/><circle cx="50" cy="64" r="4" fill="#ffd23f"/>
        <circle cx="26" cy="74" r="4" fill="#ffd23f"/><circle cx="56" cy="76" r="4" fill="#d7263d"/>
        <circle cx="42" cy="34" r="3.5" fill="#d7263d"/><circle cx="38" cy="22" r="3" fill="#ffd23f"/></g></svg>
    </div>

    {{-- Kado --}}
    <div class="orn still md-hide" style="left:15%; bottom:3%; --s:clamp(60px,6.5vw,100px); --r:-4deg; --d:-14; --pd:.6s;">
      <svg viewBox="0 0 80 80"><g stroke="#3a0a12" stroke-width="3" stroke-linejoin="round" stroke-linecap="round">
        <rect x="12" y="38" width="56" height="34" rx="4" fill="#c8102e"/>
        <rect x="8" y="28" width="64" height="14" rx="4" fill="#e0243f"/>
        <rect x="34" y="28" width="12" height="44" fill="#ffd23f"/>
        <path d="M40 28 C28 8 14 14 22 24 C26 29 36 28 40 28 Z" fill="#ffd23f"/>
        <path d="M40 28 C52 8 66 14 58 24 C54 29 44 28 40 28 Z" fill="#ffd23f"/>
        <circle cx="40" cy="28" r="4.5" fill="#f4c542"/></g></svg>
    </div>

    {{-- Tongkat permen --}}
    <div class="orn md-hide" style="left:4%; top:46%; --s:clamp(48px,5.4vw,82px); --r:14deg; --d:16; --t:5.5s; --delay:-1s; --pd:.7s;">
      <svg viewBox="0 0 80 90"><g fill="none">
        <path d="M54 80 V32 C54 12 28 12 28 32" stroke="#3a0a12" stroke-width="17" stroke-linecap="round"/>
        <path d="M54 80 V32 C54 12 28 12 28 32" stroke="#fff" stroke-width="11" stroke-linecap="round"/>
        <path d="M54 80 V32 C54 12 28 12 28 32" stroke="#d7263d" stroke-width="11" stroke-dasharray="7 9"/></g></svg>
    </div>

    {{-- Bola gantung merah --}}
    <div class="orn hang" style="left:19%; top:10px; --s:clamp(40px,4.4vw,64px); --r:0deg; --d:8; --delay:-.5s; --pd:.8s;">
      <svg viewBox="0 0 60 120"><g stroke="#3a0a12" stroke-width="3" stroke-linejoin="round" stroke-linecap="round">
        <path d="M30 0 V36" stroke="#f4c542" stroke-width="2.5"/>
        <rect x="23" y="34" width="14" height="10" rx="3" fill="#f4c542"/>
        <circle cx="30" cy="76" r="30" fill="#c8102e"/>
        <path d="M6 70 Q30 92 54 70" fill="none" stroke="#f4c542" stroke-width="4"/>
        <path d="M14 58 Q18 46 28 44" fill="none" stroke="#fff" stroke-width="4" opacity=".8"/></g></svg>
    </div>

    {{-- Bola gantung emas --}}
    <div class="orn hang" style="right:22%; top:10px; --s:clamp(34px,3.8vw,56px); --r:0deg; --d:-8; --delay:-1.6s; --pd:.9s;">
      <svg viewBox="0 0 60 120"><g stroke="#3a2a05" stroke-width="3" stroke-linejoin="round" stroke-linecap="round">
        <path d="M30 0 V36" stroke="#f4c542" stroke-width="2.5"/>
        <rect x="23" y="34" width="14" height="10" rx="3" fill="#c8102e"/>
        <circle cx="30" cy="76" r="30" fill="#f4c542"/>
        <path d="M6 70 Q30 92 54 70" fill="none" stroke="#c8102e" stroke-width="4"/>
        <path d="M14 58 Q18 46 28 44" fill="none" stroke="#fff" stroke-width="4" opacity=".85"/></g></svg>
    </div>

    {{-- Lonceng --}}
    <div class="orn" style="right:6%; top:13%; --s:clamp(64px,7vw,108px); --r:14deg; --d:-22; --t:6s; --delay:-3s; --pd:.35s;">
      <svg viewBox="0 0 80 80"><g stroke="#4a3200" stroke-width="3" stroke-linejoin="round" stroke-linecap="round">
        <path d="M40 12 L24 2 L26 18 Z" fill="#d7263d" stroke="#3a0a12"/>
        <path d="M40 12 L56 2 L54 18 Z" fill="#d7263d" stroke="#3a0a12"/>
        <path d="M40 12 C28 12 22 24 22 38 C22 50 16 56 12 62 H68 C64 56 58 50 58 38 C58 24 52 12 40 12 Z" fill="#ffc933"/>
        <rect x="10" y="60" width="60" height="9" rx="4.5" fill="#f4b400"/>
        <circle cx="40" cy="74" r="5.5" fill="#b8860b"/></g></svg>
    </div>

    {{-- Kepingan salju --}}
    <div class="orn md-hide" style="right:4.5%; top:45%; --s:clamp(54px,6vw,90px); --r:10deg; --d:-16; --t:7s; --delay:-2s; --pd:.7s;">
      <svg viewBox="0 0 80 80"><g stroke="#eaf6ff" stroke-width="4" stroke-linecap="round" fill="none">
        <path d="M40 6 V74 M40 20 L31 11 M40 20 L49 11 M40 60 L31 69 M40 60 L49 69"/>
        <path d="M40 6 V74 M40 20 L31 11 M40 20 L49 11 M40 60 L31 69 M40 60 L49 69" transform="rotate(60 40 40)"/>
        <path d="M40 6 V74 M40 20 L31 11 M40 20 L49 11 M40 60 L31 69 M40 60 L49 69" transform="rotate(120 40 40)"/></g></svg>
    </div>

    {{-- Papan tahun baru --}}
    <div class="orn md-hide" style="right:9%; bottom:9%; --s:clamp(84px,9.5vw,140px); --r:-6deg; --d:14; --t:6.4s; --delay:-1s; --pd:.55s;">
      <svg viewBox="0 0 130 64"><g stroke="#f4c542" stroke-width="4">
        <rect x="3" y="3" width="124" height="58" rx="16" fill="#0b1d3a"/></g>
        <text x="65" y="45" text-anchor="middle" font-family="DynaPuff, sans-serif" font-size="38" fill="#f4c542">2027</text>
        <circle cx="16" cy="16" r="2.5" fill="#fff"/><circle cx="114" cy="48" r="2.5" fill="#fff"/><circle cx="108" cy="14" r="2" fill="#3ad1c6"/></svg>
    </div>

    {{-- Kembang api --}}
    <div class="orn glow md-hide" style="right:18%; top:25%; --s:clamp(46px,5vw,76px); --r:0deg; --d:20; --delay:-.4s; --pd:1s;">
      <svg viewBox="0 0 80 80"><g stroke-width="4.5" stroke-linecap="round" fill="none">
        <path d="M40 6 V22" stroke="#f4c542"/><path d="M40 58 V74" stroke="#f4c542"/>
        <path d="M6 40 H22" stroke="#ff5a5f"/><path d="M58 40 H74" stroke="#ff5a5f"/>
        <path d="M16 16 L27 27" stroke="#3ad1c6"/><path d="M64 64 L53 53" stroke="#3ad1c6"/>
        <path d="M64 16 L53 27" stroke="#fff"/><path d="M16 64 L27 53" stroke="#fff"/></g>
        <circle cx="40" cy="40" r="5" fill="#f4c542"/></svg>
    </div>

    <div class="orn glow md-hide" style="left:26%; top:24%; --s:clamp(34px,3.6vw,56px); --r:0deg; --d:-22; --delay:-1.2s; --pd:1.1s;">
      <svg viewBox="0 0 80 80"><g stroke-width="4.5" stroke-linecap="round" fill="none">
        <path d="M40 6 V22" stroke="#ff5a5f"/><path d="M40 58 V74" stroke="#ff5a5f"/>
        <path d="M6 40 H22" stroke="#f4c542"/><path d="M58 40 H74" stroke="#f4c542"/>
        <path d="M16 16 L27 27" stroke="#fff"/><path d="M64 64 L53 53" stroke="#fff"/>
        <path d="M64 16 L53 27" stroke="#3ad1c6"/><path d="M16 64 L27 53" stroke="#3ad1c6"/></g>
        <circle cx="40" cy="40" r="5" fill="#fff"/></svg>
    </div>

    {{-- Holly --}}
    <div class="orn still md-hide" style="right:25%; bottom:4%; --s:clamp(50px,5.4vw,84px); --r:6deg; --d:12; --pd:.95s;">
      <svg viewBox="0 0 80 60"><g stroke="#0b2a1f" stroke-width="3" stroke-linejoin="round">
        <path d="M40 34 C28 12 8 14 6 30 C16 26 24 36 40 34 Z" fill="#1b7a45"/>
        <path d="M40 34 C52 12 72 14 74 30 C64 26 56 36 40 34 Z" fill="#23a05a"/>
        <circle cx="33" cy="40" r="6.5" fill="#d7263d" stroke="#3a0a12"/><circle cx="47" cy="40" r="6.5" fill="#d7263d" stroke="#3a0a12"/>
        <circle cx="40" cy="48" r="6.5" fill="#d7263d" stroke="#3a0a12"/></g></svg>
    </div>

    {{-- Bintang emas --}}
    <div class="orn" style="left:12%; top:34%; --s:clamp(28px,3vw,46px); --r:10deg; --d:-26; --t:4.5s; --pd:1s;">
      <svg viewBox="0 0 80 80"><polygon points="40,8 49,30 73,31 54,46 61,70 40,56 19,70 26,46 7,31 31,30" fill="#ffd23f" stroke="#4a3200" stroke-width="3.5" stroke-linejoin="round"/></svg>
    </div>
    <div class="orn" style="right:13%; top:38%; --s:clamp(26px,2.8vw,42px); --r:-12deg; --d:24; --t:4.8s; --delay:-1s; --pd:1.15s;">
      <svg viewBox="0 0 80 80"><polygon points="40,8 49,30 73,31 54,46 61,70 40,56 19,70 26,46 7,31 31,30" fill="#ffe08a" stroke="#4a3200" stroke-width="3.5" stroke-linejoin="round"/></svg>
    </div>
  </div>

  {{-- Tumpukan salju di dasar --}}
  <div class="gc-ground" aria-hidden="true">
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
      <path d="M0 60 C120 30 240 80 380 56 C520 32 640 84 800 58 C960 32 1100 82 1240 54 C1340 36 1400 52 1440 46 V120 H0 Z" fill="#cfe6ff"/>
      <path d="M0 84 C140 60 260 100 420 80 C580 60 700 104 880 82 C1040 62 1180 100 1320 78 C1390 68 1420 76 1440 74 V120 H0 Z" fill="#fff"/>
    </svg>
  </div>

  {{-- Lampu natal di atas layar --}}
  <ul class="lights" id="lights" aria-hidden="true"></ul>

  {{-- Musik latar Natal --}}
  {{-- <audio id="bgm" src="{{ $musicFile }}" loop preload="auto"></audio>
  <button type="button" class="music-btn" id="music-btn" aria-pressed="false" aria-label="Play Christmas music" title="Christmas music">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <g class="note"><path d="M9 18V5l11-2v13"/><circle cx="6" cy="18" r="3" fill="currentColor"/><circle cx="17" cy="16" r="3" fill="currentColor"/></g>
      <path class="slash" d="M3 3l18 18" stroke="#ff8a8a" stroke-width="2.6"/>
    </svg>
  </button>
  <div class="music-hint" id="music-hint" role="status">Tap anywhere to play Christmas music</div> --}}

  {{-- ===== Form login (tengah layar) ===== --}}
  <section id="desktop" class="gc-stage">
    <div class="container-fluid justify-content-center align-items-center">
      <div class="row d-flex justify-content-center align-items-center">
        <div class="col-11 col-md-8 col-lg-4 col-xl-5 card-login">
          <div class="card-snow" id="card-snow" aria-hidden="true"></div>
          <div class="fest-banner">Merry Christmas &amp; Happy New Year</div>

          <img fetchpriority="high" decoding="async" src="{{ asset('/images') }}/logo-school.png" class="img-fluid" alt="Great Crystal School and Course Center">
          <form method="POST" action="{{ route('actionLogin') }}">
            @csrf
            <div class="divider d-flex align-items-center">
              <p class="text-center text-dark mx-3 mb-0 text-bold text-lg">Academic System Information</p>
            </div>

            <!-- Username input -->
            <div class="form-outline">
              <label class="form-label text-dark" for="username-desktop">Username</label>
              <input type="text" id="username-desktop" class="form-control form-control-lg" style="border-radius: 12px;"
                placeholder="Enter username" name="username" autocomplete="off" value="{{ old('username') }}"/>
            </div>

            <!-- Password input -->
            <div class="form-outline position-relative">
              <label class="form-label text-dark" for="password-desktop">Password</label>
              <input type="password" id="password-desktop" class="form-control form-control-lg" style="border-radius: 12px;"
                placeholder="Enter password" name="password" autocomplete="off" value="{{ old('password') }}" />

              <button type="button" class="position-absolute"
                style="top: 34px; right: 10px; border: none;"
                onclick="togglePassword('password-desktop', this)">
                🔓
              </button>
            </div>

            <div class="d-flex justify-content-between align-items-center">
              <!-- Checkbox -->
              <div class="form-check my-2">
                <input class="form-check-input me-2" type="checkbox" value="" id="remember-desktop" />
                <label class="form-check-label text-dark" for="remember-desktop">
                  Remember me
                </label>
              </div>
            </div>

            <div class="text-center text-lg-start mt-2">
              <button type="submit" id="login-btn" class="btn btn-warning w-100" style="padding-left: 2.5rem; padding-right: 2.5rem;">Login</button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </section>

  @if ($alert || session('success.update.password'))
    <link rel="stylesheet" href="{{ asset('template') }}/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <script src="{{ asset('template') }}/plugins/sweetalert2/sweetalert2.min.js"></script>
  @endif

  <script>
    function togglePassword(inputId, btn) {
      const input = document.getElementById(inputId);
      if (input.type === "password") {
        input.type = "text";
        btn.innerHTML = "🔐";
      } else {
        input.type = "password";
        btn.innerHTML = "🔓";
      }
    }
  </script>

  <script>
    // ===== Carousel background: fade + zoom in =====
    (function () {
      var stage = document.getElementById('slides');
      var dotsBox = document.getElementById('dots');
      var INTERVAL = 6000;
      var origins = ['50% 50%', '30% 40%', '70% 60%', '40% 70%', '65% 35%'];
      var els = [stage.querySelector('.slide')];
      var idx = 0, timer = null;
      var urls = [];
      try { urls = JSON.parse(stage.getAttribute('data-slides') || '[]'); } catch (e) {}

      els[0].style.transformOrigin = origins[0];
      els[0].classList.add('active');

      function buildDots() {
        dotsBox.innerHTML = '';
        if (els.length < 2) return;
        els.forEach(function (_, i) {
          var b = document.createElement('button');
          b.type = 'button';
          b.setAttribute('aria-label', 'Show background ' + (i + 1));
          if (i === idx) b.className = 'on';
          b.addEventListener('click', function () { show(i); restart(); });
          dotsBox.appendChild(b);
        });
      }

      function show(n) {
        if (n === idx || !els[n]) return;
        var prev = els[idx], next = els[n];
        prev.classList.remove('active');
        prev.classList.add('leaving');
        setTimeout(function () { prev.classList.remove('leaving'); }, 1800);
        next.classList.remove('leaving');
        void next.offsetWidth; // restart animasi zoom
        next.classList.add('active');
        idx = n;
        Array.prototype.forEach.call(dotsBox.children, function (d, i) {
          d.className = i === idx ? 'on' : '';
        });
      }

      function next() { show((idx + 1) % els.length); }
      function start() { if (els.length > 1 && !timer) timer = setInterval(next, INTERVAL); }
      function stop() { clearInterval(timer); timer = null; }
      function restart() { stop(); start(); }

      document.addEventListener('visibilitychange', function () { document.hidden ? stop() : start(); });

      // Muat gambar tambahan SETELAH halaman & gambar pertama selesai, satu per satu,
      // dan di-decode dulu supaya saat tampil tidak patah-patah.
      function addSlide(u) {
        var d = document.createElement('div');
        d.className = 'slide';
        d.style.backgroundImage = "url('" + u + "')";
        d.style.transformOrigin = origins[els.length % origins.length];
        stage.appendChild(d);
        els.push(d);
        buildDots();
        if (els.length === 2) start();
      }

      function loadNext(i) {
        if (i >= urls.length) {
          if (els.length < 2) stage.classList.add('solo');
          return;
        }
        var im = new Image();
        im.decoding = 'async';
        im.onload = function () {
          var ready = im.decode ? im.decode() : Promise.resolve();
          ready.catch(function () {}).then(function () { addSlide(urls[i]); loadNext(i + 1); });
        };
        im.onerror = function () { loadNext(i + 1); };
        im.src = urls[i];
      }

      function begin() {
        var run = function () { loadNext(0); };
        if (window.requestIdleCallback) { requestIdleCallback(run, { timeout: 1500 }); } else { setTimeout(run, 300); }
      }
      if (document.readyState === 'complete') { begin(); } else { window.addEventListener('load', begin); }
    })();

    // ===== Ornamen bergeser halus mengikuti kursor =====
    (function () {
      var orn = document.getElementById('orn');
      document.addEventListener('mousemove', function (e) {
        orn.style.setProperty('--mx', ((e.clientX / window.innerWidth) - .5) * 2);
        orn.style.setProperty('--my', ((e.clientY / window.innerHeight) - .5) * 2);
      });
    })();

    // ===== Lampu natal, salju, kembang api, konfeti =====
    (function () {
      var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var COLORS = ['#c8102e', '#1b7a45', '#f4c542', '#ffffff', '#3ad1c6'];
      function rnd(a, b) { return a + Math.random() * (b - a); }
      function pick(a) { return a[Math.floor(Math.random() * a.length)]; }

      // Lampu
      var lights = document.getElementById('lights');
      var bulbColors = ['#ff3b4e', '#ffd23f', '#3ddc84', '#4aa8ff'];
      var n = Math.max(10, Math.ceil(window.innerWidth / 56));
      for (var i = 0; i < n; i++) {
        var li = document.createElement('li');
        li.style.setProperty('--c', bulbColors[i % bulbColors.length]);
        li.style.setProperty('--d', (i % 5) * .35 + 's');
        lights.appendChild(li);
      }

      // Salju
      function snow(box, count, o) {
        for (var i = 0; i < count; i++) {
          var s = rnd(o.s0, o.s1), t = rnd(o.t0, o.t1);
          var f = document.createElement('span');
          f.className = 'flake';
          f.style.setProperty('--x', rnd(0, 100) + '%');
          f.style.setProperty('--s', s + 'px');
          f.style.setProperty('--t', t + 's');
          f.style.setProperty('--delay', (-rnd(0, t)) + 's');
          f.style.setProperty('--dx', rnd(-45, 45) + 'px');
          f.style.setProperty('--o', rnd(.55, 1));
          f.style.setProperty('--b', (s > 11 ? 1.5 : 0) + 'px');
          box.appendChild(f);
        }
      }
      if (!reduce) {
        snow(document.getElementById('snow'), window.innerWidth < 576 ? 26 : 56, { s0: 4, s1: 14, t0: 9, t1: 18 });
        snow(document.getElementById('card-snow'), 14, { s0: 5, s1: 11, t0: 8, t1: 14 });
      }

      // Kembang api tahun baru
      function firework() {
        if (reduce || document.hidden) return;
        var cx = rnd(8, 92) / 100 * window.innerWidth;
        var cy = rnd(14, 46) / 100 * window.innerHeight;
        var c1 = pick(COLORS), c2 = pick(COLORS);
        var count = 18;
        for (var i = 0; i < count; i++) {
          var a = (i / count) * Math.PI * 2;
          var dist = rnd(70, 130);
          var p = document.createElement('span');
          p.className = 'fw';
          p.style.left = cx + 'px';
          p.style.top = cy + 'px';
          p.style.setProperty('--c', i % 2 ? c1 : c2);
          p.style.setProperty('--dx', Math.cos(a) * dist + 'px');
          p.style.setProperty('--dy', Math.sin(a) * dist + 30 + 'px');
          p.style.setProperty('--t', rnd(1.2, 1.9) + 's');
          document.body.appendChild(p);
          setTimeout(function (x) { x.remove(); }, 2000, p);
        }
      }
      if (!reduce) {
        setTimeout(firework, 1200);
        setInterval(firework, 3400);
      }

      // Konfeti dari tombol / input
      function burst(el, count) {
        if (reduce) return;
        var r = el.getBoundingClientRect();
        for (var i = 0; i < count; i++) {
          var b = document.createElement('span');
          b.className = 'burst';
          b.style.left = (r.left + rnd(0, r.width)) + 'px';
          b.style.top = (r.top + rnd(0, r.height * .6)) + 'px';
          b.style.setProperty('--s', rnd(7, 15) + 'px');
          b.style.setProperty('--c', pick(COLORS));
          b.style.setProperty('--dx', rnd(-60, 60) + 'px');
          b.style.setProperty('--dy', (-rnd(60, 160)) + 'px');
          b.style.setProperty('--rot', rnd(-360, 360) + 'deg');
          b.style.setProperty('--t', rnd(.9, 1.6) + 's');
          document.body.appendChild(b);
          setTimeout(function (x) { x.remove(); }, 1700, b);
        }
      }

      var btn = document.getElementById('login-btn');
      btn.addEventListener('mouseenter', function () { burst(btn, 8); });
      btn.addEventListener('click', function (e) {
        var r = btn.getBoundingClientRect();
        var d = Math.max(r.width, r.height);
        var x = e.detail === 0 ? r.width / 2 : e.clientX - r.left;
        var y = e.detail === 0 ? r.height / 2 : e.clientY - r.top;
        var rip = document.createElement('span');
        rip.className = 'ripple';
        rip.style.width = rip.style.height = d + 'px';
        rip.style.left = (x - d / 2) + 'px';
        rip.style.top = (y - d / 2) + 'px';
        btn.appendChild(rip);
        setTimeout(function () { rip.remove(); }, 650);
        burst(btn, 16);
      });

      ['username-desktop', 'password-desktop'].forEach(function (id) {
        var el = document.getElementById(id);
        el.addEventListener('focus', function () { burst(el, 5); });
      });
    })();
  </script>

  <script>
    // ===== Musik Natal: autoplay + tombol mute, fallback melodi music-box =====
    (function () {
      var audio = document.getElementById('bgm');
      var btn = document.getElementById('music-btn');
      var hint = document.getElementById('music-hint');
      var TARGET = 0.35, KEY = 'gc_music';
      var mode = 'file';        // 'file' = MP3, 'synth' = melodi bawaan
      var playing = false, wantOn = true, busy = false, resumeAfterHide = false, fadeTimer = null;

      try { if (localStorage.getItem(KEY) === 'off') wantOn = false; } catch (e) {}
      function store(v) { try { localStorage.setItem(KEY, v); } catch (e) {} }

      function ui() {
        btn.classList.toggle('on', playing);
        btn.setAttribute('aria-pressed', playing ? 'true' : 'false');
        btn.setAttribute('aria-label', playing ? 'Mute Christmas music' : 'Play Christmas music');
        btn.title = playing ? 'Mute music' : 'Play Christmas music';
      }
      function showHint(on) { hint.classList.toggle('show', on); }

      // ---------- Melodi music-box (Jingle Bells, domain publik) ----------
      var NOTE = { C: 523.25, D: 587.33, E: 659.25, F: 698.46, G: 783.99 };
      var A = [['E',1],['E',1],['E',2],['E',1],['E',1],['E',2],['E',1],['G',1],['C',1.5],['D',.5],['E',4]];
      var B = [['F',1],['F',1],['F',1.5],['F',.5],['F',1],['E',1],['E',1],['E',.5],['E',.5]];
      var SONG = [].concat(A, B, [['E',1],['D',1],['D',1],['E',1],['D',2],['G',2]],
                           A, B, [['G',1],['G',1],['F',1],['D',1],['C',4],[null,2]]);
      var BEAT = 60 / 132;

      function impulse(ctx) {
        var len = Math.floor(ctx.sampleRate * 1.6), buf = ctx.createBuffer(2, len, ctx.sampleRate);
        for (var c = 0; c < 2; c++) {
          var d = buf.getChannelData(c);
          for (var i = 0; i < len; i++) d[i] = (Math.random() * 2 - 1) * Math.pow(1 - i / len, 2.5);
        }
        return buf;
      }
      function tone(ctx, dest, f, t, len) {
        [[1, .5], [2, .22], [3, .08]].forEach(function (h) {
          var o = ctx.createOscillator(), g = ctx.createGain();
          o.type = 'sine'; o.frequency.value = f * h[0];
          g.gain.setValueAtTime(0, t);
          g.gain.linearRampToValueAtTime(h[1], t + .006);
          g.gain.exponentialRampToValueAtTime(.0001, t + len);
          o.connect(g); g.connect(dest);
          o.start(t); o.stop(t + len + .05);
        });
      }

      var synth = {
        ctx: null, master: null, timer: null, nextStart: 0,
        init: function () {
          if (this.ctx) return true;
          var AC = window.AudioContext || window.webkitAudioContext;
          if (!AC) return false;
          var ctx = this.ctx = new AC();
          var master = this.master = ctx.createGain(); master.gain.value = 0;
          var wet = ctx.createGain(); wet.gain.value = .35;
          var conv = ctx.createConvolver(); conv.buffer = impulse(ctx);
          master.connect(ctx.destination); master.connect(conv); conv.connect(wet); wet.connect(ctx.destination);
          return true;
        },
        schedule: function (t0) {
          var t = t0, self = this;
          SONG.forEach(function (n) {
            var dur = n[1] * BEAT;
            if (n[0]) tone(self.ctx, self.master, NOTE[n[0]], t, Math.min(dur * 1.6, 1.6));
            t += dur;
          });
          this.nextStart = t;
        },
        start: function () {
          var self = this;
          if (!this.init()) return Promise.resolve(false);
          var ctx = this.ctx;
          return new Promise(function (resolve) {
            var p = ctx.resume(); if (p && p.catch) p.catch(function () {});
            setTimeout(function () {
              if (ctx.state !== 'running') return resolve(false);
              if (!self.timer) {
                self.schedule(ctx.currentTime + .15);
                self.timer = setInterval(function () {
                  if (ctx.state === 'running' && ctx.currentTime > self.nextStart - 1.2) self.schedule(self.nextStart);
                }, 250);
              }
              var g = self.master.gain;
              g.cancelScheduledValues(ctx.currentTime);
              g.setValueAtTime(g.value, ctx.currentTime);
              g.linearRampToValueAtTime(TARGET * 1.4, ctx.currentTime + 2);
              resolve(true);
            }, 150);
          });
        },
        stop: function () {
          if (!this.ctx) return;
          var ctx = this.ctx, g = this.master.gain;
          g.cancelScheduledValues(ctx.currentTime);
          g.setValueAtTime(g.value, ctx.currentTime);
          g.linearRampToValueAtTime(0, ctx.currentTime + .4);
          setTimeout(function () { if (!playing) ctx.suspend(); }, 500);
        }
      };

      // ---------- Pemutar ----------
      function fadeTo(v, ms, done) {
        clearInterval(fadeTimer);
        var from = audio.volume, steps = 20, i = 0;
        fadeTimer = setInterval(function () {
          i++;
          audio.volume = Math.max(0, Math.min(1, from + (v - from) * i / steps));
          if (i >= steps) { clearInterval(fadeTimer); if (done) done(); }
        }, ms / steps);
      }

      function attempt() {
        if (mode === 'file') {
          audio.volume = 0;
          var p;
          try { p = audio.play(); } catch (e) { p = Promise.reject(e); }
          return Promise.resolve(p)
            .then(function () { fadeTo(TARGET, 2000); return true; })
            .catch(function (err) {
              if (err && err.name === 'NotAllowedError') return false; // diblokir browser, tunggu interaksi
              mode = 'synth';                                            // file tidak ada / tidak didukung
              return attempt();
            });
        }
        return synth.start();
      }

      function halt() {
        if (mode === 'file') { fadeTo(0, 400, function () { if (!playing) audio.pause(); }); }
        else { synth.stop(); }
      }

      function onGesture(e) {
        if (btn.contains(e.target) || !wantOn) return;
        go();
      }
      var EVENTS = ['pointerdown', 'keydown', 'touchend'];
      function bind() { EVENTS.forEach(function (ev) { document.addEventListener(ev, onGesture); }); }
      function unbind() { EVENTS.forEach(function (ev) { document.removeEventListener(ev, onGesture); }); }

      function go() {
        if (busy || playing) return Promise.resolve(playing);
        busy = true;
        return attempt().then(function (ok) {
          busy = false;
          playing = !!ok;
          if (ok) { unbind(); showHint(false); } else { showHint(true); }
          ui();
          return ok;
        });
      }

      btn.addEventListener('click', function () {
        if (playing) {
          wantOn = false; playing = false; store('off');
          halt(); showHint(false); ui();
        } else {
          wantOn = true; store('on');
          go().then(function (ok) { if (!ok) bind(); });
        }
      });

      // Jeda saat tab tidak terlihat, lanjut saat kembali
      document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
          if (playing) { resumeAfterHide = true; playing = false; halt(); ui(); }
        } else if (resumeAfterHide) {
          resumeAfterHide = false; go();
        }
      });

      ui();
      if (wantOn) { go().then(function (ok) { if (!ok) bind(); }); }
    })();
  </script>

  @if ($alert)
    <script>
      (function () {
        var a = @json($alert);
        Swal.fire({
          title: a.title,
          text: a.text,
          confirmButtonColor: "#c8102e",
          confirmButtonText: "Understand",
          imageUrl: '{{ asset('images/confuse.png') }}',
          imageWidth: 100,
          imageHeight: 100,
          imageAlt: 'Custom image',
          customClass: { popup: 'rounded-swal' }
        }).then(function () {
          var u = document.getElementById('username-desktop');
          var p = document.getElementById('password-desktop');
          (u.value ? p : u).focus();
        });
      })();
    </script>
  @endif

  @if (session('success.update.password'))
    <script>
      Swal.fire({
        icon: 'success',
        title: 'Successfully',
        text: 'Success update password, please login again !!!',
        confirmButtonColor: "#1b7a45",
        confirmButtonText: "Understand",
        imageUrl: '{{ asset('images/login.png') }}',
        imageWidth: 100,
        imageHeight: 100,
        imageAlt: 'Custom image',
        customClass: { popup: 'rounded-swal' }
      });
    </script>
  @endif

</body>
</html>