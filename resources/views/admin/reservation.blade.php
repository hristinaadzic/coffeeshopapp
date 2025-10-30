@extends('layouts.layout')


@section('content')
    <div class="container mt-5">
        <h2>All Reservations</h2>

        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Email</th>
                <th>Reservation Time</th>
                <th>Guests</th>
            </tr>
            </thead>
            <tbody>
            @forelse($reservations as $reservation)
                <tr>
                    <td>{{ $reservation->id }}</td>
                    <td>{{ $reservation->user->first_name }} {{ $reservation->user->last_name }}</td>
                    <td>{{ $reservation->user->email }}</td>
                    <td>{{ $reservation->reservation_time }}</td>
                    <td>{{ $reservation->guests }}</td>
                    <td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center p-4">
                        <div class="alert alert-info mb-0">
                            No reservations found.
                        </div>
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>

        {{ $reservations->links() }}
    </div>
@endsection

