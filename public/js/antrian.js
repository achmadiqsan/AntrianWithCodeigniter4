const MAKS = 9999;
const $ = id => document.getElementById(id);
const SATUAN = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh',
  'delapan', 'sembilan', 'sepuluh', 'sebelas'];
let sedang = false;

function terbilang(x) {
  if (x <= 0) return [];
  if (x < 12) return [SATUAN[x]];
  if (x < 20) return [...terbilang(x - 10), 'belas'];
  if (x < 100) return [...terbilang(Math.floor(x / 10)), 'puluh', ...terbilang(x % 10)];
  if (x < 200) return ['seratus', ...terbilang(x - 100)];
  if (x < 1000) return [...terbilang(Math.floor(x / 100)), 'ratus', ...terbilang(x % 100)];
  if (x < 2000) return ['seribu', ...terbilang(x - 1000)];
  return [...terbilang(Math.floor(x / 1000)), 'ribu', ...terbilang(x % 1000)];
}

function putar(kata) {
  return new Promise((selesai, gagal) => {
    const audio = new Audio(`${BASE}audio/${kata}.wav`);
    const error = () => gagal(new Error(`Gagal memutar: ${kata}.wav`));
    audio.onended = selesai;
    audio.onerror = error;
    audio.play().catch(error);
  });
}

function tampil(n) {
  $('sekarang').textContent = n;
  $('berikut').textContent = n < MAKS ? n + 1 : '-';
}

function kunci(status) {
  sedang = status;
  ['manual', 'selanjutnya', 'ulang'].forEach(id => $(id).disabled = status);
}

async function kirim(aksi, data = {}) {
  const meta = document.querySelector('meta[name=csrf]');
  const res = await fetch(URL_AKSI + aksi, {
    method: 'POST',
    headers: { 'X-CSRF-TOKEN': meta.content, 'X-Requested-With': 'XMLHttpRequest' },
    body: new URLSearchParams(data),
  });
  const json = await res.json().catch(() => ({}));
  if (json.csrf) meta.content = json.csrf;
  if (!res.ok) throw new Error(json.pesan || 'Server bermasalah. Muat ulang halaman.');
  return json.nomor;
}

async function jalankan(aksi, data, bersuara) {
  if (sedang) return;
  kunci(true);
  $('pesan').textContent = '';
  try {
    const n = await kirim(aksi, data);
    tampil(n);
    if (aksi === 'manual') $('input').value = '';
    if (bersuara && n > 0) {
      for (const kata of ['antrian', ...terbilang(n)]) await putar(kata);
    }
  } catch (e) {
    $('pesan').textContent = e.message;
  } finally {
    kunci(false);
  }
}

const setManual = () => jalankan('manual', { nomor: $('input').value }, false);
$('selanjutnya').onclick = () => jalankan('selanjutnya', {}, true);
$('ulang').onclick = () => jalankan('ulang', {}, true);
$('manual').onclick = setManual;
$('input').oninput = e => e.target.value = e.target.value.replace(/\D/g, '');
$('input').onkeydown = e => { if (e.key === 'Enter') setManual(); };

document.querySelectorAll('.tutup').forEach(b => b.onclick = () => {
  if (sedang) { $('pesan').textContent = 'Tunggu hingga pemanggilan audio selesai.'; return; }
  window.close();
  $('pesan').textContent = 'Jika jendela tidak tertutup, tekan Ctrl+W.';
});
window.onbeforeunload = e => { if (sedang) e.preventDefault(); };

function perbaruiTanggal() {
  const d = new Date(), p = n => String(n).padStart(2, '0');
  const teks = `${p(d.getDate())}-${p(d.getMonth() + 1)}-${d.getFullYear()}`;
  const lama = $('tanggal').textContent;
  $('tanggal').textContent = teks;
  if (lama && lama !== teks && !sedang) location.reload();
}
perbaruiTanggal();
setInterval(perbaruiTanggal, 1000);
tampil(Number($('sekarang').textContent));
