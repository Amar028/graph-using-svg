<?php

namespace Database\Seeders;

use App\Models\DepartmentType;
use Illuminate\Database\Seeder;

class DepartmentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Asset', 'color' => '#00B0F0', 'text_color' => '#FFFFFF'],
            ['name' => 'Basin', 'color' => '#B4C7E7', 'text_color' => '#333333'],
            ['name' => 'Plant', 'color' => '#1F6B75', 'text_color' => '#FFFFFF'],
            ['name' => 'Institute', 'color' => '#A6A6A6', 'text_color' => '#FFFFFF'],
            ['name' => 'Trust', 'color' => '#FFFFFF', 'text_color' => '#333333'],
            ['name' => 'Services/Others', 'color' => '#D6E4F0', 'text_color' => '#333333'],
        ];

        foreach ($types as $type) {
            DepartmentType::updateOrCreate(['name' => $type['name']], $type);
        }
    }
}