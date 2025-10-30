@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Edit Reservation</h1>

        <form action="{{ route('reservations.update', $reservation->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="reservation_time" class="form-label">Date & Time</label>
                <input type="datetime-local" name="reservation_time" id="reservation_time"
                       class="form-control" value="{{ \Carbon\Carbon::parse($reservation->reservation_time)->format('Y-m-d\TH:i') }}" required>
            </div>
            <div class="mb-3">
                <label for="guests" class="form-label">Guests</label>
                <input type="number" name="guests" id="guests" class="form-control" min="1" value="{{ $reservation->guests }}" required>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="pending" {{ $reservation->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ $reservation->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="cancelled" {{ $reservation->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Reservation</button>
        </form>
    </div>
@endsection
