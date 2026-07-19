<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            ['name' => 'ريوماركت', 'sort_order' => 1],
            ['name' => 'ابن الحراجي', 'sort_order' => 2],
            ['name' => 'المواسم والتموين', 'sort_order' => 3],
            ['name' => 'العثمان للمقاولات', 'sort_order' => 4],
            ['name' => 'نفذ للخدمات اللوجستية', 'sort_order' => 5],
            ['name' => 'العزاني', 'sort_order' => 6],
            ['name' => 'الينسون', 'sort_order' => 7],
            ['name' => 'الوكالة الدولية', 'sort_order' => 8],
            ['name' => 'شفاءك للعسل', 'sort_order' => 9],
        ];

        foreach ($clients as $client) {
            Client::create($client);
        }
    }
}
