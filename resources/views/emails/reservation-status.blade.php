<p>Dear {{ $reservation->user->first_name }},</p>

@if($reservation->status === 'confirmed')
    <p>Your reservation for {{ $reservation->reservation_time }} has been <strong>CONFIRMED</strong>. 🎉</p>
@elseif($reservation->status === 'rejected')
    <p>Unfortunately, your reservation for {{ $reservation->reservation_time }} has been <strong>CANCELLED</strong>. 😞</p>
@endif

<p>Thank you for using our service!</p>
