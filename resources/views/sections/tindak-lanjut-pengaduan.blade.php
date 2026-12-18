@php
  $urlPengaduan = function (array $tambah = []) use ($tahun, $status, $cari) {
    $param = array_merge(array_filter(['tahun' => $tahun, 'status' => $status, 'cari' => $cari]), $tambah);
    return route('pengaduan', array_filter($param)) . '#statistik-pengaduan';
  };
  $warnaBar = [
    'proses' => 'bg-amber-500',
    'selesai' => 'bg-emerald-500',
    'tidak_dapat_ditindaklanjuti' => 'bg-slate-400',
  ];
  $fmt = function ($angka) { return rtrim(rtrim(number_format($angka, 1, ',', '.'), '0'), ','); };
@endphp

<!-- SECTION: STATISTIK PENGADUAN -->
<section id="statistik-pengaduan" aria-labelledby="judul-statistik" class="scroll-mt-24">
  <div class="mb-6">
    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200/60 mb-2">Transparansi Layanan</span>
    <h2 id="judul-statistik" class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Statistik Pengaduan</h2>
    <p class="text-sm text-slate-500 mt-1">Rekap pengaduan yang masuk dari seluruh kanal layanan dan perkembangan penanganannya.</p>
  </div>

  @if(count($tahunTersedia) > 0)
    <nav aria-label="Filter tahun" class="flex flex-wrap items-center gap-2 mb-6">
      <span class="text-xs font-semibold text-slate-500 mr-1">Tahun:</span>
      <a href="{{ $urlPengaduan(['tahun' => null]) }}" @if(!$tahun) aria-current="true" @endif
         class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ !$tahun ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200 hover:border-blue-300' }}">Semua</a>
      @foreach($tahunTersedia as $th)
        <a href="{{ $urlPengaduan(['tahun' => $th]) }}" @if($tahun === $th) aria-current="true" @endif
           class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition {{ $tahun === $th ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200 hover:border-blue-300' }}">{{ $th }}</a>
      @endforeach
    </nav>
  @endif

  @if($statistik['total'] === 0)
    <div class="bg-white rounded-3xl border border-slate-200/80 p-8 text-center text-sm text-slate-500">
      Belum ada data pengaduan{{ $tahun ? ' pada tahun ' . $tahun : '' }}.
    </div>
  @else
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
      <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-sm">
        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Pengaduan</div>
        <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ number_format($statistik['total'], 0, ',', '.') }}</div>
      </div>
      @foreach($statistik['status'] as $kode => $st)
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-sm">
          <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ $st['label'] }}</div>
          <div class="text-3xl font-extrabold text-slate-900 mt-1">{{ number_format($st['jumlah'], 0, ',', '.') }}</div>
          <div class="text-xs font-semibold text-slate-500 mt-0.5">{{ $fmt($st['persen']) }}%</div>
        </div>
      @endforeach
    </div>

    @php
      // Grafik batang: aduan masuk (total) dan jumlah per status. Tinggi batang relatif terhadap total.
      $batang = [
        ['label' => 'Aduan Masuk', 'jumlah' => $statistik['total'], 'warna' => 'bg-blue-500'],
      ];
      foreach ($statistik['status'] as $kode => $st) {
        $batang[] = ['label' => $st['label'], 'jumlah' => $st['jumlah'], 'warna' => $warnaBar[$kode]];
      }
      $ringkasanGrafik = collect($batang)->map(function ($b) { return $b['label'] . ' ' . $b['jumlah']; })->implode(', ');
    @endphp
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm mb-4 sm:mb-6">
      <h3 class="text-sm font-bold text-slate-900">Grafik Jumlah Pengaduan</h3>
      <p class="text-xs text-slate-500 mt-0.5">Perbandingan pengaduan masuk dengan statusnya{{ $tahun ? ' pada tahun ' . $tahun : '' }}.</p>
      <div class="mt-5 grid grid-cols-4 gap-2 sm:gap-6" role="img" aria-label="Grafik batang jumlah pengaduan: {{ $ringkasanGrafik }}">
        @foreach($batang as $b)
          @php
            $tinggi = $statistik['total'] > 0 ? ($b['jumlah'] > 0 ? max(round($b['jumlah'] / $statistik['total'] * 100, 1), 3) : 0) : 0;
          @endphp
          <div class="flex flex-col items-center min-w-0">
            <span class="text-lg sm:text-2xl font-extrabold text-slate-900 mb-1">{{ number_format($b['jumlah'], 0, ',', '.') }}</span>
            <div class="h-40 sm:h-52 w-full flex items-end justify-center border-b border-slate-200">
              <div class="w-full max-w-[72px] rounded-t-lg {{ $b['warna'] }}" style="height: {{ $tinggi }}%"></div>
            </div>
            <span class="mt-2 text-[11px] sm:text-xs font-semibold text-slate-600 text-center leading-tight break-words">{{ $b['label'] }}</span>
          </div>
        @endforeach
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
      <!-- Persentase penanganan -->
      <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm">
        <h3 class="text-sm font-bold text-slate-900">Persentase Penanganan</h3>
        <p class="text-xs text-slate-500 mt-0.5">{{ number_format($statistik['status']['selesai']['jumlah'], 0, ',', '.') }} dari {{ number_format($statistik['total'], 0, ',', '.') }} pengaduan telah selesai ditangani.</p>
        <div class="mt-4 flex items-end justify-between">
          <span class="text-4xl font-extrabold text-emerald-600">{{ $fmt($statistik['persen_selesai']) }}%</span>
          <span class="text-xs font-semibold text-slate-500">Selesai</span>
        </div>
        <div class="mt-3 h-3 w-full rounded-full bg-slate-100 overflow-hidden flex" role="img"
             aria-label="Proporsi status: @foreach($statistik['status'] as $st){{ $st['label'] }} {{ $fmt($st['persen']) }}%{{ !$loop->last ? ', ' : '' }}@endforeach">
          @foreach($statistik['status'] as $kode => $st)
            @if($st['jumlah'] > 0)
              <div class="h-full {{ $warnaBar[$kode] }}" style="width: {{ $st['persen'] }}%"></div>
            @endif
          @endforeach
        </div>
        <ul class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-600">
          @foreach($statistik['status'] as $kode => $st)
            <li class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full {{ $warnaBar[$kode] }}"></span>{{ $st['label'] }}</li>
          @endforeach
        </ul>
      </div>

      <!-- Rincian jenis pengaduan -->
      <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm">
        <h3 class="text-sm font-bold text-slate-900">Jenis Pengaduan</h3>
        <ul class="mt-4 space-y-3">
          @foreach($statistik['jenis'] as $j)
            <li>
              <div class="flex items-center justify-between gap-3 text-xs">
                <span class="font-semibold text-slate-700 truncate">{{ $j['label'] }}</span>
                <span class="text-slate-500 shrink-0">{{ number_format($j['jumlah'], 0, ',', '.') }} &bull; {{ $fmt($j['persen']) }}%</span>
              </div>
              <div class="mt-1 h-2 rounded-full bg-slate-100 overflow-hidden">
                <div class="h-full rounded-full bg-blue-500" style="width: {{ $j['persen'] }}%"></div>
              </div>
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  @endif
</section>

<!-- SECTION: TABEL TINDAK LANJUT PENGADUAN -->
<section id="tindak-lanjut" aria-labelledby="judul-tindak-lanjut" class="scroll-mt-24">
  <div class="mb-6">
    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200/60 mb-2">Status Penanganan</span>
    <h2 id="judul-tindak-lanjut" class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Tindak Lanjut Pengaduan</h2>
    <p class="text-sm text-slate-500 mt-1">Daftar pengaduan beserta progres penanganannya. Klik <strong>Detail</strong> untuk melihat isi lengkap dan balasan.</p>
  </div>

  <form method="GET" action="{{ route('pengaduan') }}#tindak-lanjut" class="flex flex-col sm:flex-row gap-3 mb-4">
    @if($tahun)<input type="hidden" name="tahun" value="{{ $tahun }}">@endif
    <input type="search" name="cari" value="{{ $cari }}" maxlength="100" placeholder="Cari nama, isi pengaduan, atau jenis izin..." aria-label="Cari pengaduan"
           class="flex-1 h-11 px-4 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
    <select name="status" aria-label="Filter status" class="h-11 px-4 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
      <option value="">Semua status</option>
      @foreach(\App\Models\ComplaintFollowUp::STATUS as $kode => $label)
        <option value="{{ $kode }}" {{ $status === $kode ? 'selected' : '' }}>{{ $label }}</option>
      @endforeach
    </select>
    <button type="submit" class="h-11 px-5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition">Terapkan</button>
    @if($cari || $status)
      <a href="{{ route('pengaduan', array_filter(['tahun' => $tahun])) }}#tindak-lanjut" class="h-11 inline-flex items-center justify-center px-4 rounded-xl border border-slate-200 bg-white text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a>
    @endif
  </form>

  <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm">
        <caption class="sr-only">Daftar tindak lanjut pengaduan</caption>
        <thead>
          <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-500">
            <th scope="col" class="py-3.5 px-4 whitespace-nowrap">Tanggal Masuk</th>
            <th scope="col" class="py-3.5 px-4">Nama</th>
            <th scope="col" class="py-3.5 px-4">Jenis Izin</th>
            <th scope="col" class="py-3.5 px-4">Jenis Pengaduan</th>
            <th scope="col" class="py-3.5 px-4">Status</th>
            <th scope="col" class="py-3.5 px-4 text-right"><span class="sr-only">Aksi</span></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($tindakLanjut as $row)
            @php
              $detail = [
                'tanggal_masuk' => $row->tanggal_masuk->copy()->locale('id')->translatedFormat('d F Y'),
                'nama' => $row->nama,
                'jenis_izin' => $row->jenis_izin,
                'jenis_pengaduan' => $row->jenis_pengaduan,
                'isi_pengaduan' => $row->isi_pengaduan,
                'tindak_lanjut' => $row->tindak_lanjut ?: 'Belum ada balasan.',
                'instansi' => $row->instansi ?: '-',
                'kanal' => $row->kanal,
                'tanggal_selesai' => $row->tanggal_selesai ? $row->tanggal_selesai->copy()->locale('id')->translatedFormat('d F Y') : '-',
                'status' => $row->status_label,
              ];
            @endphp
            <tr class="hover:bg-slate-50/70 transition">
              <td class="py-3.5 px-4 whitespace-nowrap text-slate-600">{{ $row->tanggal_masuk->copy()->locale('id')->translatedFormat('d M Y') }}</td>
              <td class="py-3.5 px-4 font-semibold text-slate-900">{{ $row->nama }}</td>
              <td class="py-3.5 px-4 text-slate-600">{{ $row->jenis_izin }}</td>
              <td class="py-3.5 px-4 text-slate-600">{{ $row->jenis_pengaduan }}</td>
              <td class="py-3.5 px-4"><span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold border whitespace-nowrap {{ $row->status_warna }}">{{ $row->status_label }}</span></td>
              <td class="py-3.5 px-4 text-right">
                <button type="button" data-tl-detail="{{ json_encode($detail, JSON_UNESCAPED_UNICODE) }}"
                        class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold border border-blue-200 transition">Detail</button>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="py-10 text-center text-sm text-slate-500">
                {{ ($tahun || $status || $cari || $adaData) ? 'Tidak ada data yang sesuai dengan filter.' : 'Belum ada data tindak lanjut pengaduan.' }}
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if($tindakLanjut->hasPages())
    <div class="mt-5">{{ $tindakLanjut->links() }}</div>
  @endif
</section>

<!-- Modal detail tindak lanjut (satu modal, diisi ulang lewat JavaScript) -->
<div id="modalTindakLanjut" class="hidden fixed inset-0 z-[100] items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="modalTlJudul">
  <div data-tl-tutup class="absolute inset-0 bg-slate-900/60"></div>
  <div class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto bg-white rounded-3xl shadow-2xl p-6 sm:p-8">
    <div class="flex items-start justify-between gap-4 mb-5">
      <div>
        <h3 id="modalTlJudul" class="text-xl font-extrabold text-slate-900">Detail Tindak Lanjut Pengaduan</h3>
        <span id="tl_status" class="inline-block mt-2 px-2.5 py-0.5 rounded-full text-[11px] font-bold border bg-slate-100 text-slate-700 border-slate-300"></span>
      </div>
      <button type="button" data-tl-tutup id="tlTombolTutup" aria-label="Tutup" class="shrink-0 w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xl leading-none">&times;</button>
    </div>
    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
      <div><dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Tanggal Masuk</dt><dd id="tl_tanggal_masuk" class="mt-0.5 text-slate-900"></dd></div>
      <div><dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Nama</dt><dd id="tl_nama" class="mt-0.5 text-slate-900"></dd></div>
      <div><dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Jenis Izin</dt><dd id="tl_jenis_izin" class="mt-0.5 text-slate-900"></dd></div>
      <div><dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Jenis Pengaduan</dt><dd id="tl_jenis_pengaduan" class="mt-0.5 text-slate-900"></dd></div>
      <div><dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kanal</dt><dd id="tl_kanal" class="mt-0.5 text-slate-900"></dd></div>
      <div><dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Tanggal Selesai</dt><dd id="tl_tanggal_selesai" class="mt-0.5 text-slate-900"></dd></div>
      <div class="sm:col-span-2"><dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Isi Pengaduan</dt><dd id="tl_isi_pengaduan" class="mt-0.5 text-slate-900 whitespace-pre-line break-words"></dd></div>
      <div class="sm:col-span-2"><dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Balasan / Tindak Lanjut</dt><dd id="tl_tindak_lanjut" class="mt-0.5 text-slate-900 whitespace-pre-line break-words"></dd></div>
      <div class="sm:col-span-2"><dt class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Instansi yang Bertanggung Jawab</dt><dd id="tl_instansi" class="mt-0.5 text-slate-900"></dd></div>
    </dl>
  </div>
</div>

@push('scripts')
<script>
  // Memakai delegasi klik pada document, sehingga tetap berfungsi walau Vue (app.js)
  // membuat ulang DOM di dalam #app. Elemen dicari saat diklik, bukan saat halaman dimuat.
  (function () {
    var pemicu = null;

    function modal() { return document.getElementById('modalTindakLanjut'); }

    function buka(tombol) {
      var m = modal();
      if (!m) { return; }
      var data;
      try { data = JSON.parse(tombol.getAttribute('data-tl-detail')); } catch (e) { return; }
      ['tanggal_masuk', 'nama', 'jenis_izin', 'jenis_pengaduan', 'isi_pengaduan', 'tindak_lanjut', 'instansi', 'kanal', 'tanggal_selesai', 'status'].forEach(function (k) {
        var el = document.getElementById('tl_' + k);
        if (el) { el.textContent = data[k] || '-'; }
      });
      pemicu = tombol;
      m.classList.remove('hidden');
      m.classList.add('flex');
      document.body.style.overflow = 'hidden';
      var x = document.getElementById('tlTombolTutup');
      if (x) { x.focus(); }
    }

    function tutup() {
      var m = modal();
      if (!m || m.classList.contains('hidden')) { return; }
      m.classList.add('hidden');
      m.classList.remove('flex');
      document.body.style.overflow = '';
      if (pemicu && document.body.contains(pemicu)) { pemicu.focus(); }
      pemicu = null;
    }

    document.addEventListener('click', function (e) {
      var tombol = e.target.closest ? e.target.closest('[data-tl-detail]') : null;
      if (tombol) { buka(tombol); return; }
      if (e.target.closest && e.target.closest('[data-tl-tutup]')) { tutup(); }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' || e.keyCode === 27) { tutup(); }
    });
  })();
</script>
@endpush
