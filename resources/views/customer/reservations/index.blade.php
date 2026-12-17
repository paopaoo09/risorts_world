<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="View your upcoming and past reservations at Amaryllis Cove Resorts.">
    <title>My Reservations | Amaryllis Cove Resorts</title>
    @vite(['resources/css/app.css', 'resources/scss/app.scss', 'resources/js/main.js'])
</head>
<body class="customer-reservations-page">
    <x-navigation.navi />

    <main>
        <section class="customer-reservations-hero" style="--reservations-hero-image: url('{{ asset('images/bgRConfirmed.png') }}')">
            <div class="customer-reservations-hero-copy">
                <p class="reservations-eyebrow">Your Amaryllis Cove account</p>
                <h1>My Reservations</h1>
                <p>Keep track of your stays and reservation details in one place.</p>
            </div>
            <a class="reservations-browse-link" href="{{ route('rooms.index') }}">Find another stay</a>
        </section>

        <section class="customer-reservations-content" aria-labelledby="reservation-list-title">
            <header class="customer-reservations-heading">
                <div>
                    <p class="reservations-eyebrow reservations-eyebrow-dark">A little getaway, all in order</p>
                    <h2 id="reservation-list-title">Your stays</h2>
                    <p>Review dates, guests, payment totals, and the current status of each booking.</p>
                </div>
                <span class="reservations-total">{{ $counts['All'] }} {{ \Illuminate\Support\Str::plural('reservation', $counts['All']) }}</span>
            </header>

            <nav class="customer-reservation-filters" aria-label="Filter reservations">
                @foreach (['All', 'Pending', 'Approved', 'Declined'] as $filter)
                    <a href="{{ route('customer.reservations.index', ['status' => $filter]) }}"
                       @class(['customer-reservation-filter', 'active' => $status === $filter])>
                        {{ $filter }} <span>{{ $counts[$filter] }}</span>
                    </a>
                @endforeach
            </nav>

            @if ($reservations->isEmpty())
                <div class="customer-reservations-empty" role="status">
                    <span class="reservations-empty-mark" aria-hidden="true">✦</span>
                    <h3>No {{ $status === 'All' ? '' : strtolower($status).' ' }}reservations yet</h3>
                    <p>
                        @if ($status === 'All')
                            Your confirmed booking requests will appear here. Ready to plan your next stay?
                        @else
                            There are no {{ strtolower($status) }} reservations to show.
                        @endif
                    </p>
                    <a href="{{ route('rooms.index') }}">Explore available rooms</a>
                </div>
            @else
                <div class="customer-reservation-list">
                    @foreach ($reservations as $reservation)
                        @php
                            $reservationStatus = strtolower($reservation->reservation_status);
                            $statusLabel = in_array($reservationStatus, ['denied', 'declined'], true)
                                ? 'Declined'
                                : ucfirst($reservationStatus);
                            $statusClass = match ($reservationStatus) {
                                'approved' => 'approved',
                                'denied', 'declined', 'cancelled', 'canceled' => 'declined',
                                default => 'pending',
                            };
                            $details = $reservation->reservation_details ?? [];
                            $extras = collect($details['addons'] ?? []);
                            if (! empty($details['package'])) {
                                $extras->prepend($details['package']);
                            }
                            $checkIn = \Illuminate\Support\Carbon::parse($reservation->check_in_date);
                            $checkOut = \Illuminate\Support\Carbon::parse($reservation->check_out_date);
                        @endphp

                        <article class="customer-reservation-card">
                            <header class="customer-reservation-card-header">
                                <div>
                                    <span class="reservation-reference">Reservation #{{ $reservation->reservation_id }}</span>
                                    <p class="reservation-booked-date">
                                        Booked {{ $reservation->created_at->format('M j, Y') }}
                                    </p>
                                </div>
                                <span class="reservation-status reservation-status-{{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </header>

                            <div class="customer-reservation-card-body">
                                <div class="customer-reservation-room">
                                    <img src="{{ asset($reservation->accommodation->imagePath()) }}"
                                         alt="{{ $reservation->accommodation->accommodation_name }}"
                                         loading="lazy">
                                    <div>
                                        <span class="reservation-room-type">{{ $reservation->accommodation->accommodation_type }}</span>
                                        <h3>{{ $reservation->accommodation->accommodation_name }}</h3>
                                        <p>{{ $reservation->accommodation->description }}</p>
                                    </div>
                                </div>

                                <dl class="customer-reservation-details">
                                    <div>
                                        <dt>Check-in</dt>
                                        <dd>{{ $checkIn->format('M j, Y') }}</dd>
                                    </div>
                                    <div>
                                        <dt>Check-out</dt>
                                        <dd>{{ $checkOut->format('M j, Y') }}</dd>
                                    </div>
                                    <div>
                                        <dt>Guests</dt>
                                        <dd>{{ $reservation->guest_count }} {{ \Illuminate\Support\Str::plural('guest', $reservation->guest_count) }}</dd>
                                    </div>
                                    <div>
                                        <dt>Total</dt>
                                        <dd>₱{{ number_format((float) $reservation->total_price, 2) }}</dd>
                                    </div>
                                </dl>

                                @if ($extras->isNotEmpty())
                                    <div class="customer-reservation-extras">
                                        <span>Included in your stay</span>
                                        <div>
                                            @foreach ($extras as $extra)
                                                <span>{{ $extra }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <footer class="customer-reservation-card-footer">
                                <span>{{ max(0, $checkIn->diffInDays($checkOut)) }} {{ \Illuminate\Support\Str::plural('night', $checkIn->diffInDays($checkOut)) }} at the cove</span>
                                <a href="{{ route('reservation.receipt', $reservation) }}">
                                    View reservation details <span aria-hidden="true">→</span>
                                </a>
                            </footer>
                        </article>
                    @endforeach
                </div>

                @if ($reservations->hasPages())
                    <nav class="customer-reservations-pagination" aria-label="Reservation pages">
                        @if ($reservations->onFirstPage())
                            <span class="disabled">Previous</span>
                        @else
                            <a href="{{ $reservations->previousPageUrl() }}">Previous</a>
                        @endif
                        <span>Page {{ $reservations->currentPage() }} of {{ $reservations->lastPage() }}</span>
                        @if ($reservations->hasMorePages())
                            <a href="{{ $reservations->nextPageUrl() }}">Next</a>
                        @else
                            <span class="disabled">Next</span>
                        @endif
                    </nav>
                @endif
            @endif
        </section>
    </main>

    <x-footer.footer />
</body>
</html>
