<?php
namespace Database\Factories;
use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;
class SiteLinkFactory extends Factory
{
    protected $model = SiteLink::class;
    public function definition(): array { return ['label' => fake()->words(3, true), 'url' => fake()->url(), 'kategori' => 'Sistem Informasi', 'urutan' => fake()->numberBetween(1, 20)]; }
}
