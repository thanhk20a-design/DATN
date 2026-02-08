{{-- 
    Design System Action Button Component
    
    Usage:
    <x-action-button type="edit" :data="$id" />
    <x-action-button type="delete" :data="$id" />
    <x-action-button type="view" :data="$id" />
    <x-action-button type="success" :data="$id" />
    
    Props:
    - type: 'edit', 'delete', 'view', 'success', 'warning', 'info', 'secondary' (default: 'edit')
    - icon: Icon name (defaults based on type)
    - data: Data attribute value for onclick/modal
    - target: Modal target ID
    - onclick: onclick handler
    - class: Additional CSS classes
    - tooltip: Tooltip text
--}}

@props([
    'type' => 'edit',
    'icon' => null,
    'data' => null,
    'target' => null,
    'onclick' => null,
    'class' => '',
    'tooltip' => '',
    'title' => ''
])

@php
    $buttonTypes = [
        'edit' => [
            'icon' => 'edit',
            'colorClass' => 'btn-edit',
            'dataAttribute' => 'data-action="edit"',
            'tooltip' => 'Chỉnh sửa',
        ],
        'delete' => [
            'icon' => 'close',
            'colorClass' => 'btn-delete',
            'dataAttribute' => 'data-action="delete"',
            'tooltip' => 'Xóa',
        ],
        'view' => [
            'icon' => 'visibility',
            'colorClass' => 'btn-view',
            'dataAttribute' => 'data-action="view"',
            'tooltip' => 'Xem chi tiết',
        ],
        'success' => [
            'icon' => 'check_circle',
            'colorClass' => 'btn-success',
            'dataAttribute' => 'data-action="success"',
            'tooltip' => 'Xác nhận',
        ],
        'warning' => [
            'icon' => 'warning',
            'colorClass' => 'btn-warning',
            'dataAttribute' => 'data-action="warning"',
            'tooltip' => 'Cảnh báo',
        ],
        'info' => [
            'icon' => 'info',
            'colorClass' => 'btn-info',
            'dataAttribute' => 'data-action="info"',
            'tooltip' => 'Thông tin',
        ],
        'secondary' => [
            'icon' => 'more_horiz',
            'colorClass' => 'btn-secondary-action',
            'dataAttribute' => 'data-action="secondary"',
            'tooltip' => 'Thêm tùy chọn',
        ],
    ];
    
    $buttonConfig = $buttonTypes[$type] ?? $buttonTypes['edit'];
    $finalIcon = $icon ?? $buttonConfig['icon'];
    $finalTooltip = $tooltip ?: $buttonConfig['tooltip'];
    $finalTitle = $title ?: $finalTooltip;
@endphp

<button 
    type="button" 
    class="btn btn-action {{ $buttonConfig['colorClass'] }} btn-icon {{ $class }}"
    {{ $buttonConfig['dataAttribute'] }}
    @if($target) data-bs-toggle="modal" data-bs-target="{{ $target }}" @endif
    @if($onclick) onclick="{{ $onclick }}" @endif
    @if($tooltip) title="{{ $finalTooltip }}" data-bs-tooltip="{{ $finalTooltip }}" @endif
>
    <i class="material-icons">{{ $finalIcon }}</i>
</button>
