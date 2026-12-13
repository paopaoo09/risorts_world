<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservation Confirmed | Amaryllis Cove Resorts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="d-flex flex-column min-vh-100">
    <x-navigation.navi />

    <main class="reservation-page flex-grow-1">
  <div class="reservation-hero" style="background-image: url('{{ asset('images/bgRConfirmed.png') }}')" role="img" aria-label="Amaryllis Cove Resorts beachfront"></div>
        <div class="container reservation-container">
            <p class="res-confirm-label">Reservation Summary</p>
            <section class="res-confirm-card">
                <h1 class="res-confirm-title">Thank you so much, {{ $reservation['name'] }}!</h1>

                <dl class="res-confirm-list">
                    <div><dt>Room Type:</dt> <dd>{{ $reservation['room'] }}</dd></div>
                    <div><dt>Guest:</dt> <dd>{{ $reservation['guests'] }} {{ $reservation['guests'] > 1 ? 'guests' : 'guest' }}</dd></div>
                    <div><dt>Check-In:</dt> <dd>{{ $reservation['check_in'] }} (from 2:00 PM)</dd></div>
                    <div><dt>Check-Out:</dt> <dd>{{ $reservation['check_out'] }} (until 12:00 NN)</dd></div>
                    <div><dt>Stay:</dt> <dd>{{ $reservation['nights'] }} {{ $reservation['nights'] > 1 ? 'nights' : 'night' }}</dd></div>
                    <div><dt>Amenities:</dt> <dd>{{ $reservation['amenities'] }}</dd></div>

                    @if (count($reservation['addons']))
                        <div><dt>Add-ons:</dt> <dd>{{ implode(', ', $reservation['addons']) }}</dd></div>
                    @endif

                    @if ($reservation['package'])
                        <div><dt>Package:</dt> <dd>{{ $reservation['package'] }}</dd></div>
                    @endif

                    <div><dt>Total:</dt> <dd>₱{{ number_format($reservation['total']) }}</dd></div>
                </dl>

                <p class="res-confirm-note">*Payment is handled upon arrival</p>
            </section>

            {{-- General policy card --}}
            <section class="res-confirm-card">
                <h2 class="res-confirm-title">General Policy</h2>

                <div class="res-policy">
                    <p class="mb-0"><strong>Check In</strong>: 2:00 PM</p>
                    <p><strong>Check Out</strong>: 12:00 PM</p>

                    <ul class="res-policy-list">
                        <li>Full payment will be charged at the time of check-in.</li>
                        <li>Guests must present a valid ID.</li>
                        <li>Maximum room occupancy is 5 guests in a room.</li>
                    </ul>

                    <p class="mb-0"><strong>Pet Policy</strong></p>
                    <p>Pets are not allowed in the hotel premises.</p>

                    <p class="mb-0">Should you have any concerns, reach us at</p>
                    <p class="res-policy-contact">
                        <a href="tel:+639282848384">(+63) 928-284-8384</a><br>
                        <a href="mailto:reservation.amarylis@gmail.com">reservation.amarylis@gmail.com</a>
                    </p>
                </div>

                <div class="res-actions">
                    <a href="{{ url('/') }}" class="btn res-btn-continue">Home</a>
                </div>
            </section>
        </div>
    </main>

    <x-footer.footer />
</body>
</html>