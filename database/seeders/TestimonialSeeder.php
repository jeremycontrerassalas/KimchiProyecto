<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            ['client_name' => 'Andrea López', 'comment' => 'El ramen tiene un sabor increíble y el pedido llegó rápido.', 'rating' => 5],
            ['client_name' => 'Carlos Núñez', 'comment' => 'Los corndogs son adictivos. Excelente atención por WhatsApp.', 'rating' => 5],
            ['client_name' => 'María Torres', 'comment' => 'La presentación y el sabor están muy bien pensados.', 'rating' => 4],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate(['client_name' => $testimonial['client_name']], $testimonial);
        }
    }
}
