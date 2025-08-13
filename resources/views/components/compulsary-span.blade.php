<span style="color: red" {{ $attributes->merge(['class' => '']) }}>
    {{ $val ?? $slot }}
</span>