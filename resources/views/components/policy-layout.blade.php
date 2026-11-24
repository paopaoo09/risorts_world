@props(['title'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Amaryllis Cove Resorts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="d-flex flex-column min-vh-100">
    <x-navigation.navi />

    <main class="reservation-page flex-grow-1">
        <div class="reservation-hero" role="img" aria-label="Amaryllis Cove Resorts beachfront"></div>

        <div class="container reservation-container">
            <article class="res-confirm-card policy-page">
                <h1 class="res-confirm-title">{{ $title }}</h1>

                {{ $slot }}

                <p class="policy-contact">
                    Should you have any concerns, reach us at
                    <a href="tel:+639282848384">(+63) 928-284-8384</a> &amp;
                    <a href="mailto:reservation.amarylis@gmail.com">reservation.amarylis@gmail.com</a>
                </p>
            </article>
        </div>
    </main>

    <x-footer.footer />
</body>
</html>