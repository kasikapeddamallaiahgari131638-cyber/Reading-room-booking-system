@props(['status'])

@php
    $colors = [
        'pending'   => 'warning text-dark',
        'confirmed' => 'success',
        'cancelled' => 'danger',
        'completed' => 'primary',
        'active'    => 'success',
        'inactive'  => 'secondary',
        'admin'     => 'dark',
        'student'   => 'info text-dark',
    ];
@endphp

<span class="badge bg-{{ $colors[$status] ?? 'secondary' }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
