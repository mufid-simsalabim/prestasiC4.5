<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\ParameterKriteria;
use App\Models\DataLatih;
use App\Models\RuleC45;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalSiswa = Siswa::count();
        $totalKelas = Kelas::count();
        $totalGuru = User::where('role', 'Guru Kelas')->count();
        $totalRules = RuleC45::count();

        return view('admin.dashboard', compact('totalSiswa', 'totalKelas', 'totalGuru', 'totalRules'));
    }

    // GURU CRUD
    public function guruIndex()
    {
        $gurus = User::where('role', 'Guru Kelas')->get();
        return view('admin.guru.index', compact('gurus'));
    }

    public function guruCreate()
    {
        return view('admin.guru.create');
    }

    public function guruStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'Guru Kelas',
        ]);

        return redirect()->route('admin.guru.index')->with('success', 'Guru kelas berhasil ditambahkan.');
    }

    public function guruEdit(User $user)
    {
        return view('admin.guru.edit', compact('user'));
    }

    public function guruUpdate(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.guru.index')->with('success', 'Guru kelas berhasil diperbarui.');
    }

    public function guruDestroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.guru.index')->with('success', 'Guru kelas berhasil dihapus.');
    }

    // KELAS CRUD
    public function kelasIndex()
    {
        $kelas = Kelas::with('guru')->get();
        $gurus = User::where('role', 'Guru Kelas')->get();
        return view('admin.kelas.index', compact('kelas', 'gurus'));
    }

    public function kelasStore(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'tahun_ajaran' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'tingkat_kelas' => 'required|integer|min:1|max:6',
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'tahun_ajaran' => $request->tahun_ajaran,
            'user_id' => $request->user_id,
            'tingkat_kelas' => $request->tingkat_kelas,
        ]);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function kelasUpdate(Request $request, Kelas $kelas)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'tahun_ajaran' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
            'tingkat_kelas' => 'required|integer|min:1|max:6',
        ]);

        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
            'tahun_ajaran' => $request->tahun_ajaran,
            'user_id' => $request->user_id,
            'tingkat_kelas' => $request->tingkat_kelas,
        ]);

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function kelasDestroy(Kelas $kelas)
    {
        $kelas->delete();
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }

    // MAPEL CRUD
    public function mapelIndex(Request $request)
    {
        $selectedTingkat = $request->input('tingkat_kelas');
        $query = MataPelajaran::query();
        if ($selectedTingkat) {
            $query->where('tingkat_kelas', $selectedTingkat);
        }
        $mapels = $query->get();
        return view('admin.mapel.index', compact('mapels', 'selectedTingkat'));
    }

    public function mapelStore(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'tingkat_kelas' => 'required|integer|min:1|max:6',
        ]);

        MataPelajaran::create([
            'nama_mapel' => $request->nama_mapel,
            'tingkat_kelas' => $request->tingkat_kelas,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function mapelUpdate(Request $request, $id)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'tingkat_kelas' => 'required|integer|min:1|max:6',
        ]);

        $mapel = MataPelajaran::findOrFail($id);
        $mapel->update([
            'nama_mapel' => $request->nama_mapel,
            'tingkat_kelas' => $request->tingkat_kelas,
        ]);

        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function mapelDestroy($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $mapel->delete();
        return redirect()->route('admin.mapel.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }

    // KRITERIA CRUD
    public function kriteriaIndex()
    {
        $kriterias = ParameterKriteria::all();
        return view('admin.kriteria.index', compact('kriterias'));
    }

    public function kriteriaStore(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required|string',
            'batas_bawah' => 'required|numeric',
            'batas_atas' => 'required|numeric',
            'label' => 'required|string',
        ]);

        $column = '';
        switch ($request->nama_kriteria) {
            case 'Nilai Ujian': $column = 'label_nilai'; break;
            case 'Kehadiran': $column = 'label_kehadiran'; break;
            case 'Keaktifan': $column = 'label_keaktifan'; break;
            case 'Sikap': $column = 'label_sikap'; break;
        }

        ParameterKriteria::create([
            'user_id' => auth()->id(),
            'nama_kriteria' => $request->nama_kriteria,
            'batas_bawah' => $request->batas_bawah,
            'batas_atas' => $request->batas_atas,
            $column => $request->label
        ]);

        return redirect()->route('admin.kriteria.index')->with('success', 'Parameter kriteria berhasil ditambahkan.');
    }

    public function kriteriaUpdate(Request $request, ParameterKriteria $kriterium)
    {
        $request->validate([
            'nama_kriteria' => 'required|string',
            'batas_bawah' => 'required|numeric',
            'batas_atas' => 'required|numeric',
            'label' => 'required|string',
        ]);

        $column = '';
        switch ($request->nama_kriteria) {
            case 'Nilai Ujian': $column = 'label_nilai'; break;
            case 'Kehadiran': $column = 'label_kehadiran'; break;
            case 'Keaktifan': $column = 'label_keaktifan'; break;
            case 'Sikap': $column = 'label_sikap'; break;
        }

        $kriterium->update([
            'nama_kriteria' => $request->nama_kriteria,
            'batas_bawah' => $request->batas_bawah,
            'batas_atas' => $request->batas_atas,
            'label_nilai' => null,
            'label_kehadiran' => null,
            'label_keaktifan' => null,
            'label_sikap' => null,
            $column => $request->label
        ]);

        return redirect()->route('admin.kriteria.index')->with('success', 'Parameter kriteria berhasil diperbarui.');
    }

    public function kriteriaDestroy(ParameterKriteria $kriterium)
    {
        $kriterium->delete();
        return redirect()->route('admin.kriteria.index')->with('success', 'Parameter kriteria berhasil dihapus.');
    }

    // DATA LATIH CRUD
    public function datalatihIndex()
    {
        $datalatih = DataLatih::all();
        return view('admin.datalatih.index', compact('datalatih'));
    }

    public function datalatihStore(Request $request)
    {
        $request->validate([
            'nilai_rata_rata' => 'required|string',
            'kehadiran' => 'required|string',
            'keaktifan' => 'required|string',
            'sikap' => 'required|string',
            'keputusan_akhir' => 'required|string',
        ]);

        DataLatih::create([
            'user_id' => auth()->id(),
            'nilai_rata_rata' => $request->nilai_rata_rata,
            'kehadiran' => $request->kehadiran,
            'keaktifan' => $request->keaktifan,
            'sikap' => $request->sikap,
            'keputusan_akhir' => $request->keputusan_akhir,
        ]);

        return redirect()->route('admin.datalatih.index')->with('success', 'Data latih berhasil ditambahkan.');
    }

    public function datalatihUpdate(Request $request, DataLatih $datalatih)
    {
        $request->validate([
            'nilai_rata_rata' => 'required|string',
            'kehadiran' => 'required|string',
            'keaktifan' => 'required|string',
            'sikap' => 'required|string',
            'keputusan_akhir' => 'required|string',
        ]);

        $datalatih->update([
            'nilai_rata_rata' => $request->nilai_rata_rata,
            'kehadiran' => $request->kehadiran,
            'keaktifan' => $request->keaktifan,
            'sikap' => $request->sikap,
            'keputusan_akhir' => $request->keputusan_akhir,
        ]);

        return redirect()->route('admin.datalatih.index')->with('success', 'Data latih berhasil diperbarui.');
    }

    public function datalatihDestroy(DataLatih $datalatih)
    {
        $datalatih->delete();
        return redirect()->route('admin.datalatih.index')->with('success', 'Data latih berhasil dihapus.');
    }

    public function datalatihTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_data_latih.csv"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            // Write headers
            fputcsv($file, ['nama', 'kelas', 'nilai_rata_rata', 'kehadiran', 'keaktifan', 'sikap', 'keputusan_akhir'], ';');
            // Write sample rows
            fputcsv($file, ['Ahmad', '1A', 'Tinggi', 'Baik', 'Aktif', 'Sangat Baik', 'Berprestasi'], ';');
            fputcsv($file, ['Bambang', '1B', 'Sedang', 'Cukup', 'Cukup', 'Baik', 'Tidak Berprestasi'], ';');
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function datalatihImport(Request $request)
    {
        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt,xlsx,xls',
        ]);

        $file = $request->file('file_csv');
        $filePath = $file->getRealPath();
        $extension = strtolower($file->getClientOriginalExtension());

        $required = ['nama', 'kelas', 'nilai_rata_rata', 'kehadiran', 'keaktifan', 'sikap', 'keputusan_akhir'];

        if ($extension === 'xlsx' || $extension === 'xls') {
            try {
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
                $worksheet = $spreadsheet->getActiveSheet();
                $rows = $worksheet->toArray(null, true, true, true);

                if (empty($rows)) {
                    return redirect()->back()->with('error', 'File Excel kosong.');
                }

                // First row is the header
                $firstRow = array_shift($rows);
                $header = array_map(function($val) {
                    return strtolower(trim(str_replace('"', '', $val)));
                }, $firstRow);

                $header = array_values($header);

                // Validate headers
                foreach ($required as $req) {
                    if (!in_array($req, $header)) {
                        return redirect()->back()->with('error', 'Format header file Excel tidak sesuai. Kolom wajib: nama, kelas, nilai_rata_rata, kehadiran, keaktifan, sikap, keputusan_akhir.');
                    }
                }

                // Hapus data latih sebelumnya sebelum mengimpor data baru
                DataLatih::query()->delete();

                $successCount = 0;
                foreach ($rows as $row) {
                    $rowValues = array_values($row);
                    if (count($rowValues) < count($header)) continue;

                    $data = array_combine($header, array_slice($rowValues, 0, count($header)));

                    $nama = isset($data['nama']) ? trim($data['nama']) : null;
                    $kelas = isset($data['kelas']) ? trim($data['kelas']) : null;
                    $nilai_rata_rata = isset($data['nilai_rata_rata']) ? trim($data['nilai_rata_rata']) : null;
                    $kehadiran = isset($data['kehadiran']) ? trim($data['kehadiran']) : null;
                    $keaktifan = isset($data['keaktifan']) ? trim($data['keaktifan']) : null;
                    $sikap = isset($data['sikap']) ? trim($data['sikap']) : null;
                    $keputusan_akhir = isset($data['keputusan_akhir']) ? trim($data['keputusan_akhir']) : null;

                    if (empty($nama) || empty($kelas) || empty($nilai_rata_rata) || empty($kehadiran) || empty($keaktifan) || empty($sikap) || empty($keputusan_akhir)) {
                        continue;
                    }

                    DataLatih::create([
                        'user_id' => auth()->id(),
                        'nama' => $nama,
                        'kelas' => $kelas,
                        'nilai_rata_rata' => $nilai_rata_rata,
                        'kehadiran' => $kehadiran,
                        'keaktifan' => $keaktifan,
                        'sikap' => $sikap,
                        'keputusan_akhir' => $keputusan_akhir,
                    ]);
                    $successCount++;
                }

                return redirect()->route('admin.datalatih.index')->with('success', $successCount . ' data latih berhasil diimpor dari Excel.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Gagal memproses file Excel: ' . $e->getMessage());
            }
        } else {
            // Parse CSV / TXT
            $handle = fopen($filePath, 'r');
            if ($handle === false) {
                return redirect()->back()->with('error', 'Gagal membuka file.');
            }

            // Read header
            $header = fgetcsv($handle, 1000, ';');
            $delimiter = ';';
            if (count($header) <= 1) {
                rewind($handle);
                $header = fgetcsv($handle, 1000, ',');
                $delimiter = ',';
            }
            if (count($header) <= 1) {
                rewind($handle);
                $header = fgetcsv($handle, 1000, "\t");
                $delimiter = "\t";
            }

            // Clean header values from quotes or BOM
            $header = array_map(function($h) {
                $h = preg_replace('/[\x{00EF}\x{00BB}\x{00BF}\x{FEFF}]/u', '', $h);
                return strtolower(trim(str_replace('"', '', $h)));
            }, $header);

            // Validate headers
            foreach ($required as $req) {
                if (!in_array($req, $header)) {
                    fclose($handle);
                    return redirect()->back()->with('error', 'Format header file CSV tidak sesuai. Kolom wajib: nama, kelas, nilai_rata_rata, kehadiran, keaktifan, sikap, keputusan_akhir. (Pemisah harus koma atau titik koma)');
                }
            }

            // Hapus data latih sebelumnya sebelum mengimpor data baru
            DataLatih::query()->delete();

            $successCount = 0;
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== false) {
                if (count($row) < count($header)) continue;

                $data = array_combine($header, $row);

                $nama = trim($data['nama']);
                $kelas = trim($data['kelas']);
                $nilai_rata_rata = trim($data['nilai_rata_rata']);
                $kehadiran = trim($data['kehadiran']);
                $keaktifan = trim($data['keaktifan']);
                $sikap = trim($data['sikap']);
                $keputusan_akhir = trim($data['keputusan_akhir']);

                if (empty($nama) || empty($kelas) || empty($nilai_rata_rata) || empty($kehadiran) || empty($keaktifan) || empty($sikap) || empty($keputusan_akhir)) {
                    continue;
                }

                DataLatih::create([
                    'user_id' => auth()->id(),
                    'nama' => $nama,
                    'kelas' => $kelas,
                    'nilai_rata_rata' => $nilai_rata_rata,
                    'kehadiran' => $kehadiran,
                    'keaktifan' => $keaktifan,
                    'sikap' => $sikap,
                    'keputusan_akhir' => $keputusan_akhir,
                ]);
                $successCount++;
            }

            fclose($handle);

            return redirect()->route('admin.datalatih.index')->with('success', $successCount . ' data latih berhasil diimpor dari CSV.');
        }
    }

    // RULE C4.5 LIST
    public function rulec45Index()
    {
        $rules = RuleC45::all();
        return view('admin.rulec45.index', compact('rules'));
    }
}
