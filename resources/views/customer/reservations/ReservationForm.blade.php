<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reservation | Amaryllis Cove Resorts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@vite(['resources/css/app.css'])
</head>
<body class="d-flex flex-column min-vh-100">
    <x-navigation.navi />

    @php
        $selectedRoom = old('room_type');
        if (! isset($rooms[$selectedRoom])) {
            $selectedRoom = array_key_first($rooms);
        }
        $room = $rooms[$selectedRoom];
        $selectedPackage = old('package', 'none');
        $roomsForJs = collect($rooms)->map(fn ($r) => array_merge($r, ['image' => asset($r['image'])]));
    @endphp

    <main class="reservation-page flex-grow-1">
  <div class="reservation-hero" style="background-image: url('{{ asset('images/bgReservationForm.png') }}')" role="img" aria-label="Amaryllis Cove Resorts beachfront"></div>
        <div class="container reservation-container">
            @if (session('success'))
                <div class="alert alert-success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @php
                // If the only errors are the checkboxes, reopen the review step instead of the form
                $ackFields = ['agree_terms', 'agree_policy'];
                $startTab = $errors->any() && count(array_diff($errors->keys(), $ackFields)) === 0 ? 'info' : 'form';
            @endphp
            <div class="reservation-card" data-start-tab="{{ $startTab }}">
                {{-- Tabs --}}
                <div class="res-tabs" role="tablist">
                    <button type="button" class="res-tab active" data-tab="form" role="tab" aria-selected="true">Reservation Form</button>
                    <button type="button" class="res-tab" data-tab="info" role="tab" aria-selected="false">Reservation Information</button>
                </div>

                <form action="{{ route('reservation.store') }}" method="POST" id="reservationForm" class="res-panel" data-panel="form">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger mx-3 mx-md-4 mt-4 mb-0">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Room details --}}
                    <section class="res-room">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-5">
                                <img src="{{ asset($room['image']) }}" alt="{{ $room['name'] }}" id="roomImage" class="res-room-img">
                            </div>

                            <div class="col-lg-7">
                                <div class="res-field res-field-lg">
                                    <label for="room_type">Room Type:</label>
                                    <select name="room_type" id="room_type" class="form-select @error('room_type') is-invalid @enderror">
                                        @foreach ($rooms as $code => $r)
                                            <option value="{{ $code }}" @selected($code === $selectedRoom)>{{ $r['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error('room_type')
                                        <div class="p-2 mt-2 alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="res-field">
                                    <label for="guests">No. of Guests:</label>
                                    <input type="number" name="guests" id="guests" inputmode="numeric"
                                           class="form-control @error('guests') is-invalid @enderror"
                                           min="1" max="{{ $room['capacity'] }}"
                                           placeholder="Max of {{ $room['capacity'] }} guests"
                                           title="Enter a whole number within the room's capacity"
                                           value="{{ old('guests') }}" required>
                                    @error('guests')
                                        <div class="p-2 mt-2 alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="res-field">
                                    <span class="res-label">Price:</span>
                                    <span class="res-value"><span id="roomPrice">₱{{ number_format($room['price']) }}</span> <small>/ night</small></span>
                                </div>

                                <div class="res-field">
                                    <span class="res-label">Amenities:</span>
                                    <span class="res-value" id="roomAmenities">{{ $room['amenities'] }}</span>
                                </div>

                                <div class="res-field">
                                    <label for="check_in">Check-In Date:</label>
                                    <input type="date" name="check_in" id="check_in"
                                           class="form-control @error('check_in') is-invalid @enderror"
                                           min="{{ now()->toDateString() }}"
                                           value="{{ old('check_in') }}" required>
                                    @error('check_in')
                                        <div class="p-2 mt-2 alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="res-field">
                                    <label for="check_out">Check-Out Date:</label>
                                    <input type="date" name="check_out" id="check_out"
                                           class="form-control @error('check_out') is-invalid @enderror"
                                           min="{{ now()->addDay()->toDateString() }}"
                                           value="{{ old('check_out') }}" required>
                                    @error('check_out')
                                        <div class="p-2 mt-2 alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Optional add-ons --}}
                    <section class="res-addons">
                        <h2 class="res-section-title">Optional Add-ons</h2>

                        <h3 class="res-subtitle">Amenities</h3>
                        <div class="row g-3">
                            @foreach ($addons as $code => $addon)
                                <div class="col-md-6">
                                    <x-reservation.addon :code="$code" :addon="$addon" />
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

                    {{-- Price breakdown --}}
                    <section class="res-breakdown">
                        <h2 class="res-section-title">Price Breakdown</h2>
                        <ul class="breakdown-list" id="breakdownList">
                            <li><span>Room (choose your dates)</span><span>—</span></li>
                        </ul>

                        <div class="res-total">
                            <span>Total</span>
                            <span id="totalPrice">₱0</span>
                        </div>
                        <small class="text-muted d-block mt-2">You can review everything on the next step before confirming.</small>

                        <div class="res-actions">
                            <a href="{{ route('dashboard') }}" class="btn res-btn-cancel">Cancel</a>
                            <button type="button" class="btn res-btn-continue" id="continueBtn">Continue</button>
                        </div>
                    </section>
                </form>

                {{-- ================= RESERVATION INFORMATION ================= --}}
                <section class="res-panel res-info" data-panel="info" hidden>
                    <h2 class="res-section-title">Review Your Reservation</h2>
                    <p class="res-info-note">Please check your details. Your booking is only sent once you click Confirm Reservation.</p>

                    <dl class="res-info-list">
                        <dt>Room</dt>      <dd data-info="room">—</dd>
                        <dt>Guests</dt>    <dd data-info="guests">—</dd>
                        <dt>Check-In</dt>  <dd data-info="checkIn">—</dd>
                        <dt>Check-Out</dt> <dd data-info="checkOut">—</dd>
                        <dt>Nights</dt>    <dd data-info="nights">—</dd>
                        <dt>Add-ons</dt>   <dd data-info="addons">None</dd>
                        <dt>Package</dt>   <dd data-info="package">None</dd>
                    </dl>

                    <h3 class="res-subtitle mt-4">Price Breakdown</h3>
                    <ul class="breakdown-list" id="infoBreakdownList"></ul>
                    <div class="res-total">
                        <span>Total</span>
                        <span data-info="total">₱0</span>
                    </div>

                    {{-- Acknowledgement (outside the <form>, so form="reservationForm" links each input to it) --}}
                    <div class="res-ack">
                        <p class="res-ack-title">Acknowledgement</p>

                        <div class="form-check">
                            <input class="form-check-input res-ack-check" type="checkbox" name="agree_terms" id="agree_terms"
                                   value="1" form="reservationForm" @checked(old('agree_terms'))>
                            <label class="form-check-label" for="agree_terms">
                                I agree with the <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener">Privacy &amp; Policy Terms</a>.
                            </label>
                        </div>
                        @error('agree_terms')
                            <div class="p-2 mt-2 alert alert-danger">{{ $message }}</div>
                        @enderror

                        <div class="form-check">
                            <input class="form-check-input res-ack-check" type="checkbox" name="agree_policy" id="agree_policy"
                                   value="1" form="reservationForm" @checked(old('agree_policy'))>
                            <label class="form-check-label" for="agree_policy">
                                I agree with the <a href="{{ route('general-policy') }}" target="_blank" rel="noopener">General Policy</a>.
                            </label>
                        </div>
                        @error('agree_policy')
                            <div class="p-2 mt-2 alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="res-actions res-actions-review">
                        <button type="button" class="btn res-btn-cancel res-btn-back" data-tab="form">Back</button>
                        <a href="{{ route('dashboard') }}" class="btn res-btn-cancel">Cancel</a>
                        <button type="submit" form="reservationForm" class="btn res-btn-continue" id="confirmBtn" disabled>Confirm</button>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <x-footer.footer />
<script id="rooms-data" type="application/json">@json($roomsForJs)</script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const rooms = JSON.parse(document.getElementById('rooms-data').textContent);
        const form = document.getElementById('reservationForm');
        const roomSelect = document.getElementById('room_type');
        const guests = document.getElementById('guests');
        const checkIn = document.getElementById('check_in');
        const checkOut = document.getElementById('check_out');

        const peso = (n) => '₱' + Number(n).toLocaleString('en-PH');
        const formatDate = (v) => v
            ? new Date(v + 'T00:00:00').toLocaleDateString('en-PH', { month: 'long', day: 'numeric', year: 'numeric' })
            : '—';

        function getNights() {
            if (!checkIn.value || !checkOut.value) return 0;
            const diff = (new Date(checkOut.value) - new Date(checkIn.value)) / 86400000;
            return diff > 0 ? Math.round(diff) : 0;
        }

        // Update the photo, price, amenities and guest limit for the chosen room
        function updateRoom() {
            const room = rooms[roomSelect.value];
            const img = document.getElementById('roomImage');
            img.src = room.image;
            img.alt = room.name;
            document.getElementById('roomPrice').textContent = peso(room.price);
            document.getElementById('roomAmenities').textContent = room.amenities;
            guests.max = room.capacity;
            guests.placeholder = `Max of ${room.capacity} guests`;
        }

        // Check-out must be at least one day after check-in
        function updateDates() {
            if (!checkIn.value) return;
            const next = new Date(checkIn.value);
            next.setUTCDate(next.getUTCDate() + 1);
            checkOut.min = next.toISOString().slice(0, 10);
            if (checkOut.value && checkOut.value <= checkIn.value) checkOut.value = '';
        }

        function setInfo(key, value) {
            const el = document.querySelector(`[data-info="${key}"]`);
            if (el) el.textContent = value;
        }

        function render() {
            const room = rooms[roomSelect.value];
            const nights = getNights();
            const lines = [];
            const addonNames = [];
            let total = 0;

            if (nights) {
                const cost = room.price * nights;
                total += cost;
                lines.push([`Room (${nights} night${nights > 1 ? 's' : ''} × ${peso(room.price)})`, cost]);
            } else {
                lines.push(['Room (choose your dates)', null]);
            }

            form.querySelectorAll('.addon').forEach((card) => {
                const on = card.querySelector('.addon-toggle').checked;
                const inputs = [...card.querySelectorAll('.addon-input')];

                card.classList.toggle('is-active', on);
                inputs.forEach((input) => {
                    input.disabled = !on;
                    // Same limits as the server: guests ≤ booking guests, days ≤ nights, max 2 trips
                    if (input.dataset.unit === 'guests') input.max = guests.value || room.capacity;
                    if (input.dataset.unit === 'days') nights ? (input.max = nights) : input.removeAttribute('max');
                    if (input.dataset.unit === 'trips') input.max = 2;
                });

                const qty = inputs.reduce((product, input) => product * Math.max(parseInt(input.value, 10) || 0, 0), 1);
                const subtotal = on ? qty * Number(card.dataset.price) : 0;
                card.querySelector('[data-subtotal]').textContent = peso(subtotal);

                if (on) {
                    const detail = inputs.map((input) => `${input.value || 0} ${input.dataset.unit}`).join(' × ');
                    lines.push([`${card.dataset.label} (${detail})`, subtotal]);
                    addonNames.push(card.dataset.label);
                    total += subtotal;
                }
            });

            const pkg = form.querySelector('input[name="package"]:checked');
            if (pkg && pkg.value !== 'none') {
                const price = Number(pkg.dataset.price);
                lines.push([pkg.dataset.label, price]);
                total += price;
            }

            // Fill both breakdown lists (form step and review step)
            ['breakdownList', 'infoBreakdownList'].forEach((id) => {
                const list = document.getElementById(id);
                list.innerHTML = '';
                lines.forEach(([label, amount]) => {
                    const li = document.createElement('li');
                    const name = document.createElement('span');
                    const value = document.createElement('span');
                    name.textContent = label;
                    value.textContent = amount === null ? '—' : peso(amount);
                    li.append(name, value);
                    list.append(li);
                });
            });
            document.getElementById('totalPrice').textContent = peso(total);

            // Reservation Information tab
            setInfo('room', room.name);
            setInfo('guests', guests.value || '—');
            setInfo('checkIn', formatDate(checkIn.value));
            setInfo('checkOut', formatDate(checkOut.value));
            setInfo('nights', nights || '—');
            setInfo('addons', addonNames.join(', ') || 'None');
            setInfo('package', pkg && pkg.value !== 'none' ? pkg.dataset.label : 'None');
            document.querySelectorAll('[data-info="total"]').forEach((el) => { el.textContent = peso(total); });
        }

        // Switch between the two steps
        function showTab(target) {
            document.querySelectorAll('.res-tab').forEach((tab) => {
                const active = tab.dataset.tab === target;
                tab.classList.toggle('active', active);
                tab.setAttribute('aria-selected', active);
            });
            document.querySelectorAll('[data-panel]').forEach((panel) => {
                panel.hidden = panel.dataset.panel !== target;
            });
            document.querySelector('.reservation-card').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Continue: check the form first, then go to the review step
        function goToReview() {
            if (!form.hidden) {
                render();
                if (!form.reportValidity()) return; // shows the browser's message on the first invalid field
            }
            showTab('info');
        }

        document.getElementById('continueBtn').addEventListener('click', goToReview);

        document.querySelectorAll('[data-tab]').forEach((button) => {
            button.addEventListener('click', () => {
                button.dataset.tab === 'info' ? goToReview() : showTab('form');
            });
        });

        // Confirm only unlocks when both acknowledgement boxes are checked
        const ackChecks = document.querySelectorAll('.res-ack-check');
        const confirmBtn = document.getElementById('confirmBtn');
        function updateConfirm() {
            confirmBtn.disabled = ![...ackChecks].every((box) => box.checked);
        }
        ackChecks.forEach((box) => box.addEventListener('change', updateConfirm));
        updateConfirm();

        // Prevent double booking from clicking Confirm twice
        form.addEventListener('submit', () => {
            const confirmBtn = document.getElementById('confirmBtn');
            confirmBtn.disabled = true;
            confirmBtn.textContent = 'Submitting…';
        });

        roomSelect.addEventListener('change', updateRoom);
        checkIn.addEventListener('change', updateDates);
        form.addEventListener('input', render);
        form.addEventListener('change', render);

        updateRoom();
        updateDates();
        render();

        if (document.querySelector('.reservation-card').dataset.startTab === 'info') showTab('info');
    });
    </script>
</body>
</html>