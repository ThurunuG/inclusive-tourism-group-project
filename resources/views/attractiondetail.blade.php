<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Attraction Detail</title>

    <link rel="stylesheet" type="text/css" href= "{{ url('./style.css')}}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

    <head>
        @include('components.navbar')
    </head>

    <div class="container p-4 hoteldetailcontainer">
        <div class="row">
            <div class="col-12 col-md-6">
                <img id="mainImage" src="{{ Storage::url($attraction->images[0]) }}" alt="{{ $attraction->name }}" class="img-fluid">
                <div class="mt-3 d-flex align-items-center">
                    <button id="prevBtn" class="btn btn-dark me-2">←</button>
                    <div class="thumbnail-wrapper d-flex">
                        @foreach($attraction->images as $image)
                            <img class="thumbnail me-2" src="{{ Storage::url($image) }}" alt="{{ $attraction->name }}">
                        @endforeach
                    </div>
                    <button id="nextBtn" class="btn btn-dark ms-2">→</button>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <h1>{{ $attraction->name }}</h1>
                <h5 class="fw-bold text-secondary">Attraction in {{ $attraction->address }}</h5>
                <p class="mb-3 text-secondary">{{ $attraction->description }}</p>
                <h6 class="fw-bold">Audio Description:</h6>
                <div>
                    <audio id="audioDescription" controls class="mb-3">
                        <source src="{{ Storage::url($attraction->audio_path) }}" type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>
                </div>
                <h6 class="fw-bold">Accessibility Features:</h6>
                <ul>
                    @foreach($accessibilityFeatures as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
                <div class="mt-3 d-flex">
                    <a href="{{ $attraction->website }}" class="btn btn-dark" target="_blank">Visit Website</a>
                    <form method="POST" action="{{ route('savedattractions.store') }}">
                        @csrf
                        <input type="hidden" name="attraction_id" value="{{ $attraction->id }}">
                        <button type="submit" class="btn btn-success ms-2">Save Attraction</button>
                    </form>
                    <button class="btn btn-secondary ms-2" data-bs-toggle="modal" data-bs-target="#tripPlannerModal">Add to Trip Planner</button>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="tripPlannerModal" tabindex="-1" aria-labelledby="tripPlannerModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <form method="POST" action="{{ route('planner.add') }}">
              @csrf
              <div class="modal-header">
                <h5 class="modal-title" id="tripPlannerModalLabel">Add to Trip Planner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <input type="hidden" name="attraction_id" value="{{ $attraction->id }}">

                <div class="mb-3">
                  <label for="date" class="form-label">Date</label>
                  <input type="date" class="form-control" name="date" required>
                </div>

                <div class="mb-3">
                  <label for="time" class="form-label">Time</label>
                  <input type="time" class="form-control" name="time" required>
                </div>

                <div class="mb-3">
                  <label for="location" class="form-label">Location</label>
                  <input type="text" class="form-control" name="location" value="{{ $attraction->address }}" required>
                </div>

              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save to Planner</button>
              </div>
            </form>
          </div>
        </div>
      </div>


    <div class="p-4 row simillarhotels">
        <h4>Nearby points of interest</h4>
        @foreach($similarAttractions as $similarAttraction)
        <div class="p-2 col-12 col-md-4 col-lg-3">
            <a href="{{ route('attraction.show', $similarAttraction->id) }}">
                <img src="{{ Storage::url($similarAttraction->images[0]) }}" alt="{{ $similarAttraction->name }}" class="mb-3 img-fluid">
                <h5>{{ $similarAttraction->name }}</h5>
                <p>Click here to view</p>
            </a>
        </div>
        @endforeach
    </div>

    <!-- Saved Attraction Toast -->
    <div class="bottom-0 p-3 toast-container position-fixed end-0">
        <div class="toast" id="saveAttractionToast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
            <div class="toast-header">
                <strong class="me-auto">Notification</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                @if(session('success'))
                    {{ session('success') }}
                @elseif(session('info')) <!-- Changed from error to info -->
                    {{ session('info') }} <!-- Display the message for already saved attractions -->
                @endif
            </div>
        </div>
    </div>

    @include('components.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toastEl = document.getElementById('saveAttractionToast');
            if (toastEl.querySelector('.toast-body').textContent.trim()) {
                var toast = new bootstrap.Toast(toastEl);
                toast.show();
            }
        });
        let currentIndex = 0;
        const thumbnails = document.querySelectorAll('.thumbnail');
        const thumbnailWrapper = document.querySelector('.thumbnail-wrapper');
        const mainImage = document.getElementById('mainImage');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');

        const thumbnailsPerView = 4;

        function updateThumbnails() {
            thumbnailWrapper.innerHTML = '';
            const start = currentIndex;
            const end = currentIndex + thumbnailsPerView;

            thumbnails.forEach((thumbnail, index) => {
                if (index >= start && index < end) {
                    const clone = thumbnail.cloneNode(true);
                    clone.addEventListener('click', () => {
                        mainImage.src = clone.src;
                    });
                    thumbnailWrapper.appendChild(clone);
                }
            });

            updateButtons();
        }

        function updateButtons() {
            prevBtn.disabled = currentIndex === 0;
            nextBtn.disabled = currentIndex + thumbnailsPerView >= thumbnails.length;
        }

        prevBtn.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex -= thumbnailsPerView;
                updateThumbnails();
            }
        });

        nextBtn.addEventListener('click', () => {
            if (currentIndex + thumbnailsPerView < thumbnails.length) {
                currentIndex += thumbnailsPerView;
                updateThumbnails();
            }
        });

        // Initialize the thumbnails on page load
        updateThumbnails();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
