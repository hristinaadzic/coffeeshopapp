@extends('layouts.layout')

@section('content')

    <div class="container mt-5 text-center">
        <h2>Reserve a Table</h2>
        <div class="row d-flex justify-content-center align-items-center">
            <form id="reservationForm" method="POST" action="{{ route('reservations.store') }}" class="col-md-8">
                @csrf
                <div class="mb-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" id="date" name="date">
                </div>

                <div class="mb-3">
                    <label for="time" class="form-label">Time</label>
                    <select class="form-control" id="time" name="time">
                    </select>
                </div>

                <div class="mb-3">
                    <label for="people" class="form-label">Number of People</label>
                    <input type="number" class="form-control" id="people" name="people" min="1">
                </div>

                <button type="submit" class="btn btn-coffee">Reserve</button>
            </form>
        </div>

        <div id="reservation-popup"></div>
    </div>
@endsection

