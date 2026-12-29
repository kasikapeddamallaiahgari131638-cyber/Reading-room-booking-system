<?php

namespace App\Http\Controllers;

use App\Models\Seat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SeatController extends Controller
{
    /** List seats, with optional search by seat number. */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $seats = Seat::query()
            ->withCount('bookings')
            ->when($search !== '', fn ($query) => $query->where('seat_number', 'like', "%{$search}%"))
            ->orderBy('seat_number')
            ->paginate(10)
            ->withQueryString();

        return view('seats.index', compact('seats', 'search'));
    }

    public function create(): View
    {
        return view('seats.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Seat::create($request->validate($this->rules(), $this->messages()));

        return redirect()->route('seats.index')->with('success', 'Seat created successfully.');
    }

    public function edit(Seat $seat): View
    {
        return view('seats.edit', compact('seat'));
    }

    public function update(Request $request, Seat $seat): RedirectResponse
    {
        $seat->update($request->validate($this->rules($seat), $this->messages()));

        return redirect()->route('seats.index')->with('success', 'Seat updated successfully.');
    }

    public function destroy(Seat $seat): RedirectResponse
    {
        // A seat with booking records is never deleted automatically (that would erase history).
        if ($seat->bookings()->exists()) {
            return back()->with('error',
                'This seat has booking records and cannot be deleted. Set it to Inactive instead, '
                .'or delete its bookings first.');
        }

        $seat->delete();

        return redirect()->route('seats.index')->with('success', 'Seat deleted successfully.');
    }

    private function rules(?Seat $seat = null): array
    {
        return [
            'seat_number' => ['required', 'string', 'max:20', Rule::unique('seats', 'seat_number')->ignore($seat?->id)],
            'seat_type'   => ['required', Rule::in(array_keys(Seat::TYPES))],
            'status'      => ['required', Rule::in(array_keys(Seat::STATUSES))],
            'notes'       => ['nullable', 'string', 'max:1000'],
        ];
    }

    private function messages(): array
    {
        return [
            'seat_number.unique' => 'A seat with this number already exists.',
        ];
    }
}
