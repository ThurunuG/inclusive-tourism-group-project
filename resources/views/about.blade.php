<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>About</title>

    <link rel="stylesheet" type="text/css" href= "{{ url('./style.css')}}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>
<body>

    <head>
        @include('components.navbar')
    </head>

    <div class="p-4">
        <h1>About</h1>

        <div class="mb-4 row">
            <h3>Our Mission</h3>
            <p>At Inclusive Tourism, our mission is to make travel inclusive and enjoyable for everyone. We are committed to providing comprehensive accessibility information and personalized recommendations to ensure that all travelers, regardless of their unique needs, can have a seamless and fulfilling travel experience.</p>
        </div>

        <div class="mb-4 row">
            <h3>Our Story</h3>
            <p>Inclusive Tourism was born out of a passion for making the world more accessible to all. Our founders, inspired by their own travel experiences and challenges, realized the need for a platform that offers detailed accessibility information for destinations, accommodations, restaurants, and attractions. Our goal is to break down barriers and open up the joys of travel to seniors, families with children, and individuals with mobility issues.</p>
        </div>

        <div class="mb-4 row">
            <h3>Our Team</h3>
            <p>Our dedicated team is made up of travel enthusiasts, accessibility experts, and tech professionals who work tirelessly to gather and provide accurate, up-to-date information. We are committed to inclusivity and strive to ensure that every traveler can explore the world with confidence and ease</p>
        </div>
    </div>

    <div class="p-4 row contactrow">
        <div class="mb-4 col-12 col-md-6">
            <h1>Contact Us</h1>
            <p>We’re Here to Help!</p>
            <p>Please fill out the form below to get in touch with us. Whether you have questions, need assistance, or want to provide feedback, our team is ready to assist you.</p>
            <form class="mt-4" method="POST" action="{{ route('feedback.store') }}">
                @csrf
                <div class="mb-3 row">
                    <div class="col">
                        <label for="firstname" class="form-label">First Name</label>
                        <input type="text" name="firstname" class="form-control" placeholder="First name" aria-label="First name" required>
                    </div>
                    <div class="col">
                        <label for="lastname" class="form-label">Last Name</label>
                        <input type="text" name="lastname" class="form-control" placeholder="Last name" aria-label="Last name" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Your Message</label>
                    <textarea name="message" class="form-control" id="message" rows="3" placeholder="Enter your question or message" required></textarea>
                </div>
                <button type="submit" class="btn btn-dark">Submit</button>
            </form>
        </div>
        <div class="col-12 col-md-6">
            <img src="{{ asset('images\contact.png') }}" alt="">
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Success!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Your feedback has been submitted successfully.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @include('components.footer')

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var myModal = new bootstrap.Modal(document.getElementById('successModal'));
                myModal.show();
            });
        </script>
    @endif


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

