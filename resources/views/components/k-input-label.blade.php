<label {{ $attributes->merge(['class'=>'form-label']) }}>
    {{$val ?? $slot }}
</label>