<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}

/* ===========================
   TAMBAH / EDIT (satu form, dibedakan lewat field id)
=========================== */

if (isset($_POST['simpan'])) {

  $id        = isset($_POST['id']) ? trim($_POST['id']) : '';
  $judul     = trim($_POST['judul'] ?? '');
  $sub_judul = trim($_POST['sub_judul'] ?? '');
  $genre     = trim($_POST['genre'] ?? '');
  $musik_key = trim($_POST['musik_key'] ?? '');
  $bpm       = (int)($_POST['bpm'] ?? 0);
  $harga     = (int)($_POST['harga'] ?? -1);
  $wav       = isset($_POST['wav']) ? 1 : 0;
  $mp3       = isset($_POST['mp3']) ? 1 : 0;
  $status    = ($_POST['status'] ?? 'aktif') === 'draft' ? 'draft' : 'aktif';
  $notes     = trim($_POST['notes'] ?? '');

  // validasi dasar di server (jangan cuma andalkan validasi JS)
  if ($judul === '' || $musik_key === '' || $bpm < 20 || $bpm > 300 || $harga < 0) {
    $_SESSION['flash_error'] = 'Data tidak lengkap atau tidak valid. Periksa kembali form kamu.';
  } else {

    if ($id === '') {
      // ===== INSERT =====
      $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO produk (judul, sub_judul, genre, musik_key, bpm, harga, wav, mp3, status, notes)
         VALUES (?,?,?,?,?,?,?,?,?,?)"
      );
      mysqli_stmt_bind_param(
        $stmt,
        "ssssiiiiss",
        $judul,
        $sub_judul,
        $genre,
        $musik_key,
        $bpm,
        $harga,
        $wav,
        $mp3,
        $status,
        $notes
      );
      if (mysqli_stmt_execute($stmt)) {
        $_SESSION['flash_success'] = 'Sequencer berhasil ditambahkan.';
      } else {
        $_SESSION['flash_error'] = 'Gagal menambahkan sequencer: ' . mysqli_error($conn);
      }
      mysqli_stmt_close($stmt);
    } else {
      // ===== UPDATE =====
      $id = (int)$id;
      $stmt = mysqli_prepare(
        $conn,
        "UPDATE produk
         SET judul=?, sub_judul=?, genre=?, musik_key=?, bpm=?, harga=?, wav=?, mp3=?, status=?, notes=?
         WHERE id=?"
      );
      mysqli_stmt_bind_param(
        $stmt,
        "ssssiiissi",
        $judul,
        $sub_judul,
        $genre,
        $musik_key,
        $bpm,
        $harga,
        $wav,
        $mp3,
        $status,
        $notes,
        $id
      );
      if (mysqli_stmt_execute($stmt)) {
        $_SESSION['flash_success'] = 'Sequencer berhasil diperbarui.';
      } else {
        $_SESSION['flash_error'] = 'Gagal memperbarui sequencer: ' . mysqli_error($conn);
      }
      mysqli_stmt_close($stmt);
    }
  }

  header("Location: dashboard.php");
  exit;
}

/* ===========================
   HAPUS
=========================== */

if (isset($_GET['hapus'])) {
  $id = (int)$_GET['hapus'];
  $stmt = mysqli_prepare($conn, "DELETE FROM produk WHERE id=?");
  mysqli_stmt_bind_param($stmt, "i", $id);
  if (mysqli_stmt_execute($stmt)) {
    $_SESSION['flash_success'] = 'Sequencer berhasil dihapus.';
  } else {
    $_SESSION['flash_error'] = 'Gagal menghapus sequencer: ' . mysqli_error($conn);
  }
  mysqli_stmt_close($stmt);

  header("Location: dashboard.php");
  exit;
}

/* ===========================
   TAMPILKAN DATA
=========================== */

$produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");

$total_seq = mysqli_num_rows($produk);
$total_aktif = 0;
$genre_set = [];
$total_harga = 0;
$rows = [];
while ($row = mysqli_fetch_assoc($produk)) {
  $rows[] = $row;
  if ($row['status'] === 'aktif') $total_aktif++;
  $genre_set[$row['genre']] = true;
  $total_harga += (int)$row['harga'];
}
$total_genre = count($genre_set);
$avg_harga = $total_seq > 0 ? round($total_harga / $total_seq) : 0;

$flash_success = $_SESSION['flash_success'] ?? null;
$flash_error   = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gebyy Seqc — Admin Sequencer</title>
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
      --danger-soft: #3a1e1e;
      --text: #F5F3EE;
      --muted: #9195A0;
      --border: #2C2F36;
      --mono: 'JetBrains Mono', ui-monospace, monospace;
      --sans: 'Manrope', system-ui, sans-serif;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      background: var(--bg);
      color: var(--text);
      font-family: var(--sans);
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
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

    header {
      position: sticky;
      top: 0;
      z-index: 30;
      background: rgba(18, 19, 22, .9);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--border);
    }

    .headbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding: 16px 24px;
      max-width: 1180px;
      margin: 0 auto;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 10px;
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
      font-family: var(--mono);
      font-weight: 800;
      font-size: 15px;
      color: #12100e;
      flex-shrink: 0;
    }

    .brand-name {
      font-family: var(--mono);
      font-weight: 700;
      font-size: 15px;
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

    .head-actions {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .save-indicator {
      font-family: var(--mono);
      font-size: 11.5px;
      color: var(--muted);
      display: flex;
      align-items: center;
      gap: 7px;
    }

    .save-indicator i {
      width: 7px;
      height: 7px;
      border-radius: 99px;
      background: var(--accent-2);
      display: inline-block;
      box-shadow: 0 0 0 3px var(--accent-2-soft);
    }

    main {
      padding: 36px 0 80px;
    }

    .page-head {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      gap: 16px;
      margin-bottom: 26px;
      flex-wrap: wrap;
    }

    .page-head h1 {
      font-family: var(--mono);
      font-size: 24px;
      margin: 0 0 6px;
    }

    .page-head p {
      margin: 0;
      color: var(--muted);
      font-size: 13.5px;
    }

    .head-buttons {
      display: flex;
      gap: 10px;
    }

    .tag {
      font-family: var(--mono);
      font-size: 11px;
      color: var(--accent);
      text-transform: uppercase;
      letter-spacing: .14em;
    }

    .btn {
      font-family: var(--sans);
      font-weight: 700;
      font-size: 14px;
      border: none;
      border-radius: 9px;
      padding: 11px 18px;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: filter .12s, transform .12s;
      text-decoration: none;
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
      background: var(--panel-2);
      color: var(--text);
      border: 1px solid var(--border);
    }

    .btn-ghost:hover {
      border-color: var(--text);
    }

    .btn-danger-ghost {
      background: transparent;
      border: 1px solid var(--border);
      color: var(--danger);
    }

    .btn-danger-ghost:hover {
      border-color: var(--danger);
    }

    .stats {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 14px;
      margin-bottom: 28px;
    }

    @media(max-width:820px) {
      .stats {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    .stat-card {
      background: var(--panel);
      border: 1px solid var(--border);
      border-radius: 12px;
      padding: 16px 18px;
    }

    .stat-card b {
      display: block;
      font-family: var(--mono);
      font-size: 22px;
    }

    .stat-card span {
      font-size: 12px;
      color: var(--muted);
    }

    .toolbar {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      align-items: center;
      margin-bottom: 18px;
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

    select.filter-select {
      font-family: var(--mono);
      font-size: 12px;
      background: var(--panel-2);
      color: var(--text);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 9px 10px;
      cursor: pointer;
    }

    .table-wrap {
      background: var(--panel);
      border: 1px solid var(--border);
      border-radius: 12px;
      overflow: hidden;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead th {
      text-align: left;
      font-family: var(--mono);
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: var(--muted);
      padding: 13px 16px;
      border-bottom: 1px solid var(--border);
      background: var(--panel-2);
      white-space: nowrap;
    }

    tbody td {
      padding: 14px 16px;
      border-bottom: 1px solid var(--border);
      font-size: 13.5px;
      vertical-align: middle;
    }

    tbody tr:last-child td {
      border-bottom: none;
    }

    tbody tr:hover {
      background: rgba(255, 255, 255, .02);
    }

    .cell-title {
      font-weight: 700;
    }

    .cell-sub {
      color: var(--muted);
      font-size: 12px;
      margin-top: 2px;
    }

    .mono {
      font-family: var(--mono);
      font-size: 12.5px;
      color: var(--muted);
    }

    .price-cell {
      font-family: var(--mono);
      font-weight: 700;
      color: var(--accent-2);
    }

    .status-pill {
      font-family: var(--mono);
      font-size: 10.5px;
      padding: 4px 10px;
      border-radius: 99px;
      text-transform: uppercase;
      letter-spacing: .06em;
    }

    .status-aktif {
      background: var(--accent-2-soft);
      color: var(--accent-2);
    }

    .status-draft {
      background: var(--panel-2);
      color: var(--muted);
      border: 1px solid var(--border);
    }

    .row-actions {
      display: flex;
      gap: 8px;
    }

    .icon-action {
      background: var(--panel-2);
      border: 1px solid var(--border);
      color: var(--text);
      width: 30px;
      height: 30px;
      border-radius: 7px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      text-decoration: none;
    }

    .icon-action:hover {
      border-color: var(--accent);
    }

    .icon-action.danger:hover {
      border-color: var(--danger);
      color: var(--danger);
    }

    .empty-row td {
      text-align: center;
      padding: 50px 20px;
      color: var(--muted);
      font-family: var(--mono);
      font-size: 13px;
    }

    .overlay {
      position: fixed;
      inset: 0;
      background: rgba(8, 8, 9, .65);
      z-index: 60;
      opacity: 0;
      pointer-events: none;
      transition: opacity .18s;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .overlay.show {
      opacity: 1;
      pointer-events: auto;
    }

    .modal {
      background: var(--panel);
      border: 1px solid var(--border);
      border-radius: 14px;
      width: min(560px, 100%);
      max-height: 88vh;
      overflow-y: auto;
      transform: translateY(14px);
      transition: transform .2s;
    }

    .overlay.show .modal {
      transform: translateY(0);
    }

    .modal-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 22px;
      border-bottom: 1px solid var(--border);
      position: sticky;
      top: 0;
      background: var(--panel);
    }

    .modal-head h3 {
      margin: 0;
      font-family: var(--mono);
      font-size: 16px;
    }

    .modal-close {
      background: none;
      border: none;
      color: var(--muted);
      font-size: 20px;
      cursor: pointer;
    }

    .modal-body {
      padding: 22px;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    @media(max-width:480px) {
      .form-row {
        grid-template-columns: 1fr;
      }
    }

    .field {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .field label {
      font-family: var(--mono);
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: var(--muted);
    }

    .field input,
    .field select,
    .field textarea {
      background: var(--panel-2);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 10px 12px;
      color: var(--text);
      font-family: var(--sans);
      font-size: 14px;
      outline: none;
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
      border-color: var(--accent-2);
    }

    .field textarea {
      resize: vertical;
      min-height: 70px;
      font-family: var(--sans);
    }

    .field .hint {
      font-size: 11px;
      color: var(--muted);
    }

    .field.error input,
    .field.error select {
      border-color: var(--danger);
    }

    .field .err-msg {
      font-size: 11px;
      color: var(--danger);
      display: none;
    }

    .field.error .err-msg {
      display: block;
    }

    .format-group {
      display: flex;
      gap: 16px;
    }

    .format-group label {
      display: flex;
      align-items: center;
      gap: 7px;
      font-family: var(--sans);
      font-size: 13.5px;
      color: var(--text);
      text-transform: none;
      letter-spacing: 0;
    }

    .status-toggle {
      display: flex;
      gap: 8px;
    }

    .status-toggle button {
      flex: 1;
      font-family: var(--mono);
      font-size: 12px;
      padding: 9px;
      border-radius: 8px;
      border: 1px solid var(--border);
      background: var(--panel-2);
      color: var(--muted);
      cursor: pointer;
    }

    .status-toggle button.active[data-val="aktif"] {
      background: var(--accent-2-soft);
      border-color: var(--accent-2);
      color: var(--accent-2);
    }

    .status-toggle button.active[data-val="draft"] {
      background: var(--panel-2);
      border-color: var(--text);
      color: var(--text);
    }

    .modal-foot {
      padding: 18px 22px;
      border-top: 1px solid var(--border);
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      position: sticky;
      bottom: 0;
      background: var(--panel);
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

    .toast.danger {
      border-color: var(--danger);
    }

    .footer-note {
      margin-top: 24px;
      color: var(--muted);
      font-size: 12px;
      font-family: var(--mono);
      text-align: center;
    }
  </style>
</head>

<body>

  <header>
    <div class="headbar">
      <a href="#" class="brand">
        <span class="brand-mark">GS</span>
        <span class="brand-name">GEBYY SEQC<span>Admin Panel</span></span>
      </a>
      <div class="head-actions">
        <div class="save-indicator"><i></i><span>Terhubung ke database</span></div>
        <a href="logout.php" class="btn btn-ghost" id="logoutBtn">Logout</a>
      </div>
    </div>
  </header>

  <main>
    <div class="wrap">
      <div class="page-head">
        <div>
          <span class="tag">Kelola Data</span>
          <h1>Daftar Sequencer</h1>
          <p>Tambah, ubah, atau hapus backing track yang tampil di katalog toko.</p>
        </div>
        <div class="head-buttons">
          <button class="btn btn-primary" id="openAddBtn" type="button">+ Tambah Sequencer</button>
        </div>
      </div>

      <div class="stats">
        <div class="stat-card"><b><?= $total_seq ?></b><span>Total sequencer</span></div>
        <div class="stat-card"><b><?= $total_aktif ?></b><span>Aktif di katalog</span></div>
        <div class="stat-card"><b><?= $total_genre ?></b><span>Genre berbeda</span></div>
        <div class="stat-card"><b>Rp<?= number_format($avg_harga, 0, ',', '.') ?></b><span>Rata-rata harga</span></div>
      </div>

      <div class="toolbar">
        <div class="search-box">
          <span>🔍</span>
          <input type="text" id="searchInput" placeholder="Cari judul sequencer...">
        </div>
        <select class="filter-select" id="genreFilter">
          <option value="semua">Semua genre</option>
          <?php foreach (array_keys($genre_set) as $g): ?>
            <option value="<?= htmlspecialchars($g) ?>"><?= htmlspecialchars($g) ?></option>
          <?php endforeach; ?>
        </select>
        <select class="filter-select" id="statusFilter">
          <option value="semua">Semua status</option>
          <option value="aktif">Aktif</option>
          <option value="draft">Draft</option>
        </select>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Judul</th>
              <th>Genre</th>
              <th>Key</th>
              <th>BPM</th>
              <th>Format</th>
              <th>Harga</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody id="tableBody">
            <?php if (empty($rows)): ?>
              <tr class="empty-row">
                <td colspan="8">Belum ada data sequencer. Klik "+ Tambah Sequencer" untuk mulai.</td>
              </tr>
              <?php else: foreach ($rows as $row):
                $formats = trim(($row['wav'] ? 'WAV' : '') . ($row['wav'] && $row['mp3'] ? ' + ' : '') . ($row['mp3'] ? 'MP3' : ''));
                if ($formats === '') $formats = '—';
                $rowData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
              ?>
                <tr data-title="<?= htmlspecialchars(mb_strtolower($row['judul'])) ?>"
                  data-genre="<?= htmlspecialchars($row['genre']) ?>"
                  data-status="<?= htmlspecialchars($row['status']) ?>">
                  <td>
                    <div class="cell-title"><?= htmlspecialchars($row['judul']) ?></div>
                    <?php if (!empty($row['sub_judul'])): ?>
                      <div class="cell-sub"><?= htmlspecialchars($row['sub_judul']) ?></div>
                    <?php endif; ?>
                  </td>
                  <td class="mono"><?= htmlspecialchars($row['genre']) ?></td>
                  <td class="mono"><?= htmlspecialchars($row['musik_key']) ?></td>
                  <td class="mono"><?= (int)$row['bpm'] ?></td>
                  <td class="mono"><?= $formats ?></td>
                  <td class="price-cell">Rp<?= number_format($row['harga'], 0, ',', '.') ?></td>
                  <td><span class="status-pill status-<?= htmlspecialchars($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                  <td>
                    <div class="row-actions">
                      <button type="button" class="icon-action js-edit" data-item="<?= $rowData ?>" title="Ubah">✎</button>
                      <a class="icon-action danger" href="?hapus=<?= (int)$row['id'] ?>" onclick="return confirm('Hapus sequencer ini?');" title="Hapus">🗑</a>
                    </div>
                  </td>
                </tr>
            <?php endforeach;
            endif; ?>
          </tbody>
        </table>
      </div>

      <p class="footer-note">Data tersimpan langsung ke database lewat koneksi.php.</p>
    </div>
  </main>

  <div class="overlay" id="overlay">
    <div class="modal">
      <form method="POST" action="dashboard.php" id="produkForm">
        <input type="hidden" name="id" id="f-id" value="">
        <input type="hidden" name="status" id="f-status-input" value="aktif">

        <div class="modal-head">
          <h3 id="modalTitle">Tambah Sequencer</h3>
          <button type="button" class="modal-close" id="modalClose" aria-label="Tutup">✕</button>
        </div>

        <div class="modal-body">
          <div class="field" id="field-title">
            <label for="f-title">Judul Track *</label>
            <input type="text" id="f-title" name="judul" placeholder="Contoh: Senja di Ufuk">
            <span class="err-msg">Judul wajib diisi.</span>
          </div>

          <div class="form-row">
            <div class="field" id="field-genre">
              <label for="f-genre">Genre *</label>
              <select id="f-genre" name="genre">
                <option value="Pop">Pop</option>
                <option value="Rock">Rock</option>
                <option value="Dangdut">Dangdut</option>
                <option value="Akustik">Akustik</option>
                <option value="Rohani">Rohani</option>
                <option value="Wedding">Wedding</option>
                <option value="Jazz">Jazz</option>
                <option value="EDM">EDM</option>
                <option value="Lainnya">Lainnya</option>
              </select>
            </div>
            <div class="field" id="field-sub">
              <label for="f-sub">Sub-judul / Deskripsi Singkat</label>
              <input type="text" id="f-sub" name="sub_judul" placeholder="Contoh: Pop Ballad Instrumental">
            </div>
          </div>

          <div class="form-row">
            <div class="field" id="field-key">
              <label for="f-key">Key *</label>
              <input type="text" id="f-key" name="musik_key" placeholder="Contoh: C, Am, Bb">
              <span class="err-msg">Key wajib diisi.</span>
            </div>
            <div class="field" id="field-bpm">
              <label for="f-bpm">BPM *</label>
              <input type="number" id="f-bpm" name="bpm" placeholder="Contoh: 96" min="20" max="300">
              <span class="err-msg">BPM harus angka 20–300.</span>
            </div>
          </div>

          <div class="form-row">
            <div class="field" id="field-price">
              <label for="f-price">Harga (Rp) *</label>
              <input type="number" id="f-price" name="harga" placeholder="Contoh: 45000" min="0" step="1000">
              <span class="err-msg">Harga wajib diisi.</span>
            </div>
            <div class="field">
              <label>Format File</label>
              <div class="format-group">
                <label><input type="checkbox" id="f-wav" name="wav" checked> WAV</label>
                <label><input type="checkbox" id="f-mp3" name="mp3" checked> MP3 320kbps</label>
              </div>
            </div>
          </div>

          <div class="field">
            <label>Status</label>
            <div class="status-toggle" id="statusToggle">
              <button type="button" data-val="aktif" class="active">Aktif</button>
              <button type="button" data-val="draft">Draft</button>
            </div>
            <span class="hint">Draft tidak tampil di katalog toko.</span>
          </div>

          <div class="field">
            <label for="f-notes">Catatan Internal (opsional)</label>
            <textarea id="f-notes" name="notes" placeholder="Catatan untuk tim, mis. sumber file, revisi, dll."></textarea>
          </div>
        </div>

        <div class="modal-foot">
          <button type="button" class="btn btn-ghost" id="cancelBtn">Batal</button>
          <button type="submit" class="btn btn-primary" name="simpan" id="saveBtn">Simpan Sequencer</button>
        </div>
      </form>
    </div>
  </div>

  <div class="toast" id="toast"></div>

  <script>
    // ===== Toast dari flash message PHP =====
    const flashSuccess = <?= json_encode($flash_success) ?>;
    const flashError = <?= json_encode($flash_error) ?>;

    let toastTimer;

    function showToast(msg, danger) {
      const t = document.getElementById('toast');
      t.textContent = msg;
      t.classList.toggle('danger', !!danger);
      t.classList.add('show');
      clearTimeout(toastTimer);
      toastTimer = setTimeout(() => t.classList.remove('show'), 2200);
    }
    if (flashSuccess) showToast(flashSuccess, false);
    if (flashError) showToast(flashError, true);

    // ===== Modal open/close =====
    const overlay = document.getElementById('overlay');
    const form = document.getElementById('produkForm');
    const modalTitle = document.getElementById('modalTitle');
    const statusToggle = document.getElementById('statusToggle');
    const statusInput = document.getElementById('f-status-input');

    function openModal() {
      overlay.classList.add('show');
    }

    function closeModal() {
      overlay.classList.remove('show');
      clearErrors();
    }

    function setStatus(val) {
      statusInput.value = val;
      statusToggle.querySelectorAll('button').forEach(b => b.classList.toggle('active', b.dataset.val === val));
    }

    function resetForm() {
      form.reset();
      document.getElementById('f-id').value = '';
      document.getElementById('f-wav').checked = true;
      document.getElementById('f-mp3').checked = true;
      setStatus('aktif');
      clearErrors();
    }

    function clearErrors() {
      document.querySelectorAll('.field.error').forEach(f => f.classList.remove('error'));
    }

    document.getElementById('openAddBtn').addEventListener('click', () => {
      modalTitle.textContent = 'Tambah Sequencer';
      resetForm();
      openModal();
    });

    document.getElementById('modalClose').addEventListener('click', closeModal);
    document.getElementById('cancelBtn').addEventListener('click', closeModal);
    overlay.addEventListener('click', e => {
      if (e.target === overlay) closeModal();
    });

    statusToggle.addEventListener('click', e => {
      const btn = e.target.closest('button[data-val]');
      if (!btn) return;
      setStatus(btn.dataset.val);
    });

    // ===== Edit: isi form dari data baris =====
    document.querySelectorAll('.js-edit').forEach(btn => {
      btn.addEventListener('click', () => {
        const item = JSON.parse(btn.dataset.item);
        modalTitle.textContent = 'Ubah Sequencer';
        document.getElementById('f-id').value = item.id;
        document.getElementById('f-title').value = item.judul || '';
        document.getElementById('f-genre').value = item.genre || 'Pop';
        document.getElementById('f-sub').value = item.sub_judul || '';
        document.getElementById('f-key').value = item.musik_key || '';
        document.getElementById('f-bpm').value = item.bpm || '';
        document.getElementById('f-price').value = item.harga || '';
        document.getElementById('f-wav').checked = Number(item.wav) === 1;
        document.getElementById('f-mp3').checked = Number(item.mp3) === 1;
        document.getElementById('f-notes').value = item.notes || '';
        setStatus(item.status === 'draft' ? 'draft' : 'aktif');
        clearErrors();
        openModal();
      });
    });

    // ===== Validasi ringan di sisi klien (validasi asli tetap di server) =====
    form.addEventListener('submit', (e) => {
      clearErrors();
      let ok = true;
      const title = document.getElementById('f-title').value.trim();
      const key = document.getElementById('f-key').value.trim();
      const bpm = Number(document.getElementById('f-bpm').value);
      const price = document.getElementById('f-price').value;

      if (!title) {
        document.getElementById('field-title').classList.add('error');
        ok = false;
      }
      if (!key) {
        document.getElementById('field-key').classList.add('error');
        ok = false;
      }
      if (!bpm || bpm < 20 || bpm > 300) {
        document.getElementById('field-bpm').classList.add('error');
        ok = false;
      }
      if (price === '') {
        document.getElementById('field-price').classList.add('error');
        ok = false;
      }

      if (!ok) e.preventDefault();
    });

    // ===== Filter tabel (search, genre, status) — murni di sisi klien =====
    const searchInput = document.getElementById('searchInput');
    const genreFilter = document.getElementById('genreFilter');
    const statusFilter = document.getElementById('statusFilter');
    const tableBody = document.getElementById('tableBody');

    function applyFilters() {
      const term = searchInput.value.trim().toLowerCase();
      const genreVal = genreFilter.value;
      const statusVal = statusFilter.value;
      let anyVisible = false;

      tableBody.querySelectorAll('tr[data-title]').forEach(tr => {
        const matchSearch = tr.dataset.title.includes(term);
        const matchGenre = genreVal === 'semua' || tr.dataset.genre === genreVal;
        const matchStatus = statusVal === 'semua' || tr.dataset.status === statusVal;
        const show = matchSearch && matchGenre && matchStatus;
        tr.style.display = show ? '' : 'none';
        if (show) anyVisible = true;
      });

      let emptyRow = tableBody.querySelector('.js-empty-filter');
      if (!anyVisible) {
        if (!emptyRow) {
          emptyRow = document.createElement('tr');
          emptyRow.className = 'empty-row js-empty-filter';
          emptyRow.innerHTML = '<td colspan="8">Tidak ada sequencer yang cocok dengan filter.</td>';
          tableBody.appendChild(emptyRow);
        }
      } else if (emptyRow) {
        emptyRow.remove();
      }
    }

    searchInput.addEventListener('input', applyFilters);
    genreFilter.addEventListener('change', applyFilters);
    statusFilter.addEventListener('change', applyFilters);
  </script>
</body>

</html>