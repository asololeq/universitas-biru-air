<?php
namespace Database\Factories;
use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;
class FacilityFactory extends Factory
{
    protected $model = Facility::class;
    public function definition(): array { return ['nama' => fake()->words(4, true), 'kategori' => fake()->words(2, true), 'lokasi' => 'Gedung '.fake()->randomLetter(), 'kapasitas' => fake()->numberBetween(50, 1500).' Pengunjung', 'deskripsi' => fake()->paragraph(), 'icon' => 'business', 'urutan' => fake()->numberBetween(1, 20)]; }
}
