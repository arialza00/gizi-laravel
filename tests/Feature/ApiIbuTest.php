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
    public function it_can_create_ibu()
    {
        $data = [
            'nama_ibu' => 'Kader A',
            'no_hp' => '08123456789'
        ];

        $response = $this->postJson('/api/ibu', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment(['nama_ibu' => 'Ibu A']);

        $this->assertDatabaseHas('ibus', $data);
    }
}
