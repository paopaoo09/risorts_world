<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Manage your Amaryllis Cove Resorts account and security settings.">
    <title>My Account | Amaryllis Cove Resorts</title>
    @vite(['resources/css/app.css', 'resources/scss/app.scss', 'resources/js/main.js'])
    @livewireStyles
</head>
<body class="customer-profile-page">
    <x-navigation.navi />
    <x-banner />

    <main>
        <section class="customer-profile-hero" style="--profile-hero-image: url('{{ asset('images/signup-hero.jpg') }}')">
            <div class="customer-profile-hero-copy">
                <p class="profile-eyebrow">Your resort account</p>
                <h1>Welcome back, {{ auth()->user()->full_name }}</h1>
                <p>Manage your personal details, password, and account security.</p>
            </div>
            <div class="profile-guest-card">
                <div class="profile-guest-avatar" aria-hidden="true">
                    {{ strtoupper(mb_substr(auth()->user()->full_name, 0, 1)) }}
                </div>
                <div>
                    <strong>{{ auth()->user()->full_name }}</strong>
                    <span>{{ auth()->user()->email }}</span>
                    <small>Amaryllis Cove guest</small>
                </div>
            </div>
        </section>

        <section class="customer-profile-content" aria-label="Account settings">
            <nav class="profile-section-nav" aria-label="Profile sections">
                <a href="#profile-information">Personal information</a>
                <a href="#password-security">Password</a>
                @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                    <a href="#two-factor-security">Two-factor security</a>
                @endif
                <a href="#active-sessions">Active sessions</a>
                @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                    <a href="#delete-account">Delete account</a>
                @endif
                @if (auth()->user()->isCustomer())
                    <a class="profile-reservations-link" href="{{ route('customer.reservations.index') }}">
                        View my reservations <span aria-hidden="true">→</span>
                    </a>
                @endif
            </nav>

            <div class="profile-settings-stack">
                @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                    <section id="profile-information" class="profile-setting-panel">
                        @livewire('profile.update-profile-information-form')
                    </section>
                @endif

                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                    <section id="password-security" class="profile-setting-panel">
                        @livewire('profile.update-password-form')
                    </section>
                @endif

                @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                    <section id="two-factor-security" class="profile-setting-panel">
                        @livewire('profile.two-factor-authentication-form')
                    </section>
                @endif

                <section id="active-sessions" class="profile-setting-panel">
                    @livewire('profile.logout-other-browser-sessions-form')
                </section>

                @if (Laravel\Jetstream\Jetstream::hasAccountDeletionFeatures())
                    <section id="delete-account" class="profile-setting-panel profile-delete-panel">
                        @livewire('profile.delete-user-form')
                    </section>
                @endif
            </div>
        </section>
    </main>

    <x-footer.footer />

    @stack('modals')
    @livewireScripts
</body>
</html>
