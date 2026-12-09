<?php

namespace App\Livewire\Cbt;

use App\Models\CbtBankSoal;
use App\Models\CbtButirSoal;
use App\Models\CbtJadwalUjian;
use App\Models\CbtJawabanPeserta;
use App\Models\CbtJenisUjian;
use App\Models\CbtPengaturan;
use App\Models\CbtPeserta;
use App\Models\CbtRiwayatUjian;
use App\Models\CbtTokenGlobal;
use App\Models\MataPelajaran;
use App\Models\Rombel;
use App\Services\CbtEngineService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('CBT & Exam Browser - GADDAMAY SMKN 2 Indramayu')]
class PanelCbt extends Component
{
    #[Url]
    public string $tab = 'dashboard'; // dashboard, bank_soal, jadwal, peserta, monitoring, hasil, pengaturan

    // Token Global
    public string $tokenAktif = '';
    public int $tokenSisaDetik = 0;

    // Bank Soal Form & Subview
    public ?int $activeBankId = null;
    public string $bankSubView = 'list'; // list, butir, tambah_soal, edit_soal, import_word
    public ?int $editBankId = null;
    public string $formKodeBank = '';
    public string $formMapelId = '';
    public string $formNamaMapelManual = '';
    public string $formPeruntukanKelas = 'X,XI,XII';
    public string $formPeruntukanJurusan = 'SEMUA';
    public int $formJumlahSoal = 40;
    public int $formJumlahOpsi = 5;
    public int $formKkm = 75;

    // Butir Soal Form (6 Tipe)
    public ?int $editButirId = null;
    public string $soalTipe = 'pilihan_ganda';
    public string $soalPertanyaan = '';
    public array $opsiPg = ['A' => '', 'B' => '', 'C' => '', 'D' => '', 'E' => ''];
    public string $kunciPg = 'A';
    public array $kunciPgk = [];
    public array $pernyataanBs = ['', '', '', ''];
    public array $kunciBs = ['B', 'B', 'B', 'B'];
    public array $jodohKiri = ['', '', '', ''];
    public array $jodohKanan = ['', '', '', ''];
    public string $kunciIsian = '';
    public string $pedomanEsai = '';
    public string $teksImportWord = '';

    // Jadwal Ujian Form
    public ?int $editJadwalId = null;
    public array $jadwalBankIds = [];
    public string $jadwalJenisUjian = 'PSAS';
    public int $jadwalSesi = 1;
    public string $jadwalWaktuMulai = '';
    public string $jadwalWaktuSelesai = '';
    public int $jadwalLamaUjian = 90;
    public int $jadwalWaktuMinimal = 5;
    public bool $jadwalOpsiToken = true;
    public bool $jadwalOpsiHasil = true;
    public bool $jadwalOpsiReset = true;
    public bool $jadwalAcakSoal = true;
    public bool $jadwalAcakOpsi = true;

    // Peserta Form & Filter
    public string $filterPesertaKelas = '';
    public string $filterPesertaJurusan = '';
    public ?int $editPesertaId = null;
    public string $pesertaNoUjian = '';
    public string $pesertaNama = '';
    public string $pesertaKelas = 'XI';
    public string $pesertaJurusan = '';
    public string $pesertaUsername = '';
    public string $pesertaPassword = '';
    public int $pesertaSesi = 1;
    public string $pesertaRuang = 'Ruang 1';

    // Monitoring & Daftar Hadir & Reset Login
    public string $monitorJadwalId = '';
    public array $selectedResetIds = [];
    public string $hadirJadwalId = '';
    public string $hadirRuang = '';
    public string $hadirSesi = '';
    public string $hadirJurusan = '';

    // Hasil & Koreksi Esai
    public string $hasilJadwalId = '';
    public string $hasilJurusan = '';
    public ?int $koreksiPesertaId = null;
    public float $inputNilaiEsai = 0;

    // Pengaturan & Jenis Ujian
    public string $setNamaAplikasi = '';
    public string $setNamaSekolah = '';
    public string $setNpsn = '';
    public string $setJenjang = 'SMK';
    public string $setKepalaSekolah = '';
    public string $setNip = '';
    public string $setTahunPelajaran = '';
    public string $setIdServer = '';
    public string $setAlamat = '';
    public string $setNoTelp = '';
    public string $setEmail = '';
    public string $setBlokirBrowser = 'tidak';
    public string $setExambroUa = 'Exambro';
    public string $newKodeJenis = '';
    public string $newNamaJenis = '';

    public ?string $flashMessage = null;
    public string $flashType = 'success';

    public function mount()
    {
        $user = Auth::user();
        if (!$user || !$user->canAccessCbtPanel()) {
            return redirect()->route('cbt.ujian.dashboard');
        }

        $this->refreshTokenState(false);
        $this->jadwalWaktuMulai = now()->format('Y-m-d\TH:i');
        $this->jadwalWaktuSelesai = now()->addDays(7)->format('Y-m-d\TH:i');

        $firstJadwal = CbtJadwalUjian::latest('id')->first();
        if ($firstJadwal) {
            $this->hasilJadwalId = (string) $firstJadwal->id;
            $this->hadirJadwalId = (string) $firstJadwal->id;
        }

        $this->loadPengaturanForm();
    }

    private function notify(string $msg, string $type = 'success'): void
    {
        $this->flashMessage = $msg;
        $this->flashType = $type;
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
        $this->flashMessage = null;
        if ($tab === 'bank_soal') {
            $this->bankSubView = 'list';
        }
    }

    public function refreshTokenState(bool $force = false): void
    {
        $tokenRow = CbtTokenGlobal::getOrRefresh($force);
        $this->tokenAktif = $tokenRow->token;
        $this->tokenSisaDetik = max(0, (int) now()->diffInSeconds($tokenRow->waktu_kadaluarsa, false));

        if ($force) {
            $this->notify("Token Global diperbarui: {$this->tokenAktif} (berlaku 15 menit).");
        }
    }

    // =========================================================================
    // BANK SOAL & BUTIR SOAL
    // =========================================================================
    public function simpanBankSoal(): void
    {
        $this->validate([
            'formKodeBank' => 'required|string|max:50',
            'formPeruntukanKelas' => 'required|string',
        ]);

        $mapel = $this->formMapelId ? MataPelajaran::find($this->formMapelId) : null;
        $namaMapel = $mapel ? $mapel->nama_mapel : ($this->formNamaMapelManual ?: 'UMUM');
        $kodeMapel = $mapel ? ($mapel->kode_mapel ?? strtoupper(substr($namaMapel, 0, 5))) : 'UMUM';

        $data = [
            'mata_pelajaran_id' => $mapel?->id,
            'kode_mapel' => $kodeMapel,
            'nama_mapel' => strtoupper(trim($namaMapel)),
            'kode_bank_soal' => strtoupper(trim($this->formKodeBank)),
            'peruntukan_kelas' => strtoupper(trim($this->formPeruntukanKelas)),
            'peruntukan_jurusan' => trim($this->formPeruntukanJurusan) ?: 'SEMUA',
            'jumlah_soal' => max(1, $this->formJumlahSoal),
            'jumlah_opsi' => max(3, min(5, $this->formJumlahOpsi)),
            'kkm' => max(0, min(100, $this->formKkm)),
            'created_by_user_id' => Auth::id(),
        ];

        if ($this->editBankId) {
            $bank = CbtBankSoal::findOrFail($this->editBankId);
            $bank->update($data);
            $this->notify("Bank Soal {$bank->kode_bank_soal} berhasil diperbarui.");
        } else {
            if (CbtBankSoal::where('kode_bank_soal', $data['kode_bank_soal'])->exists()) {
                $this->notify("Kode Bank Soal {$data['kode_bank_soal']} sudah digunakan!", 'danger');
                return;
            }
            $bank = CbtBankSoal::create($data);
            $this->notify("Bank Soal {$bank->kode_bank_soal} berhasil dibuat.");
        }

        $this->resetBankForm();
    }

    public function editBankSoal(int $id): void
    {
        $b = CbtBankSoal::findOrFail($id);
        $this->editBankId = $b->id;
        $this->formKodeBank = $b->kode_bank_soal;
        $this->formMapelId = (string) ($b->mata_pelajaran_id ?? '');
        $this->formNamaMapelManual = $b->nama_mapel;
        $this->formPeruntukanKelas = $b->peruntukan_kelas;
        $this->formPeruntukanJurusan = $b->peruntukan_jurusan;
        $this->formJumlahSoal = $b->jumlah_soal;
        $this->formJumlahOpsi = $b->jumlah_opsi;
        $this->formKkm = $b->kkm;
    }

    public function resetBankForm(): void
    {
        $this->editBankId = null;
        $this->formKodeBank = '';
        $this->formMapelId = '';
        $this->formNamaMapelManual = '';
        $this->formPeruntukanKelas = 'X,XI,XII';
        $this->formPeruntukanJurusan = 'SEMUA';
        $this->formJumlahSoal = 40;
        $this->formJumlahOpsi = 5;
        $this->formKkm = 75;
    }

    public function hapusBankSoal(int $id): void
    {
        $b = CbtBankSoal::find($id);
        if ($b) {
            $kode = $b->kode_bank_soal;
            $b->delete();
            $this->notify("Bank Soal {$kode} beserta seluruh butir soalnya berhasil dihapus.");
        }
    }

    public function bukaButirSoal(int $bankId): void
    {
        $this->activeBankId = $bankId;
        $this->bankSubView = 'butir';
        $this->resetButirForm();
    }

    public function bukaTambahSoal(): void
    {
        $this->resetButirForm();
        $this->bankSubView = 'tambah_soal';
    }

    public function bukaEditSoal(int $butirId): void
    {
        $s = CbtButirSoal::findOrFail($butirId);
        $this->editButirId = $s->id;
        $this->soalTipe = $s->tipe_soal;
        $this->soalPertanyaan = $s->teks_pertanyaan;

        $opsi = $s->data_opsi ?? [];
        $kunci = $s->kunci_jawaban ?? [];

        if ($s->tipe_soal === 'pilihan_ganda') {
            $this->opsiPg = array_merge(['A' => '', 'B' => '', 'C' => '', 'D' => '', 'E' => ''], $opsi);
            $this->kunciPg = (string) ($kunci['kunci'] ?? 'A');
        } elseif ($s->tipe_soal === 'pg_kompleks') {
            $this->opsiPg = array_merge(['A' => '', 'B' => '', 'C' => '', 'D' => '', 'E' => ''], $opsi);
            $this->kunciPgk = is_array($kunci['kunci'] ?? null) ? $kunci['kunci'] : [];
        } elseif ($s->tipe_soal === 'benar_salah') {
            $this->pernyataanBs = $opsi['pernyataan'] ?? ['', '', '', ''];
            $this->kunciBs = $kunci['kunci'] ?? array_fill(0, count($this->pernyataanBs), 'B');
        } elseif ($s->tipe_soal === 'menjodohkan') {
            $this->jodohKiri = $opsi['soal'] ?? ['', '', '', ''];
            $this->jodohKanan = $opsi['jawaban'] ?? ['', '', '', ''];
        } elseif ($s->tipe_soal === 'isian_singkat') {
            $this->kunciIsian = implode(', ', is_array($kunci['kunci'] ?? null) ? $kunci['kunci'] : []);
        } elseif ($s->tipe_soal === 'esai') {
            $this->pedomanEsai = (string) ($kunci['pedoman'] ?? '');
        }

        $this->bankSubView = 'edit_soal';
    }

    public function resetButirForm(): void
    {
        $this->editButirId = null;
        $this->soalTipe = 'pilihan_ganda';
        $this->soalPertanyaan = '';
        $this->opsiPg = ['A' => '', 'B' => '', 'C' => '', 'D' => '', 'E' => ''];
        $this->kunciPg = 'A';
        $this->kunciPgk = [];
        $this->pernyataanBs = ['', '', '', ''];
        $this->kunciBs = ['B', 'B', 'B', 'B'];
        $this->jodohKiri = ['', '', '', ''];
        $this->jodohKanan = ['', '', '', ''];
        $this->kunciIsian = '';
        $this->pedomanEsai = '';
    }

    public function simpanButirSoal(): void
    {
        $bank = CbtBankSoal::findOrFail($this->activeBankId);
        $this->validate([
            'soalPertanyaan' => 'required|string',
        ]);

        $dataOpsi = null;
        $kunci = null;

        switch ($this->soalTipe) {
            case 'pilihan_ganda':
                $dataOpsi = $this->opsiPg;
                $kunci = ['kunci' => $this->kunciPg];
                break;
            case 'pg_kompleks':
                $dataOpsi = $this->opsiPg;
                $kunci = ['kunci' => array_values($this->kunciPgk)];
                break;
            case 'benar_salah':
                $filtered = [];
                $filteredKunci = [];
                foreach ($this->pernyataanBs as $i => $p) {
                    if (trim((string) $p) !== '') {
                        $filtered[] = trim((string) $p);
                        $filteredKunci[] = $this->kunciBs[$i] ?? 'B';
                    }
                }
                $dataOpsi = ['pernyataan' => $filtered];
                $kunci = ['kunci' => $filteredKunci];
                break;
            case 'menjodohkan':
                $kiri = [];
                $kanan = [];
                foreach ($this->jodohKiri as $i => $k) {
                    if (trim((string) $k) !== '' && trim((string) ($this->jodohKanan[$i] ?? '')) !== '') {
                        $kiri[] = trim((string) $k);
                        $kanan[] = trim((string) $this->jodohKanan[$i]);
                    }
                }
                $dataOpsi = ['soal' => $kiri, 'jawaban' => $kanan];
                $kunci = ['info' => 'Berpasangan sesuai urutan baris'];
                break;
            case 'isian_singkat':
                $alt = array_values(array_filter(array_map('trim', explode(',', strtolower($this->kunciIsian)))));
                $kunci = ['kunci' => $alt];
                break;
            case 'esai':
                $kunci = ['pedoman' => $this->pedomanEsai];
                break;
        }

        $payload = [
            'cbt_bank_soal_id' => $bank->id,
            'kode_bank_soal' => $bank->kode_bank_soal,
            'tipe_soal' => $this->soalTipe,
            'teks_pertanyaan' => $this->soalPertanyaan,
            'data_opsi_json' => $dataOpsi !== null ? json_encode($dataOpsi) : null,
            'kunci_jawaban_json' => $kunci !== null ? json_encode($kunci) : null,
        ];

        if ($this->editButirId) {
            CbtButirSoal::findOrFail($this->editButirId)->update($payload);
            $this->notify('Butir soal berhasil diperbarui.');
        } else {
            CbtButirSoal::create($payload);
            $this->notify('Butir soal baru berhasil ditambahkan.');
        }

        $bank->syncJsonCache();
        $this->bankSubView = 'butir';
        $this->resetButirForm();
    }

    public function hapusButirSoal(int $id): void
    {
        $butir = CbtButirSoal::find($id);
        if ($butir) {
            $bank = $butir->bankSoal;
            $butir->delete();
            $bank?->syncJsonCache();
            $this->notify('Butir soal berhasil dihapus.');
        }
    }

    public function prosesImportWord(CbtEngineService $engine): void
    {
        $bank = CbtBankSoal::findOrFail($this->activeBankId);
        if (trim($this->teksImportWord) === '') {
            $this->notify('Tempelkan naskah soal dari Microsoft Word terlebih dahulu.', 'danger');
            return;
        }

        $jumlah = $engine->importFromWordHtml($bank, $this->teksImportWord);
        $this->teksImportWord = '';
        $this->bankSubView = 'butir';
        $this->notify("Berhasil mengimpor {$jumlah} butir soal dari Word ke Bank {$bank->kode_bank_soal}!");
    }

    // =========================================================================
    // JADWAL UJIAN
    // =========================================================================
    public function simpanJadwal(): void
    {
        $this->validate([
            'jadwalBankIds' => 'required|array|min:1',
            'jadwalJenisUjian' => 'required|string',
            'jadwalWaktuMulai' => 'required',
            'jadwalWaktuSelesai' => 'required',
        ]);

        if ($this->editJadwalId) {
            $j = CbtJadwalUjian::findOrFail($this->editJadwalId);
            $bank = CbtBankSoal::findOrFail($this->jadwalBankIds[0]);
            $j->update([
                'cbt_bank_soal_id' => $bank->id,
                'kode_bank_soal' => $bank->kode_bank_soal,
                'jenis_ujian' => $this->jadwalJenisUjian,
                'sesi' => $this->jadwalSesi,
                'waktu_mulai' => $this->jadwalWaktuMulai,
                'waktu_selesai' => $this->jadwalWaktuSelesai,
                'lama_ujian' => $this->jadwalLamaUjian,
                'waktu_minimal' => $this->jadwalWaktuMinimal,
                'opsi_token' => $this->jadwalOpsiToken,
                'opsi_hasil' => $this->jadwalOpsiHasil,
                'opsi_reset' => $this->jadwalOpsiReset,
                'acak_soal' => $this->jadwalAcakSoal,
                'acak_opsi' => $this->jadwalAcakOpsi,
            ]);
            $this->notify('Jadwal ujian berhasil diperbarui.');
        } else {
            $count = 0;
            foreach ($this->jadwalBankIds as $bankId) {
                $bank = CbtBankSoal::find($bankId);
                if (!$bank) {
                    continue;
                }
                CbtJadwalUjian::create([
                    'cbt_bank_soal_id' => $bank->id,
                    'kode_bank_soal' => $bank->kode_bank_soal,
                    'jenis_ujian' => $this->jadwalJenisUjian,
                    'sesi' => $this->jadwalSesi,
                    'waktu_mulai' => $this->jadwalWaktuMulai,
                    'waktu_selesai' => $this->jadwalWaktuSelesai,
                    'lama_ujian' => $this->jadwalLamaUjian,
                    'waktu_minimal' => $this->jadwalWaktuMinimal,
                    'opsi_token' => $this->jadwalOpsiToken,
                    'opsi_hasil' => $this->jadwalOpsiHasil,
                    'opsi_reset' => $this->jadwalOpsiReset,
                    'acak_soal' => $this->jadwalAcakSoal,
                    'acak_opsi' => $this->jadwalAcakOpsi,
                    'status' => 'aktif',
                ]);
                $count++;
            }
            $this->notify("{$count} Jadwal ujian berhasil dijadwalkan.");
        }

        $this->editJadwalId = null;
        $this->jadwalBankIds = [];
    }

    public function toggleJadwalStatus(int $id): void
    {
        $j = CbtJadwalUjian::findOrFail($id);
        $j->update(['status' => $j->status === 'aktif' ? 'nonaktif' : 'aktif']);
        $this->notify("Status jadwal {$j->kode_bank_soal} diubah ke {$j->status}.");
    }

    public function hapusJadwal(int $id): void
    {
        CbtJadwalUjian::where('id', $id)->delete();
        $this->notify('Jadwal ujian berhasil dihapus.');
    }

    // =========================================================================
    // PESERTA CBT
    // =========================================================================
    public function sinkronPesertaSiswa(CbtEngineService $engine): void
    {
        $count = $engine->syncPesertaFromSiswa();
        $this->notify("Sinkronisasi selesai: {$count} siswa GADDAMAY berhasil disinkronkan ke daftar peserta CBT.");
    }

    public function simpanPeserta(): void
    {
        $this->validate([
            'pesertaNoUjian' => 'required|string|max:50',
            'pesertaNama' => 'required|string|max:150',
            'pesertaUsername' => 'required|string|max:60',
            'pesertaPassword' => 'required|string|max:100',
        ]);

        $payload = [
            'no_ujian' => trim($this->pesertaNoUjian),
            'nama' => strtoupper(trim($this->pesertaNama)),
            'kelas' => trim($this->pesertaKelas) ?: 'X',
            'jurusan' => trim($this->pesertaJurusan) ?: 'UMUM',
            'username' => trim($this->pesertaUsername),
            'password' => trim($this->pesertaPassword),
            'sesi' => $this->pesertaSesi,
            'ruang' => trim($this->pesertaRuang) ?: 'Ruang 1',
            'status' => 'aktif',
        ];

        if ($this->editPesertaId) {
            CbtPeserta::findOrFail($this->editPesertaId)->update($payload);
            $this->notify("Data peserta {$payload['nama']} berhasil diperbarui.");
        } else {
            CbtPeserta::updateOrCreate(['username' => $payload['username']], $payload);
            $this->notify("Peserta {$payload['nama']} berhasil ditambahkan.");
        }

        $this->resetPesertaForm();
    }

    public function editPeserta(int $id): void
    {
        $p = CbtPeserta::findOrFail($id);
        $this->editPesertaId = $p->id;
        $this->pesertaNoUjian = $p->no_ujian;
        $this->pesertaNama = $p->nama;
        $this->pesertaKelas = $p->kelas;
        $this->pesertaJurusan = $p->jurusan;
        $this->pesertaUsername = $p->username;
        $this->pesertaPassword = $p->password;
        $this->pesertaSesi = $p->sesi;
        $this->pesertaRuang = $p->ruang ?? 'Ruang 1';
    }

    public function resetPesertaForm(): void
    {
        $this->editPesertaId = null;
        $this->pesertaNoUjian = '';
        $this->pesertaNama = '';
        $this->pesertaKelas = 'XI';
        $this->pesertaJurusan = '';
        $this->pesertaUsername = '';
        $this->pesertaPassword = '';
        $this->pesertaSesi = 1;
        $this->pesertaRuang = 'Ruang 1';
    }

    public function togglePesertaStatus(int $id): void
    {
        $p = CbtPeserta::findOrFail($id);
        $p->update(['status' => $p->status === 'aktif' ? 'nonaktif' : 'aktif']);
    }

    public function hapusPeserta(int $id): void
    {
        CbtPeserta::where('id', $id)->delete();
        $this->notify('Data peserta berhasil dihapus.');
    }

    // =========================================================================
    // MONITORING & RESET LOGIN
    // =========================================================================
    public function resetLoginPeserta(int $pesertaId): void
    {
        CbtPeserta::where('id', $pesertaId)->update(['is_login' => false]);
        $this->notify('Status login peserta berhasil di-reset. Siswa dapat masuk kembali.');
    }

    public function resetLoginMassal(): void
    {
        if (empty($this->selectedResetIds)) {
            $this->notify('Pilih minimal satu peserta terlebih dahulu.', 'warning');
            return;
        }
        CbtPeserta::whereIn('id', $this->selectedResetIds)->update(['is_login' => false]);
        $count = count($this->selectedResetIds);
        $this->selectedResetIds = [];
        $this->notify("{$count} peserta berhasil di-reset login-nya.");
    }

    public function resetUjianPeserta(int $jadwalId, int $pesertaId): void
    {
        CbtRiwayatUjian::where('cbt_jadwal_id', $jadwalId)->where('cbt_peserta_id', $pesertaId)->delete();
        CbtJawabanPeserta::where('cbt_jadwal_id', $jadwalId)->where('cbt_peserta_id', $pesertaId)->delete();
        CbtPeserta::where('id', $pesertaId)->update(['is_login' => false, 'waktu_mulai_ujian' => null]);
        $this->notify('Ujian peserta di-reset total. Siswa dapat mengerjakan ulang dari awal.');
    }

    // =========================================================================
    // KOREKSI ESAI & RESET NILAI
    // =========================================================================
    public function bukaKoreksiEsai(int $pesertaId): void
    {
        $this->koreksiPesertaId = $pesertaId;
        $riwayat = CbtRiwayatUjian::where('cbt_jadwal_id', $this->hasilJadwalId)
            ->where('cbt_peserta_id', $pesertaId)
            ->first();
        $this->inputNilaiEsai = (float) ($riwayat?->nilai_esai ?? 0);
    }

    public function simpanNilaiEsai(): void
    {
        if (!$this->hasilJadwalId || !$this->koreksiPesertaId) {
            return;
        }

        $riwayat = CbtRiwayatUjian::where('cbt_jadwal_id', $this->hasilJadwalId)
            ->where('cbt_peserta_id', $this->koreksiPesertaId)
            ->first();

        if ($riwayat) {
            $total = (float) $riwayat->skor_akhir + $this->inputNilaiEsai;
            $riwayat->update([
                'nilai_esai' => $this->inputNilaiEsai,
                'total' => $total,
            ]);
            $this->notify('Nilai Esai berhasil disimpan & ditotalkan!');
        }

        $this->koreksiPesertaId = null;
    }

    // =========================================================================
    // PENGATURAN & JENIS UJIAN
    // =========================================================================
    private function loadPengaturanForm(): void
    {
        $s = CbtPengaturan::first();
        if ($s) {
            $this->setNamaAplikasi = (string) $s->nama_aplikasi;
            $this->setNamaSekolah = (string) $s->nama_sekolah;
            $this->setNpsn = (string) ($s->npsn ?? '');
            $this->setJenjang = (string) $s->jenjang;
            $this->setKepalaSekolah = (string) ($s->kepala_sekolah ?? '');
            $this->setNip = (string) ($s->nip ?? '');
            $this->setTahunPelajaran = (string) $s->tahun_pelajaran;
            $this->setIdServer = (string) ($s->id_server ?? '');
            $this->setAlamat = (string) ($s->alamat ?? '');
            $this->setNoTelp = (string) ($s->no_telp ?? '');
            $this->setEmail = (string) ($s->email ?? '');
            $this->setBlokirBrowser = (string) $s->blokir_browser;
            $this->setExambroUa = (string) ($s->exambro_user_agent ?? 'Exambro');
        }
    }

    public function simpanPengaturan(): void
    {
        $s = CbtPengaturan::first() ?? new CbtPengaturan();
        $s->fill([
            'nama_aplikasi' => $this->setNamaAplikasi,
            'nama_sekolah' => $this->setNamaSekolah,
            'npsn' => $this->setNpsn,
            'jenjang' => $this->setJenjang,
            'kepala_sekolah' => $this->setKepalaSekolah,
            'nip' => $this->setNip,
            'tahun_pelajaran' => $this->setTahunPelajaran,
            'id_server' => $this->setIdServer,
            'alamat' => $this->setAlamat,
            'no_telp' => $this->setNoTelp,
            'email' => $this->setEmail,
            'blokir_browser' => $this->setBlokirBrowser,
            'exambro_user_agent' => trim($this->setExambroUa) ?: 'Exambro',
        ])->save();

        $this->notify('Pengaturan CBT & Keamanan Exam Browser berhasil disimpan!');
    }

    public function tambahJenisUjian(): void
    {
        $this->validate([
            'newKodeJenis' => 'required|string|max:30',
            'newNamaJenis' => 'required|string|max:120',
        ]);

        CbtJenisUjian::updateOrCreate(
            ['kode_ujian' => strtoupper(trim($this->newKodeJenis))],
            ['nama_ujian' => strtoupper(trim($this->newNamaJenis)), 'status' => 'aktif']
        );

        $this->newKodeJenis = '';
        $this->newNamaJenis = '';
        $this->notify('Jenis ujian berhasil ditambahkan.');
    }

    public function toggleJenisUjian(int $id): void
    {
        $j = CbtJenisUjian::findOrFail($id);
        $j->update(['status' => $j->status === 'aktif' ? 'nonaktif' : 'aktif']);
    }

    public function render(CbtEngineService $engine)
    {
        $stats = [
            'peserta' => CbtPeserta::count(),
            'bank_soal' => CbtBankSoal::count(),
            'jadwal' => CbtJadwalUjian::count(),
            'nilai' => CbtRiwayatUjian::count(),
        ];

        $bankList = CbtBankSoal::withCount('butirSoal')->orderByDesc('id')->get();
        $activeBank = $this->activeBankId ? CbtBankSoal::find($this->activeBankId) : null;
        $butirSoalList = $activeBank ? CbtButirSoal::where('cbt_bank_soal_id', $activeBank->id)->orderBy('id')->get() : collect();

        $jadwalList = CbtJadwalUjian::with('bankSoal')->orderByDesc('id')->get();
        $jenisUjianList = CbtJenisUjian::orderBy('id')->get();
        $mapelList = MataPelajaran::orderBy('nama_mapel')->get();

        // Peserta Query
        $pesertaQuery = CbtPeserta::query();
        if ($this->filterPesertaKelas !== '') {
            $pesertaQuery->where('kelas', $this->filterPesertaKelas);
        }
        if ($this->filterPesertaJurusan !== '') {
            $pesertaQuery->where('jurusan', $this->filterPesertaJurusan);
        }
        $pesertaList = $pesertaQuery->orderBy('kelas')->orderBy('jurusan')->orderBy('nama')->get();

        $listKelas = CbtPeserta::select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
        $listJurusan = CbtPeserta::select('jurusan')->distinct()->orderBy('jurusan')->pluck('jurusan');
        $listRuang = CbtPeserta::select('ruang')->whereNotNull('ruang')->distinct()->orderBy('ruang')->pluck('ruang');

        // Peserta terkunci (anti-cheat reset login)
        $pesertaTerkunci = CbtPeserta::where('is_login', true)->orderBy('nama')->get();

        // Monitoring Live Data
        $monitoringList = [];
        $now = now();
        $qMonitorSelesai = CbtRiwayatUjian::with(['peserta', 'jadwal.bankSoal'])
            ->whereHas('jadwal', fn ($q) => $q->where('waktu_selesai', '>=', $now));
        if ($this->monitorJadwalId !== '') {
            $qMonitorSelesai->where('cbt_jadwal_id', $this->monitorJadwalId);
        }
        foreach ($qMonitorSelesai->latest('id')->get() as $r) {
            if ($r->peserta && $r->jadwal) {
                $monitoringList[] = [
                    'peserta' => $r->peserta,
                    'jadwal' => $r->jadwal,
                    'status' => 'selesai',
                    'skor' => $r->skor_akhir,
                    'waktu' => $r->waktu_selesai?->format('H:i:s'),
                ];
            }
        }
        foreach (CbtPeserta::where('is_login', true)->whereNotNull('waktu_mulai_ujian')->get() as $sa) {
            $monitoringList[] = [
                'peserta' => $sa,
                'jadwal' => null,
                'status' => 'mengerjakan',
                'skor' => null,
                'waktu' => $sa->waktu_mulai_ujian?->format('H:i:s'),
            ];
        }

        // Hasil & Koreksi Esai
        $hasilRows = collect();
        $koreksiEsaiData = null;
        if ($this->hasilJadwalId !== '') {
            $jadwalSelected = CbtJadwalUjian::with('bankSoal')->find($this->hasilJadwalId);
            if ($jadwalSelected) {
                $soalList = $jadwalSelected->bankSoal ? $jadwalSelected->bankSoal->syncJsonCache() : [];
                $qHasil = CbtRiwayatUjian::with('peserta')->where('cbt_jadwal_id', $jadwalSelected->id);
                if ($this->hasilJurusan !== '') {
                    $qHasil->whereHas('peserta', fn ($q) => $q->where('jurusan', $this->hasilJurusan));
                }
                $riwayatAll = $qHasil->get()->sortBy('peserta.nama')->values();

                $semuaJwb = CbtJawabanPeserta::where('cbt_jadwal_id', $jadwalSelected->id)->get();
                $mapJwb = [];
                foreach ($semuaJwb as $j) {
                    $dec = json_decode((string) $j->jawaban_siswa, true);
                    $mapJwb[$j->cbt_peserta_id][$j->cbt_butir_soal_id] = $dec !== null ? $dec : trim((string) $j->jawaban_siswa);
                }

                $hasilRows = $riwayatAll->map(function ($r) use ($soalList, $mapJwb, $engine) {
                    $benar = 0;
                    $salah = 0;
                    $sebagian = 0;
                    foreach ($soalList as $s) {
                        if ($s['tipe_soal'] === 'esai') {
                            continue;
                        }
                        $jwb = $mapJwb[$r->cbt_peserta_id][$s['id_soal']] ?? null;
                        $an = $engine->analisisButir($s, $jwb);
                        if ($an['status'] == 1) {
                            $benar++;
                        } elseif ($an['status'] == 0) {
                            $salah++;
                        } else {
                            $sebagian++;
                        }
                    }
                    $r->jml_benar = $benar;
                    $r->jml_salah = $salah;
                    $r->jml_sebagian = $sebagian;
                    $r->durasi_menit = ($r->waktu_mulai && $r->waktu_selesai) ? $r->waktu_mulai->diffInMinutes($r->waktu_selesai) : '-';
                    return $r;
                });

                if ($this->koreksiPesertaId) {
                    $soalEsai = collect($soalList)->where('tipe_soal', 'esai')->values();
                    $pesertaKoreksi = CbtPeserta::find($this->koreksiPesertaId);
                    $koreksiEsaiData = [
                        'peserta' => $pesertaKoreksi,
                        'soalEsai' => $soalEsai,
                        'jawabanMap' => $mapJwb[$this->koreksiPesertaId] ?? [],
                    ];
                }
            }
        }

        return view('livewire.cbt.panel-cbt', [
            'stats' => $stats,
            'bankList' => $bankList,
            'activeBank' => $activeBank,
            'butirSoalList' => $butirSoalList,
            'jadwalList' => $jadwalList,
            'jenisUjianList' => $jenisUjianList,
            'mapelList' => $mapelList,
            'pesertaList' => $pesertaList,
            'listKelas' => $listKelas,
            'listJurusan' => $listJurusan,
            'listRuang' => $listRuang,
            'pesertaTerkunci' => $pesertaTerkunci,
            'monitoringList' => $monitoringList,
            'hasilRows' => $hasilRows,
            'koreksiEsaiData' => $koreksiEsaiData,
        ]);
    }
}
