<nav class="p-4 navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="#">Inclusive Tourism</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="mb-2 navbar-nav ms-auto mb-lg-0">
            <li class="nav-item me-4 fw-semibold">
                <a class="{{(Route::is('home')) ? 'active':''}}  nav-link" href="/">Home</a>
            </li>
            <li class="nav-item me-4 fw-semibold">
                <a class="{{(Route::is('hotels')) ? 'active':''}}  nav-link" href="/hotels">Hotels</a>
            </li>
            <li class="nav-item me-4 fw-semibold">
                <a class="{{(Route::is('attractions')) ? 'active':''}}  nav-link" href="/attractions">Attractions</a>
            </li>
            <li class="nav-item me-4 fw-semibold">
                <a class="{{(Route::is('about')) ? 'active':''}}  nav-link" href="/about">About</a>
            </li>
            <li class="nav-item me-4 fw-semibold">
                <a class="{{(Route::is('tripplanner')) ? 'active':''}}  nav-link" href="/tripplanner">Trip Planner</a>
            </li>
            <li class="nav-item me-4 fw-semibold">
                <a class="{{(Route::is('favourites')) ? 'active':''}}  nav-link" href="/favourites">Favourites</a>
            </li>
            </ul>
                @if (Route::has('login'))
                    @auth
                        <x-app-layout>
                        </x-app-layout>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-dark me-2">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-dark">Register</a>
                        @endif
                    @endauth
                @endif
        </div>
    </div>
</nav>
