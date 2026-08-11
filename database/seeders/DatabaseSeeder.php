<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        $admin = \App\Models\User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
            'role' => 'Admin',
        ]);

        // Guru Kelas
        $guru = \App\Models\User::create([
            'name' => 'Guru Kelas 1',
            'username' => 'guru',
            'email' => 'guru@guru.com',
            'password' => bcrypt('password'),
            'role' => 'Guru Kelas',
        ]);

        // Kelas
        $kelas = \App\Models\Kelas::create([
            'user_id' => $guru->id,
            'nama_kelas' => '1A',
            'tahun_ajaran' => '2023/2024',
            'tingkat_kelas' => 1
        ]);

        // Mata Pelajaran Seed
        $mapels = [
            'Al-Qur\'an Hadits',
            'Aqidah Akhlak',
            'Fiqih',
            'Sejarah Kebudayaan Islam (SKI)',
            'Bahasa Arab',
            'Matematika',
            'Bahasa Indonesia',
            'IPA',
            'IPS'
        ];
        foreach (range(1, 6) as $tingkat) {
            foreach ($mapels as $m) {
                \App\Models\MataPelajaran::create([
                    'user_id' => $admin->id,
                    'nama_mapel' => $m,
                    'tingkat_kelas' => $tingkat
                ]);
            }
        }

        // Siswa
        $siswa = \App\Models\Siswa::create([
            'user_id' => $guru->id,
            'kelas_id' => $kelas->id,
            'nis' => '10001',
            'nama_lengkap' => 'Budi Santoso'
        ]);

        // Parameter Kriteria
        $kriterias = [
            ['nama' => 'Nilai Ujian', 'label' => 'label_nilai', 'params' => [
                ['batas_bawah' => 80, 'batas_atas' => 100, 'val' => 'Tinggi'],
                ['batas_bawah' => 60, 'batas_atas' => 79.9, 'val' => 'Sedang'],
                ['batas_bawah' => 0, 'batas_atas' => 59.9, 'val' => 'Rendah'],
            ]],
            ['nama' => 'Kehadiran', 'label' => 'label_kehadiran', 'params' => [
                ['batas_bawah' => 85, 'batas_atas' => 100, 'val' => 'Baik'],
                ['batas_bawah' => 70, 'batas_atas' => 84.9, 'val' => 'Cukup'],
                ['batas_bawah' => 0, 'batas_atas' => 69.9, 'val' => 'Kurang'],
            ]],
            ['nama' => 'Keaktifan', 'label' => 'label_keaktifan', 'params' => [
                ['batas_bawah' => 80, 'batas_atas' => 100, 'val' => 'Aktif'],
                ['batas_bawah' => 60, 'batas_atas' => 79.9, 'val' => 'Cukup'],
                ['batas_bawah' => 0, 'batas_atas' => 59.9, 'val' => 'Kurang'],
            ]],
            ['nama' => 'Sikap', 'label' => 'label_sikap', 'params' => [
                ['batas_bawah' => 85, 'batas_atas' => 100, 'val' => 'Sangat Baik'],
                ['batas_bawah' => 70, 'batas_atas' => 84.9, 'val' => 'Baik'],
                ['batas_bawah' => 0, 'batas_atas' => 69.9, 'val' => 'Cukup'],
            ]],
        ];

        foreach ($kriterias as $kriteria) {
            foreach ($kriteria['params'] as $p) {
                \App\Models\ParameterKriteria::create([
                    'user_id' => $admin->id,
                    'nama_kriteria' => $kriteria['nama'],
                    'batas_bawah' => $p['batas_bawah'],
                    'batas_atas' => $p['batas_atas'],
                    $kriteria['label'] => $p['val']
                ]);
            }
        }

        // Data Latih (Dataset for C4.5)
        $dataLatihs = [
            ['nama' => 'Ahmad', 'kelas' => '1A', 'nilai_rata_rata' => 'Tinggi', 'kehadiran' => 'Baik', 'keaktifan' => 'Aktif', 'sikap' => 'Sangat Baik', 'keputusan' => 'Berprestasi'],
            ['nama' => 'Budi', 'kelas' => '1A', 'nilai_rata_rata' => 'Tinggi', 'kehadiran' => 'Cukup', 'keaktifan' => 'Aktif', 'sikap' => 'Baik', 'keputusan' => 'Berprestasi'],
            ['nama' => 'Chandra', 'kelas' => '1A', 'nilai_rata_rata' => 'Sedang', 'kehadiran' => 'Baik', 'keaktifan' => 'Aktif', 'sikap' => 'Baik', 'keputusan' => 'Berprestasi'],
            ['nama' => 'Dedi', 'kelas' => '1B', 'nilai_rata_rata' => 'Rendah', 'kehadiran' => 'Kurang', 'keaktifan' => 'Kurang', 'sikap' => 'Cukup', 'keputusan' => 'Tidak Berprestasi'],
            ['nama' => 'Eka', 'kelas' => '1B', 'nilai_rata_rata' => 'Sedang', 'kehadiran' => 'Cukup', 'keaktifan' => 'Cukup', 'sikap' => 'Baik', 'keputusan' => 'Tidak Berprestasi'],
            ['nama' => 'Fahri', 'kelas' => '2A', 'nilai_rata_rata' => 'Tinggi', 'kehadiran' => 'Baik', 'keaktifan' => 'Cukup', 'sikap' => 'Sangat Baik', 'keputusan' => 'Berprestasi'],
            ['nama' => 'Gita', 'kelas' => '2A', 'nilai_rata_rata' => 'Rendah', 'kehadiran' => 'Baik', 'keaktifan' => 'Aktif', 'sikap' => 'Baik', 'keputusan' => 'Tidak Berprestasi'],
            ['nama' => 'Hadi', 'kelas' => '2B', 'nilai_rata_rata' => 'Tinggi', 'kehadiran' => 'Kurang', 'keaktifan' => 'Aktif', 'sikap' => 'Baik', 'keputusan' => 'Tidak Berprestasi'],
            ['nama' => 'Indah', 'kelas' => '2B', 'nilai_rata_rata' => 'Sedang', 'kehadiran' => 'Baik', 'keaktifan' => 'Cukup', 'sikap' => 'Cukup', 'keputusan' => 'Tidak Berprestasi'],
            ['nama' => 'Joko', 'kelas' => '3A', 'nilai_rata_rata' => 'Tinggi', 'kehadiran' => 'Cukup', 'keaktifan' => 'Aktif', 'sikap' => 'Sangat Baik', 'keputusan' => 'Berprestasi'],
            ['nama' => 'Kiki', 'kelas' => '3A', 'nilai_rata_rata' => 'Sedang', 'kehadiran' => 'Baik', 'keaktifan' => 'Aktif', 'sikap' => 'Sangat Baik', 'keputusan' => 'Berprestasi'],
            ['nama' => 'Lani', 'kelas' => '3B', 'nilai_rata_rata' => 'Rendah', 'kehadiran' => 'Cukup', 'keaktifan' => 'Kurang', 'sikap' => 'Baik', 'keputusan' => 'Tidak Berprestasi'],
            ['nama' => 'Maman', 'kelas' => '3B', 'nilai_rata_rata' => 'Sedang', 'kehadiran' => 'Kurang', 'keaktifan' => 'Cukup', 'sikap' => 'Cukup', 'keputusan' => 'Tidak Berprestasi'],
            ['nama' => 'Novi', 'kelas' => '4A', 'nilai_rata_rata' => 'Tinggi', 'kehadiran' => 'Baik', 'keaktifan' => 'Kurang', 'sikap' => 'Baik', 'keputusan' => 'Berprestasi'],
            ['nama' => 'Oki', 'kelas' => '4B', 'nilai_rata_rata' => 'Rendah', 'kehadiran' => 'Kurang', 'keaktifan' => 'Cukup', 'sikap' => 'Baik', 'keputusan' => 'Tidak Berprestasi'],
        ];

        foreach ($dataLatihs as $dl) {
            \App\Models\DataLatih::create([
                'user_id' => $admin->id,
                'nama' => $dl['nama'],
                'kelas' => $dl['kelas'],
                'nilai_rata_rata' => $dl['nilai_rata_rata'],
                'kehadiran' => $dl['kehadiran'],
                'keaktifan' => $dl['keaktifan'],
                'sikap' => $dl['sikap'],
                'keputusan_akhir' => $dl['keputusan'],
            ]);
        }
    }
}
