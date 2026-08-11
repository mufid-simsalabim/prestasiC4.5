<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Siswa;
use App\Models\EvaluasiPrestasi;
use App\Models\ParameterKriteria;
use App\Models\RuleC45;

class GuruController extends Controller
{

    public function dashboard()
    {
        $kelas = \App\Models\Kelas::where('user_id', auth()->id())->get();
        $kelasIds = $kelas->pluck('id');
        $totalSiswa = Siswa::whereIn('kelas_id', $kelasIds)->count();
        
        $siswaIds = Siswa::whereIn('kelas_id', $kelasIds)->pluck('id');
        $berprestasi = EvaluasiPrestasi::whereIn('siswa_id', $siswaIds)
            ->where('keputusan_akhir', 'Berprestasi')
            ->count();
        
        $siswaTest = Siswa::whereIn('kelas_id', $kelasIds)->first();
        
        return view('guru.dashboard', compact('totalSiswa', 'berprestasi', 'siswaTest', 'kelas'));
    }

    public function createEvaluasi(Siswa $siswa)
    {
        $kelas = $siswa->kelas;
        $mapels = collect();
        if ($kelas) {
            $mapels = \App\Models\MataPelajaran::where('tingkat_kelas', $kelas->tingkat_kelas)->get();
        }
        $evaluasiList = EvaluasiPrestasi::where('siswa_id', $siswa->id)->with('detailNilaiMapels.mapel')->get();
        return view('guru.evaluasi', compact('siswa', 'evaluasiList', 'mapels'));
    }

    public function evaluasi(Request $request, Siswa $siswa)
    {
        $request->validate([
            'mapel' => 'required|array',
            'mapel.*' => 'required|numeric|min:0|max:100',
            'kehadiran' => 'required|numeric|min:0|max:100',
            'keaktifan' => 'required|numeric|min:0|max:100',
            'sikap' => 'required|numeric|min:0|max:100',
        ]);

        $mapelInputs = $request->input('mapel', []);
        $nilaiUjianRaw = count($mapelInputs) > 0 ? (array_sum($mapelInputs) / count($mapelInputs)) : 0;

        $kriteria = ParameterKriteria::all();
        $kehadiranRaw = $request->input('kehadiran');
        $keaktifanRaw = $request->input('keaktifan');
        $sikapRaw = $request->input('sikap');

        $getCategory = function($kriteriaList, $name, $value, $labelField) {
            $k = $kriteriaList->where('nama_kriteria', $name);
            foreach ($k as $param) {
                if ($value >= $param->batas_bawah && $value <= $param->batas_atas) {
                    return $param->{$labelField};
                }
            }
            return 'Cukup'; // Default fallback
        };

        $kategoriNilai = $getCategory($kriteria, 'Nilai Ujian', $nilaiUjianRaw, 'label_nilai');
        $kategoriKehadiran = $getCategory($kriteria, 'Kehadiran', $kehadiranRaw, 'label_kehadiran');
        $kategoriKeaktifan = $getCategory($kriteria, 'Keaktifan', $keaktifanRaw, 'label_keaktifan');
        $kategoriSikap = $getCategory($kriteria, 'Sikap', $sikapRaw, 'label_sikap');

        $rules = RuleC45::all();
        $keputusanAkhir = 'Tidak Berprestasi';
        $ruleMatched = null;

        foreach ($rules as $r) {
            $ruleText = $r->rule_condition;
            $matched = true;
            $conditions = explode(' AND ', $ruleText);
            foreach ($conditions as $cond) {
                preg_match('/(\w+)\s*=\s*\'?([^\']+)\'?/', $cond, $matches);
                if (count($matches) === 3) {
                    $attr = trim($matches[1]);
                    $val = trim($matches[2]);
                    
                    if ($attr === 'nilai_rata_rata' && $kategoriNilai !== $val) $matched = false;
                    if ($attr === 'kehadiran' && $kategoriKehadiran !== $val) $matched = false;
                    if ($attr === 'keaktifan' && $kategoriKeaktifan !== $val) $matched = false;
                    if ($attr === 'sikap' && $kategoriSikap !== $val) $matched = false;
                } else {
                    $matched = false;
                }
            }

            if ($matched) {
                $keputusanAkhir = $r->keputusan;
                $ruleMatched = $r;
                break;
            }
        }

        $evaluasi = EvaluasiPrestasi::create([
            'siswa_id' => $siswa->id,
            'user_id' => auth()->id(),
            'rule_id' => $ruleMatched ? $ruleMatched->id : null,
            'nilai_rata_ujian' => $nilaiUjianRaw,
            'kategori_nilai' => $kategoriNilai,
            'kategori_kehadiran' => $kategoriKehadiran,
            'kategori_keaktifan' => $kategoriKeaktifan,
            'kategori_sikap' => $kategoriSikap,
            'keputusan_akhir' => $keputusanAkhir,
            'tanggal_evaluasi' => now(),
        ]);

        foreach ($mapelInputs as $mapelId => $score) {
            \App\Models\DetailNilaiMapel::create([
                'evaluasi_id' => $evaluasi->id,
                'mapel_id' => $mapelId,
                'nilai_angka' => $score,
            ]);
        }

        return redirect()->back()->with('success', 'Evaluasi selesai. Hasil: ' . $keputusanAkhir);
    }

    public function siswaIndex()
    {
        $kelas = \App\Models\Kelas::where('user_id', auth()->id())->get();
        $kelasIds = $kelas->pluck('id');
        $siswas = Siswa::whereIn('kelas_id', $kelasIds)->with('kelas')->get();
        return view('guru.siswa.index', compact('siswas', 'kelas'));
    }

    public function siswaStore(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|max:50',
            'nama_lengkap' => 'required|string|max:255',
        ]);

        $kelas = \App\Models\Kelas::where('user_id', auth()->id())->first();
        if (!$kelas) {
            return redirect()->back()->with('error', 'Anda belum dikaitkan dengan kelas mana pun. Hubungi Admin.');
        }

        Siswa::create([
            'user_id' => auth()->id(),
            'kelas_id' => $kelas->id,
            'nis' => $request->nis,
            'nama_lengkap' => $request->nama_lengkap,
        ]);

        return redirect()->route('guru.siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function siswaUpdate(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nis' => 'required|string|max:50',
            'nama_lengkap' => 'required|string|max:255',
        ]);

        $siswa->update([
            'nis' => $request->nis,
            'nama_lengkap' => $request->nama_lengkap,
        ]);

        return redirect()->route('guru.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function siswaDestroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('guru.siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    public function evaluasiIndex(Request $request)
    {
        $mapels = \App\Models\MataPelajaran::all();
        $sortBy = $request->input('sort_by', 'rata_rata');

        $kelas = \App\Models\Kelas::where('user_id', auth()->id())->first();
        $siswas = collect();

        if ($kelas) {
            $siswas = Siswa::where('kelas_id', $kelas->id)
                ->with(['evaluasiPrestasis' => function($q) {
                    $q->latest();
                }])
                ->get();

            $siswas->each(function($s) use ($sortBy) {
                $latest = $s->evaluasiPrestasis->first();
                if (!$latest) {
                    $s->sort_value = -1;
                    $s->avg_score = null;
                    $s->subject_score = null;
                } else {
                    $s->avg_score = $latest->nilai_rata_ujian;
                    if ($sortBy === 'rata_rata') {
                        $s->sort_value = $latest->nilai_rata_ujian;
                    } else {
                        $detail = \App\Models\DetailNilaiMapel::where('evaluasi_id', $latest->id)
                            ->where('mapel_id', $sortBy)
                            ->first();
                        $score = $detail ? $detail->nilai_angka : 0;
                        $s->sort_value = $score;
                        $s->subject_score = $score;
                    }
                }
            });

            // Sort by sort_value descending
            $siswas = $siswas->sortByDesc('sort_value')->values();

            // Assign ranking
            $rank = 1;
            $siswas->each(function($s) use (&$rank) {
                if ($s->sort_value === -1) {
                    $s->ranking = '-';
                } else {
                    $s->ranking = $rank++;
                }
            });
        }

        return view('guru.evaluasi.index', compact('siswas', 'mapels', 'sortBy'));
    }

    public function laporanIndex()
    {
        $kelas = \App\Models\Kelas::where('user_id', auth()->id())->first();
        $evaluasis = collect();

        if ($kelas) {
            $siswaIds = Siswa::where('kelas_id', $kelas->id)->pluck('id');
            // Get latest evaluations for each student, sorted by average score descending
            $evaluasis = EvaluasiPrestasi::whereIn('siswa_id', $siswaIds)
                ->whereIn('id', function($query) {
                    $query->selectRaw('max(id)')
                        ->from('evaluasi_prestasis')
                        ->groupBy('siswa_id');
                })
                ->with(['siswa', 'detailNilaiMapels.mapel'])
                ->orderByDesc('nilai_rata_ujian')
                ->get();
            
            $rank = 1;
            $evaluasis->each(function($ev) use (&$rank) {
                $ev->ranking = $rank++;
            });
        }

        return view('guru.laporan.index', compact('evaluasis'));
    }

    public function eraportPrint(EvaluasiPrestasi $evaluasi)
    {
        $evaluasi->load(['siswa.kelas', 'detailNilaiMapels.mapel', 'user']);
        
        // Ensure this teacher is indeed the owner of the student's class
        if ($evaluasi->siswa?->kelas?->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('guru.laporan.eraport', compact('evaluasi'));
    }

    public function laporanPreview()
    {
        $kelas = \App\Models\Kelas::where('user_id', auth()->id())->first();
        $evaluasis = collect();

        if ($kelas) {
            $siswaIds = Siswa::where('kelas_id', $kelas->id)->pluck('id');
            // Get latest evaluations for each student, sorted by average score descending
            $evaluasis = EvaluasiPrestasi::whereIn('siswa_id', $siswaIds)
                ->whereIn('id', function($query) {
                    $query->selectRaw('max(id)')
                        ->from('evaluasi_prestasis')
                        ->groupBy('siswa_id');
                })
                ->with(['siswa', 'detailNilaiMapels.mapel'])
                ->orderByDesc('nilai_rata_ujian')
                ->get();
            
            $rank = 1;
            $evaluasis->each(function($ev) use (&$rank) {
                $ev->ranking = $rank++;
            });
        }

        return view('guru.laporan.preview', compact('evaluasis', 'kelas'));
    }
}
