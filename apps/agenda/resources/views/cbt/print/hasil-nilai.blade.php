<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Nilai Ujian CBT</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>@media print { .no-print { display: none !important; } }</style>
</head>
<body class="p-4 bg-white">
    <div class="container">
        <div class="text-end mb-3 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Cetak Nilai</button>
        </div>

        <div class="text-center border-bottom border-3 border-dark pb-2 mb-3">
            <h5 class="fw-bold mb-0 text-uppercase">DAFTAR HASIL NILAI UJIAN CBT</h5>
            <div class="fw-bold">{{ $setting->nama_sekolah ?? 'SMK NEGERI 2 INDRAMAYU' }}</div>
            <div class="small">Mapel: {{ $jadwal->bankSoal?->nama_mapel ?? $jadwal->kode_bank_soal }} • Rombel: {{ $jurusan }}</div>
        </div>

        <table class="table table-bordered table-sm align-middle small">
            <thead class="table-light text-center">
                <tr>
                    <th>No</th>
                    <th>No. Ujian</th>
                    <th>Nama Peserta</th>
                    <th>Rombel</th>
                    <th>Skor Objektif</th>
                    <th>Nilai Esai</th>
                    <th>Total Akhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $idx => $r)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="font-monospace text-center">{{ $r->peserta?->no_ujian }}</td>
                        <td>{{ $r->peserta?->nama }}</td>
                        <td class="text-center">{{ $r->peserta?->kelas }} {{ $r->peserta?->jurusan }}</td>
                        <td class="text-center">{{ number_format($r->skor_akhir, 2) }}</td>
                        <td class="text-center">{{ number_format($r->nilai_esai, 2) }}</td>
                        <td class="text-center fw-bold">{{ number_format($r->skor_akhir + $r->nilai_esai, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-3">Belum ada nilai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
