<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Hotels</title>

    <link rel="stylesheet" type="text/css" href= "{{ url('./style.css')}}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>
<body>

    @include('components.navbar')

    <div class="main-container2">
        <div class="container-content1">
            <h1 class="title">Accessible Hotels</h1>
        </div>
    </div>

    <section class="p-4 flex-column d-flex justify-content-center align-items-center">
        <h1 class="text-center">Find Your Perfect Accessible Stay</h1>
        <p class="text-center fs-4 w-75">Select a hotel that meets your specific needs, whether it's wheelchair accessibility, family-friendly amenities, or senior-friendly accommodations. </p>
        <p class="text-center fs-4 w-75">Use our search and filter options to find the ideal place for a comfortable and welcoming stay.</p>
    </section>

    <form class="p-4 m-4 search searchrow row justify-content-center align-items-center" role="search" method="GET" action="{{ route('hotels') }}">
        <div class="mb-2 col-12 col-md-5 col-lg-4">
            <label for="Accessibilityfeatures" class="me-2 fw-semibold">Accessibility features:</label>
            <select name="accessibilityfeatures" id="Accessibilityfeatures" class="p-2">
                <option value="" {{ request()->get('accessibilityfeatures') == '' ? 'selected' : '' }}>All</option>
                <option value="wheelchair-accessible" {{ request()->get('accessibilityfeatures') == 'wheelchair-accessible' ? 'selected' : '' }}>Wheelchair Accessible</option>
                <option value="stroller-friendly" {{ request()->get('accessibilityfeatures') == 'stroller-friendly' ? 'selected' : '' }}>Stroller Friendly</option>
                <option value="hearing-impaired" {{ request()->get('accessibilityfeatures') == 'hearing-impaired' ? 'selected' : '' }}>Hearing Impaired Assistance</option>
                <option value="visual-impaired" {{ request()->get('accessibilityfeatures') == 'visual-impaired' ? 'selected' : '' }}>Visual Impaired Assistance</option>
                <option value="senior-friendly" {{ request()->get('accessibilityfeatures') == 'senior-friendly' ? 'selected' : '' }}>Senior Friendly</option>
                <option value="multilingual-support" {{ request()->get('accessibilityfeatures') == 'multilingual-support' ? 'selected' : '' }}>Multilingual Support</option>
                <option value="elevators" {{ request()->get('accessibilityfeatures') == 'elevators' ? 'selected' : '' }}>Elevators</option>
                <option value="accessible-restrooms" {{ request()->get('accessibilityfeatures') == 'accessible-restrooms' ? 'selected' : '' }}>Accessible Restrooms</option>
                <option value="braille-signage" {{ request()->get('accessibilityfeatures') == 'braille-signage' ? 'selected' : '' }}>Braille Signage</option>
                <option value="tactile-maps" {{ request()->get('accessibilityfeatures') == 'tactile-maps' ? 'selected' : '' }}>Tactile Maps</option>
            </select>
        </div>


        <div class="d-flex col-12 col-md-5 col-lg-4">
            <input class="form-control me-2" type="search" name="query" placeholder="Search" aria-label="Search" value="{{ request()->get('query') }}">
            <button class="btn btn-dark" type="submit">Search</button>
        </div>
    </form>

    </div>

    <div class="p-4 row hotelssection justify-content-evenly">
        @foreach($hotels as $hotel)
            <div class="mb-4 hotelcardcontainer col-12 col-md-6">
                <a href="/hotel/{{ $hotel->id }}">
                    <div class="p-2 d-flex hotelcard">
                        <div class="p-2 col-6">
                            <img src="{{ Storage::url($hotel->images[0]) }}" alt="{{ $hotel->name }}">
                        </div>
                        <div class="p-3 col-6 hotelcontent">
                            <h5>{{ $hotel->name }}</h5>
                            <p class="fw-bold text-secondary">Hotel in {{ $hotel->address }}</p>
                            <div class="d-flex">
                                @php
                                    $filledStars = floor($hotel->averageRating); // Calculate filled stars
                                    $halfStar = ($hotel->averageRating - $filledStars) >= 0.5 ? 1 : 0; // Check for half star
                                @endphp
                                @for($i = 0; $i < $filledStars; $i++)
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="gold" class="bi bi-star-fill me-1" viewBox="0 0 16 16">
                                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                                    </svg>
                                @endfor
                                @if($halfStar)
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="gold" class="bi bi-star-half" viewBox="0 0 16 16">
                                        <path d="M5.354 5.119 7.538.792A.52.52 0 0 1 8 .5c.183 0 .366.097.465.292l2.184 4.327 4.898.696A.54.54 0 0 1 16 6.32a.55.55 0 0 1-.17.445l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256a.5.5 0 0 1-.146.05c-.342.06-.668-.254-.6-.642l.83-4.73L.173 6.765a.55.55 0 0 1-.172-.403.6.6 0 0 1 .085-.302.51.51 0 0 1 .37-.245zM8 12.027a.5.5 0 0 1 .232.056l3.686 1.894-.694-3.957a.56.56 0 0 1 .162-.505l2.907-2.77-4.052-.576a.53.53 0 0 1-.393-.288L8.001 2.223 8 2.226z"/>
                                    </svg>
                                @endif
                            </div>
                            <p class="mb-1 text-secondary description">{{ Str::limit($hotel->description, 150) }}</p>
                            <div class="d-flex">
                                @foreach($hotel->accessibility as $feature)
                                    @switch($feature)
                                        @case('wheelchair-accessible')
                                            <div class="tag me-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" class="bi bi-person-wheelchair" viewBox="0 0 16 16">
                                                <path d="M12 3a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3m-.663 2.146a1.5 1.5 0 0 0-.47-2.115l-2.5-1.508a1.5 1.5 0 0 0-1.676.086l-2.329 1.75a.866.866 0 0 0 1.051 1.375L7.361 3.37l.922.71-2.038 2.445A4.73 4.73 0 0 0 2.628 7.67l1.064 1.065a3.25 3.25 0 0 1 4.574 4.574l1.064 1.063a4.73 4.73 0 0 0 1.09-3.998l1.043-.292-.187 2.991a.872.872 0 1 0 1.741.098l.206-4.121A1 1 0 0 0 12.224 8h-2.79zM3.023 9.48a3.25 3.25 0 0 0 4.496 4.496l1.077 1.077a4.75 4.75 0 0 1-6.65-6.65z"/>
                                            </svg></div>
                                            @break

                                        @case('stroller-friendly')
                                            <div class="tag me-2">
                                                <img src="{{ asset("images\stroller.png")}}" alt="" style="width: 24px; height: 24px; object-fit: cover;">
                                            </div>
                                            @break

                                        @case('hearing-impaired')
                                            <div class="tag me-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" class="bi bi-ear-fill" viewBox="0 0 16 16">
                                                <path d="M8.5 0A5.5 5.5 0 0 0 3 5.5v7.047a3.453 3.453 0 0 0 6.687 1.212l.51-1.363a4.6 4.6 0 0 1 .67-1.197l2.008-2.581A5.34 5.34 0 0 0 8.66 0zM7 5.5v2.695q.168-.09.332-.192c.327-.208.577-.44.72-.727a.5.5 0 1 1 .895.448c-.256.513-.673.865-1.079 1.123A9 9 0 0 1 7 9.313V11.5a.5.5 0 0 1-1 0v-6a2.5 2.5 0 0 1 5 0V6a.5.5 0 0 1-1 0v-.5a1.5 1.5 0 1 0-3 0"/>
                                            </svg></div>
                                            @break

                                        @case('visual-impaired')
                                            <div class="tag me-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" class="bi bi-eye-fill" viewBox="0 0 16 16">
                                                    <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"/>
                                                    <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"/>
                                                </svg>
                                            </div>
                                            @break

                                        @case('senior-friendly')
                                            <div class="tag me-2">
                                                <img src="{{ asset("images\senior.png")}}" alt="" style="width: 24px; height: 24px; object-fit: cover;">
                                            </div>
                                            @break

                                        @case('multilingual-support')
                                            <div class="tag me-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" class="bi bi-translate" viewBox="0 0 16 16">
                                                    <path d="M4.545 6.714 4.11 8H3l1.862-5h1.284L8 8H6.833l-.435-1.286zm1.634-.736L5.5 3.956h-.049l-.679 2.022z"/>
                                                    <path d="M0 2a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v3h3a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-3H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v7a1 1 0 0 0 1 1h7a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1zm7.138 9.995q.289.451.63.846c-.748.575-1.673 1.001-2.768 1.292.178.217.451.635.555.867 1.125-.359 2.08-.844 2.886-1.494.777.665 1.739 1.165 2.93 1.472.133-.254.414-.673.629-.89-1.125-.253-2.057-.694-2.82-1.284.681-.747 1.222-1.651 1.621-2.757H14V8h-3v1.047h.765c-.318.844-.74 1.546-1.272 2.13a6 6 0 0 1-.415-.492 2 2 0 0 1-.94.31"/>
                                                </svg>
                                            </div>
                                            @break

                                        @case('elevators')
                                            <div class="tag me-2">
                                            </div>
                                            @break

                                        @case('accessible-restrooms')
                                            <div class="tag me-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" class="bi bi-badge-wc-fill" viewBox="0 0 16 16">
                                                    <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm11.666 1.89c.682 0 1.139.47 1.187 1.107H14v-.11c-.053-1.187-1.024-2-2.342-2-1.604 0-2.518 1.05-2.518 2.751v.747c0 1.7.905 2.73 2.518 2.73 1.314 0 2.285-.792 2.342-1.939v-.114h-1.147c-.048.615-.497 1.05-1.187 1.05-.839 0-1.318-.62-1.318-1.727v-.742c0-1.112.488-1.754 1.318-1.754zm-6.188.926h.044L6.542 11h1.006L9 5.001H7.818l-.82 4.355h-.056L5.97 5.001h-.94l-.972 4.355h-.053l-.827-4.355H2L3.452 11h1.005z"/>
                                                </svg>
                                            </div>
                                            @break

                                        @case('braille-signage')
                                            <div class="tag me-2">
                                            </div>
                                            @break

                                        @case('tactile-maps')
                                            <div class="tag me-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" class="bi bi-map-fill" viewBox="0 0 16 16">
                                                    <path fill-rule="evenodd" d="M16 .5a.5.5 0 0 0-.598-.49L10.5.99 5.598.01a.5.5 0 0 0-.196 0l-5 1A.5.5 0 0 0 0 1.5v14a.5.5 0 0 0 .598.49l4.902-.98 4.902.98a.5.5 0 0 0 .196 0l5-1A.5.5 0 0 0 16 14.5zM5 14.09V1.11l.5-.1.5.1v12.98l-.402-.08a.5.5 0 0 0-.196 0zm5 .8V1.91l.402.08a.5.5 0 0 0 .196 0L11 1.91v12.98l-.5.1z"/>
                                                </svg>
                                            </div>
                                            @break

                                    @endswitch
                                @endforeach
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>


    @include('components.footer')




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

