@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert-ok']) }}>
        <i class="fa-solid fa-circle-check"></i> {{ $status }}
    </div>
@endif
