@props(['action', 'message' => 'Are you sure you want to delete this record? This cannot be undone.'])

{{-- Delete button; the layout's script shows the confirmation dialog using data-confirm. --}}
<form action="{{ $action }}" method="POST" class="d-inline" data-confirm="{{ $message }}">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-outline-danger">
        <i class="bi bi-trash"></i> Delete
    </button>
</form>
