<div class="org-node">
    @foreach($departments as $dept)
        @if($dept->is_leaf)
            <div class="org-box leaf" title="{{ $dept->permission_path }}">
                {{ $dept->name }}
            </div>
        @else
            <div class="org-box {{ Str::contains($dept->name, 'Director') ? 'director' : (Str::contains($dept->name, 'President') ? 'sub-director' : 'head') }}"
                 @click="expanded[{{ $dept->id }}] = !expanded[{{ $dept->id }}]"
                 title="{{ $dept->permission_path }}">
                {{ $dept->name }}
                @if($dept->children_count > 0)
                    <span class="toggle-btn">{{ $dept->children_count }}</span>
                @endif
            </div>
            
            @if($dept->children->count() > 0)
                <div class="org-children" x-show="expanded[{{ $dept->id }}]" style="display: none;">
                    @include('livewire.partials.org-node', ['departments' => $dept->children])
                </div>
            @endif
        @endif
    @endforeach
</div>