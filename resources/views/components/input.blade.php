@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false])

{{-- Reusable text/email/password/date/time input with label and validation message --}}
<div class="mb-3">
    <label for="{{ $name }}" class="form-label">
        {{ $label }} @if ($required)<span class="text-danger">*</span>@endif
    </label>
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
           value="{{ $type === 'password' ? '' : old($name, $value) }}"
           class="form-control @error($name) is-invalid @enderror"
           @required($required)
           {{ $attributes }}>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
