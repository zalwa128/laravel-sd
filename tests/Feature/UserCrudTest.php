<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;


class UserCrudTest extends TestCase
{
     use RefreshDatabase; 

    #[test]
    public function api_bisa_mendapatkan_daftar_user()
{
    User::factory()->count(3)->create();

    $response = $this->getJson('/api/users');
    // $response->dump(); // bisa diaktifkan untuk debug

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'data' => [
            'data' => [
                '*' => ['id', 'name', 'email'] // hapus created_at dan updated_at
            ],
            'pagination' => [
                'total', 'per_page', 'current_page', 'last_page', 'from', 'to'
            ]
        ]
    ]);
}

    #[test]
    public function api_bisa_menambahkan_user()
    {
        $data = [
            'name' => 'User Test',
            'email' => 'usertest@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $this->postJson('/api/users', $data)
            ->assertStatus(201)
            ->assertJson([
                'status' => true,
                'message' => 'User berhasil ditambahkan',
                'data' => [
                    'name' => 'User Test',
                    'email' => 'usertest@example.com',
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'usertest@example.com',
        ]);
    }

    #[test]
    public function api_bisa_melihat_detail_user()
    {
        $user = User::factory()->create();

        $this->getJson("/api/users/{$user->id}")
            ->assertStatus(200)
            ->assertJson([
                'status' => true,
                'message' => 'Data user ditemukan',
                'data' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'name' => $user->name,
                ],
            ]);
    }

    #[test]
    public function api_bisa_update_user()
{
    $user = User::factory()->create();

    $data = [
        'name' => 'User Updated',
        'email' => $user->email, // wajib kirim email juga
    ];

    $this->putJson("/api/users/{$user->id}", $data)
        ->assertStatus(200)
        ->assertJson([
            'status' => true,
            'message' => 'User berhasil diperbarui',
            'data' => [
                'name' => 'User Updated',
            ],
        ]);

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'User Updated',
    ]);
}

    #[test]
public function api_bisa_hapus_user()
{
    $user = User::factory()->create();

    $this->deleteJson("/api/users/{$user->id}")
        ->assertStatus(200)
        ->assertJson([
            'status' => true,
            'message' => 'User berhasil dihapus',
        ]);

    $this->assertDatabaseMissing('users', [
        'id' => $user->id,
    ]);
}
}