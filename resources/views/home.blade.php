<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>

    <link rel="stylesheet" type="text/css" href= "{{ url('./style.css')}}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

    <head>
        @include('components.navbar')
    </head>

    <div class="main-container1">
        <div class="container-content1">
            <h1 class="title">Welcome to Inclusive Tourism</h1>
            <p class="subtitle">Discover the beauty of our destinations with our exclusive travel packages.</p>
        </div>
    </div>

    <section class="body-container1">
        <div class="welcome1">
            <h1>Welcome!</h1>
            <p>Discover a world of travel that caters to your unique needs. Whether you're a senior, traveling with children, or have mobility considerations, our comprehensive guides and personalized recommendations ensure an inclusive and enjoyable travel experience for everyone.</p>
            <p>Start planning your next adventure with confidence and ease today!</p>
            <a href="/tripplanner"><button class="p-3 btn btn-dark">Start planning</button>
            </a>
        </div>
    </section>

    <section class="container-fluid">
        <div class="mb-4 d-flex justify-content-center align-items-center">
            <h2>Popular Hotels in Sri Lanka</h2>
        </div>
        <div class="p-4 row popularhotels">
            @foreach($popularHotels as $hotel)
                <div class="p-2 col-12 col-lg-6">
                    <a href="/hotel/{{ $hotel->id }}">
                        <img class="mb-3" src="{{ Storage::url($hotel->images[0]) }}" alt="{{ $hotel->name }}">
                        <h5>{{ $hotel->name }}</h5>
                        <p class="fw-semibold">Hotel in {{ $hotel->address }}</p>
                    </a>
                </div>
            @endforeach
        </div>
        <div class="mb-4 d-flex justify-content-center align-items-center">
            <a href="/hotels"><button class="p-3 btn btn-dark">Click here for more!</button></a>
        </div>
    </section>

    <section class="container-fluid">
        <div class="mb-4 d-flex justify-content-center align-items-center">
            <h2>Recommended Hotels</h2>
        </div>
        <div class="p-4 row popularhotels">
            @forelse($recommendedHotels as $hotel)
                <div class="p-2 col-12 col-lg-6">
                    <a href="/hotel/{{ $hotel->id }}">
                        <img class="mb-3" src="{{ Storage::url($hotel->images[0]) }}" alt="{{ $hotel->name }}">
                        <h5>{{ $hotel->name }}</h5>
                        <p class="fw-semibold">Hotel in {{ $hotel->address }}</p>
                        <p>Accessibility Features: {{ implode(', ', $hotel->accessibility) }}</p>
                    </a>
                </div>
            @empty
                <p>No recommended hotels match your accessibility preferences at the moment.</p>
            @endforelse
        </div>
        <div class="mb-4 d-flex justify-content-center align-items-center">
            <a href="/hotels"><button class="p-3 btn btn-dark">Click here for more!</button></a>
        </div>
    </section>

    @include('components.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
