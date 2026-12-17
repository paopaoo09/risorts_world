<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Discover rooms, resort experiences and availability at Amaryllis Cove Resorts.">
    <title>Amaryllis Cove Resorts | Your stay by the sea</title>
    @vite(['resources/css/app.css', 'resources/scss/app.scss', 'resources/js/main.js'])
</head>
<body class="customer-landing">
    <x-navigation.navi />

    <main>
        <section class="landing-hero" style="--landing-hero-image: url('{{ asset('images/signup-hero.jpg') }}')">
            <div class="landing-hero-content">
                <p class="landing-eyebrow">Amaryllis Cove Resorts</p>
                <h1>Book a<br>Resort Room</h1>
                <a class="landing-hero-link" href="#rooms">Discover your stay <span aria-hidden="true">↓</span></a>
            </div>
        </section>

        <div class="landing-search-wrap">
            <form class="landing-search" action="{{ route('home') }}" method="GET">
                <div class="landing-search-heading">
                    <span class="landing-search-mark" aria-hidden="true">✦</span>
                    <div>
                        <strong>Find your escape</strong>
                        <span>Check dates and discover a room for your stay</span>
                    </div>
                </div>
                <label class="landing-search-field">
                    <span>Check in</span>
                    <input type="date" name="check_in" min="{{ today()->toDateString() }}"
                           value="{{ old('check_in', $search['check_in'] ?? '') }}" required>
                </label>
                <label class="landing-search-field">
                    <span>Check out</span>
                    <input type="date" name="check_out" min="{{ today()->addDay()->toDateString() }}"
                           value="{{ old('check_out', $search['check_out'] ?? '') }}" required>
                </label>
                <label class="landing-search-field landing-search-guests">
                    <span>Guests</span>
                    <select name="guests" aria-label="Number of guests">
                        @foreach (range(1, 8) as $guestCount)
                            <option value="{{ $guestCount }}" @selected((int) old('guests', $search['guests'] ?? 2) === $guestCount)>
                                {{ $guestCount }} {{ $guestCount === 1 ? 'guest' : 'guests' }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <button class="landing-search-submit" type="submit">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 4.5 4.5"></path></svg>
                    Search rooms
                </button>
            </form>
            @if ($errors->any())
                <p class="landing-search-error" role="alert">{{ $errors->first() }}</p>
            @endif
        </div>

        <section class="landing-section landing-rooms" id="rooms">
            <div class="landing-section-heading">
                @if ($availableRooms !== null)
                    <p class="landing-eyebrow landing-eyebrow-dark">Your dates, your getaway</p>
                    <h2>Available Rooms</h2>
                    <p class="landing-section-intro">
                        {{ \Illuminate\Support\Carbon::parse($search['check_in'])->format('M j') }}
                        – {{ \Illuminate\Support\Carbon::parse($search['check_out'])->format('M j, Y') }}
                        <span aria-hidden="true">·</span> {{ (int) ($search['guests'] ?? 2) }}
                        {{ (int) ($search['guests'] ?? 2) === 1 ? 'guest' : 'guests' }}
                    </p>
                @else
                    <p class="landing-eyebrow landing-eyebrow-dark">Find your place in paradise</p>
                    <h2>Rooms</h2>
                    <p class="landing-section-intro">From cozy couples’ stays to family escapes, there’s a room for you.</p>
                @endif
            </div>

            @if ($availableRooms !== null)
                @if ($availableRooms->isNotEmpty())
                    <div class="landing-room-grid">
                        @foreach ($availableRooms as $room)
                            @php
                                $roomName = strtolower($room->accommodation_name);
                                $roomImage = str_contains($roomName, 'family')
                                    ? 'images/RFamily.jpg'
                                    : (str_contains($roomName, 'deluxe') ? 'images/RDeluxe.jpg' : 'images/RStandard.jpg');
                            @endphp
                            <article class="landing-room-card">
                                <img src="{{ asset($roomImage) }}" alt="{{ $room->accommodation_name }}" loading="lazy">
                                <div class="landing-room-copy">
                                    <h3>{{ $room->accommodation_name }}</h3>
                                    <p>{{ $room->description ?: 'A comfortable room for a peaceful coastal stay.' }}</p>
                                    <div class="landing-room-meta">
                                        <span>Up to {{ $room->capacity }} guests</span>
                                        <strong>₱{{ number_format((float) $room->price_per_night) }} <small>/ night</small></strong>
                                    </div>
                                    <a class="landing-text-link" href="{{ route('reservation.create', [
                                        'accommodation_id' => $room->accommodation_id,
                                        'check_in' => $search['check_in'],
                                        'check_out' => $search['check_out'],
                                        'guests' => $search['guests'] ?? 2,
                                    ]) }}">Continue to reservation <span aria-hidden="true">→</span></a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="landing-no-rooms" role="status">
                        <span aria-hidden="true">☼</span>
                        <div>
                            <h3>No rooms available for these dates</h3>
                            <p>Try different dates or a smaller group. We’d love to welcome you soon.</p>
                        </div>
                    </div>
                @endif
            @else
                <div class="landing-room-grid">
                    <article class="landing-room-card">
                        <img src="{{ asset('images/RStandard.jpg') }}" alt="Warm, comfortable Cove Standard Room" loading="lazy">
                        <div class="landing-room-copy">
                            <h3>Cove Standard Room</h3>
                            <p>Cozy queen room with a garden view, perfect for couples or solo stays.</p>
                            <a class="landing-text-link" href="{{ route('rooms.index') }}">Explore room <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                    <article class="landing-room-card">
                        <img src="{{ asset('images/RDeluxe.jpg') }}" alt="Seaside Deluxe Room with a relaxing view" loading="lazy">
                        <div class="landing-room-copy">
                            <h3>Seaside Deluxe Room</h3>
                            <p>King bed and private balcony facing the sea, ideal for a relaxing getaway.</p>
                            <a class="landing-text-link" href="{{ route('rooms.index') }}">Explore room <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                    <article class="landing-room-card">
                        <img src="{{ asset('images/RFamily.jpg') }}" alt="Spacious Amaryllis Family Suite" loading="lazy">
                        <div class="landing-room-copy">
                            <h3>Amaryllis Family Suite</h3>
                            <p>Two-bedroom suite with a living area and terrace, made for family trips.</p>
                            <a class="landing-text-link" href="{{ route('rooms.index') }}">Explore room <span aria-hidden="true">→</span></a>
                        </div>
                    </article>
                </div>
            @endif
        </section>

        <section class="landing-section landing-gallery" id="gallery">
            <div class="landing-section-heading">
                <p class="landing-eyebrow landing-eyebrow-dark">A little look around</p>
                <h2>Gallery</h2>
                <p class="landing-section-intro">Tucked behind limestone cliffs, our hidden bay is made for slow mornings and sea-view evenings.</p>
            </div>

            <div class="landing-carousel" data-gallery-carousel aria-label="Resort gallery">
                <div class="landing-carousel-track" data-gallery-track>
                    <figure class="landing-gallery-slide">
                        <img src="{{ asset('images/bgRConfirmed.png') }}" alt="Sunlit resort lounge with comfortable seating" loading="lazy">
                        <figcaption>Settle into the slower pace</figcaption>
                    </figure>
                    <figure class="landing-gallery-slide">
                        <img src="{{ asset('images/bgReservationForm.png') }}" alt="Resort pool surrounded by palms at sunset" loading="lazy">
                        <figcaption>Unwind by the water</figcaption>
                    </figure>
                    <figure class="landing-gallery-slide">
                        <img src="{{ asset('images/signup-hero.jpg') }}" alt="A quiet tropical beach with loungers beside clear water" loading="lazy">
                        <figcaption>Find your quiet place by the sea</figcaption>
                    </figure>
                    <figure class="landing-gallery-slide">
                        <img src="{{ asset('images/RDeluxe.jpg') }}" alt="Deluxe guest room with a wide city view" loading="lazy">
                        <figcaption>Room to relax and recharge</figcaption>
                    </figure>
                    <figure class="landing-gallery-slide">
                        <img src="{{ asset('images/RFamily.jpg') }}" alt="Family suite with a cozy lounge area" loading="lazy">
                        <figcaption>Space for the whole family</figcaption>
                    </figure>
                    <figure class="landing-gallery-slide">
                        <img src="{{ asset('images/RStandard.jpg') }}" alt="Comfortable standard guest room" loading="lazy">
                        <figcaption>Your own cozy corner of the cove</figcaption>
                    </figure>
                </div>
                <div class="landing-carousel-controls">
                    <span class="landing-carousel-note">The cove, at a glance</span>
                    <div class="landing-carousel-buttons">
                        <button type="button" data-gallery-prev aria-label="Show previous gallery images">
                            <span aria-hidden="true">←</span>
                        </button>
                        <button type="button" data-gallery-next aria-label="Show next gallery images">
                            <span aria-hidden="true">→</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="landing-story" id="story">
            <div class="landing-story-inner">
                <p class="landing-eyebrow landing-eyebrow-dark">A place with a story</p>
                <h2>The story behind the cove</h2>
                <p>
                    Amaryllis Cove Resorts began with the discovery of a quiet stretch of coast, where limestone cliffs meet a sheltered bay and the sea sets the pace of each day. Far from the bustle, this natural hideaway became a place to reconnect with the landscape and with one another.
                </p>
                <p>
                    Inspired by the vivid amaryllis blooms that brighten the shoreline, we created a welcoming retreat shaped by its surroundings. Here, thoughtful comforts, warm hospitality and the beauty of the cove come together for stays worth remembering.
                </p>
            </div>
        </section>
    </main>

    <x-footer.footer />
</body>
</html>
