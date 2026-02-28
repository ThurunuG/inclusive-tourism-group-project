<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Trip Planner</title>

    <link rel="stylesheet" type="text/css" href="{{ url('./style.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

    <head>
        @include('components.navbar')
    </head>

    <div class="main-container1">
        <div class="container-content1">
            <h1 class="title">Trip Planner</h1>
        </div>
    </div>

    <div class="p-4 tripplannersection">
        @foreach($tripPlanners as $tripPlanner)
            <div class="mb-4 row tripplannercard">
                <div class="p-4 col-12 col-md-4 d-flex justify-content-center align-items-center timeslot">
                    <form method="POST" action="{{ route('tripplanner.delete', $tripPlanner->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger me-4">Delete</button>
                    </form>
                    <h3>{{ $tripPlanner->date }} {{ $tripPlanner->time }}</h3>
                </div>
                <div class="p-4 col-12 col-md-8">
                    <div class="row">
                        @if($tripPlanner->attraction)
                            <div class="col-7">
                                <img src="{{ Storage::url($tripPlanner->attraction->images[0]) }}" alt="{{ $tripPlanner->attraction->name }}">
                            </div>
                            <div class="col-5 justify-content-center align-items-center">
                                <h6 class="fs-4">{{ Str::limit($tripPlanner->attraction->name, 250, '...') }}</h6>
                                <p class="fs-4">{{ Str::limit($tripPlanner->attraction->description, 250, '...') }}</p>
                            </div>
                        @elseif($tripPlanner->hotel)
                            <div class="col-7">
                                <img src="{{ Storage::url($tripPlanner->hotel->images[0]) }}" alt="{{ $tripPlanner->hotel->name }}">
                            </div>
                            <div class="col-5 justify-content-center align-items-center">
                                <h6 class="fs-4">{{ Str::limit($tripPlanner->hotel->name, 250, '...') }}</h6>
                                <p class="fs-4">{{ Str::limit($tripPlanner->hotel->description, 250, '...') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @include('components.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
