<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Seat;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    /** List bookings with search (user name / seat number) and date + status filters. */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $date   = $request->query('date');
        $status = $request->query('status');

        $bookings = Booking::query()
            ->with(['user', 'seat'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                      ->orWhereHas('seat', fn ($s) => $s->where('seat_number', 'like', "%{$search}%"));
                });
            })
            ->when($date, fn ($query) => $query->whereDate('booking_date', $date))
            ->when($status && array_key_exists($status, Booking::STATUSES), fn ($query) => $query->where('status', $status))
            ->orderByDesc('booking_date')
            ->orderByDesc('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('bookings.index', compact('bookings', 'search', 'date', 'status'));
    }

    public function create(): View
    {
        return view('bookings.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

        if ($this->hasOverlap($data)) {
            return $this->overlapError();
        }

        Booking::create($data);

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
    }

    public function edit(Booking $booking): View
    {
        return view('bookings.edit', $this->formData($booking));
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate($this->rules($booking), $this->messages());

        if ($this->hasOverlap($data, $booking->id)) {
            return $this->overlapError();
        }

        $booking->update($data);

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

    /** Cancel keeps the record but frees the seat (cancelled bookings are ignored by the overlap check). */
    public function cancel(Booking $booking): RedirectResponse
    {
        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Booking cancelled. The seat is free again for that time.');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    }

    /** Data needed by the shared form partial (dropdown options). */
    private function formData(?Booking $booking = null): array
    {
        return [
            'booking' => $booking,
            'users'   => User::orderBy('name')->get(),
            // Only active seats can be chosen (plus the seat already on this booking).
            'seats'   => Seat::where('status', 'active')
                ->when($booking, fn ($q) => $q->orWhere('id', $booking->seat_id))
                ->orderBy('seat_number')
                ->get(),
        ];
    }

    private function rules(?Booking $booking = null): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'seat_id' => ['required', Rule::exists('seats', 'id')->where('status', 'active')],
            // New bookings cannot be in the past; old bookings can still be edited.
            'booking_date' => $booking
                ? ['required', 'date']
                : ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time'   => ['required', 'date_format:H:i', 'after:start_time'],
            'status'     => ['required', Rule::in(array_keys(Booking::STATUSES))],
            'purpose'    => ['nullable', 'string', 'max:255'],
        ];
    }

    private function messages(): array
    {
        return [
            'user_id.required'          => 'Please select a user.',
            'seat_id.required'          => 'Please select a seat.',
            'seat_id.exists'            => 'The selected seat does not exist or is not active.',
            'booking_date.after_or_equal' => 'The booking date cannot be in the past.',
            'start_time.date_format'    => 'Enter the start time as HH:MM.',
            'end_time.date_format'      => 'Enter the end time as HH:MM.',
            'end_time.after'            => 'The end time must be later than the start time.',
        ];
    }

    /** Only pending/confirmed bookings take up a seat, so only those are checked. */
    private function hasOverlap(array $data, ?int $ignoreId = null): bool
    {
        if (! in_array($data['status'], Booking::BLOCKING_STATUSES, true)) {
            return false;
        }

        return Booking::hasConflict(
            (int) $data['seat_id'],
            $data['booking_date'],
            $data['start_time'],
            $data['end_time'],
            $ignoreId,
        );
    }

    private function overlapError(): RedirectResponse
    {
        return back()->withInput()->withErrors([
            'start_time' => 'This seat is already booked for an overlapping time on that date. '
                .'Choose a different time or another seat.',
        ]);
    }
}
