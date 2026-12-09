<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Selesai — {{ $setting->nama_aplikasi ?? 'GADDAMAY EXAM-CBT' }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f0f2f5; min-height: 100vh; font-family: 'Segoe UI', system-ui, sans-serif; }
        .navy-banner { background: #00117c; height: 28vh; z-index: 0; }
    </style>
</head>
<body class="position-relative d-flex align-items-center justify-content-center p-3">
    <div class="navy-banner position-fixed top-0 start-0 w-100 shadow-sm"></div>

    <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 text-center position-relative bg-white" style="max-width: 480px; width: 100%; z-index: 2;">
        <div class="rounded-circle bg-success bg-opacity-10 text-success mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 72px; height: 72px;">
            <i class="bi bi-check-lg fs-1"></i>
        </div>
        <h4 class="fw-bold text-dark mb-1">Ujian Telah Diselesaikan</h4>
        <p class="small text-muted mb-4">Terima kasih telah mengikuti ujian dengan jujur dan disiplin.</p>

        <div class="bg-light rounded-4 p-3 border text-start small mb-4">
            <div class="d-flex justify-content-between py-1.5 border-bottom">
                <span class="text-muted">Peserta</span>
                <strong class="text-dark">{{ $peserta->nama }}</strong>
            </div>
            <div class="d-flex justify-content-between py-1.5 border-bottom">
                <span class="text-muted">Mata Pelajaran</span>
                <strong class="text-dark">{{ $riwayat->jadwal?->bankSoal?->nama_mapel ?? $riwayat->jadwal?->kode_bank_soal }}</strong>
            </div>
            <div class="d-flex justify-content-between py-1.5 border-bottom">
                <span class="text-muted">Waktu Selesai</span>
                <strong class="font-monospace text-dark">{{ $riwayat->waktu_selesai?->format('d M Y, H:i:s') }}</strong>
            </div>
            @if($riwayat->jadwal?->opsi_hasil)
                <div class="d-flex justify-content-between align-items-center pt-3 mt-1">
                    <span class="fw-bold text-dark">Skor Objektif Anda:</span>
                    <span class="fs-3 fw-extrabold font-monospace text-primary">{{ number_format($riwayat->skor_akhir, 2) }}</span>
                </div>
            @endif
        </div>

        @if(!empty($rekapDetail) && $riwayat->jadwal?->opsi_hasil)
            <div class="mb-4 text-start">
                <button class="btn btn-outline-primary btn-sm w-100 rounded-pill fw-bold mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDetail">
                    <i class="bi bi-list-check me-1"></i> Lihat Detail Hasil Per Butir Soal
                </button>
                <div class="collapse" id="collapseDetail">
                    <div class="table-responsive border rounded-3" style="max-height: 220px;">
                        <table class="table table-sm small mb-0">
                            <thead class="table-light sticky-top">
                                <tr><th>No</th><th>Tipe</th><th>Status</th><th class="text-end">Poin</th></tr>
                            </thead>
                            <tbody>
                                @foreach($rekapDetail as $rd)
                                    <tr>
                                        <td class="fw-bold">#{{ $rd['no'] }}</td>
                                        <td class="text-muted">{{ str_replace('_', ' ', $rd['tipe_soal']) }}</td>
                                        <td>
                                            @if(str_contains($rd['status'], 'Benar'))
                                                <span class="badge bg-success">Benar</span>
                                            @elseif(str_contains($rd['status'], 'Sebagian'))
                                                <span class="badge bg-warning text-dark">{{ $rd['status'] }}</span>
                                            @elseif(str_contains($rd['status'], 'Menunggu'))
                                                <span class="badge bg-info text-dark">Koreksi Guru</span>
                                            @else
                                                <span class="badge bg-danger">Salah</span>
                                            @endif
                                        </td>
                                        <td class="text-end font-monospace">{{ $rd['poin_dapat'] }}/{{ $rd['poin_maks'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        <div class="d-flex gap-2">
            <a href="{{ route('cbt.ujian.dashboard') }}" class="btn btn-primary rounded-pill fw-bold flex-fill">
                <i class="bi bi-grid-fill me-1"></i> Daftar Ujian
            </a>
            <a href="{{ route('cbt.logout') }}" class="btn btn-outline-danger rounded-pill fw-bold">
                Keluar
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        if (window.GaddamayAndroid && typeof window.GaddamayAndroid.exitExamMode === 'function') {
            window.GaddamayAndroid.exitExamMode();
        }
    </script>
</body>
</html>
