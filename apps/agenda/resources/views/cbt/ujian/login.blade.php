<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login Peserta Ujian — {{ $setting->nama_aplikasi ?? 'GADDAMAY EXAM-CBT' }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f0f2f5; min-height: 100vh; font-family: 'Segoe UI', system-ui, sans-serif; }
        .navy-banner { background: linear-gradient(135deg, #000c57 0%, #00117c 60%, #1d4ed8 100%); height: 32vh; }
    </style>
</head>
<body class="position-relative">
    <div class="navy-banner position-fixed top-0 start-0 w-100 shadow-sm" style="z-index: 0;"></div>

    <div class="container position-relative pt-4 pb-5" style="z-index: 2;">
        <div class="d-flex align-items-center justify-content-between mb-4 text-white">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('cbt-assets/exam-cbt.png') }}" alt="Logo CBT" style="height: 48px;" onerror="this.style.display='none'">
                <div>
                    <h5 class="fw-bold mb-0 text-uppercase">{{ $setting->nama_sekolah ?? 'SMK NEGERI 2 INDRAMAYU' }}</h5>
                    <div class="small text-white-50">{{ $setting->nama_aplikasi ?? 'GADDAMAY EXAM-CBT' }}</div>
                </div>
            </div>
            <a href="{{ route('portal.home') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
                <i class="bi bi-house-door me-1"></i> Portal GADDAMAY
            </a>
        </div>

        <div class="row justify-content-center mt-4">
            <div class="col-12 col-md-7 col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5" style="border-top: 5px solid #00117c !important;">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold text-dark mb-1">Selamat Datang Peserta Ujian</h4>
                        <p class="text-muted small mb-0">Masuk menggunakan NIS / Username &amp; Password Kartu Ujian Anda.</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger small rounded-3 py-2 px-3 mb-3">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('cbt.auth') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="small fw-bold text-muted text-uppercase mb-1">Username / NIS / No. Ujian</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person-fill text-muted"></i></span>
                                <input type="text" name="username" class="form-control bg-light border-start-0 font-monospace" placeholder="Contoh: cbt001 atau NIS" required autofocus>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="small fw-bold text-muted text-uppercase mb-1">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock-fill text-muted"></i></span>
                                <input type="password" name="password" id="cbtPassword" class="form-control bg-light border-start-0 border-end-0 font-monospace" placeholder="••••••••" required>
                                <button type="button" class="input-group-text bg-light border-start-0" onclick="let p=document.getElementById('cbtPassword'); p.type=p.type==='password'?'text':'password';">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-3 py-2.5 fw-bold shadow-sm" style="background: #00117c; border-color: #00117c;">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Ruang Ujian
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top small text-muted">
                        <span class="badge bg-light text-dark border">Akun Demo Uji Coba: User <code>cbt001</code> / Pass <code>123456</code></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
