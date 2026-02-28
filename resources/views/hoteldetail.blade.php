<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Hotel Detail</title>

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
                <img id="mainImage" src="{{ Storage::url($hotel->images[0]) }}" alt="{{ $hotel->name }}" class="img-fluid">
                <div class="mt-3 d-flex align-items-center">
                    <button id="prevBtn" class="btn btn-dark me-2">←</button>
                    <div class="thumbnail-wrapper d-flex">
                        @foreach($hotel->images as $image)
                            <img class="thumbnail me-2" src="{{ Storage::url($image) }}" alt="{{ $hotel->name }}">
                        @endforeach
                    </div>
                    <button id="nextBtn" class="btn btn-dark ms-2">→</button>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <h1>{{ $hotel->name }}</h1>
                <h5 class="fw-bold text-secondary">Hotel in {{ $hotel->address }}</h5>
                <div class="mb-3 d-flex">
                    @php
                        $filledStars = floor($averageRating); // Calculate filled stars
                        $halfStar = ($averageRating - $filledStars) >= 0.5 ? 1 : 0; // Check for half star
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

                <p class="mb-3 text-secondary">{{ $hotel->description }}</p>

                <h6 class="fw-bold">Audio Description:</h6>
                <div>
                    <audio id="audioDescription" controls class="mb-3">
                        <source src="{{ Storage::url($hotel->audio_path) }}" type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>
                </div>
                <h6 class="fw-bold">Accessibility Features:</h6>
                <ul>
                    @foreach($accessibilityFeatures as $feature)
                        <li>{{ $feature }}</li>
                    @endforeach
                </ul>
                <div class="mt-3">
                    <a href="{{ $hotel->website }}" class="btn btn-dark" target="_blank">Visit Website</a>
                    <form method="POST" action="{{ route('hotel.save') }}" class="d-inline">
                        @csrf
                        <input type="hidden" name="hotel_id" value="{{ $hotel->id }}">
                        <button type="submit" class="btn btn-success ms-2">Save Hotel</button>
                    </form>
                    <button class="btn btn-secondary ms-2" data-bs-toggle="modal" data-bs-target="#tripPlannerModal">Add to Trip Planner</button>
                    <button class="btn btn-warning ms-2" data-bs-toggle="modal" data-bs-target="#reviewModal">Submit a Review</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Trip Planner Modal -->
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
            <input type="hidden" name="hotel_id" value="{{ $hotel->id }}">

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
              <input type="text" class="form-control" name="location" value="{{ $hotel->address }}" required>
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

  <!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" action="{{ route('review.add') }}">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title" id="reviewModalLabel">Submit a Review</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="hotel_id" value="{{ $hotel->id }}">

            <div class="mb-3">
              <label for="rating" class="form-label">Rating</label>
              <select class="form-control" name="rating" required>
                <option value="">Select a rating</option>
                <option value="1">1 - Very Poor</option>
                <option value="2">2 - Poor</option>
                <option value="3">3 - Average</option>
                <option value="4">4 - Good</option>
                <option value="5">5 - Excellent</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="comment" class="form-label">Comment</label>
              <textarea class="form-control" name="comment" rows="4" required></textarea>
            </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Submit Review</button>
          </div>
        </form>
      </div>
    </div>
  </div>


  {{-- savedhotel --}}
  <div aria-live="polite" aria-atomic="true" class="position-relative">
        <div class="bottom-0 p-3 toast-container position-fixed end-0">
            <div class="toast" id="saveHotelToast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
                <div class="toast-header">
                    <strong class="me-auto">Notification</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    @if(session('success'))
                        {{ session('success') }}
                    @elseif(session('error'))
                        {{ session('error') }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="p-4 row simillarhotels">
        <h4>Similar Hotels</h4>
        @foreach($similarHotels as $similarHotel)
        <div class="p-2 col-12 col-md-4 col-lg-3">
            <a href="{{ route('hotel.show', $similarHotel->id) }}">
                <img src="{{ Storage::url($similarHotel->images[0]) }}" alt="{{ $similarHotel->name }}" class="mb-3 img-fluid">
                <h5>{{ $similarHotel->name }}</h5>
                <p>Click here to view</p>
            </a>
        </div>
        @endforeach
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif



    @include('components.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var toastEl = document.getElementById('saveHotelToast');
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
