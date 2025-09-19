<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Balita;

class BalitaApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_get_all_balita()
    {
        Balita::factory()->count(3)->create();

        $response = $this->getJson('/api/balita');

        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }

    /** @test */
    public function it_can_create_a_balita()
    {
        $data = [
            'nama_balita' => 'Ani',
            'tgl_lahir' => '2020-05-01',
            'jenis_kelamin' => 'Perempuan'
        ];

        $response = $this->postJson('/api/balita', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment(['nama_balita' => 'Ani']);

        $this->assertDatabaseHas('balitas', ['nama_balita' => 'Ani']);
    }
}
