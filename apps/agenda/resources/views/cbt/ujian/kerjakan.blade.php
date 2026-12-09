<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ujian Berlangsung — {{ $jadwal->bankSoal?->nama_mapel ?? $jadwal->kode_bank_soal }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
    <style>
        body { background: #f0f2f5; user-select: none; -webkit-user-select: none; font-family: 'Segoe UI', system-ui, sans-serif; }
        input, textarea { user-select: text !important; -webkit-user-select: text !important; }
        .navy-banner { background: #00117c; height: 28vh; z-index: 0; }
        .f-kecil, .f-kecil * { font-size: 0.92rem !important; line-height: 1.6 !important; }
        .f-sedang, .f-sedang * { font-size: 1.08rem !important; line-height: 1.65 !important; }
        .f-besar, .f-besar * { font-size: 1.32rem !important; line-height: 1.7 !important; }
        #teksSoal img, #opsiJawabanContainer img { max-width: 100% !important; max-height: 360px !important; object-fit: contain; border-radius: 8px; }
        .radio-anbk { width: 22px; height: 22px; accent-color: #0d6efd; cursor: pointer; flex-shrink: 0; }
        .match-node { width: 26px; height: 26px; border-radius: 50%; background: #fff; border: 3px solid #4f46e5; display: flex; align-items: center; justify-content: center; cursor: pointer; position: absolute; top: 50%; transform: translateY(-50%); z-index: 20; transition: transform .15s; }
        .match-node:hover { transform: translateY(-50%) scale(1.15); }
        .match-node-dot { width: 10px; height: 10px; border-radius: 50%; background: #4f46e5; pointer-events: none; }
        .match-node-kanan { border-color: #0891b2; left: -13px; }
        .match-node-kanan .match-node-dot { background: #0891b2; }
        .match-node-kiri { right: -13px; }
        .node-active { box-shadow: 0 0 0 5px rgba(79, 70, 229, 0.35); transform: translateY(-50%) scale(1.15); }
    </style>
</head>
<body class="position-relative pb-5">
    <div class="navy-banner position-fixed top-0 start-0 w-100 shadow-sm"></div>

    {{-- Top Exam Header --}}
    <header class="position-fixed top-0 start-0 w-100 text-white py-2.5 px-3 px-md-4 shadow-sm" style="background: rgba(0,17,124,0.95); z-index: 40;">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2.5">
                <img src="{{ asset('cbt-assets/exam-cbt.png') }}" alt="Logo" style="height: 36px;" onerror="this.style.display='none'">
                <div>
                    <div class="fw-bold text-uppercase lh-1" style="font-size: 0.9rem;">{{ $setting->nama_sekolah ?? 'SMKN 2 INDRAMAYU' }}</div>
                    <div class="text-white-50" style="font-size: 0.72rem;">{{ $setting->nama_aplikasi ?? 'GADDAMAY EXAM-CBT' }}</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" onclick="aktifkanFullscreen()" class="btn btn-outline-light btn-sm rounded-pill d-none d-sm-inline-flex align-items-center gap-1" title="Mode Layar Penuh Exam Browser">
                    <i class="bi bi-arrows-fullscreen"></i> <span class="small">Layar Penuh</span>
                </button>
                <div class="small fw-semibold d-none d-md-block bg-white bg-opacity-10 px-3 py-1.5 rounded-pill">
                    <i class="bi bi-person-badge me-1"></i> {{ $peserta->no_ujian }} | {{ $peserta->nama }}
                </div>
            </div>
        </div>
    </header>

    {{-- Main Exam Container --}}
    <main class="container position-relative" style="padding-top: 84px; z-index: 10;">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
            {{-- Toolbar Soal --}}
            <div class="card-header bg-white border-bottom p-3 p-md-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div>
                    <h4 class="fw-bold text-dark mb-1" id="labelSoalKe">Soal nomor 1</h4>
                    <div class="d-flex align-items-center gap-2 small text-muted">
                        <span>Ukuran font:</span>
                        <button type="button" onclick="aturUkuranFont('kecil')" class="btn btn-sm btn-light border py-0 px-2 fw-bold">A-</button>
                        <button type="button" onclick="aturUkuranFont('sedang')" class="btn btn-sm btn-light border py-0 px-2 fw-bold">A</button>
                        <button type="button" onclick="aturUkuranFont('besar')" class="btn btn-sm btn-light border py-0 px-2 fw-bold">A+</button>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-center gap-2">
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                        {{ $jadwal->bankSoal?->nama_mapel ?? $jadwal->kode_bank_soal }}
                    </span>
                    <div class="border border-secondary-subtle bg-light px-3 py-1.5 rounded-pill d-flex align-items-center gap-1.5">
                        <i class="bi bi-stopwatch text-danger"></i>
                        <span class="small text-muted d-none d-sm-inline">Sisa Waktu:</span>
                        <span id="timerUjian" class="fw-bold font-monospace text-dark">--:--:--</span>
                    </div>
                    <button type="button" onclick="bukaDaftarSoal()" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">
                        <i class="bi bi-grid-3x3-gap-fill me-1"></i> Daftar Soal
                    </button>
                </div>
            </div>

            {{-- Body Split Soal & Opsi --}}
            <div class="card-body p-4 p-md-5 f-sedang" id="areaSkalaFont" style="min-height: 440px;">
                <div class="row g-4">
                    <div class="col-md-6 border-md-end pe-md-4" id="teksSoal"></div>
                    <div class="col-md-6 ps-md-4 d-flex flex-column justify-content-center" id="opsiJawabanContainer"></div>
                </div>
            </div>

            {{-- Footer Navigasi --}}
            <div class="card-footer bg-light border-top p-3 p-md-4 d-flex justify-content-between align-items-center">
                <button type="button" onclick="soalSebelumnya()" id="btnSebelumnya" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-chevron-left me-1"></i> <span class="d-none d-sm-inline">Soal Sebelumnya</span>
                </button>

                <label class="btn btn-warning rounded-pill px-4 fw-bold text-dark shadow-sm mb-0 d-flex align-items-center gap-2" style="cursor: pointer;">
                    <input type="checkbox" id="raguRaguCheck" onchange="toggleRagu()" class="form-check-input mt-0">
                    <span>Ragu-Ragu</span>
                </label>

                <button type="button" id="btnBerikutnya" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                    <span id="teksBtnBerikutnya" class="d-none d-sm-inline">Soal Berikutnya</span> <i class="bi bi-chevron-right ms-1" id="iconBtnBerikutnya"></i>
                </button>
            </div>
        </div>
    </main>

    {{-- Modal Daftar Soal --}}
    <div class="modal fade" id="modalDaftarSoal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header text-white" style="background: #3a70b5;">
                    <h5 class="modal-title fw-bold"><i class="bi bi-grid-3x3-gap-fill me-2"></i>Navigasi Daftar Soal</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="navigasiContainer" class="d-flex flex-wrap justify-content-center gap-2 mb-4"></div>
                    <div class="d-flex justify-content-center gap-3 small text-muted border-top pt-3">
                        <span><span class="badge bg-primary">&nbsp;&nbsp;</span> Terjawab</span>
                        <span><span class="badge bg-warning text-dark">&nbsp;&nbsp;</span> Ragu-ragu</span>
                        <span><span class="badge bg-white text-dark border">&nbsp;&nbsp;</span> Belum Dijawab</span>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" id="btnSelesaiUjianModal" onclick="validasiSelesaiUjian()" class="btn btn-danger rounded-pill px-4 fw-bold">
                        <i class="bi bi-flag-fill me-1"></i> Selesai Ujian
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const listSoal = @json($soalList);
        const acakOpsi = {{ $jadwal->acak_opsi ? 1 : 0 }};
        const lamaUjianMenit = {{ (int) ($jadwal->lama_ujian ?? 90) }};
        const minSelesaiMenit = {{ (int) ($jadwal->waktu_minimal ?? 0) }};
        const idJadwalAktif = {{ (int) $jadwal->id }};
        const storageKey = 'cbt_jawaban_{{ $jadwal->id }}_{{ $peserta->id }}';
        const sisaWaktuServerDetik = {{ (int) $sisaWaktu }};
        const statusUjian = @json($statusMulai);
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Bersihkan cache ujian lain
        Object.keys(localStorage).forEach(function (key) {
            if (key.startsWith('cbt_jawaban_') && key !== storageKey) {
                localStorage.removeItem(key);
            }
        });

        let soalAktifIndex = 0;
        let jawabanPeserta = JSON.parse(localStorage.getItem(storageKey)) || {};
        let ukuranFontGlobal = 'sedang';
        let isWaktuSelesaiBuka = false;
        let modalNavInstance = null;
        let tabSwitchCount = 0;

        // Exam Browser Anti-Cheat Protections
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                tabSwitchCount++;
                Swal.fire({
                    toast: true,
                    position: 'top',
                    icon: 'warning',
                    title: `Peringatan Exam Browser: Dilarang berpindah tab/aplikasi (${tabSwitchCount}x tercatat).`,
                    timer: 4000,
                    showConfirmButton: false
                });
            }
        });

        function aktifkanFullscreen() {
            const el = document.documentElement;
            if (el.requestFullscreen) el.requestFullscreen().catch(() => {});
        }

        $(document).ready(function () {
            modalNavInstance = new bootstrap.Modal(document.getElementById('modalDaftarSoal'));

            if (!listSoal || listSoal.length === 0) {
                Swal.fire('Error', 'Paket naskah soal masih kosong.', 'error').then(() => {
                    window.location.href = "{{ route('cbt.ujian.dashboard') }}";
                });
                return;
            }

            if (statusUjian === 'baru') {
                Swal.fire({
                    title: 'Mulai Ujian CBT',
                    html: `<div class="text-start small text-muted"><ul><li>Kerjakan dengan jujur dan mandiri.</li><li>Tombol Selesai terbuka setelah <b>${minSelesaiMenit} menit</b>.</li><li>Jawaban otomatis terkirim saat waktu habis.</li></ul></div>`,
                    icon: 'info',
                    confirmButtonText: 'Mulai Mengerjakan',
                    confirmButtonColor: '#00117c',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then(() => {
                    aktifkanFullscreen();
                    mulaiSemua();
                });
            } else {
                mulaiSemua();
            }
        });

        function mulaiSemua() {
            if (window.GaddamayAndroid && typeof window.GaddamayAndroid.enterExamMode === 'function') {
                window.GaddamayAndroid.enterExamMode();
            }
            inisialisasiNavigasi();
            muatSoal(0);
            mulaiTimerUjian(sisaWaktuServerDetik);
        }

        function bukaDaftarSoal() {
            updateWarnaNavigasi();
            modalNavInstance.show();
        }

        function aturUkuranFont(ukuran) {
            ukuranFontGlobal = ukuran;
            const kontainer = document.getElementById('areaSkalaFont');
            kontainer.classList.remove('f-kecil', 'f-sedang', 'f-besar');
            kontainer.classList.add('f-' + ukuran);
            if (window.soalJodohAktif) {
                setTimeout(() => renderKlikGaris(window.soalJodohAktif), 100);
            }
        }

        function inisialisasiNavigasi() {
            let html = '';
            listSoal.forEach((_, index) => {
                html += `<button type="button" id="nav-${index}" onclick="pindahSoal(${index})" class="btn btn-outline-secondary fw-bold" style="width: 44px; height: 44px;">${index + 1}</button>`;
            });
            $('#navigasiContainer').html(html);
        }

        // LOGIKA MENJODOHKAN KLIK-KLIK + SVG GARIS PANAH
        let titikKiriAktif = null;

        function initKlikMenjodohkan(idSoal) {
            titikKiriAktif = null;
            const container = document.getElementById(`matchContainer_${idSoal}`);
            if (!container) return;

            const nodesKiri = container.querySelectorAll('.node-kiri');
            const nodesKanan = container.querySelectorAll('.node-kanan');

            renderKlikGaris(idSoal);

            nodesKiri.forEach(node => {
                node.addEventListener('click', function (e) {
                    e.preventDefault();
                    const idKiri = this.getAttribute('data-id');
                    let jwbSiswa = jawabanPeserta[idSoal] ? jawabanPeserta[idSoal].jawaban : {};
                    if (jwbSiswa && jwbSiswa[idKiri] && jwbSiswa[idKiri] !== '') {
                        pilihMenjodohkan(idSoal, parseInt(idKiri), '');
                        renderKlikGaris(idSoal);
                        return;
                    }

                    nodesKiri.forEach(n => n.classList.remove('node-active'));
                    if (titikKiriAktif === this) {
                        titikKiriAktif = null;
                        return;
                    }
                    titikKiriAktif = this;
                    this.classList.add('node-active');
                });
            });

            nodesKanan.forEach(node => {
                node.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (!titikKiriAktif) return;
                    const idKiri = titikKiriAktif.getAttribute('data-id');
                    const valKanan = this.getAttribute('data-val');
                    pilihMenjodohkan(idSoal, parseInt(idKiri), valKanan);
                    titikKiriAktif.classList.remove('node-active');
                    titikKiriAktif = null;
                    renderKlikGaris(idSoal);
                });
            });

            window.addEventListener('resize', () => {
                if (window.soalJodohAktif === idSoal) renderKlikGaris(idSoal);
            });
        }

        function renderKlikGaris(idSoal) {
            const container = document.getElementById(`matchContainer_${idSoal}`);
            const svg = document.getElementById(`svgLines_${idSoal}`);
            if (!container || !svg) return;

            let jwbSiswa = jawabanPeserta[idSoal] ? jawabanPeserta[idSoal].jawaban : {};
            if (typeof jwbSiswa !== 'object' || Array.isArray(jwbSiswa)) jwbSiswa = {};

            const colorPalette = ['#ef4444', '#3b82f6', '#f59e0b', '#8b5cf6', '#ec4899', '#10b981', '#f97316', '#14b8a6', '#6366f1', '#84cc16'];

            let defsHtml = '<defs>';
            for (let key in jwbSiswa) {
                if (jwbSiswa[key] !== '') {
                    let cIdx = parseInt(key) % colorPalette.length;
                    defsHtml += `<marker id="arrowhead-${key}" markerWidth="8" markerHeight="6" refX="6" refY="3" orient="auto"><polygon points="0 0, 8 3, 0 6" fill="${colorPalette[cIdx]}" /></marker>`;
                }
            }
            defsHtml += '</defs>';
            svg.innerHTML = defsHtml;

            const svgRect = svg.getBoundingClientRect();
            container.querySelectorAll('.node-kiri, .node-kanan').forEach(n => {
                n.style.borderColor = '';
                if (n.children[0]) n.children[0].style.backgroundColor = '';
            });

            for (let keyKiri in jwbSiswa) {
                let valKanan = jwbSiswa[keyKiri];
                if (!valKanan) continue;
                let nodeKiri = container.querySelector(`.node-kiri[data-id="${keyKiri}"]`);
                let nodeKanan = container.querySelector(`.node-kanan[data-val="${CSS.escape(valKanan)}"]`);
                if (nodeKiri && nodeKanan) {
                    let pairColor = colorPalette[parseInt(keyKiri) % colorPalette.length];
                    nodeKiri.style.borderColor = pairColor;
                    nodeKiri.children[0].style.backgroundColor = pairColor;
                    nodeKanan.style.borderColor = pairColor;
                    nodeKanan.children[0].style.backgroundColor = pairColor;

                    const rectKiri = nodeKiri.getBoundingClientRect();
                    const rectKanan = nodeKanan.getBoundingClientRect();
                    const startX = rectKiri.left - svgRect.left + rectKiri.width;
                    const startY = rectKiri.top - svgRect.top + (rectKiri.height / 2);
                    const endX = rectKanan.left - svgRect.left - 4;
                    const endY = rectKanan.top - svgRect.top + (rectKanan.height / 2);

                    const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                    line.setAttribute('x1', startX);
                    line.setAttribute('y1', startY);
                    line.setAttribute('x2', endX);
                    line.setAttribute('y2', endY);
                    line.setAttribute('stroke', pairColor);
                    line.setAttribute('stroke-width', '3');
                    line.setAttribute('marker-end', `url(#arrowhead-${keyKiri})`);
                    svg.appendChild(line);
                }
            }
        }

        function muatSoal(index) {
            soalAktifIndex = index;
            window.soalJodohAktif = null;
            let soal = listSoal[index];

            $('#labelSoalKe').text(`Soal nomor ${index + 1}`);
            $('#teksSoal').html(soal.soal || '');
            $('#btnSebelumnya').prop('disabled', index === 0);

            let statusRagu = jawabanPeserta[soal.id_soal] ? jawabanPeserta[soal.id_soal].ragu : 0;
            $('#raguRaguCheck').prop('checked', statusRagu === 1);

            let btnNext = $('#btnBerikutnya');
            if (index === listSoal.length - 1) {
                $('#teksBtnBerikutnya').text('Selesai Ujian');
                $('#iconBtnBerikutnya').removeClass('bi-chevron-right').addClass('bi-flag-fill');
                btnNext.removeClass('btn-primary').addClass('btn-danger');
                btnNext.attr('onclick', 'validasiSelesaiUjian()');
                btnNext.prop('disabled', !isWaktuSelesaiBuka);
            } else {
                $('#teksBtnBerikutnya').text('Soal Berikutnya');
                $('#iconBtnBerikutnya').removeClass('bi-flag-fill').addClass('bi-chevron-right');
                btnNext.removeClass('btn-danger').addClass('btn-primary');
                btnNext.attr('onclick', 'soalBerikutnya()');
                btnNext.prop('disabled', false);
            }

            let opsiHtml = '';

            if (soal.tipe_soal === 'pilihan_ganda') {
                let opsiObj = soal.opsi || {};
                if (!window.cacheAcakOpsi) window.cacheAcakOpsi = {};
                let cacheKey = 'soal_' + soal.id_soal;
                let arrOpsi = [];
                ['A', 'B', 'C', 'D', 'E'].forEach(h => {
                    let txt = opsiObj[h] || opsiObj['opsi_' + h.toLowerCase()];
                    if (txt) arrOpsi.push({ hurufAsli: h, teks: txt });
                });
                if (acakOpsi === 1) {
                    if (!window.cacheAcakOpsi[cacheKey]) {
                        arrOpsi.sort(() => 0.5 - Math.random());
                        window.cacheAcakOpsi[cacheKey] = arrOpsi;
                    } else arrOpsi = window.cacheAcakOpsi[cacheKey];
                }
                let jwb = jawabanPeserta[soal.id_soal] ? jawabanPeserta[soal.id_soal].jawaban : '';
                arrOpsi.forEach(opt => {
                    let chk = jwb === opt.hurufAsli ? 'checked' : '';
                    opsiHtml += `
                        <label class="d-flex align-items-start gap-3 p-2 rounded-3 mb-2 border ${chk ? 'bg-primary bg-opacity-10 border-primary fw-bold' : 'bg-white'}" style="cursor:pointer;">
                            <input type="radio" name="jawaban_${soal.id_soal}" value="${opt.hurufAsli}" ${chk} onclick="pilihJawaban('${soal.id_soal}', '${opt.hurufAsli}')" class="radio-anbk mt-1">
                            <div class="flex-grow-1">${opt.teks}</div>
                        </label>`;
                });
            } else if (soal.tipe_soal === 'pg_kompleks') {
                let opsiObj = soal.opsi || {};
                let jwb = (jawabanPeserta[soal.id_soal] && Array.isArray(jawabanPeserta[soal.id_soal].jawaban)) ? jawabanPeserta[soal.id_soal].jawaban : [];
                let arrOpsi = Object.keys(opsiObj).filter(k => opsiObj[k]).map(k => ({ hurufAsli: k, teks: opsiObj[k] }));
                arrOpsi.forEach(opt => {
                    let chk = jwb.includes(opt.hurufAsli) ? 'checked' : '';
                    opsiHtml += `
                        <label class="d-flex align-items-start gap-3 p-2 rounded-3 mb-2 border ${chk ? 'bg-primary bg-opacity-10 border-primary fw-bold' : 'bg-white'}" style="cursor:pointer;">
                            <input type="checkbox" value="${opt.hurufAsli}" ${chk} onchange="pilihJawabanPgKompleks('${soal.id_soal}', this)" class="form-check-input mt-1 flex-shrink-0" style="width:22px;height:22px;">
                            <div class="flex-grow-1">${opt.teks}</div>
                        </label>`;
                });
            } else if (soal.tipe_soal === 'benar_salah') {
                let pernyataanList = (soal.opsi && soal.opsi.pernyataan) ? soal.opsi.pernyataan : [];
                let jwb = (jawabanPeserta[soal.id_soal] && typeof jawabanPeserta[soal.id_soal].jawaban === 'object') ? jawabanPeserta[soal.id_soal].jawaban : {};
                opsiHtml += `<div class="table-responsive border rounded-3"><table class="table table-bordered align-middle mb-0"><thead class="table-light"><tr><th>Pernyataan</th><th class="text-center" style="width:70px;">Benar</th><th class="text-center" style="width:70px;">Salah</th></tr></thead><tbody>`;
                pernyataanList.forEach((p, idx) => {
                    opsiHtml += `<tr><td>${p}</td><td class="text-center"><input type="radio" name="bs_${soal.id_soal}_${idx}" value="B" ${jwb[idx] === 'B' ? 'checked' : ''} onchange="pilihBenarSalah('${soal.id_soal}', ${idx}, 'B')" class="radio-anbk"></td><td class="text-center"><input type="radio" name="bs_${soal.id_soal}_${idx}" value="S" ${jwb[idx] === 'S' ? 'checked' : ''} onchange="pilihBenarSalah('${soal.id_soal}', ${idx}, 'S')" class="radio-anbk"></td></tr>`;
                });
                opsiHtml += `</tbody></table></div>`;
            } else if (soal.tipe_soal === 'menjodohkan') {
                let listKiri = (soal.opsi && soal.opsi.soal) ? soal.opsi.soal : [];
                let listKanan = [...((soal.opsi && soal.opsi.jawaban) ? soal.opsi.jawaban : [])];
                if (!window.cacheAcakJodoh) window.cacheAcakJodoh = {};
                let cacheKeyJodoh = 'j_' + soal.id_soal;
                if (acakOpsi === 1) {
                    if (!window.cacheAcakJodoh[cacheKeyJodoh]) {
                        listKanan.sort(() => 0.5 - Math.random());
                        window.cacheAcakJodoh[cacheKeyJodoh] = listKanan;
                    } else listKanan = window.cacheAcakJodoh[cacheKeyJodoh];
                }
                opsiHtml += `<div class="alert alert-info py-2 px-3 small mb-3">Klik titik biru di <strong>kiri</strong>, lalu klik titik tosca di <strong>kanan</strong> untuk memasangkan! (Klik titik kiri lagi untuk memutus garis)</div>`;
                opsiHtml += `<div id="matchContainer_${soal.id_soal}" class="position-relative p-3 rounded-4 bg-light border" style="min-height: 260px;">`;
                opsiHtml += `<svg id="svgLines_${soal.id_soal}" class="position-absolute top-0 start-0 w-100 h-100" style="z-index: 1; pointer-events: none;"></svg>`;
                opsiHtml += `<div class="d-flex justify-content-between position-relative" style="z-index: 5; gap: 18%;">`;
                opsiHtml += `<div class="d-flex flex-column gap-3 w-50">`;
                listKiri.forEach((item, idx) => {
                    opsiHtml += `<div class="position-relative bg-white border border-2 border-primary-subtle rounded-3 p-2.5 pe-4 shadow-sm small fw-semibold">${idx + 1}. ${item}<div class="match-node match-node-kiri node-kiri" data-id="${idx}"><div class="match-node-dot"></div></div></div>`;
                });
                opsiHtml += `</div><div class="d-flex flex-column gap-3 w-50">`;
                const abjad = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
                listKanan.forEach((item, idx) => {
                    opsiHtml += `<div class="position-relative bg-white border border-2 border-info-subtle rounded-3 p-2.5 ps-4 shadow-sm small fw-semibold"><div class="match-node match-node-kanan node-kanan" data-val="${item.replace(/"/g, '&quot;')}"><div class="match-node-dot"></div></div>${abjad[idx] || idx + 1}. ${item}</div>`;
                });
                opsiHtml += `</div></div></div>`;
                window.soalJodohAktif = soal.id_soal;
            } else if (soal.tipe_soal === 'isian_singkat') {
                let jwb = jawabanPeserta[soal.id_soal] ? jawabanPeserta[soal.id_soal].jawaban : '';
                opsiHtml = `<div><label class="fw-bold small text-muted mb-2">Ketik Jawaban Singkat:</label><input type="text" value="${(jwb || '').replace(/"/g, '&quot;')}" oninput="pilihJawabanTeks('${soal.id_soal}', this.value)" class="form-control form-control-lg" placeholder="Ketik jawaban di sini..."></div>`;
            } else if (soal.tipe_soal === 'esai') {
                let jwb = jawabanPeserta[soal.id_soal] ? jawabanPeserta[soal.id_soal].jawaban : '';
                opsiHtml = `<div><label class="fw-bold small text-muted mb-2">Tuliskan Uraian Jawaban:</label><textarea rows="6" oninput="pilihJawabanTeks('${soal.id_soal}', this.value)" class="form-control" placeholder="Tuliskan jawaban lengkap Anda...">${jwb || ''}</textarea></div>`;
            }

            $('#opsiJawabanContainer').html(opsiHtml);
            if (window.soalJodohAktif) {
                setTimeout(() => initKlikMenjodohkan(window.soalJodohAktif), 80);
            }
            aturUkuranFont(ukuranFontGlobal);
            updateWarnaNavigasi();
            if (window.MathJax) MathJax.typesetPromise();
        }

        function pilihJawaban(idSoal, huruf) {
            if (!jawabanPeserta[idSoal]) jawabanPeserta[idSoal] = { jawaban: '', ragu: 0 };
            jawabanPeserta[idSoal].jawaban = huruf;
            simpanLokal();
            muatSoal(soalAktifIndex);
        }

        function pilihJawabanPgKompleks(idSoal, el) {
            if (!jawabanPeserta[idSoal]) jawabanPeserta[idSoal] = { jawaban: [], ragu: 0 };
            if (!Array.isArray(jawabanPeserta[idSoal].jawaban)) jawabanPeserta[idSoal].jawaban = [];
            if (el.checked) {
                if (!jawabanPeserta[idSoal].jawaban.includes(el.value)) jawabanPeserta[idSoal].jawaban.push(el.value);
            } else {
                jawabanPeserta[idSoal].jawaban = jawabanPeserta[idSoal].jawaban.filter(v => v !== el.value);
            }
            simpanLokal();
            muatSoal(soalAktifIndex);
        }

        function pilihBenarSalah(idSoal, idx, val) {
            if (!jawabanPeserta[idSoal]) jawabanPeserta[idSoal] = { jawaban: {}, ragu: 0 };
            if (typeof jawabanPeserta[idSoal].jawaban !== 'object' || Array.isArray(jawabanPeserta[idSoal].jawaban)) jawabanPeserta[idSoal].jawaban = {};
            jawabanPeserta[idSoal].jawaban[idx] = val;
            simpanLokal();
        }

        function pilihMenjodohkan(idSoal, idxKiri, valKanan) {
            if (!jawabanPeserta[idSoal]) jawabanPeserta[idSoal] = { jawaban: {}, ragu: 0 };
            if (typeof jawabanPeserta[idSoal].jawaban !== 'object' || Array.isArray(jawabanPeserta[idSoal].jawaban)) jawabanPeserta[idSoal].jawaban = {};
            jawabanPeserta[idSoal].jawaban[idxKiri] = valKanan;
            simpanLokal();
        }

        function pilihJawabanTeks(idSoal, teks) {
            if (!jawabanPeserta[idSoal]) jawabanPeserta[idSoal] = { jawaban: '', ragu: 0 };
            jawabanPeserta[idSoal].jawaban = teks;
            simpanLokal();
        }

        function simpanLokal() {
            localStorage.setItem(storageKey, JSON.stringify(jawabanPeserta));
            updateWarnaNavigasi();
        }

        function toggleRagu() {
            let soal = listSoal[soalAktifIndex];
            if (!jawabanPeserta[soal.id_soal]) jawabanPeserta[soal.id_soal] = { jawaban: '', ragu: 0 };
            jawabanPeserta[soal.id_soal].ragu = $('#raguRaguCheck').is(':checked') ? 1 : 0;
            simpanLokal();
        }

        function pindahSoal(idx) {
            muatSoal(idx);
            modalNavInstance.hide();
        }

        function soalSebelumnya() { if (soalAktifIndex > 0) muatSoal(soalAktifIndex - 1); }
        function soalBerikutnya() { if (soalAktifIndex < listSoal.length - 1) muatSoal(soalAktifIndex + 1); }

        function cekTerjawab(jwb) {
            if (!jwb) return false;
            if (Array.isArray(jwb.jawaban)) return jwb.jawaban.length > 0;
            if (typeof jwb.jawaban === 'object') return Object.values(jwb.jawaban).some(v => v !== '' && v !== null);
            return typeof jwb.jawaban === 'string' && jwb.jawaban.trim() !== '';
        }

        function updateWarnaNavigasi() {
            listSoal.forEach((s, idx) => {
                let nav = $(`#nav-${idx}`);
                nav.removeClass('btn-primary btn-warning btn-outline-secondary text-dark text-white');
                let jwb = jawabanPeserta[s.id_soal];
                if (jwb && jwb.ragu === 1) {
                    nav.addClass('btn-warning text-dark');
                } else if (cekTerjawab(jwb)) {
                    nav.addClass('btn-primary text-white');
                } else {
                    nav.addClass('btn-outline-secondary');
                }
            });
        }

        function validasiSelesaiUjian() {
            modalNavInstance.hide();
            let kosong = [], ragu = [];
            listSoal.forEach((s, idx) => {
                let jwb = jawabanPeserta[s.id_soal];
                if (!cekTerjawab(jwb)) kosong.push(idx + 1);
                else if (jwb && jwb.ragu === 1) ragu.push(idx + 1);
            });

            if (kosong.length > 0 || ragu.length > 0) {
                let msg = '';
                if (kosong.length > 0) msg += `Masih ada <b>${kosong.length} soal</b> belum dijawab (No: ${kosong.join(', ')}).<br>`;
                if (ragu.length > 0) msg += `Masih ada <b>${ragu.length} soal</b> berstatus Ragu-ragu (No: ${ragu.join(', ')}).<br>`;
                Swal.fire({ title: 'Belum Lengkap', html: msg, icon: 'warning', confirmButtonColor: '#00117c' });
                return;
            }

            Swal.fire({
                title: 'Kumpulkan Ujian?',
                html: `<label class="d-flex align-items-center justify-content-center gap-2 small bg-light p-3 rounded border"><input type="checkbox" id="chkYakin" class="form-check-input mt-0"> Saya yakin seluruh jawaban sudah benar dan siap dikumpulkan.</label>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Kirim Jawaban',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#00117c',
                preConfirm: () => {
                    if (!document.getElementById('chkYakin').checked) {
                        Swal.showValidationMessage('Centang konfirmasi terlebih dahulu!');
                        return false;
                    }
                    return true;
                }
            }).then(res => {
                if (res.isConfirmed) {
                    Swal.fire({ title: 'Menyimpan Jawaban...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                    kirimDanAkhiri(1);
                }
            });
        }

        function kirimDanAkhiri(attempt) {
            $.ajax({
                url: "{{ route('cbt.ujian.simpan-ajax') }}",
                method: 'POST',
                dataType: 'json',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                data: {
                    _token: csrfToken,
                    id_jadwal: idJadwalAktif,
                    semua_jawaban: JSON.stringify(jawabanPeserta),
                    selesai: 1
                }
            }).done(res => {
                if (res && res.status === 'success') {
                    localStorage.removeItem(storageKey);
                    window.location.href = res.redirect;
                } else if (attempt < 5) {
                    setTimeout(() => kirimDanAkhiri(attempt + 1), 1500);
                } else {
                    window.location.href = "{{ route('cbt.ujian.akhiri', ['id_jadwal' => $jadwal->id]) }}";
                }
            }).fail(() => {
                if (attempt < 5) setTimeout(() => kirimDanAkhiri(attempt + 1), 1500);
                else window.location.href = "{{ route('cbt.ujian.akhiri', ['id_jadwal' => $jadwal->id]) }}";
            });
        }

        function mulaiTimerUjian(durasiDetik) {
            let timer = durasiDetik;
            let totalDetik = lamaUjianMenit * 60;
            let elapsedBase = totalDetik - durasiDetik;
            let minDetik = minSelesaiMenit * 60;

            let iv = setInterval(() => {
                elapsedBase++;
                let h = Math.floor(timer / 3600);
                let m = Math.floor((timer % 3600) / 60);
                let s = timer % 60;
                $('#timerUjian').text(`${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`);

                if (elapsedBase >= minDetik) {
                    isWaktuSelesaiBuka = true;
                    $('#btnSelesaiUjianModal').prop('disabled', false).html('<i class="bi bi-flag-fill me-1"></i> Selesai Ujian');
                    if (soalAktifIndex === listSoal.length - 1) $('#btnBerikutnya').prop('disabled', false);
                } else {
                    isWaktuSelesaiBuka = false;
                    let sisaM = Math.ceil((minDetik - elapsedBase) / 60);
                    $('#btnSelesaiUjianModal').prop('disabled', true).html(`<i class="bi bi-lock-fill me-1"></i> Terkunci (${sisaM}m)`);
                    if (soalAktifIndex === listSoal.length - 1) $('#btnBerikutnya').prop('disabled', true);
                }

                if (--timer < 0) {
                    clearInterval(iv);
                    Swal.fire({ title: 'Waktu Habis!', text: 'Mengirim jawaban otomatis...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                    kirimDanAkhiri(1);
                }
            }, 1000);
        }
    </script>
</body>
</html>
