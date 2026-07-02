<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'name' => 'Thumbnail YouTube',
                'description' => 'Desain thumbnail YouTube yang menarik perhatian (clickbait positif).',
                'price' => 50000,
            ],
            [
                'name' => 'Logo Design',
                'description' => 'Desain logo profesional untuk bisnis atau personal branding Anda.',
                'price' => 250000,
            ],
            [
                'name' => 'Poster Design',
                'description' => 'Desain poster untuk acara, promosi, atau kampanye sosial media.',
                'price' => 150000,
            ],
            [
                'name' => 'Banner Design',
                'description' => 'Banner untuk website, marketplace, atau keperluan cetak.',
                'price' => 100000,
            ],
            [
                'name' => 'UI/UX Design',
                'description' => 'Desain antarmuka aplikasi atau website yang user-friendly dan modern.',
                'price' => 500000,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
