<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\DataLatih;
use App\Models\RuleC45;
use App\Http\Controllers\C45EngineController;
use App\Http\Controllers\AdminController;

class C45EngineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Route::has('rulec45.index')) {
            Route::get('/rulec45-test-alias', [AdminController::class, 'rulec45Index'])
                ->name('rulec45.index');
        }
    }

    private function actingAsAdmin()
    {
        $admin = User::factory()->create([
            'username' => 'admin_test_' . uniqid(),
            'role' => 'Admin'
        ]);

        return $this->actingAs($admin);
    }

    public function test_generate_rules_gagal_jika_data_kosong()
    {
        $url = action([C45EngineController::class, 'generateRules']);

        $response = $this->actingAsAdmin()
                         ->from($url)
                         ->post($url);

        $response->assertSessionHas('error');
        $this->assertDatabaseCount('rule_c45_s', 0);
    }

    public function test_generate_rules_berhasil_menyimpan_ke_database()
    {
        $admin = $this->actingAsAdmin();

        DataLatih::create([
            'user_id' => $admin->id ?? 1,
            'nama' => 'Siswa Test A',
            'kelas' => '1A',
            'nilai_rata_rata' => 'Tinggi',
            'kehadiran' => 'Baik',
            'keaktifan' => 'Aktif',
            'sikap' => 'Sangat Baik',
            'keputusan_akhir' => 'BERPRESTASI'
        ]);

        $url = action([C45EngineController::class, 'generateRules']);

        $response = $admin
                         ->from($url)
                         ->post($url);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('rule_c45_s', [
            'keputusan' => 'BERPRESTASI'
        ]);
    }

    public function test_gain_ratio_mencegah_zero_division()
    {
        $admin = $this->actingAsAdmin();

        for ($i = 0; $i < 5; $i++) {
            DataLatih::create([
                'user_id' => $admin->id ?? 1,
                'nama' => 'Siswa Homogen ' . $i,
                'kelas' => '1A',
                'nilai_rata_rata' => 'Tinggi',
                'kehadiran' => 'Baik',
                'keaktifan' => 'Aktif',
                'sikap' => 'Sangat Baik',
                'keputusan_akhir' => 'BERPRESTASI'
            ]);
        }

        $url = action([C45EngineController::class, 'generateRules']);

        $response = $admin
                         ->from($url)
                         ->post($url);

        $response->assertSessionHas('success');
    }
}