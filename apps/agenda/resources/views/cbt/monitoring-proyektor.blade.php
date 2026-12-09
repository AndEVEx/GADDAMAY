<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="15">
    <title>Live Monitoring Proyektor CBT — {{ $setting->nama_sekolah ?? 'SMKN 2 INDRAMAYU' }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-dark text-white p-4">
    <div class="container-fluid">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary">
            <div>
                <span class="badge bg-danger mb-1"><i class="bi bi-broadcast me-1"></i> LIVE PROYEKTOR (Auto-Refresh 15s)</span>
                <h3 class="fw-bold mb-0">{{ $setting->nama_sekolah ?? 'SMKN 2 INDRAMAYU' }} — Monitoring Ruang CBT</h3>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end font-monospace">
                    <div class="fs-4 fw-bold text-warning">{{ now()->format('H:i:s') }} WIB</div>
                    <div class="small text-white-50">{{ now()->translatedFormat('l, d F Y') }}</div>
                </div>
                <a href="{{ route('cbt.panel', ['tab' => 'monitoring']) }}" class="btn btn-outline-light btn-sm rounded-pill">Kembali ke Panel</a>
            </div>
        </div>

        <div class="row g-3">
            @forelse($pesertaMonitor as $pm)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card border-0 rounded-4 p-3 {{ $pm['status_ujian'] === 'selesai' ? 'bg-success bg-opacity-25 border border-success' : 'bg-warning bg-opacity-25 border border-warning' }} text-white h-100">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge {{ $pm['status_ujian'] === 'selesai' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ strtoupper($pm['status_ujian']) }}
                            </span>
                            <span class="small font-monospace text-white-50">{{ $pm['no_ujian'] }}</span>
                        </div>
                        <div class="fw-bold text-truncate">{{ $pm['nama'] }}</div>
                        <div class="small text-white-50">{{ $pm['kelas'] }} {{ $pm['jurusan'] }} • {{ $pm['nama_mapel'] }}</div>
                        @if($pm['status_ujian'] === 'selesai' && $pm['opsi_hasil'])
                            <div class="mt-2 pt-2 border-top border-white border-opacity-25 d-flex justify-content-between">
                                <span class="small">Skor:</span>
                                <span class="fw-bold text-warning">{{ number_format($pm['skor_akhir'], 2) }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-white-50">
                    <i class="bi bi-display fs-1 d-block mb-2"></i>
                    Belum ada peserta yang sedang mengerjakan atau selesai ujian hari ini.
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>
