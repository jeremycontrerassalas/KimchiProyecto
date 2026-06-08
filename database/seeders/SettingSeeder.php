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
            'whatsapp' => '+56963057974',
            'address' => 'Av la montaña 2528, local 16, Valle grande.',
            'email' => 'hola@kimchifoods.com',
            'facebook' => 'https://facebook.com/kimchifoods',
            'instagram' => 'https://instagram.com/kimchifoods',
            'opening_hours' => 'De Lunes a Domingo desde las 9:30-22:30.',
        ]);
    }
}
