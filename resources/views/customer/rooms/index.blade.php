<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rooms | Amaryllis Cove Resorts</title>
    @vite(['resources/css/app.css', 'resources/scss/app.scss', 'resources/js/main.js'])
</head>
<body class="customer-rooms-page">
    <x-navigation.navi />

    <main>
        <section class="rooms-hero" style="--rooms-hero-image: url('{{ asset('images/signup-hero.jpg') }}')">
            <div class="rooms-hero-copy">
                <p class="rooms-eyebrow">Stay a little longer</p>
                <h1>Your Stay at Amaryllis Cove</h1>
                <p>From romantic retreats to family getaways,<br class="d-none d-md-block"> find the room that fits your stay.</p>
            </div>
            <form class="rooms-search" action="{{ route('rooms.index') }}" method="GET">
                <label>
                    <span>Check-in <b>*</b></span>
                    <input type="date" name="check_in" min="{{ today()->toDateString() }}"
                           value="{{ old('check_in', $filters['check_in'] ?? '') }}" required>
                </label>
                <label>
                    <span>Check-out <b>*</b></span>
                    <input type="date" name="check_out" min="{{ today()->addDay()->toDateString() }}"
                           value="{{ old('check_out', $filters['check_out'] ?? '') }}" required>
                </label>
                <label class="rooms-search-guests">
                    <span>Guests <b>*</b></span>
                    <input type="number" name="guests" min="1" max="100"
                           value="{{ old('guests', $guests) }}" placeholder="e.g. 2" required>
                </label>
                <button type="submit">Check for<br>Available Rooms</button>
            </form>
        </section>

        <section class="rooms-listing" id="rooms">
            <header class="rooms-listing-heading">
                <p class="rooms-eyebrow rooms-eyebrow-dark">Make yourself at home</p>
                <h2>Rooms</h2>
                <p>From cozy couples’ stays to family escapes, there’s a room for you.</p>
                @if (isset($filters['check_in'], $filters['check_out']))
                    <span class="rooms-date-summary">
                        {{ \Illuminate\Support\Carbon::parse($filters['check_in'])->format('M j') }}
                        – {{ \Illuminate\Support\Carbon::parse($filters['check_out'])->format('M j, Y') }}
                        · {{ $guests }} {{ $guests === 1 ? 'guest' : 'guests' }}
                    </span>
                @endif
            </header>

            @if ($errors->any())
                <p class="rooms-error" role="alert">{{ $errors->first() }}</p>
            @endif

            @if ($rooms->isEmpty())
                <div class="rooms-empty" role="status">
                    <h3>No rooms available for your search</h3>
                    <p>Try different dates or guest numbers, or contact us and we’ll be happy to help.</p>
                    <a href="{{ route('rooms.index') }}">Browse all available rooms</a>
                </div>
            @else
                <div class="rooms-result-count">{{ $rooms->count() }} {{ $rooms->count() === 1 ? 'room' : 'rooms' }} available</div>

                <div class="rooms-feature-list">
                    @foreach ($rooms as $room)
                        @php
                            $reservationUrl = route('reservation.create', array_filter([
                                'accommodation_id' => $room->accommodation_id,
                                'check_in' => $filters['check_in'] ?? null,
                                'check_out' => $filters['check_out'] ?? null,
                                'guests' => $filters['guests'] ?? null,
                            ], fn ($value) => $value !== null && $value !== ''));
                        @endphp
                        <article class="rooms-feature-row">
                            <div class="rooms-feature-copy">
                                <span class="rooms-feature-kicker">{{ $room->accommodation_type }}</span>
                                <h3>{{ $room->accommodation_name }}</h3>
                                <p class="rooms-description">{{ $room->description }}</p>
                                <ul>
                                    <li><strong>Occupancy:</strong> Up to {{ $room->capacity }} {{ $room->capacity === 1 ? 'guest' : 'guests' }}</li>
                                    <li><strong>Availability:</strong> {{ isset($filters['check_in']) ? 'Available for your selected dates' : 'Available to reserve' }}</li>
                                </ul>
                                <a class="rooms-book-button" href="{{ $reservationUrl }}">
                                    Reserve this room <span aria-hidden="true">→</span>
                                </a>
                            </div>
                            <div class="rooms-feature-photo">
                                <img src="{{ asset($room->imagePath()) }}" alt="{{ $room->accommodation_name }}" loading="lazy">
                                <span class="rooms-price">₱{{ number_format((float) $room->price_per_night) }} <small>/ night</small></span>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    <x-footer.footer />
</body>
</html>
