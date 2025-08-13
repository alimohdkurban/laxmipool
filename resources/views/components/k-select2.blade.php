<select {{$attributes->merge(['class'=>'form-select js-choice'])}} multiple="multiple" size="1" data-options='{"removeItemButton":true,"placeholder":true}'>
    @if (isset($placeholder))
        <option value="" disabled selected>{{ $placeholder }}</option>
    @endif
    @foreach ($options as $value => $label)
        <option value="{{ $value }}" {{ (string) $value === (string) $selected ? 'selected' : '' }}>
            {{ $label }}
        </option>
    @endforeach
</select>