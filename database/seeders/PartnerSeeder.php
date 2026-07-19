<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            ['name' => 'Odoo', 'sort_order' => 1],
            ['name' => 'Hostinger', 'sort_order' => 2],
            ['name' => 'Google', 'sort_order' => 3],
            ['name' => 'Microsoft', 'sort_order' => 4],
        ];

        foreach ($partners as $partner) {
            Partner::create($partner);
        }
    }
}
