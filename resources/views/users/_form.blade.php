{{-- Shared by users/create and users/edit. $user is null when creating. --}}
<x-input name="name" label="Full name" :value="$user?->name" required />
<x-input name="email" label="Email" type="email" :value="$user?->email" required />
<x-input name="phone" label="Phone" :value="$user?->phone" placeholder="e.g. +1 555 123 4567" />
<x-select name="role" label="Role" :options="\App\Models\User::ROLES" :selected="$user?->role ?? 'student'" required />

<div class="row">
    <div class="col-md-6">
        <x-input name="password" :label="'Password'.($user ? ' (leave blank to keep current)' : '')"
                 type="password" :required="! $user" autocomplete="new-password" />
    </div>
    <div class="col-md-6">
        <x-input name="password_confirmation" label="Confirm password" type="password"
                 :required="! $user" autocomplete="new-password" />
    </div>
</div>

<button type="submit" class="btn btn-primary">{{ $user ? 'Update User' : 'Create User' }}</button>
<a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancel</a>
