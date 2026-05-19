@php
    $bg = $department->departmentType->color ?? '#D6E4F0';
    $fg = $department->departmentType->text_color ?? '#333';
    
    $isRoot = !$department->parent_id;
    
    if ($isRoot || str_contains(strtolower($department->name), 'director')) {
        $bg = '#1e3a5f';
        $fg = '#FFFFFF';
    }
    
    $children = $department->children;
    $total = $children->count();
    $splitAt = 18;
    $useSplit = $total > $splitAt;
    
    $firstPart = $useSplit ? $children->take($splitAt) : $children;
    $secondPart = $useSplit ? $children->skip($splitAt) : collect();
@endphp

<div class="tree-node">
    <div class="node" style="background:{{ $bg }};color:{{ $fg }};border-color:{{ $bg }};">
        {{ $department->name }}
        @if($total > 0)
            <span class="child-count">({{ $total }})</span>
        @endif
    </div>
    
    @if($total > 0)
        <div class="children">
            @if($useSplit)
                <div class="split-container">
                    <div class="split-side left">
                        @foreach($secondPart as $child)
                            @include('livewire.partials.org-chart-node', ['department' => $child])
                        @endforeach
                    </div>
                    <div class="split-divider"></div>
                    <div class="split-side right">
                        @foreach($firstPart as $child)
                            @include('livewire.partials.org-chart-node', ['department' => $child])
                        @endforeach
                    </div>
                </div>
            @else
                <div class="children-row">
                    @foreach($children as $child)
                        @include('livewire.partials.org-chart-node', ['department' => $child])
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>
