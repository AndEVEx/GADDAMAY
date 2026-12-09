<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard Peserta — {{ $setting->nama_aplikasi ?? 'GADDAMAY EXAM-CBT' }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', system-ui, sans-serif; }
    </style>
</head>
<body class="pb-5">
    <nav class="navbar navbar-dark shadow-sm sticky-top py-2.5" style="background: #00117c;">
        <div class="container">
            <div class="d-flex align-items-center gap-2.5 text-white">
                <img src="{{ asset('cbt-assets/exam-cbt.png') }}" alt="Logo" style="height: 36px;" onerror="this.style.display='none'">
                <div>
                    <div class="fw-bold text-uppercase lh-1" style="font-size: 0.95rem;">{{ $setting->nama_aplikasi ?? 'GADDAMAY EXAM-CBT' }}</div>
                    <div class="text-white-50" style="font-size: 0.72rem;">{{ $setting->nama_sekolah ?? 'SMKN 2 INDRAMAYU' }}</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                @auth
                    @if(auth()->user()->canAccessCbtPanel())
                        <a href="{{ route('cbt.panel') }}" class="btn btn-warning btn-sm rounded-pill fw-bold text-dark px-3">
                            <i class="bi bi-gear-fill me-1"></i> Panel Proktor
                        </a>
                    @endif
                @endauth
                <a href="{{ route('cbt.logout') }}" class="btn btn-danger btn-sm rounded-pill px-3 fw-semibold">
                    <i class="bi bi-power me-1"></i> Keluar
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('error'))
            <div class="alert alert-danger rounded-4 shadow-sm border-0 mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            </div>
        @endif

        {{-- Kartu Identitas Peserta --}}
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <div class="d-flex flex-column flex-md-row align-items-center gap-4">
                <div class="rounded-4 p-1 bg-primary shadow-sm flex-shrink-0" style="width: 84px; height: 96px; background: linear-gradient(135deg, #00117c, #3b82f6) !important;">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($peserta->nama) }}&size=200&background=00117c&color=ffffff&bold=true" class="w-100 h-100 rounded-3" style="object-fit: cover;">
                </div>
                <div class="text-center text-md-start flex-grow-1">
                    <h4 class="fw-bold text-dark mb-1">{{ $peserta->nama }}</h4>
                    <div class="text-muted small mb-2">
                        No. Ujian: <span class="badge bg-light text-dark border font-monospace">{{ $peserta->no_ujian }}</span>
                        • Kelas/Rombel: <strong class="text-primary">{{ $peserta->kelas }} {{ $peserta->jurusan }}</strong>
                        • {{ $peserta->ruang }} (Sesi {{ $peserta->sesi }})
                    </div>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1">
                        <i class="bi bi-patch-check-fill me-1"></i> Akun Peserta Terverifikasi
                    </span>
                </div>
            </div>
        </div>

        {{-- Daftar Jadwal Ujian --}}
        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-list-task text-primary me-2"></i>Daftar Jadwal Ujian Tersedia</h5>

        <div class="row g-4">
            @forelse($jadwalList as $j)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden" style="border-top: 4px solid #00117c !important;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-dark font-monospace">{{ $j->kode_bank_soal }}</span>
                                    <span class="badge bg-primary-subtle text-primary">Sesi {{ $j->sesi }}</span>
                                </div>
                                <h5 class="fw-bold text-dark mb-1 text-uppercase">{{ $j->bankSoal?->nama_mapel ?? $j->kode_bank_soal }}</h5>
                                <div class="small fw-bold text-primary mb-3">{{ $j->jenis_ujian }}</div>

                                <div class="bg-light rounded-3 p-3 small mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Mulai</span>
                                        <span class="fw-bold text-dark">{{ $j->waktu_mulai?->format('d M Y, H:i') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="text-muted">Selesai</span>
                                        <span class="fw-bold text-danger">{{ $j->waktu_selesai?->format('d M Y, H:i') }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Durasi</span>
                                        <span class="fw-bold text-primary">{{ $j->lama_ujian }} Menit</span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                @if($j->sudah_selesai)
                                    <a href="{{ route('cbt.ujian.selesai', $j->id) }}" class="btn btn-success w-100 rounded-pill fw-bold">
                                        <i class="bi bi-check-circle-fill me-1"></i> Selesai (Lihat Bukti/Skor)
                                    </a>
                                @elseif($now->lt($j->waktu_mulai))
                                    <button disabled class="btn btn-warning w-100 rounded-pill fw-bold text-dark opacity-75">
                                        <i class="bi bi-clock me-1"></i> Belum Dibuka
                                    </button>
                                @elseif($j->sedang_dikerjakan)
                                    <a href="{{ route('cbt.ujian.konfirmasi', $j->id) }}" class="btn btn-warning w-100 rounded-pill fw-bold text-dark">
                                        <i class="bi bi-play-circle-fill me-1"></i> Lanjutkan Ujian
                                    </a>
                                @else
                                    <a href="{{ route('cbt.ujian.konfirmasi', $j->id) }}" class="btn btn-primary w-100 rounded-pill fw-bold" style="background: #00117c; border-color: #00117c;">
                                        <i class="bi bi-pencil-square me-1"></i> Kerjakan Sekarang
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
                        <i class="bi bi-calendar-x fs-1 text-muted mb-2"></i>
                        <h6 class="fw-bold text-dark">Belum Ada Jadwal Ujian Aktif</h6>
                        <p class="small text-muted mb-0">Tidak ada ujian aktif untuk kelas {{ $peserta->kelas }} ({{ $peserta->jurusan }}) saat ini.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>
