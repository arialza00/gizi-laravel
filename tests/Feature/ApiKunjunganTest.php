<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Kunjungan;
use App\Models\Balita;
use App\Models\Kader;

class ApiKunjunganTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_kunjungan()
    {
        $data = [
            'tgl_kunjungan' => now()->toDateString(),
            'id_balita' => 1,
            'id_kader' => 1,
            'berat_badan' => 12.5,
            'tinggi_badan' => 90,
        ];
        $bmi = round($data['berat_badan'] / (($data['tinggi_badan'] / 100) ** 2), 2);
        $data['bmi'] = $bmi;
        
        if ($bmi < 18.5) {
            $data['status_gizi'] = 'Kurus';
        } elseif ($bmi >= 18.5 && $bmi < 25) {
            $data['status_gizi'] = 'Normal';
        } elseif ($bmi >= 25 && $bmi < 30) {
            $data['status_gizi'] = 'Gemuk';
        } else {
            $data['status_gizi'] = 'Obesitas';
        }

        $response = $this->postJson('/api/kunjungan', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment(['berat_badan' => 12.5]);

        $this->assertDatabaseHas('kunjungans', $data);
    }
}
