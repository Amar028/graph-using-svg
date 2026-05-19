<div class="organogram">
    <style>
        .organogram { font-family: 'Segoe UI', Arial, sans-serif; padding: 10px; font-size: 11px; line-height: 1.3; }
        .org-node { margin: 0; }
        .org-box { display: inline-block; padding: 4px 8px; border-radius: 3px; font-weight: 500; text-align: center; border: 1px solid; margin: 2px; }
        .org-box.root { background: #1e3a5f; color: white; border-color: #1e3a5f; font-size: 12px; font-weight: bold; }
        .org-row { display: flex; flex-wrap: wrap; gap: 4px; align-items: center; }
        .org-children { margin-left: 20px; padding-left: 15px; border-left: 1px solid #ccc; margin-top: 8px; }
        .legend { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 10px; padding: 8px; background: #f5f5f5; border-radius: 4px; }
        .legend-item { display: flex; align-items: center; gap: 4px; }
        .legend-box { width: 14px; height: 14px; border-radius: 2px; }
    </style>

    <div class="legend">
        <div class="legend-item"><div class="legend-box" style="background:#1e3a5f"></div><span>Chairman/Director</span></div>
        @foreach(\App\Models\DepartmentType::all() as $type)
            <div class="legend-item"><div class="legend-box" style="background:{{ $type->color }}"></div><span>{{ $type->name }}</span></div>
        @endforeach
    </div>

    <div class="org-tree">
        @foreach($departments as $dept)
            <div class="org-node">
                @php $rootType = $dept->departmentType; @endphp
                <div class="org-box root" style="white-space:nowrap;">{{ $dept->name }}</div>
                @if(!$dept->is_leaf && $dept->children->count() > 0)
                    <div class="org-children">
                        @foreach($dept->children as $child)
                            @include('livewire.partials.org-item-compact', ['dept' => $child])
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>