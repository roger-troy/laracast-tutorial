@props([
    'name'=>'required'
])
@error($name)
    <p class="text-xs text-red-400">
        {{$message}}
    </p>
@enderror
