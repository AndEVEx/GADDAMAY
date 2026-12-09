<div class="container-fluid px-2 px-md-4 py-3 py-md-4">
    {{-- Header Banner CBT --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden text-white" style="background: linear-gradient(135deg, #000c57, #00117c, #1d4ed8);">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-1 rounded-pill shadow-sm">
                            <i class="bi bi-laptop-fill me-1"></i>CBT &amp; EXAM BROWSER PRO
                        </span>
                        <span class="badge {{ $setBlokirBrowser === 'ya' ? 'bg-danger' : 'bg-success' }} px-2.5 py-1 rounded-pill small">
                            <i class="bi {{ $setBlokirBrowser === 'ya' ? 'bi-shield-lock-fill' : 'bi-globe2' }} me-1"></i>
                            {{ $setBlokirBrowser === 'ya' ? 'Mode Wajib Exambro APK' : 'Mode Browser Terbuka (Web & Exambro)' }}
                        </span>
                    </div>
                    <h3 class="fw-bold mb-1 text-white">Manajemen Ujian Berbasis Komputer (CBT)</h3>
                    <p class="mb-0 text-white-50 small" style="max-width: 720px;">
                        Terintegrasi penuh dengan <strong>Data Siswa &amp; Mapel GADDAMAY</strong>. Mendukung 6 tipe soal ANBK (PG, PG Kompleks, Benar/Salah, Menjodohkan Panah SVG, Isian Singkat, Esai), Smart Import Word, Token Global, Live Monitoring Proyektor, &amp; Analisis Butir Soal Excel.
                    </p>
                </div>

                {{-- Token Global Live Card --}}
                <div class="bg-black bg-opacity-25 p-3 rounded-4 border border-white border-opacity-20 d-flex flex-column align-items-center text-center" style="min-width: 240px;">
                    <span class="small text-white-50 fw-semibold text-uppercase" style="font-size: 0.70rem;">Token Ujian Aktif (15 Menit)</span>
                    <div class="fs-2 fw-extrabold font-monospace text-warning tracking-widest my-1">{{ $tokenAktif }}</div>
                    <div class="d-flex gap-2 w-100">
                        <button type="button" wire:click="refreshTokenState(true)" class="btn btn-warning btn-sm fw-bold rounded-pill flex-fill text-dark">
                            <i class="bi bi-arrow-clockwise me-1"></i> Rilis Token Baru
                        </button>
                        <a href="{{ route('cbt.login') }}" target="_blank" class="btn btn-outline-light btn-sm rounded-pill" title="Buka Portal Login Siswa CBT">
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Flash Alert --}}
    @if($flashMessage)
        <div class="alert alert-{{ $flashType }} alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
            <i class="bi {{ $flashType === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' }} me-2"></i>
            <strong>{{ $flashMessage }}</strong>
            <button type="button" class="btn-close" wire:click="$set('flashMessage', null)"></button>
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success rounded-4 shadow-sm border-0 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Tabs Navigasi CBT --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-2 p-md-3">
            <ul class="nav nav-pills gap-1 flex-nowrap overflow-x-auto no-scrollbar py-1">
                <li class="nav-item">
                    <button wire:click="setTab('dashboard')" class="nav-link {{ $tab === 'dashboard' ? 'active fw-bold' : 'bg-light text-dark' }} rounded-pill px-3 py-2 text-nowrap small">
                        <i class="bi bi-speedometer2 me-1"></i> Ringkasan
                    </button>
                </li>
                <li class="nav-item">
                    <button wire:click="setTab('bank_soal')" class="nav-link {{ $tab === 'bank_soal' ? 'active fw-bold' : 'bg-light text-dark' }} rounded-pill px-3 py-2 text-nowrap small">
                        <i class="bi bi-journal-code me-1"></i> Bank &amp; Butir Soal
                    </button>
                </li>
                <li class="nav-item">
                    <button wire:click="setTab('jadwal')" class="nav-link {{ $tab === 'jadwal' ? 'active fw-bold' : 'bg-light text-dark' }} rounded-pill px-3 py-2 text-nowrap small">
                        <i class="bi bi-calendar2-check me-1"></i> Jadwal &amp; Sesi
                    </button>
                </li>
                <li class="nav-item">
                    <button wire:click="setTab('peserta')" class="nav-link {{ $tab === 'peserta' ? 'active fw-bold' : 'bg-light text-dark' }} rounded-pill px-3 py-2 text-nowrap small">
                        <i class="bi bi-people-fill me-1"></i> Peserta &amp; Kartu
                    </button>
                </li>
                <li class="nav-item">
                    <button wire:click="setTab('monitoring')" class="nav-link {{ $tab === 'monitoring' ? 'active fw-bold' : 'bg-light text-dark' }} rounded-pill px-3 py-2 text-nowrap small">
                        <i class="bi bi-broadcast me-1"></i> Monitoring &amp; Reset
                    </button>
                </li>
                <li class="nav-item">
                    <button wire:click="setTab('hasil')" class="nav-link {{ $tab === 'hasil' ? 'active fw-bold' : 'bg-light text-dark' }} rounded-pill px-3 py-2 text-nowrap small">
                        <i class="bi bi-bar-chart-fill me-1"></i> Nilai &amp; Analisis
                    </button>
                </li>
                <li class="nav-item">
                    <button wire:click="setTab('pengaturan')" class="nav-link {{ $tab === 'pengaturan' ? 'active fw-bold' : 'bg-light text-dark' }} rounded-pill px-3 py-2 text-nowrap small">
                        <i class="bi bi-shield-lock-fill me-1"></i> Exam Browser &amp; Pengaturan
                    </button>
                </li>
            </ul>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- TAB 1: DASHBOARD RINGKASAN --}}
    {{-- ===================================================================== --}}
    @if($tab === 'dashboard')
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold">Peserta CBT</div>
                            <div class="h2 fw-bold text-primary mb-0">{{ $stats['peserta'] }}</div>
                        </div>
                        <div class="rounded-3 p-3 bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-people-fill fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold">Bank Soal</div>
                            <div class="h2 fw-bold text-success mb-0">{{ $stats['bank_soal'] }}</div>
                        </div>
                        <div class="rounded-3 p-3 bg-success bg-opacity-10 text-success">
                            <i class="bi bi-book-half fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold">Jadwal Aktif</div>
                            <div class="h2 fw-bold text-warning mb-0">{{ $stats['jadwal'] }}</div>
                        </div>
                        <div class="rounded-3 p-3 bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-calendar-event fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold">Ujian Diselesaikan</div>
                            <div class="h2 fw-bold text-info mb-0">{{ $stats['nilai'] }}</div>
                        </div>
                        <div class="rounded-3 p-3 bg-info bg-opacity-10 text-info">
                            <i class="bi bi-clipboard2-check fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Akses Cepat Ruang Ujian &amp; Simulasi</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded-4 border bg-light h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="fw-bold text-dark mb-1">Portal Siswa / Exam Browser</div>
                                    <p class="small text-muted mb-3">Akses langsung ke halaman login atau dashboard peserta ujian CBT mode layar penuh.</p>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('cbt.ujian.dashboard') }}" class="btn btn-primary btn-sm rounded-pill fw-bold flex-fill">
                                        Uji Ruang Ujian <i class="bi bi-play-fill"></i>
                                    </a>
                                    <a href="{{ route('cbt.login') }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill">
                                        Login Exambro
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded-4 border bg-light h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="fw-bold text-dark mb-1">Live Monitoring Proyektor TV</div>
                                    <p class="small text-muted mb-3">Tampilkan status peserta ujian secara real-time di layar proyektor ruang proktor.</p>
                                </div>
                                <a href="{{ route('cbt.monitoring.proyektor') }}" target="_blank" class="btn btn-dark btn-sm rounded-pill fw-bold w-100">
                                    <i class="bi bi-tv me-1"></i> Buka Mode Proyektor
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <h5 class="fw-bold text-dark mb-2"><i class="bi bi-person-badge-fill text-primary me-2"></i>Delegasi Penanggung Jawab</h5>
                    <p class="small text-muted mb-3">
                        Sesuai standar arsitektur GADDAMAY, kewenangan pengelolaan modul CBT didelegasikan melalui menu <strong>Jabatan Terpadu</strong>:
                    </p>
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span><i class="bi bi-check-circle-fill text-success me-2"></i>Proktor Utama CBT</span>
                            <span class="badge bg-primary-subtle text-primary">Bank Soal, Token, Exambro</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span><i class="bi bi-check-circle-fill text-success me-2"></i>Pengawas Ruang Ujian</span>
                            <span class="badge bg-info-subtle text-info">Monitoring, Reset Login, Hadir</span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span><i class="bi bi-check-circle-fill text-success me-2"></i>Guru Mata Pelajaran</span>
                            <span class="badge bg-warning-subtle text-dark">Input Soal &amp; Koreksi Esai</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 2: BANK SOAL & BUTIR SOAL --}}
    {{-- ===================================================================== --}}
    @if($tab === 'bank_soal')
        @if($bankSubView === 'list')
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <h5 class="fw-bold text-dark mb-3">
                            {{ $editBankId ? 'Edit Wadah Bank Soal' : 'Buat Bank Soal Baru' }}
                        </h5>
                        <form wire:submit.prevent="simpanBankSoal">
                            <div class="mb-2">
                                <label class="small fw-bold text-muted">Kode Bank Soal (Unik)</label>
                                <input type="text" wire:model="formKodeBank" class="form-control form-control-sm text-uppercase" placeholder="misal: PSAS-MTK-XI" required>
                            </div>
                            <div class="mb-2">
                                <label class="small fw-bold text-muted">Mata Pelajaran GADDAMAY</label>
                                <select wire:model="formMapelId" class="form-select form-select-sm">
                                    <option value="">-- Pilih Mapel atau Isi Manual --</option>
                                    @foreach($mapelList as $m)
                                        <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if(!$formMapelId)
                                <div class="mb-2">
                                    <label class="small fw-bold text-muted">Nama Mapel Manual</label>
                                    <input type="text" wire:model="formNamaMapelManual" class="form-control form-control-sm" placeholder="Contoh: PEMROGRAMAN WEB">
                                </div>
                            @endif
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="small fw-bold text-muted">Peruntukan Kelas</label>
                                    <input type="text" wire:model="formPeruntukanKelas" class="form-control form-control-sm" placeholder="X,XI,XII">
                                </div>
                                <div class="col-6">
                                    <label class="small fw-bold text-muted">Jurusan / Rombel</label>
                                    <input type="text" wire:model="formPeruntukanJurusan" class="form-control form-control-sm" placeholder="SEMUA atau XI RPL">
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-4">
                                    <label class="small fw-bold text-muted">Target Soal</label>
                                    <input type="number" wire:model="formJumlahSoal" class="form-control form-control-sm">
                                </div>
                                <div class="col-4">
                                    <label class="small fw-bold text-muted">Opsi PG</label>
                                    <select wire:model="formJumlahOpsi" class="form-select form-select-sm">
                                        <option value="4">4 (A-D)</option>
                                        <option value="5">5 (A-E)</option>
                                    </select>
                                </div>
                                <div class="col-4">
                                    <label class="small fw-bold text-muted">KKM</label>
                                    <input type="number" wire:model="formKkm" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-sm rounded-pill fw-bold flex-fill">
                                    <i class="bi bi-save me-1"></i> Simpan Bank Soal
                                </button>
                                @if($editBankId)
                                    <button type="button" wire:click="resetBankForm" class="btn btn-light btn-sm rounded-pill">Batal</button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <h5 class="fw-bold text-dark mb-3">Daftar Bank Soal CBT</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode &amp; Mapel</th>
                                        <th>Target Kelas</th>
                                        <th class="text-center">Butir Soal</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bankList as $b)
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-primary">{{ $b->kode_bank_soal }}</div>
                                                <div class="text-dark fw-semibold">{{ $b->nama_mapel }}</div>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border">{{ $b->peruntukan_kelas }}</span>
                                                <div class="text-muted" style="font-size: 0.70rem;">{{ $b->peruntukan_jurusan }}</div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-info text-white rounded-pill px-2.5">{{ $b->butir_soal_count }} / {{ $b->jumlah_soal }}</span>
                                            </td>
                                            <td class="text-end text-nowrap">
                                                <button wire:click="bukaButirSoal({{ $b->id }})" class="btn btn-primary btn-sm rounded-pill px-2.5 fw-bold">
                                                    <i class="bi bi-list-ul me-1"></i> Kelola Soal
                                                </button>
                                                <a href="{{ route('cbt.soal.cetak', $b->kode_bank_soal) }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill" title="Cetak/Preview Naskah">
                                                    <i class="bi bi-printer"></i>
                                                </a>
                                                <button wire:click="editBankSoal({{ $b->id }})" class="btn btn-outline-warning btn-sm rounded-pill" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button wire:click="hapusBankSoal({{ $b->id }})" wire:confirm="Hapus bank soal dan seluruh butir soalnya?" class="btn btn-outline-danger btn-sm rounded-pill" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada bank soal.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @elseif($bankSubView === 'butir' && $activeBank)
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-3 border-bottom">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">Daftar Butir Soal: <span class="text-primary">{{ $activeBank->kode_bank_soal }}</span></h5>
                        <div class="small text-muted">{{ $activeBank->nama_mapel }} • Total {{ count($butirSoalList) }} butir soal tersimpan</div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button wire:click="$set('bankSubView', 'list')" class="btn btn-light btn-sm rounded-pill px-3">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </button>
                        <button wire:click="$set('bankSubView', 'import_word')" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">
                            <i class="bi bi-file-earmark-word me-1"></i> Smart Import Word
                        </button>
                        <button wire:click="bukaTambahSoal" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">
                            <i class="bi bi-plus-circle me-1"></i> Tulis Soal Manual
                        </button>
                    </div>
                </div>

                @forelse($butirSoalList as $idx => $s)
                    <div class="p-3 rounded-4 border bg-light mb-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-dark rounded-pill">No. {{ $idx + 1 }}</span>
                                <span class="badge bg-primary text-uppercase">{{ str_replace('_', ' ', $s->tipe_soal) }}</span>
                            </div>
                            <div class="d-flex gap-1">
                                <button wire:click="bukaEditSoal({{ $s->id }})" class="btn btn-outline-warning btn-sm rounded-pill px-2.5"><i class="bi bi-pencil"></i> Edit</button>
                                <button wire:click="hapusButirSoal({{ $s->id }})" wire:confirm="Hapus butir soal ini?" class="btn btn-outline-danger btn-sm rounded-pill px-2.5"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                        <div class="bg-white p-3 rounded-3 border mb-2 small">{!! $s->teks_pertanyaan !!}</div>
                        <div class="small text-muted">
                            <strong>Kunci / Pedoman:</strong>
                            <code>{{ json_encode($s->kunci_jawaban, JSON_UNESCAPED_UNICODE) }}</code>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">Belum ada butir soal. Klik <strong>Tulis Soal Manual</strong> atau <strong>Smart Import Word</strong>.</div>
                @endforelse
            </div>
        @elseif(($bankSubView === 'tambah_soal' || $bankSubView === 'edit_soal') && $activeBank)
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h5 class="fw-bold text-dark mb-0">{{ $editButirId ? 'Edit Butir Soal' : 'Tambah Butir Soal' }} ({{ $activeBank->kode_bank_soal }})</h5>
                    <button wire:click="$set('bankSubView', 'butir')" class="btn btn-light btn-sm rounded-pill px-3">Batal</button>
                </div>

                <form wire:submit.prevent="simpanButirSoal">
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Tipe Soal (Standar ANBK)</label>
                        <select wire:model.live="soalTipe" class="form-select rounded-3">
                            <option value="pilihan_ganda">Pilihan Ganda (1 Jawaban Benar)</option>
                            <option value="pg_kompleks">Pilihan Ganda Kompleks (Banyak Jawaban / Checkbox)</option>
                            <option value="benar_salah">Benar / Salah Kompleks (Multi Pernyataan)</option>
                            <option value="menjodohkan">Menjodohkan (Pasangan Kiri - Kanan)</option>
                            <option value="isian_singkat">Isian Singkat (Auto Koreksi Kata Kunci)</option>
                            <option value="esai">Uraian / Esai (Koreksi Manual Guru)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Teks Pertanyaan (Mendukung HTML / Tag &lt;img&gt; / MathJax)</label>
                        <textarea wire:model="soalPertanyaan" rows="4" class="form-control rounded-3" placeholder="Ketik soal di sini..." required></textarea>
                    </div>

                    @if($soalTipe === 'pilihan_ganda' || $soalTipe === 'pg_kompleks')
                        <div class="p-3 bg-light rounded-4 border mb-3">
                            <label class="small fw-bold text-dark mb-2">Opsi Jawaban &amp; Kunci</label>
                            @foreach(['A', 'B', 'C', 'D', 'E'] as $huruf)
                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text fw-bold bg-white">{{ $huruf }}</span>
                                    <input type="text" wire:model="opsiPg.{{ $huruf }}" class="form-control" placeholder="Teks opsi {{ $huruf }}">
                                    <div class="input-group-text bg-white">
                                        @if($soalTipe === 'pilihan_ganda')
                                            <input type="radio" wire:model="kunciPg" value="{{ $huruf }}" class="form-check-input mt-0 me-1"> Kunci
                                        @else
                                            <input type="checkbox" wire:model="kunciPgk" value="{{ $huruf }}" class="form-check-input mt-0 me-1"> Benar
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @elseif($soalTipe === 'benar_salah')
                        <div class="p-3 bg-light rounded-4 border mb-3">
                            <label class="small fw-bold text-dark mb-2">Daftar Pernyataan &amp; Kunci (B / S)</label>
                            @for($i = 0; $i < 4; $i++)
                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text">{{ $i + 1 }}</span>
                                    <input type="text" wire:model="pernyataanBs.{{ $i }}" class="form-control" placeholder="Pernyataan ke-{{ $i + 1 }}">
                                    <select wire:model="kunciBs.{{ $i }}" class="form-select" style="max-width: 110px;">
                                        <option value="B">Benar</option>
                                        <option value="S">Salah</option>
                                    </select>
                                </div>
                            @endfor
                        </div>
                    @elseif($soalTipe === 'menjodohkan')
                        <div class="p-3 bg-light rounded-4 border mb-3">
                            <label class="small fw-bold text-dark mb-2">Pasangan Kiri (Soal) &amp; Kanan (Jawaban Benar)</label>
                            @for($i = 0; $i < 4; $i++)
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <input type="text" wire:model="jodohKiri.{{ $i }}" class="form-control form-control-sm" placeholder="Premis Kiri {{ $i + 1 }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="text" wire:model="jodohKanan.{{ $i }}" class="form-control form-control-sm" placeholder="Pasangan Benar {{ $i + 1 }}">
                                    </div>
                                </div>
                            @endfor
                        </div>
                    @elseif($soalTipe === 'isian_singkat')
                        <div class="mb-3">
                            <label class="small fw-bold text-muted">Kata Kunci Jawaban (Pisahkan koma jika lebih dari satu alternatif)</label>
                            <input type="text" wire:model="kunciIsian" class="form-control" placeholder="contoh: matahari, surya">
                        </div>
                    @elseif($soalTipe === 'esai')
                        <div class="mb-3">
                            <label class="small fw-bold text-muted">Pedoman Penskoran / Kunci Guru</label>
                            <textarea wire:model="pedomanEsai" rows="3" class="form-control" placeholder="Pedoman penilaian jawaban esai..."></textarea>
                        </div>
                    @endif

                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Simpan Butir Soal
                    </button>
                </form>
            </div>
        @elseif($bankSubView === 'import_word' && $activeBank)
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h5 class="fw-bold text-dark mb-0">Smart Import Soal dari Word ({{ $activeBank->kode_bank_soal }})</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ asset('cbt-assets/template_import_soal.docx') }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill fw-bold">
                            <i class="bi bi-file-word me-1"></i> Download Template Word (.docx)
                        </a>
                        <button wire:click="$set('bankSubView', 'butir')" class="btn btn-light btn-sm rounded-pill">Kembali</button>
                    </div>
                </div>
                <div class="alert alert-info small rounded-3">
                    Gunakan pemisah <code>===SOAL===</code> dengan penanda <code>TIPE: PG/PGK/BS/JODOH/ISIAN/ESAI</code>, <code>TANYA:</code>, opsi <code>A. B. C.</code>, dan <code>KUNCI:</code> seperti pada template Word.
                </div>
                <form wire:submit.prevent="prosesImportWord">
                    <textarea wire:model="teksImportWord" rows="12" class="form-control font-monospace small mb-3" placeholder="===SOAL===&#10;TIPE: PG&#10;TANYA: Ibukota Jawa Barat adalah...&#10;A. Jakarta&#10;B. Bandung&#10;C. Surabaya&#10;D. Semarang&#10;KUNCI: B"></textarea>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                        <i class="bi bi-magic me-1"></i> Proses Import Soal Sekarang
                    </button>
                </form>
            </div>
        @endif
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 3: JADWAL & SESI UJIAN --}}
    {{-- ===================================================================== --}}
    @if($tab === 'jadwal')
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold text-dark mb-3">Buat Jadwal Ujian CBT</h5>
                    <form wire:submit.prevent="simpanJadwal">
                        <div class="mb-2">
                            <label class="small fw-bold text-muted">Pilih Bank Soal (Bisa Multiselect)</label>
                            <select wire:model="jadwalBankIds" multiple class="form-select form-select-sm" size="4" required>
                                @foreach($bankList as $b)
                                    <option value="{{ $b->id }}">{{ $b->kode_bank_soal }} — {{ $b->nama_mapel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-7">
                                <label class="small fw-bold text-muted">Jenis Ujian</label>
                                <select wire:model="jadwalJenisUjian" class="form-select form-select-sm">
                                    @foreach($jenisUjianList as $ju)
                                        <option value="{{ $ju->kode_ujian }}">{{ $ju->kode_ujian }} — {{ $ju->nama_ujian }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-5">
                                <label class="small fw-bold text-muted">Sesi</label>
                                <input type="number" wire:model="jadwalSesi" class="form-control form-control-sm" min="1">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold text-muted">Waktu Mulai</label>
                            <input type="datetime-local" wire:model="jadwalWaktuMulai" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold text-muted">Waktu Selesai</label>
                            <input type="datetime-local" wire:model="jadwalWaktuSelesai" class="form-control form-control-sm" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="small fw-bold text-muted">Durasi (Menit)</label>
                                <input type="number" wire:model="jadwalLamaUjian" class="form-control form-control-sm">
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold text-muted">Min. Selesai (Mnt)</label>
                                <input type="number" wire:model="jadwalWaktuMinimal" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="p-3 bg-light rounded-3 mb-3 small">
                            <div class="form-check form-switch mb-1">
                                <input class="form-check-input" type="checkbox" wire:model="jadwalOpsiToken" id="chkToken">
                                <label class="form-check-label" for="chkToken">Wajib Input Token Global</label>
                            </div>
                            <div class="form-check form-switch mb-1">
                                <input class="form-check-input" type="checkbox" wire:model="jadwalOpsiHasil" id="chkHasil">
                                <label class="form-check-label" for="chkHasil">Tampilkan Skor Saat Selesai</label>
                            </div>
                            <div class="form-check form-switch mb-1">
                                <input class="form-check-input" type="checkbox" wire:model="jadwalOpsiReset" id="chkReset">
                                <label class="form-check-label" for="chkReset">Kunci Anti-Cheat (Wajib Reset Login)</label>
                            </div>
                            <div class="form-check form-switch mb-1">
                                <input class="form-check-input" type="checkbox" wire:model="jadwalAcakSoal" id="chkAcakSoal">
                                <label class="form-check-label" for="chkAcakSoal">Acak Urutan Soal</label>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" wire:model="jadwalAcakOpsi" id="chkAcakOpsi">
                                <label class="form-check-label" for="chkAcakOpsi">Acak Opsi Pilihan Ganda</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill w-100 fw-bold">
                            <i class="bi bi-calendar-plus me-1"></i> Terbitkan Jadwal Ujian
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold text-dark mb-3">Daftar Jadwal Ujian Aktif</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Bank Soal &amp; Jenis</th>
                                    <th>Waktu Pelaksanaan</th>
                                    <th>Pengaturan</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jadwalList as $j)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $j->bankSoal?->nama_mapel ?? $j->kode_bank_soal }}</div>
                                            <span class="badge bg-dark">{{ $j->kode_bank_soal }}</span>
                                            <span class="badge bg-primary">{{ $j->jenis_ujian }} • Sesi {{ $j->sesi }}</span>
                                        </td>
                                        <td>
                                            <div>{{ $j->waktu_mulai?->format('d M Y H:i') }}</div>
                                            <div class="text-danger">s/d {{ $j->waktu_selesai?->format('d M Y H:i') }}</div>
                                            <div class="text-muted">Durasi {{ $j->lama_ujian }} mnt (Min. {{ $j->waktu_minimal }} mnt)</div>
                                        </td>
                                        <td>
                                            <span class="badge {{ $j->opsi_token ? 'bg-warning text-dark' : 'bg-light text-muted border' }}">Token: {{ $j->opsi_token ? 'Ya' : 'Tidak' }}</span>
                                            <span class="badge {{ $j->opsi_reset ? 'bg-danger' : 'bg-light text-muted border' }}">Anti-Cheat: {{ $j->opsi_reset ? 'Ya' : 'Tidak' }}</span>
                                            <div class="mt-1">
                                                <button wire:click="toggleJadwalStatus({{ $j->id }})" class="btn btn-sm {{ $j->status === 'aktif' ? 'btn-success' : 'btn-secondary' }} rounded-pill px-2 py-0" style="font-size: 0.72rem;">
                                                    {{ strtoupper($j->status) }}
                                                </button>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <button wire:click="hapusJadwal({{ $j->id }})" wire:confirm="Hapus jadwal ujian ini?" class="btn btn-outline-danger btn-sm rounded-pill">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada jadwal ujian.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 4: PESERTA & KARTU UJIAN --}}
    {{-- ===================================================================== --}}
    @if($tab === 'peserta')
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold text-dark mb-0">Sinkronisasi &amp; Cetak Kartu Peserta CBT</h5>
                    <div class="small text-muted">Tarik otomatis dari data Siswa GADDAMAY atau impor file Excel peserta ujian.</div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button wire:click="sinkronPesertaSiswa" class="btn btn-success btn-sm rounded-pill fw-bold px-3">
                        <i class="bi bi-arrow-repeat me-1"></i> Sinkronkan Data Siswa GADDAMAY
                    </button>
                    <a href="{{ route('cbt.peserta.cetak-kartu', ['mode' => 'kartu', 'kelas' => $filterPesertaKelas, 'jurusan' => $filterPesertaJurusan]) }}" target="_blank" class="btn btn-primary btn-sm rounded-pill fw-bold px-3">
                        <i class="bi bi-person-vcard me-1"></i> Cetak Kartu Peserta
                    </a>
                    <a href="{{ route('cbt.peserta.cetak-kartu', ['mode' => 'meja', 'kelas' => $filterPesertaKelas, 'jurusan' => $filterPesertaJurusan]) }}" target="_blank" class="btn btn-dark btn-sm rounded-pill fw-bold px-3">
                        <i class="bi bi-card-heading me-1"></i> Cetak Kartu Meja
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <h6 class="fw-bold text-dark mb-3">{{ $editPesertaId ? 'Edit Peserta CBT' : 'Tambah Peserta Manual' }}</h6>
                    <form wire:submit.prevent="simpanPeserta">
                        <div class="mb-2">
                            <label class="small fw-bold text-muted">Nomor Ujian</label>
                            <input type="text" wire:model="pesertaNoUjian" class="form-control form-control-sm" placeholder="PSAS-26-001" required>
                        </div>
                        <div class="mb-2">
                            <label class="small fw-bold text-muted">Nama Lengkap</label>
                            <input type="text" wire:model="pesertaNama" class="form-control form-control-sm" required>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-4">
                                <label class="small fw-bold text-muted">Tingkat</label>
                                <input type="text" wire:model="pesertaKelas" class="form-control form-control-sm" placeholder="XI">
                            </div>
                            <div class="col-8">
                                <label class="small fw-bold text-muted">Rombel / Jurusan</label>
                                <input type="text" wire:model="pesertaJurusan" class="form-control form-control-sm" placeholder="XI RPL 1">
                            </div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="small fw-bold text-muted">Username</label>
                                <input type="text" wire:model="pesertaUsername" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold text-muted">Password</label>
                                <input type="text" wire:model="pesertaPassword" class="form-control form-control-sm" required>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-4">
                                <label class="small fw-bold text-muted">Sesi</label>
                                <input type="number" wire:model="pesertaSesi" class="form-control form-control-sm">
                            </div>
                            <div class="col-8">
                                <label class="small fw-bold text-muted">Ruang</label>
                                <input type="text" wire:model="pesertaRuang" class="form-control form-control-sm">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill w-100 fw-bold">Simpan Peserta</button>
                    </form>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h6 class="fw-bold text-dark mb-2">Import Excel Peserta CBT</h6>
                    <a href="{{ asset('cbt-assets/Template_Import_Siswa.xlsx') }}" class="btn btn-outline-success btn-sm rounded-pill w-100 mb-3">
                        <i class="bi bi-file-earmark-excel me-1"></i> Download Template Excel Peserta
                    </a>
                    <form action="{{ route('cbt.peserta.import-excel') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="file_excel" accept=".xlsx,.xls" class="form-control form-control-sm mb-2" required>
                        <button type="submit" class="btn btn-dark btn-sm rounded-pill w-100 fw-bold">Upload &amp; Import Excel</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-dark mb-0">Daftar Peserta ({{ count($pesertaList) }})</h6>
                        <div class="d-flex gap-2">
                            <select wire:model.live="filterPesertaKelas" class="form-select form-select-sm" style="max-width: 120px;">
                                <option value="">Semua Tingkat</option>
                                @foreach($listKelas as $k) <option value="{{ $k }}">{{ $k }}</option> @endforeach
                            </select>
                            <select wire:model.live="filterPesertaJurusan" class="form-select form-select-sm" style="max-width: 180px;">
                                <option value="">Semua Rombel</option>
                                @foreach($listJurusan as $j) <option value="{{ $j }}">{{ $j }}</option> @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive" style="max-height: 520px;">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>No. Ujian &amp; Nama</th>
                                    <th>Rombel / Ruang</th>
                                    <th>Akun CBT</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pesertaList as $p)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $p->nama }}</div>
                                            <span class="badge bg-light text-primary border font-monospace">{{ $p->no_ujian }}</span>
                                        </td>
                                        <td>
                                            <div>{{ $p->kelas }} • {{ $p->jurusan }}</div>
                                            <div class="text-muted">{{ $p->ruang }} (Sesi {{ $p->sesi }})</div>
                                        </td>
                                        <td class="font-monospace">
                                            <div>U: <strong>{{ $p->username }}</strong></div>
                                            <div>P: <strong>{{ $p->password }}</strong></div>
                                        </td>
                                        <td>
                                            <button wire:click="togglePesertaStatus({{ $p->id }})" class="btn btn-sm {{ $p->status === 'aktif' ? 'btn-success' : 'btn-secondary' }} rounded-pill py-0 px-2" style="font-size: 0.72rem;">
                                                {{ strtoupper($p->status) }}
                                            </button>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <button wire:click="editPeserta({{ $p->id }})" class="btn btn-outline-warning btn-sm rounded-pill"><i class="bi bi-pencil"></i></button>
                                            <button wire:click="hapusPeserta({{ $p->id }})" wire:confirm="Hapus peserta ini?" class="btn btn-outline-danger btn-sm rounded-pill"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 5: MONITORING, RESET LOGIN & CETAK DAFTAR HADIR --}}
    {{-- ===================================================================== --}}
    @if($tab === 'monitoring')
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-shield-exclamation text-danger me-2"></i>Reset Login Anti-Cheat ({{ count($pesertaTerkunci) }} Aktif)</h5>
                        <button wire:click="resetLoginMassal" class="btn btn-danger btn-sm rounded-pill fw-bold px-3">
                            <i class="bi bi-unlock-fill me-1"></i> Reset Terpilih
                        </button>
                    </div>
                    <p class="small text-muted">Jika siswa keluar dari Exam Browser sebelum selesai dan terkunci sistem anti-kecurangan, centang lalu klik Reset Terpilih.</p>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 36px;"></th>
                                    <th>Nama Peserta</th>
                                    <th>Rombel</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pesertaTerkunci as $pt)
                                    <tr>
                                        <td><input type="checkbox" wire:model="selectedResetIds" value="{{ $pt->id }}" class="form-check-input"></td>
                                        <td><strong>{{ $pt->nama }}</strong><br><span class="text-muted">{{ $pt->no_ujian }}</span></td>
                                        <td>{{ $pt->kelas }} {{ $pt->jurusan }}</td>
                                        <td class="text-end">
                                            <button wire:click="resetLoginPeserta({{ $pt->id }})" class="btn btn-warning btn-sm rounded-pill fw-bold">Reset Login</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-3 text-muted">Tidak ada peserta yang terkunci login.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0">Live Status Peserta Ujian</h5>
                        <a href="{{ route('cbt.monitoring.proyektor', ['jadwal_id' => $monitorJadwalId]) }}" target="_blank" class="btn btn-dark btn-sm rounded-pill fw-bold">
                            <i class="bi bi-tv me-1"></i> Proyektor TV
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Peserta</th>
                                    <th>Status</th>
                                    <th>Skor</th>
                                    <th class="text-end">Reset Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($monitoringList as $ml)
                                    <tr>
                                        <td>
                                            <div class="fw-bold">{{ $ml['peserta']->nama }}</div>
                                            <div class="text-muted">{{ $ml['peserta']->no_ujian }} • {{ $ml['peserta']->jurusan }}</div>
                                        </td>
                                        <td>
                                            <span class="badge {{ $ml['status'] === 'selesai' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                {{ strtoupper($ml['status']) }} ({{ $ml['waktu'] }})
                                            </span>
                                        </td>
                                        <td class="fw-bold">{{ $ml['skor'] !== null ? $ml['skor'] : '-' }}</td>
                                        <td class="text-end">
                                            @if($ml['jadwal'])
                                                <button wire:click="resetUjianPeserta({{ $ml['jadwal']->id }}, {{ $ml['peserta']->id }})" wire:confirm="Reset total ujian peserta ini?" class="btn btn-outline-danger btn-sm rounded-pill">
                                                    Reset Ujian
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada aktivitas ujian saat ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-printer-fill text-primary me-2"></i>Cetak Daftar Hadir &amp; Berita Acara</h5>
                    <div class="mb-2">
                        <label class="small fw-bold text-muted">Pilih Jadwal Ujian</label>
                        <select wire:model="hadirJadwalId" class="form-select form-select-sm">
                            @foreach($jadwalList as $j)
                                <option value="{{ $j->id }}">{{ $j->bankSoal?->nama_mapel ?? $j->kode_bank_soal }} ({{ $j->jenis_ujian }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold text-muted">Ruang Ujian</label>
                        <select wire:model="hadirRuang" class="form-select form-select-sm">
                            <option value="">Semua Ruang</option>
                            @foreach($listRuang as $r) <option value="{{ $r }}">{{ $r }}</option> @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold text-muted">Sesi</label>
                        <select wire:model="hadirSesi" class="form-select form-select-sm">
                            <option value="">Semua Sesi</option>
                            <option value="1">Sesi 1</option>
                            <option value="2">Sesi 2</option>
                            <option value="3">Sesi 3</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Rombel / Jurusan</label>
                        <select wire:model="hadirJurusan" class="form-select form-select-sm">
                            <option value="">Semua Rombel</option>
                            @foreach($listJurusan as $j) <option value="{{ $j }}">{{ $j }}</option> @endforeach
                        </select>
                    </div>
                    @if($hadirJadwalId)
                        <a href="{{ route('cbt.daftar-hadir.cetak', ['jadwal_id' => $hadirJadwalId, 'ruang' => $hadirRuang, 'sesi' => $hadirSesi, 'jurusan' => $hadirJurusan]) }}" target="_blank" class="btn btn-primary w-100 rounded-pill fw-bold">
                            <i class="bi bi-printer me-1"></i> Cetak Daftar Hadir Resmi
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 6: NILAI, KOREKSI ESAI & EXPORT EXCEL ANALISIS --}}
    {{-- ===================================================================== --}}
    @if($tab === 'hasil')
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="small fw-bold text-muted">Pilih Jadwal Ujian</label>
                    <select wire:model.live="hasilJadwalId" class="form-select form-select-sm">
                        <option value="">-- Pilih Jadwal Ujian --</option>
                        @foreach($jadwalList as $j)
                            <option value="{{ $j->id }}">{{ $j->bankSoal?->nama_mapel ?? $j->kode_bank_soal }} ({{ $j->kode_bank_soal }} • {{ $j->jenis_ujian }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-muted">Filter Rombel</label>
                    <select wire:model.live="hasilJurusan" class="form-select form-select-sm">
                        <option value="">Semua Rombel</option>
                        @foreach($listJurusan as $j) <option value="{{ $j }}">{{ $j }}</option> @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    @if($hasilJadwalId)
                        <a href="{{ route('cbt.hasil.cetak', ['jadwal_id' => $hasilJadwalId, 'jurusan' => $hasilJurusan]) }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill fw-bold flex-fill">
                            <i class="bi bi-printer me-1"></i> Cetak Nilai
                        </a>
                        <a href="{{ route('cbt.hasil.excel', ['jadwal_id' => $hasilJadwalId, 'jurusan' => $hasilJurusan]) }}" class="btn btn-success btn-sm rounded-pill fw-bold flex-fill">
                            <i class="bi bi-file-earmark-excel me-1"></i> Analisis Excel
                        </a>
                    @endif
                </div>
            </div>
        </div>

        @if($koreksiEsaiData)
            <div class="card border-0 shadow rounded-4 p-4 bg-white mb-4 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0">Koreksi Jawaban Esai: {{ $koreksiEsaiData['peserta']?->nama }}</h5>
                    <button wire:click="$set('koreksiPesertaId', null)" class="btn btn-light btn-sm rounded-pill">Tutup</button>
                </div>
                @forelse($koreksiEsaiData['soalEsai'] as $idx => $se)
                    <div class="p-3 bg-light rounded-3 mb-2 small">
                        <div class="fw-bold text-primary mb-1">Soal Esai #{{ $se['id_soal'] }}</div>
                        <div class="mb-2">{!! $se['soal'] !!}</div>
                        <div class="p-2 bg-white rounded border mb-1">
                            <strong>Jawaban Siswa:</strong><br>
                            {{ is_string($koreksiEsaiData['jawabanMap'][$se['id_soal']] ?? null) ? $koreksiEsaiData['jawabanMap'][$se['id_soal']] : '(Tidak menjawab)' }}
                        </div>
                        <div class="text-muted"><strong>Pedoman Guru:</strong> {{ $se['kunci']['pedoman'] ?? '-' }}</div>
                    </div>
                @empty
                    <p class="text-muted small">Tidak ada soal tipe esai pada paket ini.</p>
                @endforelse
                <form wire:submit.prevent="simpanNilaiEsai" class="d-flex align-items-end gap-2 mt-3">
                    <div>
                        <label class="small fw-bold text-muted">Total Tambahan Nilai Esai (0-100)</label>
                        <input type="number" step="0.01" wire:model="inputNilaiEsai" class="form-control form-control-sm" style="max-width: 180px;">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Simpan Nilai Esai</button>
                </form>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Peserta &amp; Nama</th>
                            <th>Rombel</th>
                            <th class="text-center">Durasi</th>
                            <th class="text-center">B / S / P</th>
                            <th class="text-center">Objektif</th>
                            <th class="text-center">Esai</th>
                            <th class="text-center">Total</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hasilRows as $hr)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $hr->peserta?->nama }}</div>
                                    <span class="font-monospace text-muted">{{ $hr->peserta?->no_ujian }}</span>
                                </td>
                                <td>{{ $hr->peserta?->kelas }} {{ $hr->peserta?->jurusan }}</td>
                                <td class="text-center">{{ $hr->durasi_menit }} mnt</td>
                                <td class="text-center">
                                    <span class="badge bg-success">{{ $hr->jml_benar }}</span>
                                    <span class="badge bg-danger">{{ $hr->jml_salah }}</span>
                                    <span class="badge bg-warning text-dark">{{ $hr->jml_sebagian }}</span>
                                </td>
                                <td class="text-center fw-semibold">{{ number_format($hr->skor_akhir, 2) }}</td>
                                <td class="text-center text-info fw-bold">{{ number_format($hr->nilai_esai, 2) }}</td>
                                <td class="text-center fw-bold fs-6 text-primary">{{ number_format($hr->skor_akhir + $hr->nilai_esai, 2) }}</td>
                                <td class="text-end text-nowrap">
                                    <button wire:click="bukaKoreksiEsai({{ $hr->cbt_peserta_id }})" class="btn btn-outline-primary btn-sm rounded-pill">
                                        <i class="bi bi-pencil-square me-1"></i> Esai
                                    </button>
                                    <button wire:click="resetUjianPeserta({{ $hr->cbt_jadwal_id }}, {{ $hr->cbt_peserta_id }})" wire:confirm="Reset nilai peserta ini?" class="btn btn-outline-danger btn-sm rounded-pill">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada peserta yang menyelesaikan jadwal ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- ===================================================================== --}}
    {{-- TAB 7: EXAM BROWSER & PENGATURAN --}}
    {{-- ===================================================================== --}}
    @if($tab === 'pengaturan')
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-shield-lock-fill text-danger me-2"></i>Konfigurasi Exam Browser &amp; Identitas</h5>
                    <form wire:submit.prevent="simpanPengaturan">
                        <div class="p-3 rounded-4 border border-danger border-opacity-25 bg-danger bg-opacity-10 mb-3">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="small fw-bold text-danger">Blokir Browser Biasa (Wajib Exambro APK)?</label>
                                    <select wire:model="setBlokirBrowser" class="form-select form-select-sm fw-bold">
                                        <option value="tidak">TIDAK (Boleh Chrome / Safari / Webview)</option>
                                        <option value="ya">YA (Kunci Ketat Khusus Exambro)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="small fw-bold text-danger">Kata Kunci User-Agent Exambro</label>
                                    <input type="text" wire:model="setExambroUa" class="form-control form-control-sm" placeholder="Exambro">
                                </div>
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-md-6">
                                <label class="small fw-bold text-muted">Nama Aplikasi CBT</label>
                                <input type="text" wire:model="setNamaAplikasi" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold text-muted">Nama Sekolah</label>
                                <input type="text" wire:model="setNamaSekolah" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-md-4">
                                <label class="small fw-bold text-muted">NPSN</label>
                                <input type="text" wire:model="setNpsn" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-bold text-muted">Tahun Pelajaran</label>
                                <input type="text" wire:model="setTahunPelajaran" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-bold text-muted">ID Server</label>
                                <input type="text" wire:model="setIdServer" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="small fw-bold text-muted">Kepala Sekolah</label>
                                <input type="text" wire:model="setKepalaSekolah" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold text-muted">NIP Kepala Sekolah</label>
                                <input type="text" wire:model="setNip" class="form-control form-control-sm">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <i class="bi bi-save me-1"></i> Simpan Pengaturan CBT
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <h5 class="fw-bold text-dark mb-3">Master Jenis Ujian</h5>
                    <form wire:submit.prevent="tambahJenisUjian" class="d-flex gap-2 mb-3">
                        <input type="text" wire:model="newKodeJenis" class="form-control form-control-sm" placeholder="Kode (PAS)" style="max-width: 100px;" required>
                        <input type="text" wire:model="newNamaJenis" class="form-control form-control-sm" placeholder="Nama Ujian" required>
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">Tambah</button>
                    </form>

                    <div class="list-group list-group-flush small">
                        @foreach($jenisUjianList as $ju)
                            <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <div>
                                    <strong class="text-dark">{{ $ju->kode_ujian }}</strong> — {{ $ju->nama_ujian }}
                                </div>
                                <button wire:click="toggleJenisUjian({{ $ju->id }})" class="btn btn-sm {{ $ju->status === 'aktif' ? 'btn-success' : 'btn-secondary' }} rounded-pill py-0 px-2" style="font-size: 0.72rem;">
                                    {{ strtoupper($ju->status) }}
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
