@props(['type' => 'info', 'dismissible' => true])

@php
    $iconMap = [
        'success' => 'ti-circle-check',
        'warning' => 'ti-alert-triangle',
        'danger' => 'ti-alert-circle',
        'info' => 'ti-info-circle',
    ];
    $icon = $iconMap[$type] ?? 'ti-info-circle';
@endphp

<div {{ $attributes->merge(['class' => "alert alert-{$type} " . ($dismissible ? 'alert-dismissible' : '') . " d-flex align-items-center"]) }} role="alert">
    <div class="me-2">
        <i class="ti {{ $icon }} fs-2"></i>
    </div>
    <div class="flex-fill">
        {{ $slot }}
    </div>
    @if($dismissible)
        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
    @endif
</div>
