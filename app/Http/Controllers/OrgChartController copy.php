<?php

namespace App\Http\Controllers;

class OrgChartController extends Controller
{
    public function index()
    {
        $jsonPath = public_path('json/folder_structure_spine.json');
        $jsonData = json_decode(file_get_contents($jsonPath), true);
        
        // The JSON structure is an array with one element (the root node)
        // We need to extract the first element to match our expected data structure
        $data = $jsonData[0] ?? [];

        return view('org-chart.index', compact('data'));
    }
}