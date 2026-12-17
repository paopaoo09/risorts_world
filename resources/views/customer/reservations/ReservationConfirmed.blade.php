<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $isConfirmed ? 'Reservation Received' : 'Review Reservation' }} | Amaryllis Cove Resorts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/scss/app.scss', 'resources/js/main.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <x-navigation.navi />

    <main class="reservation-page flex-grow-1">
        <div class="reservation-hero" style="background-image: url('{{ asset('images/bgRConfirmed.png') }}')" role="img" aria-label="Amaryllis Cove Resorts"></div>
        <div class="container reservation-container">
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <p class="res-confirm-label">{{ $isConfirmed ? 'Reservation Received' : 'Review Your Reservation' }}</p>
            <section class="res-confirm-card">
                @if ($isConfirmed)
                    <h1 class="res-confirm-title">Thank you, {{ $reservation['name'] }}!</h1>
                    <p class="res-review-note">
                        Your reservation request has been received. Our team will review it and contact you with any updates.
                    </p>
                    <div class="res-confirm-reference">
                        Reservation #{{ $reservation['id'] }} <span>·</span> {{ $reservation['status'] }}
                    </div>
                @else
                    <h1 class="res-confirm-title">Review your stay, {{ $reservation['name'] }}</h1>
                    <p class="res-review-note">Check your room, dates and total below. Your reservation is not submitted until you confirm.</p>
                @endif

                <div class="res-review-room">
                    <div>
                        <span class="res-review-kicker">Selected room</span>
                        <h2>{{ $reservation['room'] }}</h2>
                        <p>{{ $reservation['room_description'] }}</p>
                    </div>
                </div>

                <dl class="res-confirm-list">
                    <div><dt>Guest:</dt><dd>{{ $reservation['guests'] }} {{ $reservation['guests'] === 1 ? 'guest' : 'guests' }}</dd></div>
                    <div><dt>Check-In:</dt><dd>{{ $reservation['check_in'] }} (from 2:00 PM)</dd></div>
                    <div><dt>Check-Out:</dt><dd>{{ $reservation['check_out'] }} (until 12:00 PM)</dd></div>
                    <div><dt>Stay:</dt><dd>{{ $reservation['nights'] }} {{ $reservation['nights'] === 1 ? 'night' : 'nights' }}</dd></div>
                    @if (count($reservation['addons']))
                        <div><dt>Add-ons:</dt><dd>{{ implode(', ', $reservation['addons']) }}</dd></div>
                    @endif
                    @if ($reservation['package'])
                        <div><dt>Package:</dt><dd>{{ $reservation['package'] }}</dd></div>
                    @endif
                </dl>

                <h2 class="res-review-breakdown-title">Price Breakdown</h2>
                <ul class="breakdown-list res-review-breakdown">
                    @foreach ($reservation['breakdown'] as $line)
                        <li><span>{{ $line['label'] }}</span><span>₱{{ number_format((float) $line['amount']) }}</span></li>
                    @endforeach
                </ul>
                <div class="res-total">
                    <span>Total</span>
                    <span>₱{{ number_format((float) $reservation['total']) }}</span>
                </div>

                @if (! $isConfirmed)
                    <form action="{{ route('reservation.confirm') }}" method="POST" class="res-review-confirm-form">
                        @csrf
                        <div class="res-ack">
                            <p class="res-ack-title">Before you confirm</p>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="agree_terms" id="agree_terms" value="1" required>
                                <label class="form-check-label" for="agree_terms">
                                    I agree with the <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener">Privacy &amp; Policy Terms</a>.
                                </label>
                            </div>
                            @error('agree_terms')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="agree_policy" id="agree_policy" value="1" required>
                                <label class="form-check-label" for="agree_policy">
                                    I agree with the <a href="{{ route('general-policy') }}" target="_blank" rel="noopener">General Policy</a>.
                                </label>
                            </div>
                            @error('agree_policy')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="res-actions">
                            <a class="btn res-btn-cancel" href="{{ route('reservation.create', [
                                'accommodation_id' => $reservation['accommodation_id'],
                                'check_in' => $reservation['check_in_date'],
                                'check_out' => $reservation['check_out_date'],
                                'guests' => $reservation['guests'],
                            ]) }}">Back to edit</a>
                            <button type="submit" class="btn res-btn-continue">Confirm Reservation</button>
                        </div>
                    </form>
                @else
                    <p class="res-confirm-note">Payment is handled upon arrival.</p>
                    <div class="res-actions">
                        <a href="{{ route('rooms.index') }}" class="btn res-btn-cancel">Browse Rooms</a>
                        <a href="{{ route('home') }}" class="btn res-btn-continue">Home</a>
                    </div>
                @endif
            </section>

            <section class="res-confirm-card">
                <h2 class="res-confirm-title">General Policy</h2>
                <div class="res-policy">
                    <p class="mb-0"><strong>Check In</strong>: 2:00 PM</p>
                    <p><strong>Check Out</strong>: 12:00 PM</p>
                    <ul class="res-policy-list">
                        <li>Full payment will be charged at the time of check-in.</li>
                        <li>Guests must present a valid ID.</li>
                        <li>Maximum room occupancy is based on the room selected.</li>
                    </ul>
                    <p class="mb-0"><strong>Pet Policy</strong></p>
                    <p>Pets are not allowed in the hotel premises.</p>
                    <p class="mb-0">Should you have any concerns, reach us at</p>
                    <p class="res-policy-contact">
                        <a href="tel:+639282848384">(+63) 928-284-8384</a><br>
                        <a href="mailto:reservation.amaryllis@gmail.com">reservation.amaryllis@gmail.com</a>
                    </p>
                </div>
            </section>
        </div>
    </main>

    <x-footer.footer />
</body>
</html>
