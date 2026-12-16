<?php
namespace Database\Factories;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
class StudyProgramFactory extends Factory
{
    protected $model = StudyProgram::class;
    public function definition(): array { return ['kode' => fake()->unique()->bothify('S#-??'), 'nama' => fake()->words(3, true), 'jenjang' => fake()->randomElement(['D3', 'S1', 'S2']), 'fakultas' => 'Fakultas '.fake()->words(2, true), 'akreditasi' => fake()->randomElement(['Unggul', 'A', 'Baik Sekali']), 'deskripsi' => fake()->paragraph(), 'icon' => 'school', 'urutan' => fake()->numberBetween(1, 20)]; }
}
