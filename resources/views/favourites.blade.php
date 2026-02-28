<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Favourites</title>

    <link rel="stylesheet" type="text/css" href= "{{ url('./style.css')}}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

    <head>
        @include('components.navbar')
    </head>

    <div class="container mt-4">
        <h1>Saved Hotels</h1>
        <div class="row">
            @foreach($savedHotels as $savedHotel)
                <div class="col-md-4">
                    <div class="mb-4 card">
                        <img src="{{ Storage::url($savedHotel->hotel->images[0]) }}" class="card-img-top" alt="{{ $savedHotel->hotel->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $savedHotel->hotel->name }}</h5>
                            <p class="card-text">{{ $savedHotel->hotel->description }}</p>
                            <h6 class="mt-3 mb-2 card-subtitle text-muted">
                                Accessibility Features:
                                {{ implode(', ', $savedHotel->hotel->accessibility) }}
                            </h6>
                            <a href="{{ route('hotel.show', $savedHotel->hotel->id) }}" class="btn btn-primary">View Hotel</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <h1>Saved Attractions</h1>
        <div class="row">
            @foreach($savedAttractions as $savedAttraction)
                <div class="col-md-4">
                    <div class="mb-4 card">
                        <img src="{{ Storage::url($savedAttraction->attraction->images[0]) }}" class="card-img-top" alt="{{ $savedAttraction->attraction->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $savedAttraction->attraction->name }}</h5>
                            <p class="card-text">{{ $savedAttraction->attraction->description }}</p>
                            <h6 class="mt-3 mb-2 card-subtitle text-muted">
                                Accessibility Features:
                                {{ implode(', ', $savedAttraction->attraction->accessibility) }}
                            </h6>
                            <a href="{{ route('attraction.show', $savedAttraction->attraction->id) }}" class="btn btn-primary">View Attraction</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>



    @include('components.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
