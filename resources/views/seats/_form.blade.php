{{-- Shared by seats/create and seats/edit. $seat is null when creating. --}}
<x-input name="seat_number" label="Seat number" :value="$seat?->seat_number" placeholder="e.g. R-16" maxlength="20" required />
<div class="row">
    <div class="col-md-6">
        <x-select name="seat_type" label="Seat type" :options="\App\Models\Seat::TYPES"
                  :selected="$seat?->seat_type ?? 'standard'" required />
    </div>
    <div class="col-md-6">
        <x-select name="status" label="Status" :options="\App\Models\Seat::STATUSES"
                  :selected="$seat?->status ?? 'active'" required />
    </div>
</div>

<div class="mb-3">
    <label for="notes" class="form-label">Notes</label>
    <textarea name="notes" id="notes" rows="3" maxlength="1000"
              class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $seat?->notes) }}</textarea>
    @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<button type="submit" class="btn btn-primary">{{ $seat ? 'Update Seat' : 'Create Seat' }}</button>
<a href="{{ route('seats.index') }}" class="btn btn-outline-secondary">Cancel</a>
