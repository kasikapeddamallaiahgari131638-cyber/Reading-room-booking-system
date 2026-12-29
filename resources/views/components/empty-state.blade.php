@props(['title' => 'Nothing here yet', 'message' => ''])

{{-- Friendly message shown when a table has no rows. A button can be passed as the slot. --}}
<div class="text-center text-muted py-5">
    <i class="bi bi-inbox display-4 d-block mb-2"></i>
    <h2 class="h5">{{ $title }}</h2>
    @if ($message)<p class="mb-3">{{ $message }}</p>@endif
    {{ $slot }}
</div>
