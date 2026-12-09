<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Naskah Soal — {{ $bank->kode_bank_soal }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>@media print { .no-print { display: none !important; } }</style>
</head>
<body class="p-4 bg-white">
    <div class="container" style="max-width: 850px;">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Cetak / Simpan PDF</button>
            <button onclick="window.close()" class="btn btn-light btn-sm rounded-pill px-3">Tutup</button>
        </div>

        <div class="border-bottom border-3 border-dark pb-3 mb-4 text-center">
            <h5 class="fw-bold mb-0 text-uppercase">{{ $setting->nama_sekolah ?? 'SMK NEGERI 2 INDRAMAYU' }}</h5>
            <div class="small text-muted">{{ $setting->alamat ?? '' }}</div>
            <h6 class="fw-bold mt-2 mb-0">NASKAH SOAL UJIAN ({{ $bank->kode_bank_soal }}) — {{ $bank->nama_mapel }}</h6>
            <div class="small">Kelas: {{ $bank->peruntukan_kelas }} | Rombel: {{ $bank->peruntukan_jurusan }}</div>
        </div>

        @foreach($butirSoal as $idx => $s)
            <div class="mb-4 pb-3 border-bottom">
                <div class="fw-bold mb-1">No. {{ $idx + 1 }} <span class="badge bg-secondary ms-1">{{ strtoupper(str_replace('_', ' ', $s->tipe_soal)) }}</span></div>
                <div class="mb-2">{!! $s->teks_pertanyaan !!}</div>
                @php $opsi = $s->data_opsi; @endphp
                @if(in_array($s->tipe_soal, ['pilihan_ganda', 'pg_kompleks']) && is_array($opsi))
                    <ul class="list-unstyled ps-3 mb-1">
                        @foreach($opsi as $k => $v)
                            @if($v) <li><strong>{{ $k }}.</strong> {!! $v !!}</li> @endif
                        @endforeach
                    </ul>
                @elseif($s->tipe_soal === 'benar_salah' && !empty($opsi['pernyataan']))
                    <ol class="ps-3 mb-1">
                        @foreach($opsi['pernyataan'] as $p) <li>{{ $p }} (Benar / Salah)</li> @endforeach
                    </ol>
                @elseif($s->tipe_soal === 'menjodohkan' && !empty($opsi['soal']))
                    <div class="small text-muted">Pasangan: {{ implode(', ', $opsi['soal']) }} &harr; {{ implode(', ', $opsi['jawaban'] ?? []) }}</div>
                @endif
            </div>
        @endforeach
    </div>
</body>
</html>
