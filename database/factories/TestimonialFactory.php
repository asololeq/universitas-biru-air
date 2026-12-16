<?php
namespace Database\Factories;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;
class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;
    public function definition(): array { $name = fake()->name(); return ['inisial' => strtoupper(substr($name, 0, 2)), 'nama' => $name, 'peran' => fake()->jobTitle(), 'kutipan' => fake()->paragraph(), 'urutan' => fake()->numberBetween(1, 20), 'is_published' => true]; }
}
