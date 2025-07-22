<option data-selected="{{$value['selected']}}" value="{{ $value['id'] }}" {{ isset($value['selected']) && $value['selected'] ? "selected" : ""  }}>
    {{ $value['name'] }}
</option>

@if( !empty( $value['children'] ) )
    @foreach($value['children'] as $child)
        @include('partials.select_option', ['value' => $child])
    @endforeach
@endif
