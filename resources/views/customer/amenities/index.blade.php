<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Amenities | Amaryllis Cove Resorts</title>
    @vite(['resources/css/app.css', 'resources/scss/app.scss', 'resources/js/main.js'])
</head>
<body class="customer-amenities-page">
    <x-navigation.navi />

    <main>
        <section class="amenities-hero" style="--amenities-hero-image: url('{{ asset('images/signup-hero.jpg') }}')">
            <div class="amenities-hero-inner">
                <div class="amenities-hero-copy">
                    <h1>Make Your Stay Even Better</h1>
                    <p>Add a little extra to your stay.<br class="d-none d-md-block">
                        Select your add-ons when you reserve.</p>
                </div>
                <a class="amenities-hero-button" href="{{ route('rooms.index') }}">Reserve a Room</a>
            </div>
        </section>

        @if ($amenities->isEmpty())
            <section class="amenities-empty" role="status">
                <h2>Amenities are being prepared</h2>
                <p>Please check back soon or browse our available rooms.</p>
                <a href="{{ route('rooms.index') }}">Discover Your Rooms</a>
            </section>
        @else
            @php
                $amenityPhotos = [
                    'images/signup-hero.jpg',
                    'images/bgReservationForm.png',
                    'images/bgRConfirmed.png',
                    'images/login-hero.jpg',
                ];
            @endphp

            <section class="amenities-list" aria-label="Available amenities">
                @foreach ($amenities as $amenity)
                    @php
                        $amenityPhoto = $amenityPhotos[$loop->index % count($amenityPhotos)];
                        $amenityPrice = (float) $amenity->price_per_use;
                        $priceDecimals = $amenityPrice === floor($amenityPrice) ? 0 : 2;
                    @endphp
                    <article class="amenities-feature-row">
                        <div class="amenities-feature-copy">
                            <h2>{{ $amenity->amenity_name }}</h2>
                            @if ($amenity->description)
                                <p>{{ $amenity->description }}</p>
                            @endif
                            @if ($amenity->price_per_use !== null)
                                <p class="amenities-price-copy">
                                    Price: ₱{{ number_format($amenityPrice, $priceDecimals) }} per use
                                </p>
                            @else
                                <p class="amenities-price-copy">Contact us for pricing.</p>
                            @endif
                        </div>
                        <div class="amenities-feature-photo"
                             aria-hidden="true"
                             style="--amenity-photo: url('{{ asset($amenityPhoto) }}')">
                            @if ($amenity->price_per_use !== null)
                                <span class="amenities-price-badge">
                                    ₱{{ number_format($amenityPrice, $priceDecimals) }}
                                </span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </section>

            <section class="amenities-discover">
                <a href="{{ route('rooms.index') }}">Discover Your Rooms</a>
            </section>
        @endif
    </main>

    <x-footer.footer />
</body>
</html>
