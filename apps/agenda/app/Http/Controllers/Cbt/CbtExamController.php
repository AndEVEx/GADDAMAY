<?php

namespace App\Http\Controllers\Cbt;

use App\Http\Controllers\Controller;
use App\Models\CbtJadwalUjian;
use App\Models\CbtJawabanPeserta;
use App\Models\CbtPengaturan;
use App\Models\CbtPeserta;
use App\Models\CbtRiwayatUjian;
use App\Models\CbtTokenGlobal;
use App\Models\Siswa;
use App\Services\CbtEngineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CbtExamController extends Controller
{
    public function __construct(private CbtEngineService $engine)
    {
    }

    /**
     * Dapatkan peserta CBT aktif dari session CBT atau auto-SSO dari login GADDAMAY.
     */
    private function resolveCurrentPeserta(): ?CbtPeserta
    {
        $pesertaId = session('cbt_peserta_id');
        if ($pesertaId) {
            $p = CbtPeserta::find($pesertaId);
            if ($p) {
                return $p;
            }
        }

        // Auto-SSO jika user login di GADDAMAY
        if (Auth::check()) {
            $user = Auth::user();
            if (in_array($user->role, ['siswa', 'ketua_kelas'])) {
                $siswa = Siswa::where('rombel_id', $user->rombel_id)->first() ?: Siswa::with('rombel')->first();
                if ($siswa) {
                    $peserta = CbtPeserta::firstOrCreate(
                        ['siswa_id' => $siswa->id],
                        [
                            'no_ujian' => 'CBT-' . $siswa->nis,
                            'nama' => $siswa->nama,
                            'kelas' => $siswa->rombel?->tingkat_label ?? 'X',
                            'jurusan' => $siswa->rombel?->nama_kelas ?? 'UMUM',
                            'username' => $siswa->nis,
                            'password' => $siswa->nis,
                            'sesi' => 1,
                            'ruang' => 'Ruang 1',
                            'status' => 'aktif',
                        ]
                    );
                    session(['cbt_peserta_id' => $peserta->id]);
                    return $peserta;
                }
            } else {
                // Admin / Guru yang ingin preview runner ujian memakai peserta demo
                $demo = CbtPeserta::where('username', 'cbt001')->first() ?: CbtPeserta::first();
                if ($demo) {
                    session(['cbt_peserta_id' => $demo->id]);
                    return $demo;
                }
            }
        }

        return null;
    }

    private function isWaktuMulaiStale(CbtPeserta $peserta, int $jadwalId, int $durasiDetik): bool
    {
        if (!$peserta->waktu_mulai_ujian) {
            return true;
        }

        $riwayatSetelahMulai = CbtRiwayatUjian::where('cbt_peserta_id', $peserta->id)
            ->where('waktu_selesai', '>=', $peserta->waktu_mulai_ujian)
            ->exists();

        if ($riwayatSetelahMulai) {
            return true;
        }

        $pernahJawab = CbtJawabanPeserta::where('cbt_jadwal_id', $jadwalId)
            ->where('cbt_peserta_id', $peserta->id)
            ->exists();

        if ((now()->timestamp - $peserta->waktu_mulai_ujian->timestamp) >= $durasiDetik && !$pernahJawab) {
            return true;
        }

        return false;
    }

    /**
     * Halaman Login Khusus Exam Browser / Peserta CBT.
     */
    public function login()
    {
        if (session('cbt_peserta_id')) {
            return redirect()->route('cbt.ujian.dashboard');
        }

        $setting = CbtPengaturan::first();

        return view('cbt.ujian.login', [
            'setting' => $setting,
        ]);
    }

    /**
     * Proses Autentikasi Peserta CBT (Anti-Cheat Session Lock).
     */
    public function auth(Request $request)
    {
        $username = trim((string) $request->input('username'));
        $password = trim((string) $request->input('password'));

        $peserta = CbtPeserta::where('username', $username)
            ->orWhere('no_ujian', $username)
            ->first();

        if (!$peserta) {
            return redirect()->route('cbt.login')->with('error', 'Username atau Nomor Ujian tidak ditemukan di sistem CBT!');
        }

        if ($peserta->status !== 'aktif') {
            return redirect()->route('cbt.login')->with('error', 'Akun ujian Anda dinonaktifkan. Hubungi Panitia / Proktor.');
        }

        if ($password !== $peserta->password) {
            return redirect()->route('cbt.login')->with('error', 'Password ujian yang Anda masukkan salah!');
        }

        // Logika Anti-Kecurangan Reset Login (is_login == true saat masih ada ujian aktif opsi_reset=1 belum selesai)
        if ($peserta->is_login) {
            $masihAktif = CbtJawabanPeserta::where('cbt_peserta_id', $peserta->id)
                ->whereHas('jadwal', fn ($q) => $q->where('status', 'aktif')->where('opsi_reset', true))
                ->get()
                ->filter(fn ($j) => !CbtRiwayatUjian::where('cbt_jadwal_id', $j->cbt_jadwal_id)->where('cbt_peserta_id', $peserta->id)->exists())
                ->isNotEmpty();

            if ($masihAktif) {
                return redirect()->route('cbt.login')->with('error', 'Sesi ujian Anda masih aktif / keluar tidak sah! Minta Reset Login ke Proktor atau Pengawas.');
            }
        }

        $peserta->update(['is_login' => true]);
        session(['cbt_peserta_id' => $peserta->id]);

        return redirect()->route('cbt.ujian.dashboard');
    }

    /**
     * Dashboard Peserta CBT (Daftar Jadwal Ujian Aktif).
     */
    public function dashboard()
    {
        $peserta = $this->resolveCurrentPeserta();
        if (!$peserta) {
            return redirect()->route('cbt.login');
        }

        $setting = CbtPengaturan::first();
        $now = now();

        $allJadwal = CbtJadwalUjian::with('bankSoal')
            ->where('status', 'aktif')
            ->where('waktu_selesai', '>=', $now)
            ->orderBy('waktu_mulai')
            ->get();

        // Filter sesuai peruntukan kelas & jurusan peserta
        $jadwalTersedia = $allJadwal->filter(function ($j) use ($peserta) {
            $bank = $j->bankSoal;
            if (!$bank) {
                return false;
            }
            $kelasOk = empty($bank->peruntukan_kelas) || strtoupper($bank->peruntukan_kelas) === 'SEMUA'
                || collect(explode(',', $bank->peruntukan_kelas))->contains(fn ($k) => strcasecmp(trim($k), $peserta->kelas) === 0);

            $jurusanOk = empty($bank->peruntukan_jurusan) || strtoupper($bank->peruntukan_jurusan) === 'SEMUA'
                || stripos($bank->peruntukan_jurusan, $peserta->jurusan) !== false;

            return $kelasOk && $jurusanOk;
        })->map(function ($j) use ($peserta) {
            $riwayat = CbtRiwayatUjian::where('cbt_jadwal_id', $j->id)
                ->where('cbt_peserta_id', $peserta->id)
                ->first();

            $j->sudah_selesai = (bool) $riwayat;
            $j->riwayat_data = $riwayat;

            $durasiDetik = max(60, ($j->lama_ujian ?? 90) * 60);
            $stale = $this->isWaktuMulaiStale($peserta, $j->id, $durasiDetik);
            $adaJwb = CbtJawabanPeserta::where('cbt_jadwal_id', $j->id)->where('cbt_peserta_id', $peserta->id)->exists();
            $j->sedang_dikerjakan = !$riwayat && !$stale && ($adaJwb || session('cbt_jadwal_aktif') == $j->id);

            return $j;
        });

        return view('cbt.ujian.dashboard', [
            'peserta' => $peserta,
            'setting' => $setting,
            'jadwalList' => $jadwalTersedia,
            'now' => $now,
        ]);
    }

    /**
     * Halaman Konfirmasi Tes & Input Token Global.
     */
    public function konfirmasi(int $idJadwal)
    {
        $peserta = $this->resolveCurrentPeserta();
        if (!$peserta) {
            return redirect()->route('cbt.login');
        }

        $jadwal = CbtJadwalUjian::with('bankSoal')->find($idJadwal);
        if (!$jadwal) {
            return redirect()->route('cbt.ujian.dashboard')->with('error', 'Jadwal ujian tidak ditemukan!');
        }

        $sudahSelesai = CbtRiwayatUjian::where('cbt_jadwal_id', $jadwal->id)
            ->where('cbt_peserta_id', $peserta->id)
            ->exists();
        if ($sudahSelesai) {
            return redirect()->route('cbt.ujian.selesai', $jadwal->id);
        }

        $setting = CbtPengaturan::first();
        $durasiDetik = max(60, ($jadwal->lama_ujian ?? 90) * 60);
        $stale = $this->isWaktuMulaiStale($peserta, $jadwal->id, $durasiDetik);
        $adaJwb = CbtJawabanPeserta::where('cbt_jadwal_id', $jadwal->id)->where('cbt_peserta_id', $peserta->id)->exists();
        $isMelanjutkan = !$stale && ($adaJwb || session('cbt_jadwal_aktif') == $jadwal->id);

        return view('cbt.ujian.konfirmasi', [
            'peserta' => $peserta,
            'jadwal' => $jadwal,
            'setting' => $setting,
            'isMelanjutkan' => $isMelanjutkan,
        ]);
    }

    /**
     * Validasi Token & Masuk ke Lembar Soal Exam Browser.
     */
    public function mulai(Request $request, int $idJadwal)
    {
        $peserta = $this->resolveCurrentPeserta();
        if (!$peserta) {
            return redirect()->route('cbt.login');
        }

        $jadwal = CbtJadwalUjian::with('bankSoal')->find($idJadwal);
        if (!$jadwal) {
            return redirect()->route('cbt.ujian.dashboard')->with('error', 'Jadwal ujian tidak ditemukan!');
        }

        if ($jadwal->opsi_token) {
            $tokenInput = strtoupper(trim((string) $request->input('token')));
            $tokenGlobal = CbtTokenGlobal::getOrRefresh(false);
            if ($tokenInput !== strtoupper($tokenGlobal->token)) {
                return redirect()->route('cbt.ujian.konfirmasi', $jadwal->id)
                    ->with('error', 'Token Ujian salah atau sudah kedaluwarsa!');
            }
        }

        $durasiDetik = max(60, ($jadwal->lama_ujian ?? 90) * 60);
        if ($this->isWaktuMulaiStale($peserta, $jadwal->id, $durasiDetik)) {
            $peserta->update(['waktu_mulai_ujian' => null]);
        }

        $peserta->update(['is_login' => true]);
        session([
            'cbt_jadwal_aktif' => $jadwal->id,
            'cbt_kode_bank_aktif' => $jadwal->kode_bank_soal,
        ]);

        return redirect()->route('cbt.ujian.kerjakan');
    }

    /**
     * Halaman Lembar Kerja Ujian ANBK (6 Tipe Soal + Timer Server + SVG Matching).
     */
    public function kerjakan()
    {
        $peserta = $this->resolveCurrentPeserta();
        $idJadwal = session('cbt_jadwal_aktif');
        if (!$peserta || !$idJadwal) {
            return redirect()->route('cbt.ujian.dashboard');
        }

        if (CbtRiwayatUjian::where('cbt_jadwal_id', $idJadwal)->where('cbt_peserta_id', $peserta->id)->exists()) {
            return redirect()->route('cbt.ujian.selesai', $idJadwal);
        }

        $jadwal = CbtJadwalUjian::with('bankSoal')->find($idJadwal);
        if (!$jadwal || !$jadwal->bankSoal) {
            return redirect()->route('cbt.ujian.dashboard')->with('error', 'Jadwal atau Bank Soal tidak ditemukan!');
        }

        $setting = CbtPengaturan::first();
        $lamaMenit = max(1, (int) ($jadwal->lama_ujian ?? 90));
        $durasiDetik = $lamaMenit * 60;

        $stale = $this->isWaktuMulaiStale($peserta, $jadwal->id, $durasiDetik);
        if (!$peserta->waktu_mulai_ujian || $stale) {
            $peserta->update(['waktu_mulai_ujian' => now()]);
            $statusMulai = 'baru';
            $waktuAwal = now()->timestamp;
        } else {
            $statusMulai = 'lanjut';
            $waktuAwal = $peserta->waktu_mulai_ujian->timestamp;
        }

        $sisaWaktu = $durasiDetik - (now()->timestamp - $waktuAwal);
        if ($sisaWaktu <= 0) {
            return redirect()->route('cbt.ujian.akhiri', ['id_jadwal' => $jadwal->id]);
        }

        $soalList = $jadwal->bankSoal->syncJsonCache();
        if ($jadwal->acak_soal) {
            shuffle($soalList);
        }
        $limitSoal = (int) ($jadwal->bankSoal->jumlah_soal ?? 0);
        if ($limitSoal > 0 && count($soalList) > $limitSoal) {
            $soalList = array_slice($soalList, 0, $limitSoal);
        }

        return view('cbt.ujian.kerjakan', [
            'peserta' => $peserta,
            'jadwal' => $jadwal,
            'setting' => $setting,
            'soalList' => $soalList,
            'sisaWaktu' => $sisaWaktu,
            'statusMulai' => $statusMulai,
        ]);
    }

    /**
     * Simpan Jawaban Massal via AJAX + Hitung Skor Otomatis saat Selesai.
     */
    public function simpanJawabanAjax(Request $request)
    {
        $peserta = $this->resolveCurrentPeserta();
        if (!$peserta) {
            return response()->json(['status' => 'unauthorized'], 401);
        }

        $idJadwal = (int) ($request->input('id_jadwal') ?: session('cbt_jadwal_aktif'));
        $semuaJwb = json_decode((string) $request->input('semua_jawaban'), true);
        $isSelesai = (int) $request->input('selesai', 0) === 1;

        if ($idJadwal && is_array($semuaJwb)) {
            foreach ($semuaJwb as $idSoal => $detail) {
                if (!is_array($detail)) {
                    continue;
                }
                CbtJawabanPeserta::updateOrCreate(
                    [
                        'cbt_jadwal_id' => $idJadwal,
                        'cbt_peserta_id' => $peserta->id,
                        'cbt_butir_soal_id' => (int) $idSoal,
                    ],
                    [
                        'jawaban_siswa' => json_encode($detail['jawaban'] ?? ''),
                        'status_ragu' => (bool) ($detail['ragu'] ?? false),
                    ]
                );
            }
        }

        if ($isSelesai && $idJadwal) {
            $this->finalizeExam($peserta, $idJadwal);

            return response()->json([
                'status' => 'success',
                'redirect' => route('cbt.ujian.selesai', $idJadwal),
            ]);
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Akhiri Ujian (Fallback GET route jika retry AJAX selesai atau timeout).
     */
    public function akhiriUjian(Request $request)
    {
        $peserta = $this->resolveCurrentPeserta();
        if (!$peserta) {
            return redirect()->route('cbt.login');
        }

        $idJadwal = (int) ($request->query('id_jadwal') ?: session('cbt_jadwal_aktif'));
        if (!$idJadwal) {
            return redirect()->route('cbt.ujian.dashboard')->with('error', 'Jadwal ujian tidak ditemukan.');
        }

        $this->finalizeExam($peserta, $idJadwal);

        return redirect()->route('cbt.ujian.selesai', $idJadwal);
    }

    private function finalizeExam(CbtPeserta $peserta, int $idJadwal): void
    {
        $jadwal = CbtJadwalUjian::with('bankSoal')->find($idJadwal);
        $soalList = $jadwal?->bankSoal ? $jadwal->bankSoal->syncJsonCache() : [];
        $jawabanRows = CbtJawabanPeserta::where('cbt_jadwal_id', $idJadwal)
            ->where('cbt_peserta_id', $peserta->id)
            ->get();

        $hasil = $this->engine->hitungSkorPeserta($soalList, $jawabanRows);
        $skorAkhir = $hasil['skor_akhir'];

        $existing = CbtRiwayatUjian::where('cbt_jadwal_id', $idJadwal)
            ->where('cbt_peserta_id', $peserta->id)
            ->first();

        $nilaiEsai = $existing ? (float) $existing->nilai_esai : 0.0;
        CbtRiwayatUjian::updateOrCreate(
            [
                'cbt_jadwal_id' => $idJadwal,
                'cbt_peserta_id' => $peserta->id,
            ],
            [
                'waktu_mulai' => $peserta->waktu_mulai_ujian ?? now(),
                'waktu_selesai' => now(),
                'skor_akhir' => $skorAkhir,
                'nilai_esai' => $nilaiEsai,
                'total' => $skorAkhir + $nilaiEsai,
                'status_ujian' => 'selesai',
            ]
        );

        session(['cbt_rekap_detail_' . $idJadwal => $hasil['detail_rekap']]);

        $peserta->update([
            'waktu_mulai_ujian' => null,
            'is_login' => false,
        ]);

        session()->forget(['cbt_jadwal_aktif', 'cbt_kode_bank_aktif']);
    }

    /**
     * Halaman Selesai Ujian & Detail Hasil Per Butir Soal.
     */
    public function selesai(int $idJadwal)
    {
        $peserta = $this->resolveCurrentPeserta();
        if (!$peserta) {
            return redirect()->route('cbt.login');
        }

        $riwayat = CbtRiwayatUjian::with('jadwal.bankSoal')
            ->where('cbt_jadwal_id', $idJadwal)
            ->where('cbt_peserta_id', $peserta->id)
            ->first();

        if (!$riwayat) {
            return redirect()->route('cbt.ujian.dashboard');
        }

        return view('cbt.ujian.selesai', [
            'peserta' => $peserta,
            'riwayat' => $riwayat,
            'setting' => CbtPengaturan::first(),
            'rekapDetail' => session('cbt_rekap_detail_' . $idJadwal, []),
        ]);
    }

    /**
     * Logout khusus sesi CBT Peserta.
     */
    public function logout()
    {
        $pesertaId = session('cbt_peserta_id');
        if ($pesertaId) {
            CbtPeserta::where('id', $pesertaId)->update(['is_login' => false]);
        }
        session()->forget(['cbt_peserta_id', 'cbt_jadwal_aktif', 'cbt_kode_bank_aktif']);

        if (Auth::check()) {
            return redirect()->route('portal.home');
        }

        return redirect()->route('cbt.login');
    }
}
