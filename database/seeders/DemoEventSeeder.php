<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoEventSeeder extends Seeder
{
    public function run(): void
    {
        $organizer = User::where('email', 'organizador@passaporte.io')->first();

        if (! $organizer) {
            return;
        }

        $events = [
            [
                'title' => 'Workshop Laravel Avançado',
                'description' => 'Aprenda persistência relacional, segurança de perfil e validação de negócio em aplicações web modernas com Laravel.',
                'category' => 'Tecnologia',
                'location' => 'Auditório IFSP — São Paulo',
                'days' => 14,
                'capacity' => 50,
            ],
            [
                'title' => 'Festival de Música Indie',
                'description' => 'Uma noite especial com bandas independentes de todo o Brasil. Ingressos limitados!',
                'category' => 'Música',
                'location' => 'Centro Cultural — Rio de Janeiro',
                'days' => 21,
                'capacity' => 200,
            ],
            [
                'title' => 'Summit de Startups 2026',
                'description' => 'Networking, palestras e pitch sessions para empreendedores e investidores.',
                'category' => 'Negócios',
                'location' => 'Convention Center — Belo Horizonte',
                'days' => 30,
                'capacity' => 100,
            ],
        ];

        foreach ($events as $data) {
            $category = Category::where('name', $data['category'])->first();

            Event::firstOrCreate(
                ['title' => $data['title']],
                [
                    'user_id' => $organizer->id,
                    'category_id' => $category->id,
                    'description' => $data['description'],
                    'date_time' => now()->addDays($data['days']),
                    'location' => $data['location'],
                    'capacity' => $data['capacity'],
                    'banner_path' => null,
                ]
            );
        }
    }
}
