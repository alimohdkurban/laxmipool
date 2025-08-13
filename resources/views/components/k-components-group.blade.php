@foreach ($fields as $field)
<div class="mb-3 {{ $field['wrapperClass'] ?? '' }}">
        @if (!empty($field['label']) && $field['type'] !== 'checkbox' && $field['type'] !== 'radio' && $field['type'] !== 'switch' && $field['type'] !== 'custom')
            <x-k-input-label for="{{ $field['id'] }}" :val="$field['label']" />
        @endif
                                            
        @switch($field['type'])
            @case('input')
                <input class="form-control {{$field['classes'] ?? ''}}"                    
                    id="{{ $field['id'] }}" 
                    type="{{ $field['inputType'] ?? 'text' }}" 
                    name="{{ $field['name'] }}"   
                    value="{{ $field['value'] ?? old($field['name'])}}"              
                    placeholder="{{ $field['placeholder'] ?? '' }}"                                         
                    {{ !empty($field['attr']) ? $field['attr'] : '' }}
                /> 
                @break

            @case('select')
                <x-k-select
                    name="{{ $field['name'] }}"
                    id="{{ $field['id'] }}"
                    :options="$field['options']"
                    :selected="$field['selected'] ?? ''"
                    placeholder="{{ $field['placeholder'] ?? 'Select an option' }}"
                    class="{{ $field['classes'] ?? '' }}"                    
                />        
                @break
            @case('multiSelet')                
                <select class="form-select js-choice {{ $field['classes'] ?? '' }}" id="{{ $field['id'] }}" multiple="multiple" size="1" name="{{ $field['name'] }}[]" data-options='{"removeItemButton":true,"placeholder":true}'>                    
                    @foreach ($field['options'] as $value => $label)
                        <option value="{{ $value }}" {{ is_array($field['selected']) && in_array($value, $field['selected'] ?? []) ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach                    
                </select>           

                @break
            @case('checkbox')
            @case('radio')
                <input {{ $attributes->merge(['class'=>'form-check-input']) }}
                    id="{{ $field['id'] }}"
                    type="{{ $field['inputType'] }}"
                    name="{{ $field['name'] }}"      
                    value="{{ !empty($field['value']) ? $field['value'] : '' }}"              
                    {{ !empty($field['checked']) ? 'checked' : '' }} 
                    {{ !empty($field['attr']) ? $field['attr'] : '' }}                   
                />
                @if (!empty($field['label']))
                    <label {{ $attributes->merge(['class'=>'form-check-label']) }} for="{{ $field['id'] }}">
                        {{ $field['label'] }}
                    </label>                    
                @endif
                @break

            @case('switch')
                <div class="form-check form-switch">
                    @if (!empty($field['label']))
                        <label {{ $attributes->merge(['class'=>'form-check-label']) }} for="flexSwitchCheckDefault">
                            {{ $field['label'] }}
                        </label>                    
                    @endif
                    <input {{ $attributes->merge(['class'=>'form-check-input']) }}
                        id="flexSwitchCheckDefault"
                        type="{{ $field['inputType'] }}"
                        name="{{ $field['name'] }}"                                              
                        {{ !empty($field['checked']) ? 'checked' : '' }}  
                        {{ !empty($field['attr']) ? $field['attr'] : '' }}                                     
                    />                    
                </div>
                @break
            @case('custom')
                {!! $field['content'] ?? '' !!}
                @break

            @default
                <p>Unknown field type: {{ $field['type'] }}</p>
        @endswitch
        
        @php
            $name = $field['name'] ?? null; 
        @endphp

        @if (!empty($field['message']))
            <small>{{$field['message']}}</small>
        @endif

        <x-input-error :messages="$errors->get($name)" class="mt-2" style="color: red" />
        
    </div>
@endforeach

