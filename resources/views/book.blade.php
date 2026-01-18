@extends('layouts.app')

@section('content')

<div class="hero-section">
    <h1 class="text-center">Spice Up Your Taste</h1>
</div>

<div class="container my-5 text-center">
    <img src="https://images.unsplash.com/photo-1512058564366-18510be2db19"
         class="img-fluid rounded shadow mb-4">

    <h3>Book Your Cooking Experience</h3>
    <p>Rasakan pengalaman memasak terbaik bersama chef profesional.</p>

    <a href="#" class="btn btn-dark px-5 py-2">Book Now</a>
</div>
<div class="container my-5">

    <h2 class="text-center mb-3">Book With Us Today</h2>
    <p class="text-center text-muted mb-5">
        To book a cooking class, please select your preferred date and complete the booking form.
        If you’d like more information first, simply scroll down and fill out the "Get in Touch" form below.
    </p>

    <div class="row g-5">

        <!-- BOOKING FORM -->
        <div class="col-md-7">
            <h4 class="mb-3">Get In Touch</h4>

            <form>
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" placeholder="Name">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="Email">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">WhatsApp</label>
                        <input type="text" class="form-control" placeholder="WhatsApp">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Preferred Menu</label>
                        <select class="form-select">
                            <option selected>Select Your Preferred Menu</option>
                            <option>Balinese Food</option>
                            <option>Indonesian Cuisine</option>
                            <option>Vegetarian Menu</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Preferred Date of Class</label>
                        <input type="date" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Number of Guests</label>
                        <input type="number" class="form-control" placeholder="Number of Guests">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Special Request</label>
                        <textarea class="form-control" rows="3" placeholder="Special Request"></textarea>
                    </div>

                    <div class="col-12">
                        <button class="btn btn-danger px-4 mt-3">
                            Submit Booking
                        </button>
                    </div>

                </div>
            </form>
        </div>

        <!-- CONTACT INFO -->
        <div class="col-md-5">
            <div class="p-4 bg-light rounded shadow-sm">

                <h5 class="mb-3">Opening Hours</h5>
                <p>Daily: 9:30 AM – 7:30 PM</p>

                <hr>

                <h5 class="mb-3">Address</h5>
                <p>Jl. Tukad Nyali No.27, Sanur</p>
                <a href="#" class="text-danger">Check Map</a>

                <hr>

                <h5 class="mb-3">Our Contact</h5>
                <p>WhatsApp: +62 822 3656 8321</p>
                <p>Email: info@sanurcookingclass.com</p>

            </div>
        </div>

    </div>
</div>


@endsection
