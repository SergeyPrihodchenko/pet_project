<?php
// database/seeders/UserProfileSeeder.php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Owner;
use App\Models\Developer;
use Illuminate\Database\Seeder;

class UserProfileSeeder extends Seeder
{
    public function run()
    {
        // Создаем тестового рекламодателя
        $ownerUser = User::create([
            'name' => 'Тестовый Рекламодатель',
            'email' => 'owner@example.com',
            'password' => bcrypt('password'),
            'state' => 'owner'
        ]);
        
        Owner::create([
            'user_id' => $ownerUser->id,
            'name' => $ownerUser->name,
            'email' => $ownerUser->email,
            'phone' => '+7 (999) 123-45-67'
        ]);
        
        // Создаем тестового веб-мастера
        $developerUser = User::create([
            'name' => 'Тестовый Веб-мастер',
            'email' => 'developer@example.com',
            'password' => bcrypt('password'),
            'state' => 'developer'
        ]);
        
        Developer::create([
            'user_id' => $developerUser->id,
            'name' => $developerUser->name,
            'email' => $developerUser->email,
            'phone' => '+7 (999) 765-43-21'
        ]);
        
        // Создаем тестового администратора
        User::create([
            'name' => 'Администратор',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'state' => 'admin'
        ]);
    }
}