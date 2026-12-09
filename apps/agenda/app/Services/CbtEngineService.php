<?php

namespace App\Services;

use App\Models\CbtBankSoal;
use App\Models\CbtButirSoal;
use App\Models\CbtPeserta;
use App\Models\Siswa;

class CbtEngineService
{
    /**
     * Hitung skor peserta untuk 6 tipe soal CBT.
     */
    public function hitungSkorPeserta(array $soalList, iterable $jawabanRows): array
    {
        $mappingJawabanSiswa = [];
        foreach ($jawabanRows as $jwb) {
            $soalId = is_array($jwb) ? $jwb['cbt_butir_soal_id'] : $jwb->cbt_butir_soal_id;
            $rawJwb = (string) (is_array($jwb) ? ($jwb['jawaban_siswa'] ?? '') : ($jwb->jawaban_siswa ?? ''));
            $decoded = json_decode($rawJwb, true);
            $mappingJawabanSiswa[$soalId] = ($decoded !== null) ? $decoded : trim($rawJwb);
        }

        $skorTotal = 0.0;
        $jumlahSoal = count($soalList);
        $detailRekap = [];

        if ($jumlahSoal > 0) {
            $bobotMaksPerSoal = 100 / $jumlahSoal;

            foreach ($soalList as $index => $s) {
                $idSoal = $s['id_soal'] ?? null;
                $tipe = $s['tipe_soal'] ?? 'pilihan_ganda';
                if (!$idSoal) {
                    continue;
                }

                $rawKunci = $s['kunci'] ?? null;
                $kunci = (is_array($rawKunci) && array_key_exists('kunci', $rawKunci)) ? $rawKunci['kunci'] : $rawKunci;

                $jawabanSiswa = $mappingJawabanSiswa[$idSoal] ?? null;
                $perolehanPoinSoal = 0.0;
                $statusJawab = 'Salah';

                if ($jawabanSiswa !== null && $jawabanSiswa !== '' && $jawabanSiswa !== []) {
                    if ($tipe === 'pilihan_ganda') {
                        $kunciStr = trim(strtolower(is_array($kunci) ? implode('', $kunci) : (string) $kunci));
                        $jwbStr = is_array($jawabanSiswa) ? trim(strtolower(implode('', $jawabanSiswa))) : trim(strtolower((string) $jawabanSiswa));
                        if ($jwbStr !== '' && $jwbStr === $kunciStr) {
                            $perolehanPoinSoal = $bobotMaksPerSoal;
                            $statusJawab = 'Benar';
                        }
                    } elseif ($tipe === 'isian_singkat') {
                        $kunciList = is_array($kunci) ? $kunci : [trim((string) $kunci)];
                        $jwbStr = is_array($jawabanSiswa) ? trim(strtolower(implode('', $jawabanSiswa))) : trim(strtolower((string) $jawabanSiswa));
                        foreach ($kunciList as $alt) {
                            $altClean = trim(strtolower((string) $alt));
                            if ($altClean !== '' && ($jwbStr === $altClean || str_contains($jwbStr, $altClean))) {
                                $perolehanPoinSoal = $bobotMaksPerSoal;
                                $statusJawab = 'Benar';
                                break;
                            }
                        }
                    } elseif ($tipe === 'pg_kompleks' && is_array($kunci)) {
                        $jwbArr = [];
                        if (is_array($jawabanSiswa)) {
                            foreach ($jawabanSiswa as $val) {
                                if ($val !== '' && $val !== null) {
                                    $jwbArr[] = trim(strtoupper((string) $val));
                                }
                            }
                        } else {
                            $jwbArr[] = trim(strtoupper((string) $jawabanSiswa));
                        }

                        $kunciArr = array_map(fn ($val) => trim(strtoupper((string) $val)), $kunci);
                        sort($kunciArr);
                        sort($jwbArr);

                        if ($kunciArr === $jwbArr && count($kunciArr) > 0) {
                            $perolehanPoinSoal = $bobotMaksPerSoal;
                            $statusJawab = 'Benar';
                        } else {
                            $benarCount = count(array_intersect($jwbArr, $kunciArr));
                            $rasio = count($kunciArr) > 0 ? ($benarCount / count($kunciArr)) : 0;
                            if ($rasio > 0) {
                                $perolehanPoinSoal = $bobotMaksPerSoal * $rasio;
                                $statusJawab = 'Sebagian (' . round($rasio * 100) . '%)';
                            }
                        }
                    } elseif ($tipe === 'benar_salah' || $tipe === 'menjodohkan') {
                        $arrSiswaParsed = is_array($jawabanSiswa) ? $jawabanSiswa : [];
                        $subBenar = 0;
                        $totalSub = 0;

                        if ($tipe === 'benar_salah') {
                            $totalSub = is_array($kunci) ? count($kunci) : 0;
                            if ($totalSub > 0) {
                                foreach ($kunci as $kIdx => $kVal) {
                                    $ansVal = $arrSiswaParsed[$kIdx] ?? ($arrSiswaParsed[(string) $kIdx] ?? null);
                                    if ($ansVal !== null && trim(strtoupper((string) $ansVal)) === trim(strtoupper((string) $kVal))) {
                                        $subBenar++;
                                    }
                                }
                            }
                        } else {
                            $opsiArr = is_array($s['opsi'] ?? null) ? $s['opsi'] : [];
                            $targetKunci = is_array($opsiArr['jawaban'] ?? null) ? $opsiArr['jawaban'] : [];
                            $totalSub = count($targetKunci);

                            if ($totalSub > 0) {
                                foreach ($targetKunci as $kIdx => $kVal) {
                                    $ansVal = $arrSiswaParsed[$kIdx] ?? ($arrSiswaParsed[(string) $kIdx] ?? null);
                                    if ($ansVal !== null && trim(strtolower((string) $ansVal)) === trim(strtolower((string) $kVal))) {
                                        $subBenar++;
                                    }
                                }
                            }
                        }

                        if ($totalSub > 0) {
                            $rasio = $subBenar / $totalSub;
                            if ($rasio == 1) {
                                $statusJawab = 'Benar';
                                $perolehanPoinSoal = $bobotMaksPerSoal;
                            } elseif ($subBenar > 0) {
                                $statusJawab = 'Sebagian (' . $subBenar . '/' . $totalSub . ')';
                                $perolehanPoinSoal = min($bobotMaksPerSoal, $bobotMaksPerSoal * $rasio);
                            } else {
                                $statusJawab = 'Salah';
                                $perolehanPoinSoal = 0.0;
                            }
                        }
                    } elseif ($tipe === 'esai') {
                        $statusJawab = 'Menunggu Koreksi';
                        $perolehanPoinSoal = 0.0;
                    }
                }

                $skorTotal += $perolehanPoinSoal;
                $detailRekap[] = [
                    'no' => $index + 1,
                    'tipe_soal' => $tipe,
                    'status' => $statusJawab,
                    'poin_dapat' => round($perolehanPoinSoal, 2),
                    'poin_maks' => round($bobotMaksPerSoal, 2),
                ];
            }
        }

        return [
            'skor_akhir' => round($skorTotal, 2),
            'detail_rekap' => $detailRekap,
        ];
    }

    /**
     * Analisis per butir soal untuk tampilan tabel & export Excel berwarna.
     */
    public function analisisButir(array $soal, mixed $jawabanSiswa): array
    {
        $tipe = $soal['tipe_soal'] ?? 'pilihan_ganda';
        $rawKunci = $soal['kunci'] ?? null;
        $kunci = is_array($rawKunci) && isset($rawKunci['kunci']) ? $rawKunci['kunci'] : $rawKunci;

        $bgBenar = '#92D050';
        $bgSalah = '#FF0000';
        $bgSebagian = '#FFC000';
        $bgKosong = '#FFFFFF';

        if ($jawabanSiswa === null || $jawabanSiswa === '' || $jawabanSiswa === []) {
            return ['status' => 0, 'teks' => '-', 'bg' => $bgSalah];
        }

        if ($tipe === 'pilihan_ganda') {
            $kunciStr = trim(strtoupper((string) $kunci));
            $jwbStr = trim(strtoupper((string) $jawabanSiswa));
            if ($jwbStr === $kunciStr) {
                return ['status' => 1, 'teks' => $jwbStr, 'bg' => $bgBenar];
            }
            return ['status' => 0, 'teks' => $jwbStr, 'bg' => $bgSalah];
        }

        if ($tipe === 'isian_singkat') {
            $kunciList = is_array($kunci) ? $kunci : [trim((string) $kunci)];
            $jwbStr = trim(strtolower((string) $jawabanSiswa));
            $teksTampil = mb_strimwidth((string) $jawabanSiswa, 0, 12, '..');
            foreach ($kunciList as $alt) {
                $altClean = trim(strtolower((string) $alt));
                if ($altClean !== '' && ($jwbStr === $altClean || str_contains($jwbStr, $altClean))) {
                    return ['status' => 1, 'teks' => $teksTampil, 'bg' => $bgBenar];
                }
            }
            return ['status' => 0, 'teks' => $teksTampil, 'bg' => $bgSalah];
        }

        if ($tipe === 'pg_kompleks' && is_array($kunci)) {
            $jwbArr = is_array($jawabanSiswa) ? array_map('strtoupper', $jawabanSiswa) : [strtoupper(trim((string) $jawabanSiswa))];
            $kunciArr = array_map('strtoupper', $kunci);
            $benarCount = count(array_intersect($jwbArr, $kunciArr));
            $teksTampil = mb_strimwidth(implode(',', $jwbArr), 0, 12, '..');

            sort($kunciArr);
            sort($jwbArr);
            if ($kunciArr === $jwbArr && count($kunciArr) > 0) {
                return ['status' => 1, 'teks' => $teksTampil, 'bg' => $bgBenar];
            }
            if ($benarCount > 0) {
                return ['status' => 0.5, 'teks' => $teksTampil, 'bg' => $bgSebagian];
            }
            return ['status' => 0, 'teks' => $teksTampil, 'bg' => $bgSalah];
        }

        if ($tipe === 'benar_salah' || $tipe === 'menjodohkan') {
            $arrSiswaParsed = is_array($jawabanSiswa) ? $jawabanSiswa : [];
            $subBenar = 0;
            $totalSub = 0;

            if ($tipe === 'benar_salah') {
                $totalSub = is_array($kunci) ? count($kunci) : 0;
                foreach (($kunci ?? []) as $kIdx => $kVal) {
                    $ansVal = $arrSiswaParsed[$kIdx] ?? null;
                    if ($ansVal !== null && trim(strtoupper((string) $ansVal)) === trim(strtoupper((string) $kVal))) {
                        $subBenar++;
                    }
                }
            } else {
                $targetKunci = $soal['opsi']['jawaban'] ?? [];
                $totalSub = count($targetKunci);
                foreach ($targetKunci as $kIdx => $kVal) {
                    $ansVal = $arrSiswaParsed[$kIdx] ?? null;
                    if ($ansVal !== null && trim(strtolower((string) $ansVal)) === trim(strtolower((string) $kVal))) {
                        $subBenar++;
                    }
                }
            }

            $teksTampil = ($tipe === 'benar_salah') ? "B/S({$subBenar}/{$totalSub})" : "Jd({$subBenar}/{$totalSub})";
            if ($totalSub > 0) {
                $rasio = $subBenar / $totalSub;
                if ($rasio == 1) {
                    return ['status' => 1, 'teks' => $teksTampil, 'bg' => $bgBenar];
                }
                if ($rasio > 0) {
                    return ['status' => 0.5, 'teks' => $teksTampil, 'bg' => $bgSebagian];
                }
                return ['status' => 0, 'teks' => $teksTampil, 'bg' => $bgSalah];
            }
        }

        return ['status' => 0, 'teks' => '?', 'bg' => $bgKosong];
    }

    /**
     * Smart Import Soal dari copy-paste Microsoft Word (penanda ===SOAL===).
     */
    public function importFromWordHtml(CbtBankSoal $bank, string $htmlMentah): int
    {
        $htmlMentah = str_replace(['&nbsp;', '&ZeroWidthSpace;', '&#8203;'], ' ', $htmlMentah);
        $pecahanSoal = preg_split('/(?:<[^>]+>)*\s*===SOAL===\s*(?:<[^>]+>)*/i', $htmlMentah, -1, PREG_SPLIT_NO_EMPTY);

        $jumlahSukses = 0;
        foreach ($pecahanSoal as $soalTeks) {
            if (trim(strip_tags($soalTeks)) === '') {
                continue;
            }
            if ($this->ekstrakSatuSoal($soalTeks, $bank)) {
                $jumlahSukses++;
            }
        }

        $bank->syncJsonCache();

        return $jumlahSukses;
    }

    private function ekstrakSatuSoal(string $htmlMentah, CbtBankSoal $bank): bool
    {
        $htmlBerbaris = preg_replace('/<\/p>|<br\s*\/?>/i', "\n", $htmlMentah);
        $teksPolos = html_entity_decode(strip_tags($htmlBerbaris), ENT_QUOTES, 'UTF-8');

        if (!preg_match('/TIPE:\s*([A-Z]+)/i', $teksPolos, $matchTipe)) {
            return false;
        }

        $tipeKode = strtoupper(trim($matchTipe[1]));
        $tipeSoal = match ($tipeKode) {
            'PG' => 'pilihan_ganda',
            'PGK' => 'pg_kompleks',
            'BS' => 'benar_salah',
            'JODOH' => 'menjodohkan',
            'ISIAN' => 'isian_singkat',
            'ESAI' => 'esai',
            default => null,
        };

        if (!$tipeSoal) {
            return false;
        }

        $tanyaPattern = '/TANYA:\s*(.*?)(?=(?:<[^>]+>)?\s*[A-E]\.\s+|(?:<[^>]+>)?\s*KUNCI:|$)/is';
        if ($tipeSoal === 'benar_salah' || $tipeSoal === 'menjodohkan') {
            $tanyaPattern = '/TANYA:\s*(.*?)(?=(?:<[^>]+>)?\s*[A-Z]\.\s+|$)/is';
        }

        preg_match($tanyaPattern, $htmlMentah, $matchTanya);
        $teksPertanyaan = $matchTanya ? trim($matchTanya[1]) : '';
        $teksPertanyaan = preg_replace('/^(?:<[^>]+>)*\s*TANYA:\s*/i', '', $teksPertanyaan);

        $dataOpsiJson = null;
        $kunciJawabanJson = null;

        if ($tipeSoal === 'pilihan_ganda' || $tipeSoal === 'pg_kompleks') {
            $opsi = [];
            $abjad = ['A', 'B', 'C', 'D', 'E'];
            foreach ($abjad as $i => $huruf) {
                $next = $abjad[$i + 1] ?? 'KUNCI';
                $patt = '/(?:^|>|\s)' . $huruf . '\.\s+(.*?)(?=(?:<[^>]+>)?\s*' . $next . '\.\s+|(?:<[^>]+>)?\s*KUNCI:|$)/is';
                if (preg_match($patt, $htmlMentah, $matchOpsi)) {
                    $opsi[$huruf] = trim(strip_tags($matchOpsi[1], '<img><b><i><u><sub><sup><p><br>'));
                }
            }
            $dataOpsiJson = json_encode($opsi);

            preg_match('/KUNCI:\s*([A-Z, ]+)/i', $teksPolos, $matchKunci);
            $kunciMentah = $matchKunci ? strtoupper(trim($matchKunci[1])) : '';
            if ($tipeSoal === 'pilihan_ganda') {
                $kunciJawabanJson = json_encode(['kunci' => str_replace(' ', '', $kunciMentah)]);
            } else {
                $kunciArr = array_values(array_filter(array_map('trim', explode(',', $kunciMentah))));
                $kunciJawabanJson = json_encode(['kunci' => $kunciArr]);
            }
        } elseif ($tipeSoal === 'benar_salah' || $tipeSoal === 'menjodohkan') {
            $barisBaris = explode("\n", $teksPolos);
            $pernyataan = [];
            $kunciBs = [];
            $soalJodoh = [];
            $jawabJodoh = [];

            foreach ($barisBaris as $b) {
                if (str_contains($b, '==')) {
                    $parts = explode('==', $b, 2);
                    $kiri = trim(preg_replace('/^[A-Z]\.\s*/i', '', trim($parts[0])));
                    $kanan = trim($parts[1] ?? '');

                    if ($tipeSoal === 'benar_salah') {
                        $pernyataan[] = $kiri;
                        $kunciBs[] = (strtoupper($kanan) === 'B' || strtoupper($kanan) === 'BENAR') ? 'B' : 'S';
                    } else {
                        $soalJodoh[] = $kiri;
                        $jawabJodoh[] = $kanan;
                    }
                }
            }

            if ($tipeSoal === 'benar_salah') {
                $dataOpsiJson = json_encode(['pernyataan' => $pernyataan]);
                $kunciJawabanJson = json_encode(['kunci' => $kunciBs]);
            } else {
                $dataOpsiJson = json_encode(['soal' => $soalJodoh, 'jawaban' => $jawabJodoh]);
                $kunciJawabanJson = json_encode(['info' => 'Berpasangan']);
            }
        } elseif ($tipeSoal === 'isian_singkat' || $tipeSoal === 'esai') {
            preg_match('/KUNCI:\s*(.*)/is', $teksPolos, $matchKunci);
            $kunciMentah = $matchKunci ? trim($matchKunci[1]) : '';
            if ($tipeSoal === 'isian_singkat') {
                $alternatif = array_values(array_filter(array_map('trim', explode(',', strtolower($kunciMentah)))));
                $kunciJawabanJson = json_encode(['kunci' => $alternatif]);
            } else {
                $kunciJawabanJson = json_encode(['pedoman' => $kunciMentah]);
            }
        }

        CbtButirSoal::create([
            'cbt_bank_soal_id' => $bank->id,
            'kode_bank_soal' => $bank->kode_bank_soal,
            'tipe_soal' => $tipeSoal,
            'teks_pertanyaan' => $teksPertanyaan,
            'data_opsi_json' => $dataOpsiJson,
            'kunci_jawaban_json' => $kunciJawabanJson,
        ]);

        return true;
    }

    /**
     * Sinkronisasi data siswa master GADDAMAY ke tabel peserta CBT.
     */
    public function syncPesertaFromSiswa(): int
    {
        $siswaList = Siswa::with('rombel')->orderBy('nama')->get();
        $synced = 0;

        foreach ($siswaList as $idx => $s) {
            $tingkatLabel = $s->rombel?->tingkat_label ?? 'X';
            $namaKelas = $s->rombel?->nama_kelas ?? 'X UMUM';
            $ruangNo = ($idx % 3) + 1;
            $sesiNo = ($idx % 2) + 1;

            CbtPeserta::updateOrCreate(
                ['siswa_id' => $s->id],
                [
                    'no_ujian' => 'CBT-' . $s->nis,
                    'nama' => $s->nama,
                    'kelas' => $tingkatLabel,
                    'jurusan' => $namaKelas,
                    'username' => $s->nis,
                    'password' => $s->nis,
                    'sesi' => $sesiNo,
                    'ruang' => 'Ruang ' . $ruangNo,
                    'status' => 'aktif',
                ]
            );
            $synced++;
        }

        return $synced;
    }
}
