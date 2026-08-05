<?php
session_start();
require 'koneksi.php';

if (isset($_POST['login'])) {

  $email    = $_POST['email'];
  $password = $_POST['password'];

  if ($email == "coklatgeby@gmail.com" && $password == "admin123$$") {

    $_SESSION['login'] = true;
    $_SESSION['admin'] = true;
    $_SESSION['nama']  = "Administrator";

    header("Location: dashboard.php");
    exit;
  } else {

    $error = "Email atau Password salah!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — Gebyy Seqc</title>
  <link rel="shortcut icon" href="img/favicon.png" type="image/x-icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #121316;
      --panel: #1B1D22;
      --panel-2: #22252C;
      --accent: #FF6A3D;
      --accent-soft: #3a2318;
      --accent-2: #4ADE80;
      --accent-2-soft: #173322;
      --danger: #F26D6D;
      --text: #F5F3EE;
      --muted: #9195A0;
      --border: #2C2F36;
      --mono: 'JetBrains Mono', ui-monospace, monospace;
      --sans: 'Manrope', system-ui, sans-serif;
    }

    * {
      box-sizing: border-box;
    }

    html,
    body {
      height: 100%;
    }

    body {
      margin: 0;
      background: var(--bg);
      color: var(--text);
      font-family: var(--sans);
      -webkit-font-smoothing: antialiased;
      overflow: hidden;
    }

    ::selection {
      background: var(--accent);
      color: #121316;
    }

    :focus-visible {
      outline: 2px solid var(--accent-2);
      outline-offset: 2px;
    }

    /* ===== Animated background stage ===== */
    .stage {
      position: relative;
      width: 100%;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }

    .bg-glow {
      position: absolute;
      inset: -10%;
      background:
        radial-gradient(600px 400px at var(--mx, 20%) var(--my, 20%), rgba(255, 106, 61, .14), transparent 60%),
        radial-gradient(700px 500px at 80% 85%, rgba(74, 222, 128, .10), transparent 60%);
      transition: background .4s ease;
      pointer-events: none;
    }

    .bg-grid {
      position: absolute;
      inset: 0;
      opacity: .5;
      background-image:
        linear-gradient(rgba(255, 255, 255, .028) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, .028) 1px, transparent 1px);
      background-size: 42px 42px;
      mask-image: radial-gradient(circle at 50% 40%, black 10%, transparent 75%);
    }

    /* floor waveform */
    .floor-wave {
      position: absolute;
      left: 0;
      right: 0;
      bottom: 0;
      height: 34vh;
      display: flex;
      align-items: flex-end;
      gap: 3px;
      padding: 0 3px;
      opacity: .55;
      mask-image: linear-gradient(to top, black 0%, transparent 95%);
    }

    .floor-wave i {
      flex: 1;
      min-width: 2px;
      border-radius: 2px 2px 0 0;
      background: linear-gradient(180deg, var(--accent), var(--accent-2));
      animation: floorbounce 2.4s ease-in-out infinite;
      transform-origin: bottom;
    }

    @keyframes floorbounce {

      0%,
      100% {
        transform: scaleY(.18);
      }

      50% {
        transform: scaleY(1);
      }
    }

    /* drifting particles = "notes" */
    .note {
      position: absolute;
      bottom: -40px;
      font-family: var(--mono);
      color: var(--muted);
      opacity: 0;
      animation: drift linear infinite;
      font-size: 14px;
      user-select: none;
    }

    @keyframes drift {
      0% {
        transform: translateY(0) rotate(0deg);
        opacity: 0;
      }

      8% {
        opacity: .5;
      }

      92% {
        opacity: .35;
      }

      100% {
        transform: translateY(-115vh) rotate(20deg);
        opacity: 0;
      }
    }

    @media(prefers-reduced-motion:reduce) {
      .floor-wave i {
        animation: none;
        transform: scaleY(.6);
      }

      .note {
        animation: none;
        display: none;
      }
    }

    /* ===== Auth card ===== */
    .auth-card {
      position: relative;
      z-index: 5;
      width: min(420px, 100%);
      background: rgba(27, 29, 34, .78);
      backdrop-filter: blur(16px);
      border: 1px solid var(--border);
      border-radius: 18px;
      padding: 36px 32px 30px;
      box-shadow: 0 40px 80px -30px rgba(0, 0, 0, .7);
      opacity: 0;
      transform: translateY(22px) scale(.98);
      animation: cardIn .65s cubic-bezier(.16, 1, .3, 1) forwards;
    }

    @keyframes cardIn {
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
      justify-content: center;
      margin-bottom: 22px;
      opacity: 0;
      animation: fadeUp .5s ease forwards;
      animation-delay: .15s;
    }

    .brand-mark {
      width: 38px;
      height: 38px;
      border-radius: 9px;
      background: linear-gradient(160deg, var(--accent), #c73f1b);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: var(--mono);
      font-weight: 800;
      font-size: 16px;
      color: #12100e;
      flex-shrink: 0;
      box-shadow: 0 0 0 0 rgba(255, 106, 61, .5);
      animation: markPulse 2.6s ease-in-out infinite;
    }

    @keyframes markPulse {

      0%,
      100% {
        box-shadow: 0 0 0 0 rgba(255, 106, 61, .35);
      }

      50% {
        box-shadow: 0 0 0 8px rgba(255, 106, 61, 0);
      }
    }

    .brand-name {
      font-family: var(--mono);
      font-weight: 700;
      font-size: 15px;
      text-align: left;
    }

    .brand-name span {
      display: block;
      color: var(--muted);
      font-weight: 500;
      font-size: 10px;
      letter-spacing: .14em;
      text-transform: uppercase;
      margin-top: 1px;
    }

    .head-copy {
      text-align: center;
      margin-bottom: 26px;
      opacity: 0;
      animation: fadeUp .5s ease forwards;
      animation-delay: .22s;
    }

    .head-copy h1 {
      font-family: var(--mono);
      font-size: 21px;
      margin: 0 0 6px;
    }

    .head-copy p {
      margin: 0;
      color: var(--muted);
      font-size: 13.5px;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(10px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 6px;
      opacity: 0;
      animation: fadeUp .5s ease forwards;
    }

    .field:nth-of-type(1) {
      animation-delay: .28s;
    }

    .field:nth-of-type(2) {
      animation-delay: .34s;
    }

    .field label {
      font-family: var(--mono);
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: var(--muted);
    }

    .input-shell {
      position: relative;
      display: flex;
      align-items: center;
      background: var(--panel-2);
      border: 1px solid var(--border);
      border-radius: 10px;
      transition: border-color .18s, box-shadow .18s;
    }

    .input-shell:focus-within {
      border-color: var(--accent-2);
      box-shadow: 0 0 0 4px var(--accent-2-soft);
    }

    .input-shell.error {
      border-color: var(--danger);
    }

    .input-shell.error:focus-within {
      box-shadow: 0 0 0 4px rgba(242, 109, 109, .15);
    }

    .input-icon {
      padding: 0 0 0 13px;
      color: var(--muted);
      font-size: 14px;
      display: flex;
    }

    .input-shell input {
      flex: 1;
      background: none;
      border: none;
      outline: none;
      color: var(--text);
      font-family: var(--sans);
      font-size: 14.5px;
      padding: 12px 12px;
    }

    .input-shell input::placeholder {
      color: #5b5f68;
    }

    .toggle-pass {
      background: none;
      border: none;
      color: var(--muted);
      cursor: pointer;
      padding: 0 13px;
      font-size: 13px;
    }

    .toggle-pass:hover {
      color: var(--text);
    }

    .err-msg {
      font-size: 11.5px;
      color: var(--danger);
      min-height: 14px;
      opacity: 0;
      transform: translateY(-3px);
      transition: all .15s;
    }

    .err-msg.show {
      opacity: 1;
      transform: translateY(0);
    }

    .row-between {
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 12.5px;
      opacity: 0;
      animation: fadeUp .5s ease forwards;
      animation-delay: .4s;
    }

    .remember {
      display: flex;
      align-items: center;
      gap: 7px;
      color: var(--muted);
    }

    .remember input {
      accent-color: var(--accent-2);
      width: 14px;
      height: 14px;
    }

    .row-between a {
      color: var(--accent-2);
      text-decoration: none;
    }

    .row-between a:hover {
      text-decoration: underline;
    }

    .submit-btn {
      position: relative;
      overflow: hidden;
      font-family: var(--sans);
      font-weight: 700;
      font-size: 14.5px;
      background: var(--accent);
      color: #171008;
      border: none;
      border-radius: 10px;
      padding: 13px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      margin-top: 4px;
      transition: filter .15s, transform .1s;
      opacity: 0;
      animation: fadeUp .5s ease forwards;
      animation-delay: .46s;
    }

    .submit-btn:hover {
      filter: brightness(1.08);
    }

    .submit-btn:active {
      transform: translateY(1px);
    }

    .submit-btn:disabled {
      cursor: default;
      filter: none;
    }

    .submit-btn .label {
      transition: opacity .15s;
    }

    .submit-btn.loading .label {
      opacity: 0;
    }

    .spinner {
      position: absolute;
      width: 18px;
      height: 18px;
      border-radius: 50%;
      border: 2.5px solid rgba(23, 16, 8, .25);
      border-top-color: #171008;
      opacity: 0;
      animation: spin .7s linear infinite;
    }

    .submit-btn.loading .spinner {
      opacity: 1;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    .check-icon {
      position: absolute;
      opacity: 0;
      transform: scale(.5);
      transition: all .25s cubic-bezier(.34, 1.56, .64, 1);
      font-size: 16px;
    }

    .submit-btn.success {
      background: var(--accent-2);
    }

    .submit-btn.success .check-icon {
      opacity: 1;
      transform: scale(1);
    }

    .submit-btn.success .spinner {
      opacity: 0;
    }

    .shake {
      animation: shakeAnim .4s;
    }

    @keyframes shakeAnim {

      10%,
      90% {
        transform: translateX(-1px);
      }

      20%,
      80% {
        transform: translateX(2px);
      }

      30%,
      50%,
      70% {
        transform: translateX(-4px);
      }

      40%,
      60% {
        transform: translateX(4px);
      }
    }

    .divider {
      display: flex;
      align-items: center;
      gap: 12px;
      color: var(--muted);
      font-size: 11.5px;
      font-family: var(--mono);
      text-transform: uppercase;
      letter-spacing: .08em;
      margin: 20px 0 14px;
      opacity: 0;
      animation: fadeUp .5s ease forwards;
      animation-delay: .52s;
    }

    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }

    .foot-note {
      text-align: center;
      font-size: 13px;
      color: var(--muted);
      opacity: 0;
      animation: fadeUp .5s ease forwards;
      animation-delay: .58s;
    }

    .foot-note a {
      color: var(--accent);
      text-decoration: none;
      font-weight: 600;
    }

    .foot-note a:hover {
      text-decoration: underline;
    }

    .demo-hint {
      text-align: center;
      margin-top: 16px;
      font-family: var(--mono);
      font-size: 11px;
      color: #5b5f68;
      opacity: 0;
      animation: fadeUp .5s ease forwards;
      animation-delay: .64s;
    }
  </style>
</head>

<body>

  <div class="stage" id="stage">
    <div class="bg-glow" id="bgGlow"></div>
    <div class="bg-grid"></div>
    <div class="floor-wave" id="floorWave"></div>
    <div id="notesLayer"></div>

    <div class="auth-card">
      <div class="brand">
        <span class="brand-mark">GS</span>
        <span class="brand-name">GEBYY SEQC<span>Backing Track Studio</span></span>
      </div>

      <div class="head-copy">
        <h1>Masuk ke akunmu</h1>
        <?php if (isset($error)) { ?>
          <p style="color:#ff6666;text-align:center;margin-bottom:20px;">
            <?= $error ?>
          </p>
        <?php } ?>
        <p>Kelola pembelian dan unduhan backing track kamu.</p>
      </div>

      <form method="POST">
        <div class="field">
          <label for="email">Email</label>
          <div class="input-shell" id="emailShell">
            <span class="input-icon">✉</span>
            <input
              type="email"
              id="email"
              name="email"
              placeholder="nama@email.com"
              autocomplete="email">
          </div>
          <span class="err-msg" id="emailErr">Masukkan email yang valid.</span>
        </div>

        <div class="field">
          <label for="password">Kata Sandi</label>
          <div class="input-shell" id="passShell">
            <span class="input-icon">🔒</span>
            <input
              type="password"
              id="password"
              name="password"
              placeholder="••••••••"
              autocomplete="current-password">
            <button type="button" class="toggle-pass" id="togglePass">Lihat</button>
          </div>
          <span class="err-msg" id="passErr">Kata sandi minimal 6 karakter.</span>
        </div>

        <div class="row-between">
          <label class="remember"><input type="checkbox" id="remember"> Ingat saya</label>
          <a href="#">Lupa kata sandi?</a>
        </div>

        <button type="submit" name="login" class="submit-btn" id="submitBtn">
          <span class="label">Masuk</span>
          <span class="spinner"></span>
          <span class="check-icon">✓</span>
        </button>
      </form>


    </div>
  </div>

  <script>
    // ===== Floor waveform bars =====
    const floor = document.getElementById('floorWave');
    const barCount = 90;
    for (let i = 0; i < barCount; i++) {
      const bar = document.createElement('i');
      bar.style.animationDelay = (Math.random() * 2.4) + 's';
      bar.style.animationDuration = (1.8 + Math.random() * 1.4) + 's';
      floor.appendChild(bar);
    }

    // ===== Drifting notes =====
    const notesLayer = document.getElementById('notesLayer');
    const glyphs = ['♪', '♫', '●', '▮', '~'];
    const noteCount = window.innerWidth < 640 ? 8 : 16;
    for (let i = 0; i < noteCount; i++) {
      const el = document.createElement('span');
      el.className = 'note';
      el.textContent = glyphs[Math.floor(Math.random() * glyphs.length)];
      el.style.left = (Math.random() * 100) + '%';
      el.style.fontSize = (10 + Math.random() * 10) + 'px';
      el.style.animationDuration = (10 + Math.random() * 10) + 's';
      el.style.animationDelay = (Math.random() * 10) + 's';
      notesLayer.appendChild(el);
    }

    // ===== Mouse-follow glow (desktop only, respects reduced motion) =====
    const stage = document.getElementById('stage');
    const glow = document.getElementById('bgGlow');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reduceMotion && window.matchMedia('(pointer:fine)').matches) {
      stage.addEventListener('mousemove', (e) => {
        const x = (e.clientX / window.innerWidth * 100).toFixed(1);
        const y = (e.clientY / window.innerHeight * 100).toFixed(1);
        glow.style.setProperty('--mx', x + '%');
        glow.style.setProperty('--my', y + '%');
      });
    }

    // ===== Password visibility =====
    const passInput = document.getElementById('password');
    document.getElementById('togglePass').addEventListener('click', (e) => {
      const showing = passInput.type === 'text';
      passInput.type = showing ? 'password' : 'text';
      e.target.textContent = showing ? 'Lihat' : 'Sembunyikan';
    });

    // ===== Validation + submit animation =====
    const form = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const emailShell = document.getElementById('emailShell');
    const emailErr = document.getElementById('emailErr');
    const passShell = document.getElementById('passShell');
    const passErr = document.getElementById('passErr');
    const submitBtn = document.getElementById('submitBtn');
    const card = document.querySelector('.auth-card');

    function validEmail(v) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
    }

    form.addEventListener('submit', (e) => {
      e.preventDefault();
      if (submitBtn.classList.contains('loading') || submitBtn.classList.contains('success')) return;

      let ok = true;
      if (!validEmail(emailInput.value.trim())) {
        emailShell.classList.add('error');
        emailErr.classList.add('show');
        ok = false;
      } else {
        emailShell.classList.remove('error');
        emailErr.classList.remove('show');
      }
      if (passInput.value.length < 6) {
        passShell.classList.add('error');
        passErr.classList.add('show');
        ok = false;
      } else {
        passShell.classList.remove('error');
        passErr.classList.remove('show');
      }

      if (!ok) {
        card.classList.remove('shake');
        void card.offsetWidth;
        card.classList.add('shake');
        return;
      }

      submitBtn.classList.add('loading');
      submitBtn.disabled = true;

      setTimeout(() => {
        submitBtn.classList.remove('loading');
        submitBtn.classList.add('success');
        submitBtn.querySelector('.label').textContent = 'Berhasil masuk';
        setTimeout(() => {
          submitBtn.querySelector('.label').style.opacity = '1';
        }, 260);
      }, 1300);
    });

    [emailInput, passInput].forEach(inp => {
      inp.addEventListener('input', () => {
        inp.closest('.input-shell').classList.remove('error');
        inp.parentElement.querySelector('.err-msg')?.classList.remove('show');
      });
    });
  </script>
</body>

</html>