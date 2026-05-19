<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrgChartNodeType;
use App\Models\OrgChartNode;
use Illuminate\Support\Str;

class OrgChartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Truncate to ensure clean slate
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        OrgChartNode::truncate();
        OrgChartNodeType::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // 1. Define standard styling parameters for different node types
        $styles = [
            'Chairman' => [
                'bg_color' => '#006847',
                'text_color' => '#ffffff',
                'border_style' => 'solid',
                'border_color' => '#dddddd',
            ],
            'Director' => [
                'bg_color' => '#004b87',
                'text_color' => '#ffffff',
                'border_style' => 'solid',
                'border_color' => '#dddddd',
            ],
            'Asset' => [
                'bg_color' => '#00a9e0',
                'text_color' => '#ffffff',
                'border_style' => 'solid',
                'border_color' => '#dddddd',
            ],
            'Basin' => [
                'bg_color' => '#aeb5e6',
                'text_color' => '#333333',
                'border_style' => 'solid',
                'border_color' => '#dddddd',
            ],
            'Plant' => [
                'bg_color' => '#41b6c4',
                'text_color' => '#ffffff',
                'border_style' => 'solid',
                'border_color' => '#dddddd',
            ],
            'Institute' => [
                'bg_color' => '#d1d3d4',
                'text_color' => '#333333',
                'border_style' => 'solid',
                'border_color' => '#dddddd',
            ],
            'Services/Others' => [
                'bg_color' => '#e4f0f8',
                'text_color' => '#333333',
                'border_style' => 'solid',
                'border_color' => '#dddddd',
            ],
            'Trust' => [
                'bg_color' => '#ffffff',
                'text_color' => '#333333',
                'border_style' => 'dashed',
                'border_color' => '#333333',
            ],
        ];

        // 2. Populate the styling table
        $typeMap = [];
        foreach ($styles as $name => $style) {
            $typeRecord = OrgChartNodeType::create(array_merge([
                'type_name' => $name
            ], $style));
            $typeMap[$name] = $typeRecord->id;
        }

        // 3. Load and parse the source hierarchical JSON data
        $jsonPath = public_path('json/folder_structure_spine.json');
        if (!file_exists($jsonPath)) {
            $this->command->error("Source JSON file does not exist at: {$jsonPath}");
            return;
        }

        $jsonData = json_decode(file_get_contents($jsonPath), true);
        $rootNodeData = $jsonData[0] ?? null;

        if ($rootNodeData) {
            $this->insertNodeRecursive($rootNodeData, null, $typeMap);
        }
    }

    /**
     * Recursively inserts hierarchical nodes into the database.
     */
    private function insertNodeRecursive(array $nodeData, ?int $parentId, array $typeMap): void
    {
        // Match specific semantic elements to their dynamic styling types
        $type = $nodeData['type'] ?? 'Services/Others';
        if ($nodeData['name'] === 'Chairman & CEO') {
            $type = 'Chairman';
        }
        if ($nodeData['name'] === 'OEC' || $type === 'Trust') {
            $type = 'Trust';
        }

        $typeId = $typeMap[$type] ?? $typeMap['Services/Others'];

        // Create the node in the database
        $node = OrgChartNode::create([
            'parent_id' => $parentId,
            'node_type_id' => $typeId,
            'name' => $nodeData['name'],
            'slug' => $nodeData['slug'] ?? Str::slug($nodeData['name']),
            'side' => $nodeData['side'] ?? null,
            'direction' => $nodeData['direction'] ?? 'vertical',
            'is_leaf' => (bool)($nodeData['is_leaf'] ?? false),
        ]);

        // Traverse and seed nested children
        if (!empty($nodeData['children'])) {
            foreach ($nodeData['children'] as $childData) {
                $this->insertNodeRecursive($childData, $node->id, $typeMap);
            }
        }
    }
}
