<?php
namespace Database\Factories;
use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;
class HeroSlideFactory extends Factory
{
    protected $model = HeroSlide::class;
    public function definition(): array { return ['badge' => fake()->sentence(3), 'title' => fake()->sentence(8), 'subtitle' => fake()->paragraph(), 'cta_label' => 'Selengkapnya', 'cta_url' => '/', 'secondary_label' => 'Profil', 'secondary_url' => '/profil', 'accent_icon' => 'school', 'gradient' => 'from-[#0F2A52] to-[#006591]', 'urutan' => fake()->numberBetween(1, 10), 'is_published' => true]; }
}
