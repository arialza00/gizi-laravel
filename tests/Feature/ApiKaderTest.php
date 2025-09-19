<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Kader;

class ApiKaderTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_kader()
    {
        $data = [
            'nama_kader' => 'Kader A',
            'no_hp' => '08123456789'
        ];

        $response = $this->postJson('/api/kader', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment(['nama_kader' => 'Kader A']);

        $this->assertDatabaseHas('kaders', $data);
    }

    /** @test */
    public function it_can_list_kaders()
    {
        Kader::factory()->count(3)->create();

        $response = $this->getJson('/api/kader');

        $response->assertStatus(200)
                 ->assertJsonCount(3);
    }
}
