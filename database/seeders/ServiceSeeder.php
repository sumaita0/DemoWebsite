<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing services to avoid duplicate slugs
        \DB::table('services')->truncate();

        // Insert all services
        Service::insert([
            [
                'title' => 'AC Service',
                'slug' => 'ac-service',
                'icon' => 'ac-service.png',
                'description' => 'AC Service',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'AC Shifting',
                'slug' => 'ac-shifting',
                'icon' => 'ac-shifting.png',
                'description' => 'AC Shifting',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'AC Cooling Problem',
                'slug' => 'ac-cooling-problem',
                'icon' => 'ac-cooling-problem.svg',
                'description' => 'AC Cooling Problem',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Home Cleaning',
                'slug' => 'home-cleaning',
                'icon' => 'home-cleaning.png',
                'description' => 'Home Cleaning',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tank Cleaning',
                'slug' => 'tank-cleaning',
                'icon' => 'tank-cleaning.png',
                'description' => 'Tank Cleaning',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Electrical Service',
                'slug' => 'electrical-service',
                'icon' => 'electrical-service.png',
                'description' => 'Electrical Service',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Home Appliance',
                'slug' => 'home-appliance',
                'icon' => 'home-appliance.png',
                'description' => 'Home Appliance',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'CCTV Service',
                'slug' => 'cctv-service',
                'icon' => 'cctv-service.png',
                'description' => 'CCTV Service',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Carpenter',
                'slug' => 'carpenter',
                'icon' => 'carpenter.png',
                'description' => 'Carpenter',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Plumbing',
                'slug' => 'plumbing',
                'icon' => 'plumbing.png',
                'description' => 'Plumbing',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Painter',
                'slug' => 'painter',
                'icon' => 'painter.png',
                'description' => 'Painter',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Laptop & Desktop',
                'slug' => 'laptop-desktop',
                'icon' => 'laptop-desktop.png',
                'description' => 'Laptop & Desktop',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Lift & Generator',
                'slug' => 'lift-generator',
                'icon' => 'lift-generator.png',
                'description' => 'Lift & Generator',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Combo Offer',
                'slug' => 'combo-offer',
                'icon' => 'combo-offer.png',
                'description' => 'Combo Offer',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
