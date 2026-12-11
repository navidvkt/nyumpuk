@props(['tone' => 'default'])

{{-- badge = label kecil berwarna (mis. tingkat kesulitan, status, atau risiko). --}}
<span {{ $attributes->merge(['class' => 'badge badge-'.$tone]) }}>
    {{ $slot }}
</span>
