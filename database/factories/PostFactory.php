<?php
namespace Database\Factories;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
class PostFactory extends Factory
{
    protected $model = Post::class;
    public function definition(): array
    {
        $title = fake()->sentence(6);
        return ['user_id' => User::factory(), 'judul' => $title, 'slug' => fake()->unique()->slug(), 'kategori' => fake()->randomElement(['Berita', 'Pengumuman']), 'ringkasan' => fake()->paragraph(), 'konten' => fake()->paragraphs(3, true), 'thumbnail' => null, 'is_published' => true, 'published_at' => now()];
    }
}
