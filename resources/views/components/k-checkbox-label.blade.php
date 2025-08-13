<label {{ $attributes->merge(['class'=>'form-check-label']) }}>
    {{$val ?? $slot }}
</label>