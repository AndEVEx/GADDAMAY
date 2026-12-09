<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Konfirmasi Data Tes — {{ $setting->nama_aplikasi ?? 'GADDAMAY EXAM-CBT' }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f0f2f5; min-height: 100vh; font-family: 'Segoe UI', system-ui, sans-serif; }
        .navy-banner { background: #00117c; height: 28vh; }
    </style>
</head>
<body class="position-relative pb-5">
    <div class="navy-banner position-fixed top-0 start-0 w-100 shadow-sm" style="z-index: 0;"></div>

    <div class="container position-relative pt-4" style="z-index: 2;">
        <div class="d-flex justify-content-between align-items-center text-white mb-4">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('cbt-assets/exam-cbt.png') }}" alt="Logo" style="height: 42px;" onerror="this.style.display='none'">
                <div>
                    <h6 class="fw-bold mb-0 text-uppercase">{{ $setting->nama_sekolah ?? 'SMKN 2 INDRAMAYU' }}</h6>
                    <div class="small text-white-50">{{ $setting->nama_aplikasi ?? 'GADDAMAY EXAM-CBT' }}</div>
                </div>
            </div>
            <div class="small fw-semibold d-none d-md-block">
                {{ $peserta->no_ujian }} — {{ $peserta->nama }}
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-3 bg-white" style="border-top: 4px solid #3a70b5 !important;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold text-dark mb-0">Tata Tertib Peserta Ujian</h5>
                            <small class="text-muted">Baca dengan saksama sebelum menekan tombol Mulai.</small>
                        </div>
                        <a href="{{ route('cbt.ujian.dashboard') }}" class="btn btn-danger btn-sm rounded-pill px-3">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <ol class="small text-secondary mb-0" style="line-height: 1.9;">
                        <li>Berdoalah terlebih dahulu sebelum mulai mengerjakan soal.</li>
                        <li>Pastikan identitas nama peserta, nomor ujian, dan mata pelajaran sudah sesuai.</li>
                        <li>Timer server langsung berjalan begitu soal ditampilkan dan tetap tersimpan jika koneksi terputus sementara.</li>
                        <li>Dilarang membuka tab lain, mengambil tangkapan layar, atau bekerja sama dengan peserta lain.</li>
                        <li>Tombol <strong>Selesai Ujian</strong> akan terbuka otomatis setelah durasi minimal ({{ $jadwal->waktu_minimal }} menit) terlampaui.</li>
                        @if($jadwal->opsi_token)
                            <li><strong>Wajib Token:</strong> Mintalah Token 6 digit terbaru kepada Pengawas Ruangan / Proktor.</li>
                        @endif
                    </ol>

                    @if($isMelanjutkan)
                        <div class="alert alert-warning rounded-3 small mt-4 mb-0">
                            <i class="bi bi-info-circle-fill me-1"></i> <strong>Melanjutkan Sesi:</strong> Sesi ujian Anda sebelumnya terdeteksi masih berlangsung. Waktu akan melanjutkan sisa durasi sebelumnya.
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 p-4 bg-white">
                    <h5 class="fw-bold text-dark mb-4">Konfirmasi Data Peserta</h5>

                    @if(session('error'))
                        <div class="alert alert-danger small rounded-3 py-2 px-3 mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('cbt.ujian.mulai', $jadwal->id) }}" method="POST">
                        @csrf
                        <div class="mb-3 border-bottom pb-2">
                            <div class="small text-muted fw-bold">No. Ujian</div>
                            <div class="fw-bold font-monospace text-dark">{{ $peserta->no_ujian }}</div>
                        </div>
                        <div class="mb-3 border-bottom pb-2">
                            <div class="small text-muted fw-bold">Nama Peserta</div>
                            <div class="fw-bold text-uppercase text-dark">{{ $peserta->nama }}</div>
                        </div>
                        <div class="mb-3 border-bottom pb-2">
                            <div class="small text-muted fw-bold">Mata Ujian</div>
                            <div class="fw-bold text-primary">{{ $jadwal->bankSoal?->nama_mapel ?? $jadwal->kode_bank_soal }} ({{ $jadwal->kode_bank_soal }})</div>
                        </div>
                        <div class="mb-3 border-bottom pb-2">
                            <div class="small text-muted fw-bold">Jenis &amp; Durasi</div>
                            <div class="fw-semibold text-dark">{{ $jadwal->jenis_ujian }} • Sesi {{ $jadwal->sesi }} • {{ $jadwal->lama_ujian }} Menit</div>
                        </div>

                        @if($jadwal->opsi_token)
                            <div class="mb-4">
                                <label class="small fw-bold text-primary mb-1">Masukkan Token Ujian (6 Digit):</label>
                                <input type="text" name="token" class="form-control form-control-lg font-monospace fw-bold text-uppercase border-primary" placeholder="CONTOH: A8K2M9" required autocomplete="off">
                            </div>
                        @else
                            <div class="alert alert-success small rounded-3 py-2 px-3 mb-4">
                                <i class="bi bi-unlock-fill me-1"></i> Ujian ini tidak memerlukan token. Klik Submit untuk mulai.
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary w-100 rounded-3 py-2.5 fw-bold shadow-sm" style="background: #0021a3; border-color: #0021a3;">
                            {{ $isMelanjutkan ? 'Submit (Lanjutkan Ujian)' : 'Submit & Mulai Ujian' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
