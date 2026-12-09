<?php

namespace App\Http\Controllers\Cbt;

use App\Http\Controllers\Controller;
use App\Models\CbtBankSoal;
use App\Models\CbtButirSoal;
use App\Models\CbtJadwalUjian;
use App\Models\CbtJawabanPeserta;
use App\Models\CbtPengaturan;
use App\Models\CbtPeserta;
use App\Models\CbtRiwayatUjian;
use App\Services\CbtEngineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\IOFactory;

class CbtReportController extends Controller
{
    public function __construct(private CbtEngineService $engine)
    {
    }

    /**
     * Upload gambar soal dari Rich Text / Summernote Editor.
     */
    public function uploadGambar(Request $request)
    {
        $file = $request->file('image');
        if ($file && $file->isValid()) {
            $dir = public_path('uploads/cbt/soal');
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);

            return response()->json([
                'status' => true,
                'url' => asset('uploads/cbt/soal/' . $filename),
            ]);
        }

        return response()->json(['status' => false]);
    }

    /**
     * Cetak / Preview Naskah Soal.
     */
    public function cetakNaskahSoal(string $kodeBank)
    {
        $bank = CbtBankSoal::where('kode_bank_soal', $kodeBank)->firstOrFail();
        $butirSoal = CbtButirSoal::where('cbt_bank_soal_id', $bank->id)->orderBy('id')->get();
        $setting = CbtPengaturan::first();

        return view('cbt.print.naskah-soal', [
            'bank' => $bank,
            'butirSoal' => $butirSoal,
            'setting' => $setting,
        ]);
    }

    /**
     * Cetak Kartu Peserta / Kartu Meja.
     */
    public function cetakKartuPeserta(Request $request)
    {
        $mode = $request->query('mode', 'kartu'); // kartu | meja
        $kelas = $request->query('kelas');
        $jurusan = $request->query('jurusan');
        $ruang = $request->query('ruang');

        $query = CbtPeserta::where('status', 'aktif');
        if ($kelas) {
            $query->where('kelas', $kelas);
        }
        if ($jurusan) {
            $query->where('jurusan', $jurusan);
        }
        if ($ruang) {
            $query->where('ruang', $ruang);
        }

        $peserta = $query->orderBy('kelas')->orderBy('jurusan')->orderBy('nama')->get();
        $setting = CbtPengaturan::first();

        return view('cbt.print.kartu-peserta', [
            'mode' => $mode,
            'peserta' => $peserta,
            'setting' => $setting,
        ]);
    }

    /**
     * Cetak Daftar Hadir Peserta per Ruang & Sesi.
     */
    public function cetakDaftarHadir(Request $request)
    {
        $jadwalId = $request->query('jadwal_id');
        $ruang = $request->query('ruang');
        $sesi = $request->query('sesi');
        $jurusan = $request->query('jurusan');

        $jadwal = CbtJadwalUjian::with('bankSoal')->findOrFail($jadwalId);
        $setting = CbtPengaturan::first();

        $query = CbtPeserta::where('status', 'aktif');
        if ($ruang) {
            $query->where('ruang', $ruang);
        }
        if ($sesi) {
            $query->where('sesi', (int) $sesi);
        }
        if ($jurusan) {
            $query->where('jurusan', $jurusan);
        }

        $peserta = $query->orderBy('nama')->get();
        $hadirIds = CbtRiwayatUjian::where('cbt_jadwal_id', $jadwal->id)->pluck('cbt_peserta_id')->toArray();

        return view('cbt.print.daftar-hadir', [
            'jadwal' => $jadwal,
            'peserta' => $peserta,
            'hadirIds' => $hadirIds,
            'ruang' => $ruang ?: 'Semua Ruang',
            'sesi' => $sesi ?: 'Semua Sesi',
            'jurusan' => $jurusan ?: 'Semua Rombel',
            'setting' => $setting,
        ]);
    }

    /**
     * Cetak Daftar Nilai Ujian Resmi.
     */
    public function cetakHasil(Request $request)
    {
        $jadwalId = $request->query('jadwal_id');
        $jurusan = $request->query('jurusan');

        $jadwal = CbtJadwalUjian::with('bankSoal')->findOrFail($jadwalId);
        $setting = CbtPengaturan::first();

        $query = CbtRiwayatUjian::with('peserta')
            ->where('cbt_jadwal_id', $jadwal->id);

        if ($jurusan) {
            $query->whereHas('peserta', fn ($q) => $q->where('jurusan', $jurusan));
        }

        $riwayat = $query->get()->sortBy('peserta.nama')->values();

        return view('cbt.print.hasil-nilai', [
            'jadwal' => $jadwal,
            'riwayat' => $riwayat,
            'jurusan' => $jurusan ?: 'SEMUA ROMBEL',
            'setting' => $setting,
        ]);
    }

    /**
     * Export Analisis Butir Soal & Nilai Berwarna ke Excel (.xls).
     */
    public function exportExcelHasil(Request $request)
    {
        $jadwalId = $request->query('jadwal_id');
        $jurusan = $request->query('jurusan');

        $jadwal = CbtJadwalUjian::with('bankSoal')->findOrFail($jadwalId);
        $soalList = $jadwal->bankSoal ? $jadwal->bankSoal->syncJsonCache() : [];

        $query = CbtRiwayatUjian::with('peserta')->where('cbt_jadwal_id', $jadwal->id);
        if ($jurusan) {
            $query->whereHas('peserta', fn ($q) => $q->where('jurusan', $jurusan));
        }
        $pesertaRows = $query->get()->sortBy('peserta.nama')->values();

        $semuaJawaban = CbtJawabanPeserta::where('cbt_jadwal_id', $jadwal->id)->get();
        $mapJawaban = [];
        foreach ($semuaJawaban as $jwb) {
            $decoded = json_decode((string) $jwb->jawaban_siswa, true);
            $mapJawaban[$jwb->cbt_peserta_id][$jwb->cbt_butir_soal_id] = $decoded !== null ? $decoded : trim((string) $jwb->jawaban_siswa);
        }

        $namaMapel = $jadwal->bankSoal?->nama_mapel ?? $jadwal->kode_bank_soal;
        $namaFile = 'Analisis_Nilai_CBT_' . str_replace(' ', '_', $namaMapel) . '.xls';

        return response()->streamDownload(function () use ($jadwal, $soalList, $pesertaRows, $mapJawaban, $namaMapel) {
            $jumlahSoal = count($soalList);
            $jumlahEsai = collect($soalList)->where('tipe_soal', 'esai')->count();
            $jumlahObjektif = $jumlahSoal - $jumlahEsai;
            $totalCols = 10 + $jumlahSoal;

            echo "<table border='1' style='font-family: Calibri, sans-serif; font-size: 11pt;'>";
            echo "<tr><th colspan='{$totalCols}' style='text-align:left;'>Mata Ujian: " . e(strtoupper($namaMapel)) . " (" . e($jadwal->kode_bank_soal) . ")</th></tr>";
            echo "<tr><th colspan='{$totalCols}' style='text-align:left;'>Tanggal Export: " . now()->format('d F Y H:i') . " WIB</th></tr>";
            echo "<tr><th colspan='{$totalCols}' style='text-align:left;'>Jumlah Soal: {$jumlahSoal} ({$jumlahObjektif} Objektif / {$jumlahEsai} Esai)</th></tr>";
            echo "<tr></tr>";
            echo "<tr style='font-weight:bold; text-align:center; background-color:#000c57; color:white;'>";
            echo "<th rowspan='2'>No.</th><th rowspan='2'>No. Peserta</th><th rowspan='2'>Nama</th><th rowspan='2'>Kelas/Rombel</th>";
            echo "<th rowspan='2'>Durasi</th><th rowspan='2'>Benar</th><th rowspan='2'>Salah</th><th rowspan='2'>Skor Objektif</th><th rowspan='2'>Nilai Esai</th><th rowspan='2'>Total Akhir</th>";
            if ($jumlahSoal > 0) {
                echo "<th colspan='{$jumlahSoal}'>Rincian Jawaban Siswa</th>";
            }
            echo "</tr><tr style='font-weight:bold; text-align:center; background-color:#000c57; color:white;'>";
            for ($i = 1; $i <= $jumlahSoal; $i++) {
                echo "<th>{$i}</th>";
            }
            echo "</tr>";

            $no = 1;
            foreach ($pesertaRows as $r) {
                $p = $r->peserta;
                if (!$p) {
                    continue;
                }
                $benar = 0;
                $salah = 0;
                $htmlJwb = '';

                foreach ($soalList as $s) {
                    $jwbSiswa = $mapJawaban[$p->id][$s['id_soal']] ?? null;
                    $analisis = $this->engine->analisisButir($s, $jwbSiswa);
                    if ($s['tipe_soal'] === 'esai') {
                        $teksEsai = e(is_string($jwbSiswa) ? $jwbSiswa : '');
                        $htmlJwb .= "<td style='background-color:#e0f2f1; text-align:left;'>{$teksEsai}</td>";
                    } else {
                        if ($analisis['status'] == 1) {
                            $benar++;
                        } elseif ($analisis['status'] == 0) {
                            $salah++;
                        }
                        $htmlJwb .= "<td style='background-color:{$analisis['bg']}; text-align:center;'>" . e($analisis['teks']) . "</td>";
                    }
                }

                $durasi = ($r->waktu_mulai && $r->waktu_selesai) ? $r->waktu_mulai->diffInMinutes($r->waktu_selesai) : '-';
                $totalAkhir = (float) $r->skor_akhir + (float) $r->nilai_esai;

                echo "<tr>";
                echo "<td style='text-align:center;'>{$no}</td>";
                echo "<td style='text-align:center;'>" . e($p->no_ujian) . "</td>";
                echo "<td>" . e($p->nama) . "</td>";
                echo "<td style='text-align:center;'>" . e($p->kelas . ' - ' . $p->jurusan) . "</td>";
                echo "<td style='text-align:center;'>{$durasi} mnt</td>";
                echo "<td style='text-align:center;'>{$benar}</td>";
                echo "<td style='text-align:center;'>{$salah}</td>";
                echo "<td style='text-align:center;'>" . number_format($r->skor_akhir, 2, ',', '') . "</td>";
                echo "<td style='text-align:center;'>" . number_format($r->nilai_esai, 2, ',', '') . "</td>";
                echo "<td style='text-align:center; font-weight:bold;'>" . number_format($totalAkhir, 2, ',', '') . "</td>";
                echo $htmlJwb;
                echo "</tr>";
                $no++;
            }

            echo "</table>";
        }, $namaFile, [
            'Content-Type' => 'application/vnd.ms-excel',
        ]);
    }

    /**
     * Live Monitoring Proyektor TV Fullscreen.
     */
    public function proyektor(Request $request)
    {
        $jadwalId = $request->query('jadwal_id');
        $setting = CbtPengaturan::first();
        $now = now();

        $listJadwal = CbtJadwalUjian::with('bankSoal')
            ->where('waktu_selesai', '>=', $now)
            ->orderByDesc('id')
            ->get();

        $pesertaMonitor = $this->buildMonitoringData($jadwalId);

        return view('cbt.monitoring-proyektor', [
            'setting' => $setting,
            'listJadwal' => $listJadwal,
            'jadwalId' => $jadwalId,
            'pesertaMonitor' => $pesertaMonitor,
        ]);
    }

    /**
     * Import Peserta CBT dari file Excel (.xlsx).
     */
    public function importPesertaExcel(Request $request)
    {
        $request->validate(['file_excel' => 'required|file|mimes:xlsx,xls']);

        $file = $request->file('file_excel');
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet()->toArray();

        $sukses = 0;
        foreach ($sheet as $idx => $row) {
            if ($idx === 0 || empty(array_filter($row))) {
                continue;
            }
            $noUjian = trim((string) ($row[1] ?? ''));
            $nama = trim((string) ($row[2] ?? ''));
            if ($noUjian === '' || $nama === '') {
                continue;
            }

            $username = trim((string) ($row[5] ?? $noUjian));
            CbtPeserta::updateOrCreate(
                ['username' => $username],
                [
                    'no_ujian' => $noUjian,
                    'nama' => $nama,
                    'kelas' => trim((string) ($row[3] ?? 'X')),
                    'jurusan' => trim((string) ($row[4] ?? 'UMUM')),
                    'password' => trim((string) ($row[6] ?? '123456')),
                    'sesi' => (int) ($row[7] ?? 1),
                    'ruang' => trim((string) ($row[8] ?? 'Ruang 1')),
                    'foto' => trim((string) ($row[9] ?? 'default.png')) ?: 'default.png',
                    'status' => 'aktif',
                ]
            );
            $sukses++;
        }

        return redirect()->route('cbt.panel', ['tab' => 'peserta'])
            ->with('success', "Berhasil mengimpor {$sukses} data peserta CBT dari Excel!");
    }

    private function buildMonitoringData(?string $jadwalId): array
    {
        $now = now();
        $querySelesai = CbtRiwayatUjian::with(['peserta', 'jadwal.bankSoal'])
            ->whereHas('jadwal', fn ($q) => $q->where('waktu_selesai', '>=', $now));
        if ($jadwalId) {
            $querySelesai->where('cbt_jadwal_id', $jadwalId);
        }

        $hasil = [];
        $doneKeys = [];

        foreach ($querySelesai->latest('id')->get() as $r) {
            if (!$r->peserta || !$r->jadwal) {
                continue;
            }
            $key = $r->cbt_peserta_id . '_' . $r->cbt_jadwal_id;
            $doneKeys[$key] = true;
            $hasil[] = [
                'id_peserta' => $r->cbt_peserta_id,
                'id_jadwal' => $r->cbt_jadwal_id,
                'no_ujian' => $r->peserta->no_ujian,
                'nama' => $r->peserta->nama,
                'kelas' => $r->peserta->kelas,
                'jurusan' => $r->peserta->jurusan,
                'nama_mapel' => $r->jadwal->bankSoal?->nama_mapel ?? $r->jadwal->kode_bank_soal,
                'status_ujian' => 'selesai',
                'skor_akhir' => $r->skor_akhir,
                'waktu_selesai' => $r->waktu_selesai?->format('H:i:s'),
                'opsi_hasil' => $r->jadwal->opsi_hasil,
            ];
        }

        $jadwalAktif = CbtJadwalUjian::with('bankSoal')
            ->where('status', 'aktif')
            ->where('waktu_mulai', '<=', $now)
            ->where('waktu_selesai', '>=', $now);
        if ($jadwalId) {
            $jadwalAktif->where('id', $jadwalId);
        }
        $jadwalList = $jadwalAktif->get();

        $siswaAktif = CbtPeserta::where('is_login', true)
            ->whereNotNull('waktu_mulai_ujian')
            ->get();

        foreach ($siswaAktif as $sa) {
            foreach ($jadwalList as $ja) {
                if (isset($doneKeys[$sa->id . '_' . $ja->id])) {
                    continue;
                }
                $bank = $ja->bankSoal;
                $cocokKelas = !$bank || empty($bank->peruntukan_kelas) || stripos($bank->peruntukan_kelas, $sa->kelas) !== false;
                $cocokJurusan = !$bank || empty($bank->peruntukan_jurusan) || strtoupper($bank->peruntukan_jurusan) === 'SEMUA' || stripos($bank->peruntukan_jurusan, $sa->jurusan) !== false;

                if ($cocokKelas && $cocokJurusan) {
                    $hasil[] = [
                        'id_peserta' => $sa->id,
                        'id_jadwal' => $ja->id,
                        'no_ujian' => $sa->no_ujian,
                        'nama' => $sa->nama,
                        'kelas' => $sa->kelas,
                        'jurusan' => $sa->jurusan,
                        'nama_mapel' => $bank?->nama_mapel ?? $ja->kode_bank_soal,
                        'status_ujian' => 'mengerjakan',
                        'skor_akhir' => null,
                        'waktu_selesai' => null,
                        'opsi_hasil' => $ja->opsi_hasil,
                    ];
                    break;
                }
            }
        }

        return $hasil;
    }
}
