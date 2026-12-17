<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reservation | Amaryllis Cove Resorts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/scss/app.scss', 'resources/js/main.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <x-navigation.navi />

    @php
        $selectedRoom = old('accommodation_id', $selectedRoom);
        $room = $rooms[$selectedRoom];
        $selectedPackage = old('package', $draft['package_code'] ?? 'none');
    @endphp

    <main class="reservation-page flex-grow-1">
        <div class="reservation-hero" style="background-image: url('{{ asset('images/bgReservationForm.png') }}')" role="img" aria-label="Amaryllis Cove Resorts"></div>
        <div class="container reservation-container">
            <div class="reservation-card">
                <header class="res-form-heading">
                    <span>Plan your stay</span>
                    <h1>Reservation Form</h1>
                    <p>Choose your room, dates and any extras. You’ll be able to review everything before confirming.</p>
                </header>

                @if ($errors->any())
                    <div class="alert alert-danger mx-3 mx-md-4 mt-4 mb-0" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('reservation.store') }}" method="POST" id="reservationForm">
                    @csrf

                    <section class="res-room">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-5">
                                <img src="{{ $room['image'] }}" alt="{{ $room['name'] }}" id="roomImage" class="res-room-img">
                            </div>
                            <div class="col-lg-7">
                                <div class="res-field res-field-lg">
                                    <label for="accommodation_id">Room:</label>
                                    <select name="accommodation_id" id="accommodation_id" class="form-select @error('accommodation_id') is-invalid @enderror">
                                        @foreach ($rooms as $roomId => $roomOption)
                                            <option value="{{ $roomId }}" @selected((string) $roomId === (string) $selectedRoom)>
                                                {{ $roomOption['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('accommodation_id')
                                        <div class="p-2 mt-2 alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="res-field">
                                    <label for="guests">No. of Guests:</label>
                                    <input type="number" name="guests" id="guests" inputmode="numeric"
                                           class="form-control @error('guests') is-invalid @enderror"
                                           min="1" max="{{ $room['capacity'] }}" placeholder="Max of {{ $room['capacity'] }} guests"
                                           value="{{ old('guests', $draft['guests'] ?? request('guests')) }}" required>
                                    @error('guests')
                                        <div class="p-2 mt-2 alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="res-field">
                                    <span class="res-label">Price:</span>
                                    <span class="res-value"><span id="roomPrice">₱{{ number_format($room['price']) }}</span> <small>/ night</small></span>
                                </div>

                                <div class="res-field">
                                    <span class="res-label">Room Details:</span>
                                    <span class="res-value" id="roomAmenities">{{ $room['amenities'] }}</span>
                                </div>

                                <div class="res-field">
                                    <label for="check_in">Check-In Date:</label>
                                    <input type="date" name="check_in" id="check_in"
                                           class="form-control @error('check_in') is-invalid @enderror"
                                           min="{{ today()->toDateString() }}"
                                           value="{{ old('check_in', $draft['check_in_date'] ?? request('check_in')) }}" required>
                                    @error('check_in')
                                        <div class="p-2 mt-2 alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="res-field">
                                    <label for="check_out">Check-Out Date:</label>
                                    <input type="date" name="check_out" id="check_out"
                                           class="form-control @error('check_out') is-invalid @enderror"
                                           min="{{ today()->addDay()->toDateString() }}"
                                           value="{{ old('check_out', $draft['check_out_date'] ?? request('check_out')) }}" required>
                                    @error('check_out')
                                        <div class="p-2 mt-2 alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="res-addons">
                        <h2 class="res-section-title">Optional Add-ons</h2>
                        <h3 class="res-subtitle">Amenities</h3>
                        <div class="row g-3">
                            @foreach ($addons as $code => $addon)
                                <div class="col-md-6">
                                    <x-reservation.addon :code="$code" :addon="$addon" :draft="$draft" />
                                </div>
                            @endforeach
                        </div>

                        <h3 class="res-subtitle mt-4">Packages</h3>
                        <div class="res-packages">
                            @foreach ($packages as $code => $package)
                                <div class="form-check res-package">
                                    <input class="form-check-input" type="radio" name="package"
                                           id="package_{{ $code }}" value="{{ $code }}"
                                           data-label="{{ $package['label'] }}"
                                           data-price="{{ $package['price'] }}"
                                           @checked($selectedPackage === $code)>
                                    <label class="form-check-label" for="package_{{ $code }}">
                                        {{ $package['label'] }}
                                        @if ($package['price'])
                                            (₱{{ number_format($package['price']) }})
                                        @endif
                                        @if (count($package['items']))
                                            <span class="res-package-items">
                                                @foreach ($package['items'] as $item)
                                                    <span>{{ $item }}</span>
                                                @endforeach
                                            </span>
                                        @endif
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('package')
                            <div class="p-2 mt-2 alert alert-danger">{{ $message }}</div>
                        @enderror
                    </section>

                    <section class="res-breakdown">
                        <h2 class="res-section-title">Price Breakdown</h2>
                        <ul class="breakdown-list" id="breakdownList">
                            <li><span>Room (choose your dates)</span><span>—</span></li>
                        </ul>
                        <div class="res-total">
                            <span>Total</span>
                            <span id="totalPrice">₱0</span>
                        </div>
                        <div class="res-actions">
                            <a href="{{ route('rooms.index') }}" class="btn res-btn-cancel">Cancel</a>
                            <button type="submit" class="btn res-btn-continue" id="continueBtn">Continue</button>
                        </div>
                    </section>
                </form>
            </div>
        </div>
    </main>

    <x-footer.footer />
    <script id="rooms-data" type="application/json">@json($rooms)</script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const rooms = JSON.parse(document.getElementById('rooms-data').textContent);
            const form = document.getElementById('reservationForm');
            const roomSelect = document.getElementById('accommodation_id');
            const guests = document.getElementById('guests');
            const checkIn = document.getElementById('check_in');
            const checkOut = document.getElementById('check_out');
            const continueButton = document.getElementById('continueBtn');
            const peso = (value) => '₱' + Number(value).toLocaleString('en-PH');

            function getNights() {
                if (!checkIn.value || !checkOut.value) return 0;
                const start = new Date(`${checkIn.value}T00:00:00Z`);
                const end = new Date(`${checkOut.value}T00:00:00Z`);
                return Math.max(0, Math.round((end - start) / 86400000));
            }

            function updateRoom() {
                const room = rooms[roomSelect.value];
                document.getElementById('roomImage').src = room.image;
                document.getElementById('roomImage').alt = room.name;
                document.getElementById('roomPrice').textContent = peso(room.price);
                document.getElementById('roomAmenities').textContent = room.amenities;
                guests.max = room.capacity;
                guests.placeholder = `Max of ${room.capacity} guests`;
                if (Number(guests.value) > Number(room.capacity)) guests.value = room.capacity;
                render();
            }

            function updateCheckOutMinimum() {
                if (!checkIn.value) return;
                const date = new Date(`${checkIn.value}T00:00:00Z`);
                date.setUTCDate(date.getUTCDate() + 1);
                checkOut.min = date.toISOString().slice(0, 10);
                if (checkOut.value && checkOut.value < checkOut.min) checkOut.value = '';
            }

            function render() {
                const room = rooms[roomSelect.value];
                const nights = getNights();
                const lines = [];
                let total = 0;

                if (nights > 0) {
                    const roomTotal = Number(room.price) * nights;
                    lines.push([`${room.name} (${nights} ${nights === 1 ? 'night' : 'nights'} × ${peso(room.price)})`, roomTotal]);
                    total += roomTotal;
                } else {
                    lines.push(['Room (choose your dates)', null]);
                }

                form.querySelectorAll('.addon').forEach((card) => {
                    const enabled = card.querySelector('.addon-toggle').checked;
                    const inputs = [...card.querySelectorAll('.addon-input')];
                    card.classList.toggle('is-active', enabled);

                    inputs.forEach((input) => {
                        input.disabled = !enabled;
                        input.required = enabled;
                        if (input.dataset.unit === 'guests') input.max = guests.value || room.capacity;
                        if (input.dataset.unit === 'days' && nights) input.max = nights;
                        if (input.dataset.unit === 'trips') input.max = 2;
                    });

                    const quantity = inputs.reduce((product, input) => product * (Number(input.value) || 0), 1);
                    const subtotal = enabled ? quantity * Number(card.dataset.price) : 0;
                    card.querySelector('[data-subtotal]').textContent = peso(subtotal);
                    if (enabled) {
                        const details = inputs.map((input) => `${input.value || 0} ${input.dataset.unit}`).join(' × ');
                        lines.push([`${card.dataset.label} (${details})`, subtotal]);
                        total += subtotal;
                    }
                });

                const selectedPackage = form.querySelector('input[name="package"]:checked');
                if (selectedPackage && selectedPackage.value !== 'none') {
                    const price = Number(selectedPackage.dataset.price);
                    lines.push([selectedPackage.dataset.label, price]);
                    total += price;
                }

                const list = document.getElementById('breakdownList');
                list.replaceChildren(...lines.map(([label, amount]) => {
                    const item = document.createElement('li');
                    const name = document.createElement('span');
                    const price = document.createElement('span');
                    name.textContent = label;
                    price.textContent = amount === null ? '—' : peso(amount);
                    item.append(name, price);
                    return item;
                }));
                document.getElementById('totalPrice').textContent = peso(total);
            }

            roomSelect.addEventListener('change', updateRoom);
            checkIn.addEventListener('change', updateCheckOutMinimum);
            form.addEventListener('input', render);
            form.addEventListener('change', render);
            form.addEventListener('submit', () => {
                continueButton.disabled = true;
                continueButton.textContent = 'Preparing review…';
            });

            updateCheckOutMinimum();
            updateRoom();
        });
    </script>
</body>
</html>
