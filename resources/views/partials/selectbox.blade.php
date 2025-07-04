<select class="form-select select2 basic-select2"
        {{ isset($allowClear) ? 'allowClear="true"' : 'allowClear="false"' }}
        {!! isset($placeholder) && $placeholder !== '' ? 'placeholder="' . e($placeholder) . '"' : '' !!}
        {{ isset($multiple) && $multiple ? 'multiple' : '' }}
        id="{{ $select_name }}_{{ rand(100,10000) }}"
        name="{{ $select_name }}{{ isset($multiple) && $multiple ? '[]' : '' }}">

<option value="">Select as option</option>
    @foreach( $values as $value )
        @php
            $selected = $value['selected'] ?? false;
            $isMultiple = $multiple ?? false;
            $oldValue = old($select_name, $selected_value ?? $value['selected']);

            if ($isMultiple) {
                $value['selected'] = in_array($value['id'], is_array($oldValue) ? $oldValue : []);
            } else {
                $value['selected'] = $value['id'] == $oldValue;
            }
        @endphp

        @include('partials.select_option', ['value' => $value, 'level' => 0])
    @endforeach

</select>
