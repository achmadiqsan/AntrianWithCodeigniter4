<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf" content="<?= csrf_hash() ?>">
<title>Antrian</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800;900&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100vh;padding:24px;display:flex;flex-direction:column;gap:18px;background:#EEF3E6;color:#1F3D2B;font-family:Nunito,sans-serif}
header,footer{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
header img{width:76px;height:76px;border-radius:50%;border:4px solid #A8C66C}
h1{margin:0;font-size:36px;font-weight:900}
.sub{font-size:18px;font-weight:700;color:#4A6B3A}
.grow{flex:1}
main{flex:1;display:grid;grid-template-columns:400px 1fr;gap:18px}
.kiri{display:grid;grid-template-rows:1fr 1.3fr;gap:18px}
section{display:flex;flex-direction:column;justify-content:center;align-items:center;border-radius:28px;background:#fff;font-weight:800}
#tanggal{font-size:48px;font-weight:900}
.next{background:#CFE0AE;border-radius:28px 100px}
#berikut{font-size:112px;font-weight:900}
.now{position:relative;overflow:hidden;background:#1F3D2B;color:#DCEBBE;font-size:26px}
.now svg{position:absolute;left:0;bottom:0;width:100%;height:170px}
.now div{position:relative}
#sekarang{font-size:clamp(120px,22vw,270px);font-weight:900;line-height:1.15;color:#FFD375}
footer{background:#fff;border-radius:24px;padding:14px}
input,button{height:52px;border-radius:26px;font:800 17px Nunito,sans-serif;color:#1F3D2B}
input{width:180px;padding:0 16px;border:2px solid #A8C66C;border-radius:14px}
button{padding:0 24px;border:0;cursor:pointer;background:#DCE7CF}
button:disabled{opacity:.5;cursor:wait}
.utama{background:#3D6B38;color:#fff}.ulang{background:#FFD375}.keluar{background:#6B4E32;color:#fff}
@media(max-width:850px){main{grid-template-columns:1fr}.now{min-height:360px}}
</style>
</head>
<body>
<header>
  <img src="<?= base_url('assets/logo.png') ?>" alt="Logo PT. Ihsan Amaliyah">
  <div class="grow"><h1>Rawa Aopa Watumohai</h1><div class="sub">Aplikasi Pemanggil Antrian</div></div>
  <button class="tutup" aria-label="Tutup jendela">×</button>
</header>
<main>
  <div class="kiri">
    <section>Tanggal<div id="tanggal"></div></section>
    <section class="next">Antrian selanjutnya<div id="berikut"></div></section>
  </div>
  <section class="now">
    <svg aria-hidden="true" viewBox="0 0 730 200" preserveAspectRatio="none">
      <path d="M0 90Q180 20 380 100T730 70V200H0Z" fill="#2F5A3A"/>
      <path d="M40 165L75 60L110 165ZM95 170L122 92L150 170ZM590 170L622 85L655 170ZM640 165L678 45L716 165Z" fill="#4F7A4A"/>
      <path d="M0 160Q220 120 420 165T730 150V200H0Z" fill="#6E9A52"/>
    </svg>
    <div>Antrian sekarang</div>
    <div id="sekarang"><?= esc($nomor) ?></div>
  </section>
</main>
<footer>
  <input id="input" inputmode="numeric" maxlength="4" aria-label="Nomor antrian manual" placeholder="Nomor antrian">
  <button id="manual">Set antrian manual</button>
  <div class="grow"></div>
  <span id="pesan" role="alert"></span>
  <button id="selanjutnya" class="utama">Panggil selanjutnya</button>
  <button id="ulang" class="ulang">Panggil ulang</button>
  <button class="tutup keluar">Keluar</button>
</footer>
<script>const BASE = <?= json_encode(rtrim(base_url(), '/') . '/') ?>, URL_AKSI = <?= json_encode(rtrim(site_url('antrian'), '/') . '/') ?>;</script>
<script src="<?= base_url('js/antrian.js') ?>"></script>
</body>
</html>
