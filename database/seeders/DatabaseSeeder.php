<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        \App\Models\User::create([
            'name' => 'Admin Aremania',
            'email' => 'admin@aremania.com',
            'password' => bcrypt('password123'),
        ]);

        // Site settings default
        $settings = [
            ['key' => 'site_name', 'value' => 'Aremania Reklame'],
            ['key' => 'tagline', 'value' => 'Solusi Printing, Branding & Reklame Profesional'],
            ['key' => 'whatsapp_number', 'value' => '6281234567890'],
            ['key' => 'email', 'value' => 'info@aremania.com'],
            ['key' => 'address', 'value' => 'Malang, Jawa Timur'],
            ['key' => 'instagram', 'value' => ''],
            ['key' => 'facebook', 'value' => ''],
        ];

        foreach ($settings as $setting) {
            \App\Models\SiteSetting::create($setting);
        }
    }
}