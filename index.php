<?php
require 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM produk WHERE status='aktif' ORDER BY id DESC");

$produk = [];

while ($row = mysqli_fetch_assoc($query)) {
  $produk[] = $row;
}

$queryAbout = mysqli_query($conn, "SELECT * FROM about LIMIT 1");
$about = mysqli_fetch_assoc($queryAbout);

?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gebyy Seqc — Backing Track Siap Tampil</title>
  <link rel="shortcut icon" href="img/favicon.png" type="image/x-icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #121316;
      --panel: #1B1D22;
      --panel-2: #22252C;
      --accent: #FF6A3D;
      --accent-soft: #3a2318;
      --accent-2: #4ADE80;
      --accent-2-soft: #173322;
      --text: #F5F3EE;
      --muted: #9195A0;
      --border: #2C2F36;
      --mono: 'JetBrains Mono', ui-monospace, monospace;
      --sans: 'Manrope', system-ui, sans-serif;
      --radius: 10px;
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      margin: 0;
      background: var(--bg);
      color: var(--text);
      font-family: var(--sans);
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
    }

    a {
      color: inherit;
    }

    img {
      max-width: 100%;
      display: block;
    }

    ::selection {
      background: var(--accent);
      color: #121316;
    }

    :focus-visible {
      outline: 2px solid var(--accent-2);
      outline-offset: 2px;
    }

    .wrap {
      max-width: 1180px;
      margin: 0 auto;
      padding: 0 24px;
    }

    /* ===== Header ===== */
    header {
      position: sticky;
      top: 0;
      z-index: 40;
      background: rgba(18, 19, 22, 0.86);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--border);
    }

    .headbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding: 16px 24px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      font-family: var(--mono);
      font-weight: 700;
      letter-spacing: .02em;
      text-decoration: none;
    }

    .brand-mark {
      width: 34px;
      height: 34px;
      border-radius: 8px;
      background: linear-gradient(160deg, var(--accent), #c73f1b);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 15px;
      font-weight: 800;
      color: #12100e;
      flex-shrink: 0;
    }

    .brand-name {
      font-size: 15px;
    }

    .brand-name span {
      color: var(--muted);
      font-weight: 500;
      display: block;
      font-size: 10px;
      letter-spacing: .14em;
      text-transform: uppercase;
      margin-top: 1px;
    }

    nav {
      display: flex;
      gap: 26px;
      align-items: center;
      font-size: 14px;
      font-weight: 600;
    }

    nav a {
      text-decoration: none;
      color: var(--muted);
      transition: color .15s;
    }

    nav a:hover {
      color: var(--text);
    }

    .head-actions {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .icon-btn {
      position: relative;
      background: var(--panel-2);
      border: 1px solid var(--border);
      color: var(--text);
      width: 40px;
      height: 40px;
      border-radius: 9px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }

    .icon-btn:hover {
      border-color: var(--accent);
    }

    .cart-count {
      position: absolute;
      top: -6px;
      right: -6px;
      background: var(--accent);
      color: #141414;
      font-family: var(--mono);
      font-size: 10px;
      font-weight: 800;
      min-width: 18px;
      height: 18px;
      border-radius: 99px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0 4px;
    }

    @media(max-width:780px) {
      nav {
        display: none;
      }
    }

    /* ===== Hero ===== */
    .hero {
      position: relative;
      overflow: hidden;
      border-bottom: 1px solid var(--border);
    }

    .hero-inner {
      padding: 76px 24px 56px;
      max-width: 1180px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1.1fr .9fr;
      gap: 40px;
      align-items: center;
    }

    @media(max-width:900px) {
      .hero-inner {
        grid-template-columns: 1fr;
        padding-top: 48px;
      }
    }

    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: var(--mono);
      font-size: 12px;
      color: var(--accent-2);
      text-transform: uppercase;
      letter-spacing: .14em;
      margin-bottom: 18px;
    }

    .eyebrow::before {
      content: '';
      width: 7px;
      height: 7px;
      border-radius: 99px;
      background: var(--accent-2);
      box-shadow: 0 0 0 3px var(--accent-2-soft);
    }

    h1 {
      font-family: var(--mono);
      font-size: clamp(32px, 4.4vw, 52px);
      line-height: 1.06;
      margin: 0 0 20px;
      font-weight: 800;
      letter-spacing: -.01em;
    }

    h1 em {
      font-style: normal;
      color: var(--accent);
    }

    .hero p.lead {
      color: var(--muted);
      font-size: 16px;
      max-width: 46ch;
      margin: 0 0 28px;
    }

    .hero-cta {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }

    .btn {
      font-family: var(--sans);
      font-weight: 700;
      font-size: 14.5px;
      border: none;
      border-radius: 9px;
      padding: 13px 22px;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: transform .12s ease, filter .12s ease;
    }

    .btn:active {
      transform: translateY(1px);
    }

    .btn-primary {
      background: var(--accent);
      color: #171008;
    }

    .btn-primary:hover {
      filter: brightness(1.08);
    }

    .btn-ghost {
      background: transparent;
      color: var(--text);
      border: 1px solid var(--border);
    }

    .btn-ghost:hover {
      border-color: var(--text);
    }

    .hero-stats {
      display: flex;
      gap: 28px;
      margin-top: 34px;
      flex-wrap: wrap;
    }

    .stat b {
      display: block;
      font-family: var(--mono);
      font-size: 22px;
      color: var(--text);
    }

    .stat span {
      font-size: 12px;
      color: var(--muted);
    }

    /* console visual */
    .console {
      background: var(--panel);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 22px;
      box-shadow: 0 30px 60px -25px rgba(0, 0, 0, .6);
    }

    .console-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 16px;
      font-family: var(--mono);
      font-size: 11px;
      color: var(--muted);
      letter-spacing: .08em;
      text-transform: uppercase;
    }

    .console-head .dots {
      display: flex;
      gap: 6px;
    }

    .console-head .dots i {
      width: 8px;
      height: 8px;
      border-radius: 99px;
      background: var(--border);
      display: block;
    }

    .waveform {
      height: 120px;
      display: flex;
      align-items: flex-end;
      gap: 3px;
      padding: 8px 4px;
      background: var(--panel-2);
      border-radius: 10px;
      border: 1px solid var(--border);
      overflow: hidden;
    }

    .waveform i {
      flex: 1;
      background: linear-gradient(180deg, var(--accent), var(--accent-2));
      border-radius: 2px;
      min-width: 2px;
      animation: bounce 1.4s ease-in-out infinite;
    }

    @keyframes bounce {

      0%,
      100% {
        transform: scaleY(.35);
      }

      50% {
        transform: scaleY(1);
      }
    }

    .console-meta {
      display: flex;
      justify-content: space-between;
      margin-top: 14px;
      font-family: var(--mono);
      font-size: 12px;
      color: var(--muted);
    }

    .console-meta b {
      color: var(--accent-2);
    }

    @media(prefers-reduced-motion:reduce) {
      .waveform i {
        animation: none;
        transform: scaleY(.7);
      }

      html {
        scroll-behavior: auto;
      }
    }

    /* ===== Sections generic ===== */
    section {
      padding: 64px 0;
    }

    .section-head {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      gap: 16px;
      margin-bottom: 30px;
      flex-wrap: wrap;
    }

    .section-head h2 {
      font-family: var(--mono);
      font-size: 26px;
      margin: 0 0 6px;
    }

    .section-head p {
      color: var(--muted);
      margin: 0;
      font-size: 14.5px;
      max-width: 52ch;
    }

    .tag {
      font-family: var(--mono);
      font-size: 11px;
      color: var(--accent);
      text-transform: uppercase;
      letter-spacing: .14em;
    }

    /* ===== Filters ===== */
    .filters {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      align-items: center;
      margin-bottom: 28px;
      padding: 14px;
      background: var(--panel);
      border: 1px solid var(--border);
      border-radius: 12px;
    }

    .search-box {
      flex: 1;
      min-width: 180px;
      display: flex;
      align-items: center;
      gap: 8px;
      background: var(--panel-2);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 9px 12px;
    }

    .search-box input {
      background: none;
      border: none;
      color: var(--text);
      font-family: var(--sans);
      font-size: 14px;
      width: 100%;
      outline: none;
    }

    .search-box input::placeholder {
      color: var(--muted);
    }

    .chip {
      font-family: var(--mono);
      font-size: 12px;
      padding: 8px 13px;
      border-radius: 99px;
      border: 1px solid var(--border);
      background: var(--panel-2);
      color: var(--muted);
      cursor: pointer;
      white-space: nowrap;
      transition: all .12s;
    }

    .chip:hover {
      border-color: var(--accent);
      color: var(--text);
    }

    .chip.active {
      background: var(--accent);
      color: #171008;
      border-color: var(--accent);
      font-weight: 700;
    }

    select#sortSelect {
      font-family: var(--mono);
      font-size: 12px;
      background: var(--panel-2);
      color: var(--text);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 9px 10px;
      cursor: pointer;
    }

    /* ===== Product grid ===== */
    .grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
    }

    @media(max-width:920px) {
      .grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media(max-width:620px) {
      .grid {
        grid-template-columns: 1fr;
      }
    }

    .card {
      background: var(--panel);
      border: 1px solid var(--border);
      border-radius: 13px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: border-color .15s, transform .15s;
    }

    .card:hover {
      border-color: #454952;
      transform: translateY(-2px);
    }

    .card-art {
      position: relative;
      height: 130px;
      background: var(--panel-2);
      display: flex;
      align-items: flex-end;
      gap: 3px;
      padding: 14px 14px 0;
      overflow: hidden;
    }

    .card-art i {
      flex: 1;
      background: linear-gradient(180deg, var(--accent-2), #1b6b47);
      border-radius: 2px 2px 0 0;
      min-width: 2px;
    }

    .genre-badge {
      position: absolute;
      top: 10px;
      left: 10px;
      background: rgba(18, 19, 22, .82);
      border: 1px solid var(--border);
      font-family: var(--mono);
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: .08em;
      padding: 4px 9px;
      border-radius: 99px;
      color: var(--accent-2);
    }

    .play-btn {
      position: absolute;
      bottom: 10px;
      right: 10px;
      width: 36px;
      height: 36px;
      border-radius: 99px;
      background: var(--accent);
      border: none;
      color: #171008;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 14px;
    }

    .card-body {
      padding: 16px;
      display: flex;
      flex-direction: column;
      gap: 10px;
      flex: 1;
    }

    .card-title {
      font-weight: 700;
      font-size: 15.5px;
      margin: 0;
    }

    .card-sub {
      color: var(--muted);
      font-size: 12.5px;
      margin: 0;
    }

    .specs {
      display: flex;
      gap: 14px;
      font-family: var(--mono);
      font-size: 11.5px;
      color: var(--muted);
    }

    .specs b {
      color: var(--text);
    }

    .card-foot {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: auto;
      padding-top: 6px;
      border-top: 1px dashed var(--border);
    }

    .price {
      font-family: var(--mono);
      font-weight: 800;
      font-size: 16px;
      color: var(--accent-2);
    }

    .price span {
      display: block;
      font-size: 10px;
      color: var(--muted);
      font-weight: 400;
    }

    .add-btn {
      font-family: var(--mono);
      font-size: 12px;
      font-weight: 700;
      background: var(--panel-2);
      color: var(--text);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 9px 12px;
      cursor: pointer;
    }

    .add-btn:hover {
      border-color: var(--accent);
      color: var(--accent);
    }

    .add-btn.added {
      background: var(--accent-2-soft);
      border-color: var(--accent-2);
      color: var(--accent-2);
    }

    .empty-state {
      grid-column: 1/-1;
      text-align: center;
      padding: 60px 20px;
      color: var(--muted);
      font-family: var(--mono);
      font-size: 13px;
      border: 1px dashed var(--border);
      border-radius: 12px;
    }

    /* ===== How it works ===== */
    .steps {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
    }

    @media(max-width:820px) {
      .steps {
        grid-template-columns: 1fr;
      }
    }

    .step {
      background: var(--panel);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 22px;
    }

    .step .n {
      font-family: var(--mono);
      color: var(--accent);
      font-size: 12px;
      margin-bottom: 10px;
      display: block;
    }

    .step h3 {
      margin: 0 0 8px;
      font-size: 16px;
    }

    .step p {
      margin: 0;
      color: var(--muted);
      font-size: 13.5px;
    }

    /* ===== Footer ===== */
    footer {
      border-top: 1px solid var(--border);
      padding: 44px 0 30px;
      margin-top: 20px;
    }

    .foot-grid {
      display: flex;
      justify-content: space-between;
      gap: 30px;
      flex-wrap: wrap;
    }

    .foot-brand p {
      color: var(--muted);
      font-size: 13px;
      max-width: 32ch;
      margin-top: 10px;
    }

    .foot-col h4 {
      font-family: var(--mono);
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: .1em;
      color: var(--muted);
      margin: 0 0 12px;
    }

    .foot-col a {
      display: block;
      color: var(--text);
      text-decoration: none;
      font-size: 13.5px;
      margin-bottom: 8px;
      opacity: .85;
    }

    .foot-col a:hover {
      opacity: 1;
      color: var(--accent);
    }

    .foot-bottom {
      margin-top: 36px;
      padding-top: 20px;
      border-top: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
      color: var(--muted);
      font-size: 12px;
      font-family: var(--mono);
    }

    /* ===== Cart drawer ===== */
    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(8, 8, 9, .6);
      z-index: 60;
      opacity: 0;
      pointer-events: none;
      transition: opacity .2s;
    }

    .overlay.show {
      opacity: 1;
      pointer-events: auto;
    }

    .drawer {
      position: fixed;
      top: 0;
      right: 0;
      bottom: 0;
      width: min(420px, 92vw);
      background: var(--panel);
      border-left: 1px solid var(--border);
      z-index: 70;
      display: flex;
      flex-direction: column;
      transform: translateX(100%);
      transition: transform .25s ease;
    }

    .drawer.show {
      transform: translateX(0);
    }

    .drawer-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px;
      border-bottom: 1px solid var(--border);
    }

    .drawer-head h3 {
      margin: 0;
      font-family: var(--mono);
      font-size: 16px;
    }

    .drawer-close {
      background: none;
      border: none;
      color: var(--muted);
      font-size: 20px;
      cursor: pointer;
    }

    .drawer-items {
      flex: 1;
      overflow-y: auto;
      padding: 14px 20px;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .drawer-item {
      display: flex;
      gap: 12px;
      align-items: center;
      border-bottom: 1px solid var(--border);
      padding-bottom: 12px;
    }

    .di-art {
      width: 46px;
      height: 46px;
      border-radius: 8px;
      background: var(--panel-2);
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--accent-2);
      font-size: 16px;
    }

    .di-info {
      flex: 1;
      min-width: 0;
    }

    .di-info b {
      display: block;
      font-size: 13.5px;
    }

    .di-info span {
      font-family: var(--mono);
      font-size: 11.5px;
      color: var(--muted);
    }

    .di-qty {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .di-qty button {
      width: 22px;
      height: 22px;
      border-radius: 6px;
      border: 1px solid var(--border);
      background: var(--panel-2);
      color: var(--text);
      cursor: pointer;
      font-family: var(--mono);
    }

    .di-remove {
      background: none;
      border: none;
      color: var(--muted);
      cursor: pointer;
      font-size: 12px;
      font-family: var(--mono);
      text-decoration: underline;
    }

    .drawer-foot {
      padding: 18px 20px 22px;
      border-top: 1px solid var(--border);
    }

    .drawer-total {
      display: flex;
      justify-content: space-between;
      font-family: var(--mono);
      margin-bottom: 14px;
      font-size: 15px;
    }

    .drawer-total b {
      color: var(--accent-2);
      font-size: 18px;
    }

    .empty-cart {
      text-align: center;
      color: var(--muted);
      font-family: var(--mono);
      font-size: 12.5px;
      padding: 40px 20px;
    }

    .toast {
      position: fixed;
      bottom: 24px;
      left: 50%;
      transform: translateX(-50%) translateY(20px);
      background: var(--panel-2);
      border: 1px solid var(--accent-2);
      color: var(--text);
      padding: 12px 18px;
      border-radius: 9px;
      font-family: var(--mono);
      font-size: 12.5px;
      z-index: 80;
      opacity: 0;
      transition: all .25s;
      pointer-events: none;
    }

    .toast.show {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
    }
  </style>
</head>

<body>

  <header>
    <div class="headbar">
      <a href="#" class="brand">
        <span class="brand-mark">GS</span>
        <span class="brand-name">GEBYY SEQC<span>Backing Track Studio</span></span>
      </a>
      <nav>
        <a href="#katalog">Katalog</a>
        <a href="#cara">Cara Pesan</a>
        <a href="#faq">FAQ</a>
        <a href="#kontak">Kontak</a>
      </nav>
      <div class="head-actions">
        <button class="icon-btn" id="cartBtn" aria-label="Buka keranjang">
          🛒<span class="cart-count" id="cartCount">0</span>
        </button>
      </div>
    </div>
  </header>

  <section class="hero">
    <div class="hero-inner">
      <div>
        <span class="eyebrow">Rp90rb–150rb · WAV</span>
        <h1>Gebyy<em>Seqc</em></h1>
        <p class="lead">Gebyy Seqc menyediakan koleksi backing track instrumental untuk musisi gereja — tinggal unduh, mainkan, tampil.</p>
        <div class="hero-cta">
          <a href="#katalog" class="btn btn-primary">Lihat Katalog</a>
          <a href="#cara" class="btn btn-ghost">Cara Pemesanan</a>
        </div>
      </div>
      <div class="console">
        <div class="console-head">
          <span>NOW PREVIEWING</span>
          <div class="dots"><i></i><i></i><i></i></div>
        </div>
        <div class="waveform" id="heroWave"></div>
        <div class="console-meta">
          <span>KEY <b>C Mayor</b></span>
          <span>BPM <b>96</b></span>
          <span>FORMAT <b>WAV/MP3</b></span>
        </div>
      </div>
    </div>
  </section>

  <section id="katalog">
    <div class="wrap">
      <div class="section-head">
        <div>
          <span class="tag">Katalog</span>
          <h2>Pilih backing track kamu</h2>
          <p>Semua track termasuk versi full instrumental dan versi dengan backing vocal tipis. Preview di bawah hanya simulasi tampilan gelombang suara.</p>
        </div>
      </div>

      <div class="filters">
        <div class="search-box">
          <span>🔍</span>
          <input type="text" id="searchInput" placeholder="Cari judul track...">
        </div>
        <div id="chipGroup" style="display:flex;gap:10px;flex-wrap:wrap;"></div>
        <select id="sortSelect">
          <option value="default">Urutkan: Rekomendasi</option>
          <option value="price-asc">Harga terendah</option>
          <option value="price-desc">Harga tertinggi</option>
          <option value="name-asc">Judul A–Z</option>
        </select>
      </div>

      <div class="grid" id="productGrid"></div>
    </div>
  </section>

  <section id="cara" style="background:var(--panel);border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
    <div class="wrap">
      <div class="section-head">
        <div>
          <span class="tag">Alur</span>
          <h2>Cara pemesanan</h2>
        </div>
      </div>
      <div class="steps">
        <div class="step">
          <span class="n">01 / PILIH</span>
          <h3>Tambahkan ke keranjang</h3>
          <p>Cari track sesuai genre, key, atau BPM yang kamu butuhkan, lalu masukkan ke keranjang.</p>
        </div>
        <div class="step">
          <span class="n">02 / KONFIRMASI</span>
          <h3>Checkout via WhatsApp</h3>
          <p>Klik "Checkout via WhatsApp" — daftar pesanan otomatis terisi, tinggal kirim ke admin kami.</p>
        </div>
        <div class="step">
          <span class="n">03 / TERIMA FILE</span>
          <h3>Unduh & tampil</h3>
          <p>Setelah pembayaran dikonfirmasi, silahkan unduh multitrack melalui link GDrive yang dikirimkan.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="faq">
    <div class="wrap">
      <div class="section-head">
        <div>
          <span class="tag">FAQ</span>
          <h2>Pertanyaan umum</h2>
        </div>
      </div>
      <div class="steps">
        <div class="step">
          <h3>Boleh minta ubah key/nada?</h3>
          <p>Bisa. Tulis permintaan transpose key di catatan saat checkout, dikenakan biaya tambahan Rp5.000/track.</p>
        </div>
        <div class="step">
          <h3>Format file apa saja?</h3>
          <p>Setiap pembelian mendapat file WAV (kualitas studio) per multitrack,</p>
        </div>
      </div>
    </div>
  </section>

  <footer id="kontak">
    <div class="wrap">
      <div class="foot-grid">
        <div class="foot-brand">
          <a href="#" class="brand"><span class="brand-mark">GS</span><span class="brand-name">GEBYY SEQC</span></a>
          <p>Studio penyedia backing track instrumental untuk musisi, vokalis, dan acara di seluruh Indonesia.</p>
        </div>
        <div class="foot-col">
          <h4>Navigasi</h4>
          <a href="#katalog">Katalog</a>
          <a href="#cara">Cara Pesan</a>
          <a href="#faq">FAQ</a>
        </div>
        <div class="foot-col">
          <h4>Kontak</h4>

          <a href="https://wa.me/<?= $about['whatsapp']; ?>" target="_blank">
            WhatsApp: <?= $about['whatsapp']; ?>
          </a>

          <a href="mailto:<?= $about['email']; ?>">
            Email: <?= $about['email']; ?>
          </a>

          <a href="https://instagram.com/<?= $about['instagram']; ?>" target="_blank">
            Instagram: @<?= $about['instagram']; ?>
          </a>
        </div>
      </div>
      <div class="foot-bottom">
        <span>© <?= date('Y'); ?> GEBYY SEQC. Semua hak dilindungi.</span>
        <span>Dibuat untuk musisi, oleh musisi.</span>
      </div>
    </div>
  </footer>

  <div class="overlay" id="overlay"></div>
  <aside class="drawer" id="drawer" aria-label="Keranjang belanja">
    <div class="drawer-head">
      <h3>Keranjang (<span id="drawerCount">0</span>)</h3>
      <button class="drawer-close" id="drawerClose" aria-label="Tutup">✕</button>
    </div>
    <div class="drawer-items" id="drawerItems"></div>
    <div class="drawer-foot">
      <div class="drawer-total"><span>Total</span><b id="drawerTotal">Rp0</b></div>
      <a href="#" class="btn btn-primary" style="width:100%;justify-content:center;" id="checkoutBtn">Checkout via WhatsApp</a>
    </div>
  </aside>

  <div class="toast" id="toast">Ditambahkan ke keranjang</div>

  <script>
    // ===== Data =====
    const PRODUCTS = <?= json_encode($produk, JSON_UNESCAPED_UNICODE); ?>;
    const GENRES = ['Semua', ...Array.from(new Set(PRODUCTS.map(p => p.genre)))];
    const WA_NUMBER = '6282146212813'; // ganti dengan nomor WhatsApp asli admin

    let cart = {}; // {id: qty}
    let activeGenre = 'Semua';
    let searchTerm = '';
    let sortMode = 'default';

    const fmt = n => 'Rp' + n.toLocaleString('id-ID');

    // ===== Waveform generator =====
    function makeWave(el, bars, min = 0.15, max = 1) {
      el.innerHTML = '';
      for (let i = 0; i < bars; i++) {
        const bar = document.createElement('i');
        const h = (Math.random() * (max - min) + min);
        bar.style.height = (h * 100) + '%';
        bar.style.animationDelay = (Math.random() * 1.2) + 's';
        bar.style.animationDuration = (0.9 + Math.random() * 0.8) + 's';
        el.appendChild(bar);
      }
    }
    makeWave(document.getElementById('heroWave'), 60);

    // ===== Chips =====
    const chipGroup = document.getElementById('chipGroup');
    GENRES.forEach(g => {
      const c = document.createElement('button');
      c.className = 'chip' + (g === 'Semua' ? ' active' : '');
      c.textContent = g;
      c.dataset.genre = g;
      c.addEventListener('click', () => {
        activeGenre = g;
        document.querySelectorAll('.chip').forEach(el => el.classList.remove('active'));
        c.classList.add('active');
        render();
      });
      chipGroup.appendChild(c);
    });

    document.getElementById('searchInput').addEventListener('input', e => {
      searchTerm = e.target.value.trim().toLowerCase();
      render();
    });
    document.getElementById('sortSelect').addEventListener('change', e => {
      sortMode = e.target.value;
      render();
    });

    // ===== Render products =====
    const grid = document.getElementById('productGrid');

    function render() {
      let list = PRODUCTS.filter(p => {
        const matchGenre = activeGenre === 'Semua' || p.genre === activeGenre;
        const matchSearch = p.judul.toLowerCase().includes(searchTerm);
        return matchGenre && matchSearch;
      });

      if (sortMode === 'price-asc') list = list.slice().sort((a, b) => a.price - b.price);
      if (sortMode === 'price-desc') list = list.slice().sort((a, b) => b.price - a.price);
      if (sortMode === 'name-asc') list = list.slice().sort((a, b) => a.title.localeCompare(b.title));

      grid.innerHTML = '';
      if (list.length === 0) {
        grid.innerHTML = '<div class="empty-state">Tidak ada track yang cocok. Coba kata kunci atau genre lain.</div>';
        return;
      }

      list.forEach(p => {
        const card = document.createElement('div');
        card.className = 'card';
        card.innerHTML = `
      <div class="card-art">
        <span class="genre-badge">${p.genre}</span>
        <button class="play-btn" aria-label="Preview ${p.judul}" data-id="${p.id}"></button>
      </div>
      <div class="card-body">
        <p class="card-title">${p.judul}</p>
        <p class="card-sub">${p.sub_judul}</p>
        <div class="specs"><span>KEY <b>${p.musik_key}</b></span><span>BPM <b>${p.bpm}</b></span></div>
        <div class="card-foot">
          <div class="price">${fmt(p.harga)}<span>WAV + MP3</span></div>
          <button class="add-btn" data-id="${p.id}">+ Keranjang</button>
        </div>
      </div>
    `;
        const artEl = card.querySelector('.card-art');
        makeWave(artEl, 22, 0.2, 0.9);
        // keep badge & play button after wave injection
        const badge = document.createElement('span');
        badge.className = 'genre-badge';
        badge.textContent = p.genre;
        const playBtn = document.createElement('button');





        playBtn.addEventListener('click', () => {
          const playing = playBtn.classList.toggle('playing');
          playBtn.textContent = playing ? '❚❚' : '▶';
          artEl.querySelectorAll('i').forEach(bar => {
            bar.style.animationPlayState = playing ? 'running' : 'paused';
          });
          showToast(playing ? `Preview: ${p.title} (simulasi)` : 'Preview dihentikan');
        });

        card.querySelector('.add-btn').addEventListener('click', (e) => {
          addToCart(p.id);
          e.target.classList.add('added');
          e.target.textContent = '✓ Ditambahkan';
          setTimeout(() => {
            e.target.classList.remove('added');
            e.target.textContent = '+ Keranjang';
          }, 1200);
        });

        grid.appendChild(card);
      });
    }
    render();

    // ===== Cart logic =====
    function addToCart(id) {
      cart[id] = (cart[id] || 0) + 1;
      updateCartUI();
      showToast('Ditambahkan ke keranjang');
    }

    function changeQty(id, delta) {
      if (!cart[id]) return;
      cart[id] += delta;
      if (cart[id] <= 0) delete cart[id];
      updateCartUI();
    }

    function removeItem(id) {
      delete cart[id];
      updateCartUI();
    }

    function cartTotalCount() {
      return Object.values(cart).reduce((a, b) => a + b, 0);
    }

    function cartTotalPrice() {
      return Object.entries(cart).reduce((sum, [id, qty]) => {
        const p = PRODUCTS.find(x => x.id === id);
        return sum + (p ? Number(p.harga) * qty : 0);
      }, 0);
    }

    function updateCartUI() {
      const count = cartTotalCount();
      document.getElementById('cartCount').textContent = count;
      document.getElementById('drawerCount').textContent = count;
      document.getElementById('drawerTotal').textContent = fmt(cartTotalPrice());

      const itemsEl = document.getElementById('drawerItems');
      itemsEl.innerHTML = '';
      const ids = Object.keys(cart);
      if (ids.length === 0) {
        itemsEl.innerHTML = '<div class="empty-cart">Keranjang masih kosong.<br>Yuk pilih backing track favoritmu 🎧</div>';
        return;
      }
      ids.forEach(id => {
        const p = PRODUCTS.find(x => x.id === id);
        const qty = cart[id];
        const row = document.createElement('div');
        row.className = 'drawer-item';
        row.innerHTML = `
      <div class="di-art">🎵</div>
      <div class="di-info">
        <b>${p.judul}</b>
<span>${p.musik_key} · ${p.bpm} BPM · ${fmt(Number(p.harga))}</span>
      </div>
      <div class="di-qty">
        <button data-act="minus" data-id="${id}">−</button>
        <span style="font-family:var(--mono);font-size:12px;min-width:14px;text-align:center;">${qty}</span>
        <button data-act="plus" data-id="${id}">+</button>
      </div>
    `;
        itemsEl.appendChild(row);
      });
      itemsEl.querySelectorAll('button[data-act]').forEach(btn => {
        btn.addEventListener('click', () => {
          const id = btn.dataset.id;
          const act = btn.dataset.act;
          changeQty(id, act === 'plus' ? 1 : -1);
        });
      });

      document.getElementById('checkoutBtn').href = buildWaLink();
    }

    function buildWaLink() {
      const ids = Object.keys(cart);
      if (ids.length === 0) return `https://wa.me/${WA_NUMBER}`;
      let msg = 'Halo Gebyy Seqc, saya ingin memesan backing track berikut : %0A%0A';
      ids.forEach(id => {
        const p = PRODUCTS.find(x => x.id === id);
        const qty = cart[id];
        msg += `• ${p.judul} ${p.musik_key}, ${p.bpm} BPM) x${qty} — ${fmt(Number(p.harga) * qty)}%0A`;
      });
      msg += `%0ATotal: ${fmt(cartTotalPrice())}%0A%0AMohon info langkah pembayaran selanjutnya. Terima kasih!`;
      return `https://wa.me/${WA_NUMBER}?text=${msg}`;
    }

    // ===== Drawer open/close =====
    const drawer = document.getElementById('drawer');
    const overlay = document.getElementById('overlay');

    function openDrawer() {
      drawer.classList.add('show');
      overlay.classList.add('show');
    }

    function closeDrawer() {
      drawer.classList.remove('show');
      overlay.classList.remove('show');
    }
    document.getElementById('cartBtn').addEventListener('click', openDrawer);
    document.getElementById('drawerClose').addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);

    // ===== Toast =====
    let toastTimer;

    function showToast(msg) {
      const t = document.getElementById('toast');
      t.textContent = msg;
      t.classList.add('show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => t.classList.remove('show'), 1800);
    }

    updateCartUI();
  </script>
</body>

</html>