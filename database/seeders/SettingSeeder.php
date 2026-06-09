<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::query()->updateOrCreate(['id' => 1], [
            'company_name' => 'Kimchi Foods',
            'logo' => 'assets/images/logo.svg',
            'whatsapp' => '+51999999999',
            'address' => 'Av. Principal 123, Lima',
            'email' => 'hola@kimchifoods.com',
            'facebook' => 'https://facebook.com/kimchifoods',
            'instagram' => 'https://instagram.com/kimchifoods',
            'opening_hours' => 'Lunes a Domingo: 11:00 - 22:00',
        ]);
    }
}
