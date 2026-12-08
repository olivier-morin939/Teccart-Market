<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Categorie;
use App\Models\Listing;
use App\Models\Role;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('Ce seeder est réservé à la démonstration.');
        }

        $articles = [
            ['Ordinateur portable Dell', 'Informatique', 'Très bon état', 350, 'dell-pc.png', 'Portable pour les cours, avec son chargeur.'],
            ['Calculatrice TI-84 Plus CE', 'Accessoires scolaires', 'Bon état', 35, 'calculatrice-TI84.png', 'Calculatrice graphique avec son étui.'],
            ['Manuel PHP et Laravel', 'Manuels', 'Comme neuf', 20, 'php-laravel.png', 'Manuel de programmation avec exercices pratiques.'],
            ['Casque Bluetooth JBL', 'Électronique', 'Très bon état', 45, 'casque-jbl.png', 'Casque sans fil, pratique pour étudier.'],
            ['Souris Logitech', 'Accessoires', 'Bon état', 18, 'logitech-mouse.png', 'Souris sans fil avec son récepteur USB.'],
            ['Écran 24 pouces', 'Informatique', 'Très bon état', 90, 'monitor-24.png', 'Écran avec son câble d’alimentation.'],
        ];

        foreach ($articles as $article) {
            $path = 'listings/' . $article[4];
            if (!Storage::disk('public')->exists($path)) {
                throw new \RuntimeException('Image de démonstration manquante : ' . $path);
            }
        }

        $studentRole = Role::firstOrCreate(['name' => 'user']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $password = Hash::make('TeccartDemo2026!');

        $students = [
            User::firstOrCreate(['email' => 'camille@teccart.example'], [
                'fname' => 'Camille', 'lname' => 'Roy', 'role_id' => $studentRole->id, 'password' => $password,
            ]),
            User::firstOrCreate(['email' => 'malik@teccart.example'], [
                'fname' => 'Malik', 'lname' => 'Tremblay', 'role_id' => $studentRole->id, 'password' => $password,
            ]),
        ];
        User::firstOrCreate(['email' => 'admin@teccart.example'], [
            'fname' => 'Alex', 'lname' => 'Admin', 'role_id' => $adminRole->id, 'password' => $password,
        ]);

        foreach ($articles as $index => [$title, $categoryName, $condition, $price, $image, $description]) {
            $student = $students[$index % count($students)];
            $category = Categorie::firstOrCreate(['name' => $categoryName]);
            $state = State::firstOrCreate(['condition' => $condition]);

            $article = Article::firstOrCreate([
                'user_id' => $student->id,
                'image_path' => 'listings/' . $image,
            ], [
                'title' => $title,
                'description' => $description,
                'price' => $price,
                'buyed_at' => '2026-09-01 12:00:00',
                'category_id' => $category->id,
                'state_id' => $state->id,
            ]);

            Listing::firstOrCreate(['article_id' => $article->id, 'seller_id' => $student->id], [
                'sellReason' => 'Je n’en ai plus besoin pour mes cours.',
            ]);
        }
    }
}
