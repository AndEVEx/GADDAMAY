<?php

namespace Database\Seeders;

use App\Models\CbtBankSoal;
use App\Models\CbtButirSoal;
use App\Models\CbtJadwalUjian;
use App\Models\CbtJenisUjian;
use App\Models\CbtPengaturan;
use App\Models\CbtPeserta;
use App\Models\CbtTokenGlobal;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class CbtSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pengaturan CBT & Exam Browser
        CbtPengaturan::firstOrCreate(
            ['id' => 1],
            [
                'nama_aplikasi' => 'GADDAMAY EXAM-CBT',
                'nama_sekolah' => 'SMK NEGERI 2 INDRAMAYU',
                'npsn' => '20215997',
                'jenjang' => 'SMK',
                'kepala_sekolah' => 'Dra. Hj. Sri Lestari, M.Pd.',
                'nip' => '19680512 199303 2 004',
                'tahun_pelajaran' => '2026/2027',
                'id_server' => 'SRV-SMKN2-IMY',
                'alamat' => 'Jl. Raya Pabean No. 15, Kec. Indramayu, Kabupaten Indramayu, Jawa Barat 45218',
                'no_telp' => '(0234) 272018',
                'email' => 'info@smkn2indramayu.sch.id',
                'logo' => 'exam-cbt.png',
                'blokir_browser' => 'tidak',
                'exambro_user_agent' => 'Exambro',
            ]
        );

        // 2. Jenis Ujian
        $jenisList = [
            ['kode_ujian' => 'PSAS', 'nama_ujian' => 'SUMATIF AKHIR SEMESTER', 'status' => 'aktif'],
            ['kode_ujian' => 'PTS', 'nama_ujian' => 'PENILAIAN TENGAH SEMESTER', 'status' => 'aktif'],
            ['kode_ujian' => 'PAT', 'nama_ujian' => 'PENILAIAN AKHIR TAHUN', 'status' => 'aktif'],
            ['kode_ujian' => 'TO_TKA', 'nama_ujian' => 'TRYOUT TES KEMAMPUAN AKADEMIK', 'status' => 'aktif'],
        ];
        foreach ($jenisList as $j) {
            CbtJenisUjian::updateOrCreate(['kode_ujian' => $j['kode_ujian']], $j);
        }

        // 3. Token Global
        CbtTokenGlobal::getOrRefresh();

        // 4. Sinkronisasi Peserta dari Master Siswa GADDAMAY
        $siswaList = Siswa::with('rombel')->orderBy('nama')->get();
        $ruangCounter = 1;
        foreach ($siswaList as $idx => $s) {
            $tingkatLabel = $s->rombel?->tingkat_label ?? 'X';
            $namaKelas = $s->rombel?->nama_kelas ?? 'X UMUM';
            $ruangNo = (($idx % 3) + 1);
            $sesiNo = (($idx % 2) + 1);
            $noUjian = 'CBT-' . $s->nis;

            CbtPeserta::updateOrCreate(
                ['siswa_id' => $s->id],
                [
                    'no_ujian' => $noUjian,
                    'nama' => $s->nama,
                    'kelas' => $tingkatLabel,
                    'jurusan' => $namaKelas,
                    'username' => $s->nis,
                    'password' => $s->nis,
                    'sesi' => $sesiNo,
                    'ruang' => 'Ruang ' . $ruangNo,
                    'foto' => 'default.png',
                    'status' => 'aktif',
                ]
            );
        }

        // Tambahan Akun Demo Peserta Khusus Testing Exam Browser
        CbtPeserta::updateOrCreate(
            ['username' => 'cbt001'],
            [
                'no_ujian' => 'PSAS-26-001',
                'nama' => 'PESERTA DEMO EXAMBRO',
                'kelas' => 'XI',
                'jurusan' => 'XI RPL PRODUKTIF',
                'username' => 'cbt001',
                'password' => '123456',
                'sesi' => 1,
                'ruang' => 'Lab Komputer 1',
                'foto' => 'default.png',
                'status' => 'aktif',
            ]
        );

        // 5. Bank Soal Contoh + 6 Tipe Soal dari exam-cbt-v2
        $admin = User::where('role', 'admin')->first();
        $mapel = MataPelajaran::first();

        $bankDemo = CbtBankSoal::updateOrCreate(
            ['kode_bank_soal' => 'CBT-DEMO-6TIPE'],
            [
                'mata_pelajaran_id' => $mapel?->id,
                'kode_mapel' => $mapel?->kode_mapel ?? 'UMUM',
                'nama_mapel' => $mapel?->nama_mapel ?? 'UJIAN TERPADU 6 TIPE SOAL',
                'peruntukan_kelas' => 'X,XI,XII',
                'peruntukan_jurusan' => 'SEMUA',
                'jumlah_soal' => 6,
                'jumlah_opsi' => 5,
                'kkm' => 75,
                'created_by_user_id' => $admin?->id,
            ]
        );

        if ($bankDemo->butirSoal()->count() === 0) {
            $butirContoh = [
                [
                    'tipe_soal' => 'pilihan_ganda',
                    'teks_pertanyaan' => '<p>Tumbuhan edelweis yang hanya dapat tumbuh di suhu rendah, habitatnya terletak di…</p>',
                    'data_opsi_json' => json_encode(['A' => 'Pantai', 'B' => 'Gurun pasir', 'C' => 'Dataran tinggi / Pegunungan', 'D' => 'Hutan hujan tropis', 'E' => 'Rawa-rawa']),
                    'kunci_jawaban_json' => json_encode(['kunci' => 'C']),
                ],
                [
                    'tipe_soal' => 'pg_kompleks',
                    'teks_pertanyaan' => '<p>Manakah dari pernyataan berikut yang merupakan ciri-ciri makhluk hidup? <em>(Pilih lebih dari satu jawaban benar)</em></p>',
                    'data_opsi_json' => json_encode(['A' => 'Memerlukan makanan', 'B' => 'Dapat berbicara', 'C' => 'Berkembang biak', 'D' => 'Terbuat dari plastik', 'E' => 'Bernapas']),
                    'kunci_jawaban_json' => json_encode(['kunci' => ['A', 'C', 'E']]),
                ],
                [
                    'tipe_soal' => 'benar_salah',
                    'teks_pertanyaan' => '<p>Tentukan nilai kebenaran dari pernyataan-pernyataan di bawah ini!</p>',
                    'data_opsi_json' => json_encode([
                        'pernyataan' => [
                            'Ibukota Indonesia adalah Jakarta',
                            'Matahari terbit dari sebelah barat',
                            'Kucing adalah hewan mamalia',
                            'Es mencair jika dipanaskan',
                        ],
                    ]),
                    'kunci_jawaban_json' => json_encode(['kunci' => ['B', 'S', 'B', 'B']]),
                ],
                [
                    'tipe_soal' => 'menjodohkan',
                    'teks_pertanyaan' => '<p>Pasangkanlah nama negara di sebelah kiri dengan mata uangnya di sebelah kanan dengan cara klik titik kiri lalu klik titik kanan!</p>',
                    'data_opsi_json' => json_encode([
                        'soal' => ['Indonesia', 'Amerika Serikat', 'Jepang', 'Malaysia'],
                        'jawaban' => ['Rupiah', 'Dollar', 'Yen', 'Ringgit'],
                    ]),
                    'kunci_jawaban_json' => json_encode(['info' => 'Berpasangan sesuai urutan baris']),
                ],
                [
                    'tipe_soal' => 'isian_singkat',
                    'teks_pertanyaan' => '<p>Pusat tata surya kita adalah...</p>',
                    'data_opsi_json' => null,
                    'kunci_jawaban_json' => json_encode(['kunci' => ['matahari']]),
                ],
                [
                    'tipe_soal' => 'esai',
                    'teks_pertanyaan' => '<p>Jelaskan proses terjadinya siklus hujan secara singkat!</p>',
                    'data_opsi_json' => null,
                    'kunci_jawaban_json' => json_encode(['pedoman' => 'Siswa harus menyebutkan proses Evaporasi (penguapan), Kondensasi (pembentukan awan), dan Presipitasi (turunnya hujan).']),
                ],
            ];

            foreach ($butirContoh as $b) {
                CbtButirSoal::create(array_merge($b, [
                    'cbt_bank_soal_id' => $bankDemo->id,
                    'kode_bank_soal' => $bankDemo->kode_bank_soal,
                ]));
            }
        }
        $bankDemo->syncJsonCache();

        // 6. Jadwal Ujian Demo Aktif
        CbtJadwalUjian::updateOrCreate(
            ['kode_bank_soal' => 'CBT-DEMO-6TIPE', 'jenis_ujian' => 'PSAS'],
            [
                'cbt_bank_soal_id' => $bankDemo->id,
                'sesi' => 1,
                'waktu_mulai' => now()->subHours(2),
                'waktu_selesai' => now()->addDays(14),
                'lama_ujian' => 90,
                'waktu_minimal' => 0, // 0 menit agar langsung bisa uji tombol Selesai Ujian
                'opsi_token' => false,
                'opsi_hasil' => true,
                'opsi_reset' => true,
                'acak_soal' => false,
                'acak_opsi' => false,
                'status' => 'aktif',
            ]
        );
    }
}
