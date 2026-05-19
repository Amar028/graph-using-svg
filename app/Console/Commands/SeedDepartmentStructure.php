<?php

namespace App\Console\Commands;

use App\Models\Department;
use App\Models\DepartmentType;
use Illuminate\Console\Command;

class SeedDepartmentStructure extends Command
{
    protected $signature = 'departments:seed {--file=}';
    protected $description = 'Seed department structure from JSON file';

    public function handle(): int
    {
        $file = $this->option('file') ?? public_path('json/folder_structure.json');
        
        if (!file_exists($file)) {
            $this->error("File not found: {$file}");
            return Command::FAILURE;
        }

        $json = file_get_contents($file);
        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->error('Invalid JSON: ' . json_last_error_msg());
            return Command::FAILURE;
        }

        Department::query()->delete();
        
        $typeMap = DepartmentType::pluck('id', 'name')->toArray();
        
        $this->createDepartments($data, null, $typeMap);
        
        $this->info('Seeded ' . Department::count() . ' departments from ' . $file);
        
        return Command::SUCCESS;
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