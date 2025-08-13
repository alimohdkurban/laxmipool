<select {{$attributes->merge(['class'=>'form-select'])}}>
    @if (isset($placeholder))
        <option value="" disabled selected>{{ $placeholder }}</option>
    @endif
    @foreach ($options as $value => $label)
        <option value="{{ $value }}" {{ (string) $value === (string) $selected ? 'selected' : '' }}>
            {{ $label }}
        </option>
    @endforeach
</select>