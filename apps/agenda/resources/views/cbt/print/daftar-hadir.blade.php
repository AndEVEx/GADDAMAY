<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Hadir Peserta Ujian</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>@media print { .no-print { display: none !important; } }</style>
</head>
<body class="p-4 bg-white">
    <div class="container">
        <div class="text-end mb-3 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Cetak Daftar Hadir</button>
        </div>

        <div class="text-center border-bottom border-3 border-dark pb-2 mb-3">
            <h5 class="fw-bold mb-0 text-uppercase">DAFTAR HADIR PESERTA UJIAN CBT</h5>
            <div class="fw-bold">{{ $setting->nama_sekolah ?? 'SMK NEGERI 2 INDRAMAYU' }}</div>
            <div class="small">Tahun Pelajaran {{ $setting->tahun_pelajaran ?? '2026/2027' }}</div>
        </div>

        <div class="row small mb-3">
            <div class="col-6">
                <div>Mata Pelajaran: <strong>{{ $jadwal->bankSoal?->nama_mapel ?? $jadwal->kode_bank_soal }}</strong></div>
                <div>Jenis Ujian: <strong>{{ $jadwal->jenis_ujian }}</strong></div>
            </div>
            <div class="col-6 text-end">
                <div>Ruang / Sesi: <strong>{{ $ruang }} / {{ $sesi }}</strong></div>
                <div>Rombel: <strong>{{ $jurusan }}</strong></div>
            </div>
        </div>

        <table class="table table-bordered table-sm align-middle small">
            <thead class="table-light text-center">
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>No. Ujian</th>
                    <th>Nama Peserta</th>
                    <th>Rombel</th>
                    <th style="width: 140px;">Status / Tanda Tangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peserta as $idx => $p)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="font-monospace text-center">{{ $p->no_ujian }}</td>
                        <td class="fw-semibold">{{ $p->nama }}</td>
                        <td class="text-center">{{ $p->kelas }} {{ $p->jurusan }}</td>
                        <td class="text-center">
                            {{ in_array($p->id, $hadirIds) ? 'HADIR (Selesai CBT)' : ($idx + 1) . '. ....................' }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-3">Tidak ada peserta pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="row mt-4 small">
            <div class="col-7"></div>
            <div class="col-5 text-center">
                <div>Indramayu, {{ now()->translatedFormat('d F Y') }}</div>
                <div class="mb-5">Pengawas Ruang Ujian,</div>
                <div class="fw-bold">( ................................................ )</div>
            </div>
        </div>
    </div>
</body>
</html>
