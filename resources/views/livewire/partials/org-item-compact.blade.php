@php 
    $type = $dept->departmentType;
    $isDirector = str_contains($dept->name, 'Director') || str_contains($dept->name, 'Chairman') || str_contains($dept->name, 'President');
    $bgColor = $isDirector && !$dept->parent_id ? '#1e3a5f' : ($type?->color ?? '#ccc');
    $txtColor = $isDirector && !$dept->parent_id ? '#FFFFFF' : ($type?->text_color ?? '#333');
@endphp
@if($dept->is_leaf)
    <div class="org-box" style="background:{{ $bgColor }};color:{{ $txtColor }};border-color:{{ $bgColor }};white-space:nowrap;">{{ $dept->name }}</div>
@else
    <div class="org-node" style="display:inline-block;">
        <div class="org-box" style="background:{{ $bgColor }};color:{{ $txtColor }};border-color:{{ $bgColor }};white-space:nowrap;">{{ $dept->name }}</div>
        @if($dept->children->count() > 0)
            <div class="org-children" style="margin-left:10px;padding-left:10px;border-left:1px solid #ccc;display:inline-block;vertical-align:top;">
                @foreach($dept->children as $child)
                    @include('livewire.partials.org-item-compact', ['dept' => $child])
                @endforeach
            </div>
        @endif
    </div>
@endif