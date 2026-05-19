<?php

namespace App\Http\Controllers;

use App\Models\OrgChartNode;
use App\Models\OrgChartNodeType;
use Illuminate\Http\Request;

class OrgChartController extends Controller
{
    /**
     * Renders the dynamic organizational chart using data from the database.
     * Supports rendering different organograms based on the root node's slug.
     */
    public function index($slug = 'chairman-ceo')
    {
        // 1. Locate the requested root node
        $root = OrgChartNode::where('slug', $slug)
            ->with(['nodeType'])
            ->firstOrFail();

        // 2. Recursively assemble the nested hierarchy array expected by the JavaScript engine
        $data = $this->buildTree($root);

        // 3. Retrieve all dynamic node type styling rules to inject into frontend variables
        $nodeTypes = OrgChartNodeType::all();

        return view('org-chart.index', compact('data', 'nodeTypes'));
    }

    /**
     * Recursively traverses and builds a tree representation of database nodes.
     */
    private function buildTree(OrgChartNode $node): array
    {
        $childrenData = [];
        
        // Eager load children to optimize performance
        $children = $node->children()->with(['nodeType'])->get();
        
        foreach ($children as $child) {
            $childrenData[] = $this->buildTree($child);
        }

        return [
            'id' => $node->id,
            'name' => $node->name,
            'slug' => $node->slug,
            'side' => $node->side,
            'direction' => $node->direction,
            'is_leaf' => $node->is_leaf,
            'type' => $node->nodeType ? $node->nodeType->type_name : 'Services/Others',
            'children' => $childrenData
        ];
    }
}