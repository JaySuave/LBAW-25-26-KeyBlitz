<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'KeyBlitz - Game Key Marketplace')</title>

    <!-- Open Graph Tags (page-specific via @push('meta'), or default below) -->
    @stack('meta')
    
    <!-- Default Open Graph Tags (fallback if no page-specific tags) -->
    <meta property="og:title" content="@yield('title', 'KeyBlitz - Game Key Marketplace')">
    <meta property="og:description" content="Buy and sell game keys safely. Instant delivery, secure payments, and trusted sellers.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:image" content="{{ asset('images/og-image.png') }}">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/milligram.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tooltips.css') }}">
    @if (request()->routeIs('login', 'register', 'password.request', 'password.email', 'password.reset'))
        <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    @endif
    @if (request()->routeIs('profile.show'))
        <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
    @endif
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/game.css') }}">
    <link rel="stylesheet" href="{{ asset('css/print.css') }}" media="print">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="{{ asset('js/theme.js') }}" defer></script>

</head>
<body class="{{ request()->routeIs('home') ? 'home-page' : 'page-shell' }}">
    <!-- Skip to main content link for accessibility -->
    <a href="#main-content" class="skip-to-content">Skip to main content</a>
    
    <nav class="navigation">
        <div class="container">
            <a class="navigation-title" href="{{ url('/') }}">
                KeyBlitz
            </a>
            
            <ul class="navigation-list">
                @php
                    $unreadNotifications = Auth::check()
                        ? \App\Models\Notification::where('user_id', Auth::id())->where('read', false)->orderByDesc('date')->take(5)->get()
                        : collect();
                    $notificationCount = $unreadNotifications->count();
                @endphp

                <li class="navigation-item"><a href="{{ route('games.index') }}" class="{{ request()->routeIs('games.*') ? 'active' : '' }}">Games</a></li>
                <li class="navigation-item"><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a></li>
                <li class="navigation-item"><a href="{{ route('faq') }}" class="{{ request()->routeIs('faq') ? 'active' : '' }}">FAQ</a></li>
                <li class="navigation-item"><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>

                <li class="navigation-item">
                    <button id="theme-toggle" class="theme-toggle" aria-label="Toggle theme" title="Toggle light/dark mode">
                        <svg class="sun-icon" role="img" aria-label="Light mode" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="4" fill="currentColor"/>
                            <line x1="12" y1="1" x2="12" y2="3"/>
                            <line x1="12" y1="21" x2="12" y2="23"/>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                            <line x1="1" y1="12" x2="3" y2="12"/>
                            <line x1="21" y1="12" x2="23" y2="12"/>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                        </svg>
                        <svg class="moon-icon" role="img" aria-label="Dark mode" fill="currentColor" viewBox="0 0 20 20" style="display: none;">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                        </svg>
                    </button>
                </li>

                @guest
                    <li class="navigation-item"><a href="{{ route('login') }}">Login</a></li>
                    <li class="navigation-item"><a href="{{ route('register') }}">Register</a></li>
                @endguest

                @auth
                    <li class="navigation-item bell-menu">
                        <button class="icon-button bell-button" id="bellMenuButton" aria-haspopup="true" aria-expanded="false" title="Notifications" aria-label="View notifications">
                            <i class="bi bi-bell" aria-hidden="true"></i>
                            <span class="badge-dot" style="display: {{ $notificationCount > 0 ? 'inline-block' : 'none' }};"></span>
                        </button>
                        <div class="bell-dropdown" id="bellMenuDropdown">
                            @if($notificationCount === 0)
                                <div class="empty">No new notifications</div>
                            @else
                                @foreach($unreadNotifications as $note)
                                    <a class="item" href="{{ route('notifications.index') }}">
                                       <div><strong>{{ $note->message ?? 'Notification' }}</strong></div>
                                       <div class="time">{{ optional($note->date)->diffForHumans() }}</div>
                                    </a>
                                @endforeach
                                <div class="item" style="text-align:center; font-weight: 600;">
                                    <a href="{{ route('notifications.index') }}">View all</a>
                                </div>
                            @endif
                        </div>
                    </li>
                    <li class="navigation-item user-menu">
                        <button class="icon-button" id="userMenuButton" aria-haspopup="true" aria-expanded="false" title="Account" aria-label="User account menu">
                            <i class="bi bi-person-circle" aria-hidden="true"></i>
                            <span class="user-caret">▾</span>
                        </button>
                        <div class="user-dropdown" id="userMenuDropdown">
                            <a href="{{ route('profile.show') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Profile</a>
                            <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'active' : '' }}">Cart</a>
                            <a href="{{ route('buyer.keys') }}" class="{{ request()->routeIs('buyer.keys') ? 'active' : '' }}">My Keys</a>
                            @if(Auth::user()->isSeller())
                                <a href="{{ route('seller.sales') }}" class="{{ request()->routeIs('seller.*') ? 'active' : '' }}">My Sales</a>
                            @endif
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin Reports</a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="logout-button">Logout</button>
                            </form>
                        </div>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

    <main class="container">
        @if(session('status_html'))
            <div class="alert alert-success flash-message" role="alert">{!! session('status_html') !!}</div>
        @elseif(session('status'))
            <div class="alert alert-success flash-message" role="alert">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger flash-message" role="alert">
                {{ $errors->first() }}
            </div>
        @endif
        @php $historyCount = count(session('history', [])); @endphp
        @if(!request()->routeIs('home') && $historyCount > 1)
            <div class="mb-3">
                <a href="{{ route('back') }}" class="button button-outline back-button back-button-global" aria-label="Go back to previous page">
                    <i class="fa-solid fa-arrow-left icon-arrow-left" aria-hidden="true"></i>
                    <span>Back</span>
                </a>
            </div>
        @endif
        <section id="main-content">
            @yield('content')
        </section>
    </main>
    <!-- Bootstrap JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="{{ asset('js/form-feedback.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuButton = document.getElementById('userMenuButton');
            const menuDropdown = document.getElementById('userMenuDropdown');
            const bellButton = document.getElementById('bellMenuButton');
            const bellDropdown = document.getElementById('bellMenuDropdown');
            const badgeDot = bellButton ? bellButton.querySelector('.badge-dot') : null;
            const viewAllUrl = "{{ route('notifications.index') }}";
            const unreadUrl = "{{ route('notifications.unread') }}";

            if (menuButton && menuDropdown) {
                menuButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = menuDropdown.style.display === 'block';
                    menuDropdown.style.display = isOpen ? 'none' : 'block';
                    
                    // Toggle active class for visual feedback
                    if (isOpen) {
                        menuButton.classList.remove('active');
                    } else {
                        menuButton.classList.add('active');
                    }
                });

                document.addEventListener('click', () => {
                    menuDropdown.style.display = 'none';
                    menuButton.classList.remove('active');
                });
            }

            if (bellButton && bellDropdown) {
                bellButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = bellDropdown.style.display === 'block';
                    bellDropdown.style.display = isOpen ? 'none' : 'block';
                    
                    // Toggle active class for visual feedback
                    if (isOpen) {
                        bellButton.classList.remove('active');
                    } else {
                        bellButton.classList.add('active');
                    }
                });

                document.addEventListener('click', () => {
                    bellDropdown.style.display = 'none';
                    bellButton.classList.remove('active');
                });

                const escapeHtml = (unsafe) => {
                    return unsafe
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');
                };

                const renderNotifications = (payload) => {
                    if (!payload) return;

                    if (badgeDot) {
                        badgeDot.style.display = payload.count > 0 ? 'inline-block' : 'none';
                    }

                    if (!payload.notifications || payload.notifications.length === 0) {
                        bellDropdown.innerHTML = '<div class="empty">No new notifications</div>';
                        return;
                    }

                    let html = '';
                    payload.notifications.forEach(note => {
                        html += `
                            <a class="item" href="${viewAllUrl}">
                               <div><strong>${escapeHtml(note.message || 'Notification')}</strong></div>
                               <div class="time">${note.date_human || ''}</div>
                            </a>
                        `;
                    });
                    html += `<div class="item" style="text-align:center; font-weight: 600;"><a href="${viewAllUrl}">View all</a></div>`;
                    bellDropdown.innerHTML = html;
                };

                const fetchUnread = () => {
                    fetch(unreadUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(resp => resp.ok ? resp.json() : null)
                        .then(renderNotifications)
                        .catch(() => {});
                };

                fetchUnread();
                setInterval(fetchUnread, 30000);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
