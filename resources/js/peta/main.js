// Peta choropleth 2D (SVG) untuk dashboard analitik.
// Tiga mode: Indonesia per provinsi (tab Pemerataan), kab/kota satu provinsi, dan satu kab/kota yang disorot.
import { KOSONG, MENERIMA, SKALA_NASIONAL, aman, angka, berat, persen, rupiah, warnaNasional } from './data.js';

const akar = document.getElementById('peta-zakat');
const $ = (id) => document.getElementById(id);
const panggung = $('panggung');
const tip = $('tip');
const slug = (s) => s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
const ambil = async (url) => {
    const r = await fetch(url, { headers: { Accept: 'application/json' } });
    if (!r.ok) throw new Error(`gagal memuat data (${r.status})`);
    return r.json();
};

const modeProvinsi = akar.dataset.provinsi || null; // halaman provinsi / kab-kota
const modeKab = akar.dataset.kab || null; // halaman kab/kota: hanya wilayah ini yang disorot
const statusKab = JSON.parse(akar.dataset.status || '{}');
const menerima = (nama) => statusKab[nama] === 'menerima';

let geo = [];
let data = { provinsi: {}, kabkota: {} };

const dasar = () => $('f-warna')?.value || 'uang'; // 'uang' | 'beras'
const format = () => (dasar() === 'uang' ? rupiah : berat);
const nilaiProvinsi = (nama) => data.provinsi[nama]?.[dasar()] || 0;
const terbesar = () => Math.max(0, ...Object.keys(data.provinsi).map(nilaiProvinsi));
const kab = (nama) => data.kabkota[modeProvinsi]?.[nama] || { panti: 0, mustahik: 0, uang: 0, uang_tersalur: 0, beras: 0, beras_tersalur: 0 };

/* ---------- Gambar ---------- */
function gambar() {
    // Di halaman kab/kota peta diperbesar ke wilayah itu; tetangganya tetap terlihat di tepi.
    const fokus = (modeKab && geo.filter((g) => g.nama === modeKab)) || [];
    const titik = (fokus.length ? fokus : geo).flatMap((g) => g.poligon.flat());
    const xs = titik.map((t) => t[0]);
    const ys = titik.map((t) => -t[1]);
    const [x0, y0] = [Math.min(...xs), Math.min(...ys)];
    const [l, t] = [Math.max(...xs) - x0, Math.max(...ys) - y0];
    const tepi = fokus.length ? Math.max(l, t) * 0.9 : Math.max(l, t) * 0.01;
    const jalur = (poligon) => poligon.map((c) => `M${c.map(([a, b]) => `${a.toFixed(3)},${(-b).toFixed(3)}`).join('L')}Z`).join('');
    panggung.innerHTML = `<svg viewBox="${x0 - tepi} ${y0 - tepi} ${l + tepi * 2} ${t + tepi * 2}" preserveAspectRatio="xMidYMid meet">${geo
        .map((g) => `<g data-nama="${aman(g.nama)}"><path d="${jalur(g.poligon)}"/></g>`)
        .join('')}</svg>`;

    panggung.querySelectorAll('g[data-nama]').forEach((g) => {
        const nama = g.dataset.nama;
        g.addEventListener('mouseenter', () => {
            g.parentNode.appendChild(g); // batas yang disorot tidak tertutup tetangga
            g.classList.add('sorot');
        });
        g.addEventListener('mousemove', (e) => tampilTip(e, isiTip(nama)));
        g.addEventListener('mouseleave', () => {
            g.classList.remove('sorot');
            tip.hidden = true;
        });
        g.addEventListener('click', () => klik(nama));
    });
}

function warnai() {
    const maks = terbesar();
    panggung.querySelectorAll('g[data-nama]').forEach((g) => {
        const nama = g.dataset.nama;
        let warna;
        let bisa = false;
        if (!modeProvinsi) {
            warna = warnaNasional(nilaiProvinsi(nama), maks);
            bisa = true;
        } else if (modeKab) {
            warna = nama === modeKab ? (menerima(nama) ? MENERIMA : '#a3a08f') : KOSONG;
            g.classList.toggle('redup', nama !== modeKab);
        } else {
            warna = menerima(nama) ? MENERIMA : KOSONG;
            bisa = menerima(nama);
        }
        g.querySelector('path').setAttribute('fill', warna);
        g.classList.toggle('bisa', bisa);
    });
}

/* ---------- Tooltip, panel, legenda ---------- */
function isiTip(nama) {
    if (!modeProvinsi) {
        const d = data.provinsi[nama];
        if (!d) return `<b>${aman(nama)}</b>`;
        const [nilai, tersalur] = [d[dasar()], d[`${dasar()}_tersalur`]];
        return `<b>${aman(nama)}</b>`
            + (nilai > 0
                ? `<span class="nilai">${format()(nilai)}</span><small>${persen(tersalur, nilai)}% sudah sampai di panti</small>`
                : `<small>Belum menerima ${dasar() === 'uang' ? 'uang' : 'beras'} zakat</small>`)
            + `<small>${angka(d.panti)} panti mitra · klik untuk rincian</small>`;
    }
    const w = kab(nama);
    if (modeKab && nama !== modeKab) return `<b>${aman(nama)}</b>`;
    const ket = menerima(nama) ? `${rupiah(w.uang)} · ${berat(w.beras)}` : 'Belum menerima zakat';
    const klikTeks = !modeKab && menerima(nama) ? ' · klik untuk lihat panti' : '';
    return `<b>${aman(nama)}</b><small>${ket}</small><small>${angka(w.panti)} panti mitra${klikTeks}</small>`;
}

function tampilTip(e, html) {
    tip.hidden = !html;
    if (!html) return;
    tip.innerHTML = html;
    const kiri = e.clientX + 16 + tip.offsetWidth > innerWidth ? e.clientX - tip.offsetWidth - 16 : e.clientX + 16;
    tip.style.left = `${kiri}px`;
    tip.style.top = `${Math.min(e.clientY + 16, innerHeight - tip.offsetHeight - 8)}px`;
}

function tulisPanel() {
    const panel = $('panel');
    if (!panel) return;
    const semua = Object.entries(data.provinsi);
    const k = dasar();
    const urut = semua.filter(([, v]) => v[k] > 0).sort((a, b) => b[1][k] - a[1][k]);
    const kosong = semua.filter(([, v]) => !(v[k] > 0)).map(([n]) => n);
    const total = semua.reduce((s, [, v]) => s + v[k], 0);
    const puncak = urut[0]?.[1][k] || 1;
    const jenis = k === 'uang' ? 'uang zakat' : 'beras zakat';

    panel.innerHTML = urut.length
        ? `<p class="angka-panel">${format()(total)}</p><p class="redup">${jenis} diterima ${urut.length} provinsi</p>`
            + `<h3>Paling banyak menerima</h3><ol>${urut.slice(0, 6).map(([n, v]) => `<li><span>${aman(n)}</span><b>${format()(v[k])}</b><i style="--w:${((v[k] / puncak) * 100).toFixed(1)}%"></i></li>`).join('')}</ol>`
            + `<h3>Belum menerima</h3><p class="kecil-daftar">${kosong.length ? `${kosong.length} provinsi: ${kosong.slice(0, 6).map(aman).join(', ')}${kosong.length > 6 ? ', dan lainnya' : ''}` : 'Semua provinsi sudah menerima.'}</p>`
        : `<p class="redup">Belum ada ${jenis} untuk filter ini.</p>`;
}

function tulisLegenda() {
    const kotak = (warna, teks) => `<span class="kotak"><i style="background:${warna}"></i>${teks}</span>`;
    let html;
    if (modeKab) html = kotak(menerima(modeKab) ? MENERIMA : '#a3a08f', aman(modeKab)) + kotak(KOSONG, 'Kab/kota lain');
    else if (modeProvinsi) html = kotak(MENERIMA, 'Sudah menerima') + kotak(KOSONG, 'Belum menerima');
    else {
        const naik = [...SKALA_NASIONAL].reverse();
        html = `<div class="tangga"><div>${naik.map(([, w]) => `<i style="background:${w}"></i>`).join('')}</div><p><span>Sedikit</span><span>Terbanyak</span></p></div>${kotak(KOSONG, 'Belum menerima')}`;
    }
    $('legenda').innerHTML = html;
}

/* ---------- Klik ---------- */
function pergiKe(alamat) {
    panggung.classList.add('pergi');
    setTimeout(() => { location.href = alamat; }, 150);
}
function klik(nama) {
    if (!modeProvinsi && akar.dataset.halaman) pergiKe(`${akar.dataset.halaman}/${slug(nama)}`);
    else if (modeProvinsi && !modeKab && menerima(nama)) pergiKe(`${location.pathname.replace(/\/$/, '')}/${slug(nama)}`);
}

/* ---------- Muat ---------- */
async function muat() {
    const tetap = JSON.parse(akar.dataset.filter || '{}');
    const q = new URLSearchParams();
    for (const nama of ['jenis', 'dari', 'sampai', 'ramadan']) if (tetap[nama]) q.set(nama, tetap[nama]);
    data = await ambil(`${akar.dataset.url}?${q}`);
    warnai();
    tulisPanel();
    tulisLegenda();
}

(async () => {
    try {
        geo = await ambil(modeProvinsi ? `${akar.dataset.geo}/kabkota/${slug(modeProvinsi)}.json` : `${akar.dataset.geo}/provinsi.json`);
        gambar();
        await muat();
        $('f-warna')?.addEventListener('change', () => { warnai(); tulisPanel(); });
    } catch (e) {
        panggung.innerHTML = `<p class="kosong">Peta tidak bisa dimuat (${aman(e.message)}). Coba muat ulang halaman.</p>`;
    }
})();
