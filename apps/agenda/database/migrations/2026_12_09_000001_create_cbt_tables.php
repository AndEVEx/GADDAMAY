<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Pengaturan CBT & Exam Browser
        Schema::create('cbt_pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_aplikasi', 100)->default('GADDAMAY EXAM-CBT');
            $table->string('nama_sekolah', 150)->default('SMK NEGERI 2 INDRAMAYU');
            $table->string('npsn', 30)->nullable()->default('20215997');
            $table->string('jenjang', 50)->default('SMK');
            $table->string('kepala_sekolah', 150)->nullable()->default('Kepala SMKN 2 Indramayu');
            $table->string('nip', 50)->nullable();
            $table->string('tahun_pelajaran', 25)->default('2026/2027');
            $table->string('id_server', 50)->nullable()->default('SRV-SMKN2-01');
            $table->text('alamat')->nullable();
            $table->string('no_telp', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('logo')->default('exam-cbt.png');
            $table->string('ttd')->nullable();
            $table->enum('blokir_browser', ['ya', 'tidak'])->default('tidak');
            $table->string('exambro_user_agent')->default('Exambro');
            $table->timestamps();
        });

        // 2. Jenis Ujian (PSAS, PTS, PAT, Tryout, dll)
        Schema::create('cbt_jenis_ujian', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ujian', 50)->unique();
            $table->string('nama_ujian', 150);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        // 3. Peserta Ujian CBT (Terintegrasi dengan tabel siswa GADDAMAY + dapat ditambah/import manual)
        Schema::create('cbt_peserta', function (Blueprint $table) {
            $table->id();
            $table->char('siswa_id', 36)->nullable();
            $table->string('no_ujian', 50)->unique();
            $table->string('nama', 150);
            $table->string('kelas', 30);      // X, XI, XII
            $table->string('jurusan', 80);    // misal: XI RPL PRODUKTIF, X TKJ 1
            $table->string('username', 60)->unique();
            $table->string('password', 100);
            $table->integer('sesi')->default(1);
            $table->string('ruang', 50)->nullable()->default('Ruang 1');
            $table->string('foto', 150)->default('default.png');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->boolean('is_login')->default(false);
            $table->timestamp('waktu_mulai_ujian')->nullable();
            $table->timestamps();

            $table->foreign('siswa_id')->references('id')->on('siswa')->onDelete('set null');
            $table->index(['kelas', 'jurusan']);
        });

        // 4. Bank Soal CBT
        Schema::create('cbt_bank_soal', function (Blueprint $table) {
            $table->id();
            $table->char('mata_pelajaran_id', 36)->nullable();
            $table->string('kode_mapel', 30)->nullable();
            $table->string('nama_mapel', 150);
            $table->string('kode_bank_soal', 50)->unique();
            $table->string('peruntukan_kelas', 150);    // contoh: "X,XI"
            $table->string('peruntukan_jurusan', 255);  // contoh: "XI RPL PRODUKTIF,XI TKJ 1" atau "SEMUA"
            $table->integer('jumlah_soal')->default(40);
            $table->integer('jumlah_opsi')->default(5);
            $table->integer('kkm')->default(75);
            $table->char('created_by_user_id', 36)->nullable();
            $table->timestamps();

            $table->foreign('mata_pelajaran_id')->references('id')->on('mata_pelajaran')->onDelete('set null');
            $table->foreign('created_by_user_id')->references('id')->on('users')->onDelete('set null');
        });

        // 5. Butir Soal CBT (6 Tipe: pilihan_ganda, pg_kompleks, benar_salah, menjodohkan, isian_singkat, esai)
        Schema::create('cbt_butir_soal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cbt_bank_soal_id')->constrained('cbt_bank_soal')->onDelete('cascade');
            $table->string('kode_bank_soal', 50);
            $table->string('tipe_soal', 50)->default('pilihan_ganda');
            $table->longText('teks_pertanyaan');
            $table->longText('data_opsi_json')->nullable();
            $table->longText('kunci_jawaban_json')->nullable();
            $table->timestamps();

            $table->index('kode_bank_soal');
        });

        // 6. Jadwal Ujian CBT
        Schema::create('cbt_jadwal_ujian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cbt_bank_soal_id')->constrained('cbt_bank_soal')->onDelete('cascade');
            $table->string('kode_bank_soal', 50);
            $table->string('jenis_ujian', 100);
            $table->integer('sesi')->default(1);
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai');
            $table->integer('lama_ujian')->default(90);     // Durasi dalam menit
            $table->integer('waktu_minimal')->default(2);   // Menit tombol selesai terkunci
            $table->boolean('opsi_token')->default(true);
            $table->boolean('opsi_hasil')->default(true);
            $table->boolean('opsi_reset')->default(true);
            $table->boolean('acak_soal')->default(true);
            $table->boolean('acak_opsi')->default(true);
            $table->string('token_string', 10)->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        // 7. Token Global Auto-Refresh
        Schema::create('cbt_token_global', function (Blueprint $table) {
            $table->id();
            $table->string('token', 10);
            $table->dateTime('waktu_dibuat');
            $table->dateTime('waktu_kadaluarsa');
            $table->timestamps();
        });

        // 8. Jawaban Peserta (Batch insert / autosave)
        Schema::create('cbt_jawaban_peserta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cbt_jadwal_id')->constrained('cbt_jadwal_ujian')->onDelete('cascade');
            $table->foreignId('cbt_peserta_id')->constrained('cbt_peserta')->onDelete('cascade');
            $table->foreignId('cbt_butir_soal_id')->constrained('cbt_butir_soal')->onDelete('cascade');
            $table->longText('jawaban_siswa')->nullable();
            $table->boolean('status_ragu')->default(false);
            $table->timestamps();

            $table->unique(['cbt_jadwal_id', 'cbt_peserta_id', 'cbt_butir_soal_id'], 'cbt_jwb_unique');
        });

        // 9. Riwayat & Skor Ujian Peserta
        Schema::create('cbt_riwayat_ujian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cbt_jadwal_id')->constrained('cbt_jadwal_ujian')->onDelete('cascade');
            $table->foreignId('cbt_peserta_id')->constrained('cbt_peserta')->onDelete('cascade');
            $table->dateTime('waktu_mulai')->nullable();
            $table->dateTime('waktu_selesai');
            $table->float('skor_akhir')->default(0);
            $table->decimal('nilai_esai', 6, 2)->default(0);
            $table->decimal('total', 6, 2)->default(0);
            $table->string('status_ujian', 20)->default('selesai');
            $table->timestamps();

            $table->unique(['cbt_jadwal_id', 'cbt_peserta_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cbt_riwayat_ujian');
        Schema::dropIfExists('cbt_jawaban_peserta');
        Schema::dropIfExists('cbt_token_global');
        Schema::dropIfExists('cbt_jadwal_ujian');
        Schema::dropIfExists('cbt_butir_soal');
        Schema::dropIfExists('cbt_bank_soal');
        Schema::dropIfExists('cbt_peserta');
        Schema::dropIfExists('cbt_jenis_ujian');
        Schema::dropIfExists('cbt_pengaturan');
    }
};
