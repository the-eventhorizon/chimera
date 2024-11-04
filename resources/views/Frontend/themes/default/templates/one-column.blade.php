<div class="px-40">
    <div class="grid grid-cols-1">
        @foreach($elements as $element)
            <div>
                {!! $element->content !!}
            </div>
        @endforeach
    </div>
</div>
