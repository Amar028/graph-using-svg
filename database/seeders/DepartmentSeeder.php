<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\DepartmentType;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(database_path('seeders/ongc_organogram.json'));
        $data = json_decode($json, true);
        
        Department::query()->delete();
        
        $typeMap = DepartmentType::pluck('id', 'name')->toArray();
        
        $this->createDepartments($data, null, $typeMap);
        
        $this->command->info('Seeded from JSON');
    }

    protected function createDepartments(array $items, ?int $parentId, array $typeMap): void
    {
        foreach ($items as $item) {
            $typeName = $item['type'] ?? 'Services/Others';
            $typeId = $typeMap[$typeName] ?? $typeMap['Services/Others'];
            
            $department = Department::create([
                'name' => $item['name'],
                'slug' => $item['slug'] ?? \Illuminate\Support\Str::slug($item['name']),
                'parent_id' => $parentId,
                'department_type_id' => $typeId,
                'is_leaf' => $item['is_leaf'] ?? false,
                'is_active' => true,
            ]);
            
            if (!empty($item['children'])) {
                $this->createDepartments($item['children'], $department->id, $typeMap);
            }
        }
    }
}