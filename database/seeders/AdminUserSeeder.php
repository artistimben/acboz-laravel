<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin kullanıcısı oluştur
        User::create([
            'name' => 'Admin',
            'email' => 'admin@boztech.com',
            'password' => Hash::make('admin123'), // Şifre: admin123
            'is_admin' => true,
        ]);

        echo "Admin kullanıcısı oluşturuldu:\n";
        echo "E-posta: admin@boztech.com\n";
        echo "Şifre: admin123\n";
    }
}
