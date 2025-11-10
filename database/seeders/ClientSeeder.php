<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    

public function run()
{
    Client::create([
        'name' => 'Client 1',
        'logo' => 'client1.png',
    ]);
    Client::create([
        'name' => 'Client 2',
        'logo' => 'client2.png',
    ]);

    Client::create([
        'name' => 'Client 3',
        'logo' => 'client2.png',
    ]);

    Client::create([
        'name' => 'Client 4',
        'logo' => 'client2.png',
    ]);

    Client::create([
        'name' => 'Client 5',
        'logo' => 'client2.png',
    ]);

    Client::create([
        'name' => 'Client 6',
        'logo' => 'client2.png',
    ]);

    Client::create([
        'name' => 'Client 7',
        'logo' => 'client2.png',
    ]);
}

}
