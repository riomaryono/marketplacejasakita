<?php
use App\Models\User;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // User Freelancer (AMAN)
        $user = User::firstOrCreate(
            ['email' => 'budi@example.com'],
            [
                'name' => 'Budi Freelancer',
                'password' => bcrypt('password'),
                'role' => 'freelancer',
            ]
        );

        // Categories (AMAN)
        $desain = Category::firstOrCreate(
            ['name' => 'Desain Grafis'],
            ['icon' => 'fa-solid fa-pen-nib']
        );

        $web = Category::firstOrCreate(
            ['name' => 'Web Developer'],
            ['icon' => 'fa-solid fa-code']
        );

        // Service (AMAN)
        Service::firstOrCreate(
            [
                'title' => 'Jasa Desain Logo Profesional',
                'user_id' => $user->id,
            ],
            [
                'category_id' => $desain->id,
                'description' => 'Saya akan membuatkan logo modern untuk bisnis Anda.',
                'price' => 500000,
                'image' => null,
            ]
        );
    }
}
