<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class KelasApiTest extends TestCase
{
 use RefreshDatabase; 

#[Test]
public function api_bisa_mendapatkan_daftar_kelas()
{
    Kelas::factory()->count(3)->create();

    $this->getJson('/api/kelas')
        ->assertStatus(200)
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'nama_kelas', 'deskripsi']
            ]
        ]);
}

#[test]
public function api_bisa_menambahkan_kelas()
{
    $user = User::factory()->create();
    $data = [
        'nama_kelas' => 'Kelas API',
        'deskripsi'  => 'Deskripsi API',
        'user_id'    => $user->id
    ];

    $this->actingAs($user, 'api')->postJson('/api/kelas', $data)
         ->assertStatus(201)
         ->assertJsonFragment(['nama_kelas' => 'Kelas API']);
}

#[test]
public function api_bisa_melihat_detail_kelas()
{
    $user  = User::factory()->create();
    $kelas = Kelas::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user, 'api')->getJson("/api/kelas/{$kelas->id}")
         ->assertStatus(200)
         ->assertJsonFragment(['user_id' => $kelas->user_id]);
}

#[test]
public function api_bisa_update_kelas()
{
    $user  = User::factory()->create();
    $kelas = Kelas::factory()->create(['user_id' => $user->id]);

    $update = ['nama_kelas' => 'Updated API', 'deskripsi' => 'desc'];

    $this->actingAs($user, 'api')->putJson("/api/kelas/{$kelas->id}", $update)
         ->assertStatus(200)
         ->assertJsonFragment(['nama_kelas' => 'Updated API']);

    $this->assertDatabaseHas('kelas', array_merge($update, ['id' => $kelas->id]));
}

#[test]
public function api_bisa_hapus_kelas()
{
    $user  = User::factory()->create();
    $kelas = Kelas::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user, 'api')->deleteJson("/api/kelas/{$kelas->id}")
         ->assertStatus(200);

    $this->assertDatabaseMissing('kelas', ['id' => $kelas->id]);
}
}
