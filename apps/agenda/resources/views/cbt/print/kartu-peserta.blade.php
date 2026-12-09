<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak {{ $mode === 'meja' ? 'Kartu Meja' : 'Kartu Peserta' }} CBT</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        @media print { .no-print { display: none !important; } .card-break { break-inside: avoid; } }
    </style>
</head>
<body class="p-4 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h5 class="fw-bold mb-0">{{ $mode === 'meja' ? 'Kartu Nomor Meja Peserta' : 'Kartu Akun Login Peserta Ujian' }} ({{ count($peserta) }})</h5>
            <button onclick="window.print()" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Cetak Sekarang</button>
        </div>

        <div class="row g-3">
            @foreach($peserta as $p)
                <div class="{{ $mode === 'meja' ? 'col-6' : 'col-6 col-md-4' }} card-break">
                    <div class="border border-2 border-dark rounded-3 p-3 h-100">
                        <div class="border-bottom border-dark pb-1 mb-2 text-center">
                            <div class="fw-bold text-uppercase" style="font-size: 0.78rem;">{{ $setting->nama_sekolah ?? 'SMKN 2 INDRAMAYU' }}</div>
                            <div class="small fw-semibold text-primary" style="font-size: 0.70rem;">KARTU PESERTA UJIAN CBT ({{ $setting->tahun_pelajaran ?? '2026/2027' }})</div>
                        </div>
                        @if($mode === 'meja')
                            <div class="text-center py-2">
                                <div class="small text-muted">NOMOR PESERTA UJIAN</div>
                                <div class="fs-4 fw-extrabold font-monospace">{{ $p->no_ujian }}</div>
                                <div class="fw-bold text-uppercase">{{ $p->nama }}</div>
                                <div class="small">{{ $p->kelas }} • {{ $p->jurusan }} | {{ $p->ruang }} (Sesi {{ $p->sesi }})</div>
                            </div>
                        @else
                            <table class="table table-sm table-borderless mb-0" style="font-size: 0.78rem;">
                                <tr><td class="text-muted" style="width: 35%;">No. Ujian</td><td class="fw-bold font-monospace">: {{ $p->no_ujian }}</td></tr>
                                <tr><td class="text-muted">Nama</td><td class="fw-bold">: {{ $p->nama }}</td></tr>
                                <tr><td class="text-muted">Rombel</td><td>: {{ $p->kelas }} {{ $p->jurusan }}</td></tr>
                                <tr><td class="text-muted">Ruang/Sesi</td><td>: {{ $p->ruang }} / Sesi {{ $p->sesi }}</td></tr>
                                <tr><td class="text-muted">Username</td><td class="fw-bold font-monospace text-primary">: {{ $p->username }}</td></tr>
                                <tr><td class="text-muted">Password</td><td class="fw-bold font-monospace text-danger">: {{ $p->password }}</td></tr>
                            </table>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
