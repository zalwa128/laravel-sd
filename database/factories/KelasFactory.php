<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class KelasFactory extends Factory
{
    protected $model = Kelas::class;

    public function definition()
    {
        return [
            'nama_kelas' => $this->faker->sentence(2),
            'deskripsi'  => $this->faker->sentence(5),
            // user_id default pakai user baru, tapi bisa dioverride kalau perlu
            'user_id'    => User::factory()
        ];
    }
}
