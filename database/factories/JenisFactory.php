<?php

namespace Database\Factories;

use App\Models\Jenis;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Jenis>
 */
class JenisFactory extends Factory
{
    protected $model = Jenis::class;

    public function definition(): array
    {
        $nama = $this->faker->unique()->randomElement(['Sepatu', 'Pakaian', 'Aksesoris', 'Peralatan', 'Bola', 'Raket', 'Baju', 'Celana', 'Topi', 'Tas']);
        return [
            'nama' => $nama,
            'slug' => Str::slug($nama),
            'ikon' => $this->faker->optional()->randomElement(['fas fa-shoe-prints', 'fas fa-tshirt', 'fas fa-gem', 'fas fa-tools', 'fas fa-futbol', 'fas fa-table-tennis']),
            'deskripsi' => $this->faker->optional()->sentence(),
        ];
    }
}
