@if($dept->is_leaf)
    <div class="org-box {{ $dept->type }}">{{ $dept->name }}</div>
@else
    <div class="org-node">
        <div class="org-box {{ $dept->type }}">{{ $dept->name }}</div>
        @if($dept->children->count() > 0)
            <div class="org-children">
                @foreach($dept->children as $child)
                    @include('livewire.partials.org-item', ['dept' => $child])
                @endforeach
            </div>
        @endif
    </div>
@endif