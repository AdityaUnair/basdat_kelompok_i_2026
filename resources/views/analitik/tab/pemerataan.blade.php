@php
    $m = $data['merata'];
    $z = $data['muzakki'];
    $a = $data['aliran'];
    $tampil = ($f['jenis'] ?? null) === 'mal' ? 'maal' : 'fitrah';
    $filterPeta = array_filter(['dari' => $f['dari'], 'sampai' => $f['sampai'], 'jenis' => $f['jenis'] ?? null, 'ramadan' => ! empty($f['ramadan']) ? 1 : null]);
    // Warna sama dengan legenda peta (resources/js/peta/data.js).
    $kategori = [
        'sangat_terjangkau' => ['Sangat terjangkau', '75–100', '#325c1c', '#fff'],
        'cukup' => ['Cukup', '50–74', '#6f9a4b', '#fff'],
        'kurang' => ['Kurang', '25–49', '#ffc933', '#4a3a05'],
        'sangat_kurang' => ['Sangat kurang', '1–24', '#e8892b', '#fff'],
        'belum_tersentuh' => ['Belum tersentuh', '0', '#d7d3c4', '#4b5145'],
    ];
    $perMustahik = ['fitrah' => fn ($v) => $angka($v, $v < 10 ? 1 : 0).' kg', 'maal' => fn ($v) => $rupiah($v)];
    $diterima = ['fitrah' => $beras, 'maal' => $rupiah];
    $kpiMerata = array_filter(['fitrah' => 'Merata · beras fitrah', 'maal' => 'Merata · zakat maal'], fn ($judul, $jenis) => $m[$jenis] !== null, ARRAY_FILTER_USE_BOTH);
    $maksFrek = max(1, ...array_values($z['frekuensi']));
@endphp

<div @class(['baris', 'kpi', 'tiga' => count($kpiMerata) === 1])>
    @foreach ($kpiMerata as $jenis => $judul)
        @php($d = $m[$jenis])
        <div class="kartu">
            <small>{{ $judul }}</small>
            <strong>{{ $angka($d['merata']) }} <span>/ {{ $angka($d['berpanti']) }}</span></strong>
            <span>kab/kota berpanti dengan indeks 50 ke atas</span>
            <div @class(['meter', 'emas' => $jenis === 'maal'])><i style="width:{{ $persen($d['merata'], $d['berpanti']) }}%"></i></div>
        </div>
    @endforeach
    <div class="kartu">
        <small>Muzakki berzakat</small>
        <strong>{{ $angka($z['aktif']) }}</strong>
        <span>{{ $persen($z['berulang'], $z['aktif']) }}% berzakat lebih dari sekali</span>
    </div>
    <div class="kartu">
        <small>Zakat lintas provinsi</small>
        <strong>{{ $persen($a['lintas'], $a['transaksi']) }}%</strong>
        <span>{{ $angka($a['lintas']) }} dari {{ $angka($a['transaksi']) }} transaksi</span>
        <div class="meter emas"><i style="width:{{ $persen($a['lintas'], $a['transaksi']) }}%"></i></div>
    </div>
</div>

<section class="kartu">
    <div class="kartu-kepala">
        <div><h2>Peta persebaran zakat</h2><p>Klik provinsi untuk melihat kabupaten/kota dan panti di dalamnya</p></div>
        <div class="kartu-kendali">
            <select id="f-warna" class="kecil" aria-label="Warnai peta berdasarkan" style="appearance:auto;height:34px;border:1px solid #e6e1d3;border-radius:9px;padding:0 8px;font:600 13px 'Plus Jakarta Sans',sans-serif">
                <option value="uang">Warnai menurut uang</option><option value="beras">Warnai menurut beras</option>
            </select>
        </div>
    </div>
    <div id="peta-zakat" data-url="{{ route('analitik.peta.data') }}" data-geo="{{ asset('geo') }}" data-halaman="{{ url('/analitik/provinsi') }}" data-filter='@json($filterPeta)'>
        <div id="remah"></div>
        <div id="panggung" role="img" aria-label="Peta Indonesia persebaran zakat"></div>
        <div id="legenda"></div>
    </div>
</section>

<div class="baris lebar-sempit">
    <section class="kartu" data-tampil="{{ $tampil }}">
        <div class="kartu-kepala">
            <div><h2>Kab/kota paling tertinggal</h2><p>Punya panti mitra, penerimaan per mustahik terendah di provinsinya</p></div>
            <div class="kartu-kendali">@include('analitik._saklar')</div>
        </div>
        @foreach (['fitrah', 'maal'] as $jenis)
            <div class="tabel-wadah hanya-{{ $jenis }}">
                <table class="tabel">
                    <thead><tr><th>Kabupaten/kota</th><th class="ang">Panti</th><th class="ang">Mustahik</th><th class="ang">Diterima</th><th class="ang">Per mustahik</th><th class="ang">Indeks</th></tr></thead>
                    <tbody>
                        @forelse ($m[$jenis]['tertinggal'] ?? [] as $r)
                            @php([, , $latar, $teks] = $kategori[$r['kategori']])
                            <tr>
                                <td><b>{{ $r['kab_kota'] }}</b><small class="sub">{{ $r['provinsi'] }}</small></td>
                                <td class="ang">{{ $angka($r['panti']) }}</td>
                                <td class="ang">{{ $angka($r['mustahik']) }}</td>
                                <td class="ang">{{ $r['diterima'] > 0 ? $diterima[$jenis]($r['diterima']) : '–' }}</td>
                                <td class="ang">{{ $r['diterima'] > 0 ? $perMustahik[$jenis]($r['per_mustahik']) : '–' }}</td>
                                <td class="ang"><span class="indeks" style="--bg:{{ $latar }};--fg:{{ $teks }}" title="{{ $kategori[$r['kategori']][0] }}">{{ $r['indeks'] }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="kosong">Belum ada kab/kota berpanti pada filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endforeach
    </section>
    <section class="kartu" data-tampil="{{ $tampil }}">
        <div class="kartu-kepala">
            <div><h2>Sebaran indeks</h2><p>Jumlah kab/kota berpanti per kategori</p></div>
            <div class="kartu-kendali">@include('analitik._saklar')</div>
        </div>
        @foreach (['fitrah', 'maal'] as $jenis)
            <div class="hanya-{{ $jenis }}">
                @if ($m[$jenis])
                    @php($maks = max(1, ...array_values($m[$jenis]['kategori'])))
                    <div class="angka-besar"><strong>{{ $m[$jenis]['rata_indeks'] }}</strong><span>rata-rata indeks dari {{ $angka($m[$jenis]['berpanti']) }} kab/kota</span></div>
                    <div class="hbar nama-lebar">
                        @foreach ($kategori as $kode => [$nama, $rentang, $latar])
                            @php($n = $m[$jenis]['kategori'][$kode])
                            <span class="nm">{{ $nama }}<small>indeks {{ $rentang }}</small></span>
                            <span class="jl"><i style="width:{{ round($n / $maks * 100, 1) }}%;background:{{ $latar }};--i:{{ $loop->index }}"></i></span>
                            <span class="ang">{{ $angka($n) }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </section>
</div>

<div class="baris lebar-sempit">
    <section class="kartu">
        <div class="kartu-kepala"><div><h2>Asal muzakki</h2><p>Delapan provinsi dengan muzakki terbanyak</p></div></div>
        <div class="tabel-wadah">
            <table class="tabel">
                <thead><tr><th>Provinsi</th><th class="ang">Muzakki</th><th class="ang">Transaksi</th><th class="ang">Beras fitrah</th><th class="ang">Zakat maal</th><th class="ang">Ke panti sendiri</th></tr></thead>
                <tbody>
                    @forelse ($z['asal'] as $r)
                        <tr>
                            <td class="nw"><b>{{ $r['provinsi'] }}</b></td>
                            <td class="ang">{{ $angka($r['muzakki']) }}</td>
                            <td class="ang">{{ $angka($r['transaksi']) }}</td>
                            <td class="ang">{{ $r['kg'] > 0 ? $beras($r['kg']) : '–' }}</td>
                            <td class="ang">{{ $r['rp'] > 0 ? $rupiah($r['rp']) : '–' }}</td>
                            <td class="ang">{{ $persen($r['sendiri'], $r['transaksi']) }}%</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="kosong">Belum ada muzakki pada filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section class="kartu">
        <div class="kartu-kepala"><div><h2>Frekuensi berzakat</h2><p>Jumlah muzakki menurut banyaknya transaksi</p></div></div>
        @if ($z['aktif'] > 0)
            <div class="angka-besar"><strong>{{ $angka($a['transaksi'] / $z['aktif'], 1) }}</strong><span>transaksi per muzakki</span></div>
            <div class="hbar nama-lebar">
                @foreach ($z['frekuensi'] as $label => $n)
                    <span class="nm">{{ $label }}</span>
                    <span class="jl"><i style="width:{{ round($n / $maksFrek * 100, 1) }}%;--i:{{ $loop->index }}"></i></span>
                    <span class="ang">{{ $angka($n) }}</span>
                @endforeach
            </div>
        @else
            <p class="kosong">Belum ada muzakki pada filter ini.</p>
        @endif
    </section>
</div>

<section class="kartu">
    <div class="kartu-kepala"><div><h2>Arus zakat antarprovinsi</h2><p>Dari provinsi tempat muzakki ke provinsi tempat panti</p></div></div>
    <div class="tabel-wadah">
        <table class="tabel">
            <thead><tr><th>Muzakki dari</th><th>Panti di</th><th class="ang">Transaksi</th><th class="ang">Beras fitrah</th><th class="ang">Zakat maal</th></tr></thead>
            <tbody>
                @forelse ($a['arus'] as $r)
                    <tr>
                        <td>{{ $r['asal'] }}</td><td><b>{{ $r['tujuan'] }}</b></td>
                        <td class="ang">{{ $angka($r['transaksi']) }}</td>
                        <td class="ang">{{ $r['kg'] > 0 ? $beras($r['kg']) : '–' }}</td>
                        <td class="ang">{{ $r['rp'] > 0 ? $rupiah($r['rp']) : '–' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="kosong">Belum ada zakat lintas provinsi pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
<p class="dash-kaki">Batas wilayah © Badan Informasi Geospasial, dipakai untuk pendidikan non-komersial, diolah dari github.com/dmxsan/indonesia-admin-boundaries.</p>
