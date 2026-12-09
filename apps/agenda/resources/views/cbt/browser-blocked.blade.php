<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak - Wajib Exam Browser</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 text-center" style="max-width: 480px; border-top: 6px solid #00117c !important;">
        <div class="rounded-circle bg-primary bg-opacity-10 text-primary mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 88px; height: 88px;">
            <i class="bi bi-phone-fill fs-1"></i>
        </div>
        <h3 class="fw-bold text-dark text-uppercase mb-2">Akses Ditolak</h3>
        <p class="text-muted small mb-4">
            Sistem mendeteksi Anda membuka halaman ujian menggunakan peramban web standar (Chrome / Safari / PC).
        </p>
        <div class="alert alert-danger text-start rounded-3 small mb-4">
            <div class="fw-bold text-uppercase mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Tindakan Diperlukan</div>
            Ujian ini <strong>DIWAJIBKAN</strong> menggunakan <strong>Aplikasi Exambro Resmi</strong>. Silakan buka kembali melalui aplikasi Exam Browser di perangkat Anda.
        </div>
        <div class="text-muted small fw-semibold border-top pt-3">
            <i class="bi bi-shield-lock-fill me-1"></i> Sistem Keamanan {{ $setting->nama_aplikasi ?? 'GADDAMAY EXAM-CBT' }}
        </div>
    </div>
</body>
</html>
