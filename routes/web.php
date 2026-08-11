<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\C45EngineController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    $kelas = \App\Models\Kelas::all();
    $classRankings = [];

    foreach ($kelas as $k) {
        $siswas = \App\Models\Siswa::where('kelas_id', $k->id)
            ->with(['evaluasiPrestasis' => function($q) {
                $q->latest();
            }])
            ->get();

        $rankedSiswas = $siswas->map(function($s) {
            $latest = $s->evaluasiPrestasis->first();
            return (object) [
                'siswa' => $s,
                'avg_score' => $latest ? $latest->nilai_rata_ujian : -1,
                'decision' => $latest ? $latest->keputusan_akhir : null
            ];
        })
        ->filter(function($item) {
            return $item->avg_score !== -1;
        })
        ->sortByDesc('avg_score')
        ->values();

        $rank = 1;
        $rankedSiswas = $rankedSiswas->map(function($item) use (&$rank) {
            $item->ranking = $rank++;
            return $item;
        });

        if ($rankedSiswas->count() > 0) {
            $classRankings[] = [
                'nama_kelas' => $k->nama_kelas,
                'tahun_ajaran' => $k->tahun_ajaran,
                'students' => $rankedSiswas
            ];
        }
    }

    // Sort by academic year descending, then by class name ascending
    usort($classRankings, function($a, $b) {
        $yearCmp = strcmp($b['tahun_ajaran'], $a['tahun_ajaran']);
        if ($yearCmp !== 0) return $yearCmp;
        return strcmp($a['nama_kelas'], $b['nama_kelas']);
    });

    $tahunAjarans = array_values(array_unique(array_column($classRankings, 'tahun_ajaran')));

    return view('welcome', compact('classRankings', 'tahunAjarans'));
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'Admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('guru.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    // Admin Routes
    Route::middleware(['role:Admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // Guru CRUD
        Route::get('/guru', [AdminController::class, 'guruIndex'])->name('guru.index');
        Route::get('/guru/create', [AdminController::class, 'guruCreate'])->name('guru.create');
        Route::post('/guru', [AdminController::class, 'guruStore'])->name('guru.store');
        Route::get('/guru/{user}/edit', [AdminController::class, 'guruEdit'])->name('guru.edit');
        Route::put('/guru/{user}', [AdminController::class, 'guruUpdate'])->name('guru.update');
        Route::delete('/guru/{user}', [AdminController::class, 'guruDestroy'])->name('guru.destroy');

        // Kelas CRUD
        Route::get('/kelas', [AdminController::class, 'kelasIndex'])->name('kelas.index');
        Route::post('/kelas', [AdminController::class, 'kelasStore'])->name('kelas.store');
        Route::put('/kelas/{kelas}', [AdminController::class, 'kelasUpdate'])->name('kelas.update');
        Route::delete('/kelas/{kelas}', [AdminController::class, 'kelasDestroy'])->name('kelas.destroy');

        // Mapel CRUD
        Route::get('/mapel', [AdminController::class, 'mapelIndex'])->name('mapel.index');
        Route::post('/mapel', [AdminController::class, 'mapelStore'])->name('mapel.store');
        Route::put('/mapel/{mapel}', [AdminController::class, 'mapelUpdate'])->name('mapel.update');
        Route::delete('/mapel/{mapel}', [AdminController::class, 'mapelDestroy'])->name('mapel.destroy');

        // Kriteria CRUD
        Route::get('/kriteria', [AdminController::class, 'kriteriaIndex'])->name('kriteria.index');
        Route::post('/kriteria', [AdminController::class, 'kriteriaStore'])->name('kriteria.store');
        Route::put('/kriteria/{kriterium}', [AdminController::class, 'kriteriaUpdate'])->name('kriteria.update');
        Route::delete('/kriteria/{kriterium}', [AdminController::class, 'kriteriaDestroy'])->name('kriteria.destroy');

        // Data Latih CRUD
        Route::get('/datalatih', [AdminController::class, 'datalatihIndex'])->name('datalatih.index');
        Route::post('/datalatih', [AdminController::class, 'datalatihStore'])->name('datalatih.store');
        Route::post('/datalatih/import', [AdminController::class, 'datalatihImport'])->name('datalatih.import');
        Route::get('/datalatih/template', [AdminController::class, 'datalatihTemplate'])->name('datalatih.template');
        Route::put('/datalatih/{datalatih}', [AdminController::class, 'datalatihUpdate'])->name('datalatih.update');
        Route::delete('/datalatih/{datalatih}', [AdminController::class, 'datalatihDestroy'])->name('datalatih.destroy');

        // Rule C4.5
        Route::get('/rulec45', [AdminController::class, 'rulec45Index'])->name('rulec45.index');
        Route::post('/c45/generate', [C45EngineController::class, 'generateRules'])->name('c45.generate');
    });

    // Guru Routes
    Route::middleware(['role:Guru Kelas'])->prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', [GuruController::class, 'dashboard'])->name('dashboard');
        
        // Siswa CRUD
        Route::get('/siswa', [GuruController::class, 'siswaIndex'])->name('siswa.index');
        Route::post('/siswa', [GuruController::class, 'siswaStore'])->name('siswa.store');
        Route::put('/siswa/{siswa}', [GuruController::class, 'siswaUpdate'])->name('siswa.update');
        Route::delete('/siswa/{siswa}', [GuruController::class, 'siswaDestroy'])->name('siswa.destroy');

        // Evaluasi & Laporan
        Route::get('/evaluasi', [GuruController::class, 'evaluasiIndex'])->name('evaluasi.index');
        Route::get('/laporan', [GuruController::class, 'laporanIndex'])->name('laporan.index');
        Route::get('/laporan/preview', [GuruController::class, 'laporanPreview'])->name('laporan.preview');
        Route::get('/laporan/eraport/{evaluasi}', [GuruController::class, 'eraportPrint'])->name('laporan.eraport');
        Route::get('/evaluasi/create/{siswa}', [GuruController::class, 'createEvaluasi'])->name('evaluasi.create');
        Route::post('/evaluasi/create/{siswa}', [GuruController::class, 'evaluasi'])->name('evaluasi.store');
    });

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
