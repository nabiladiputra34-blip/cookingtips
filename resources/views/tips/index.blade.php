@extends('layouts.app')

@section('content')

<!-- HERO -->
<div class="hero-section">
    <h1 class="text-center">
        Our Programs <br>
        Choose Your Favorite Cooking Experience
    </h1>
</div>

<!-- PRICING SECTION -->
<div class="container my-5">
    <h2 class="text-center mb-4">Program & Pricing</h2>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow h-100">
                <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d"
                     class="card-img-top" style="height:200px; object-fit:cover;">
                <div class="card-body">
                    <h5>Basic Cooking Class</h5>
                    <p>Belajar dasar memasak untuk pemula.</p>
                    <p class="fw-bold text-danger">Rp 250.000</p>
                    <a href="/book" class="btn btn-outline-danger w-100">Book Now</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100">
                <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092"
                     class="card-img-top" style="height:200px; object-fit:cover;">
                <div class="card-body">
                    <h5>Kids Cooking Class</h5>
                    <p>Kelas memasak khusus anak-anak.</p>
                    <p class="fw-bold text-danger">Rp 200.000</p>
                    <a href="/book" class="btn btn-outline-danger w-100">Book Now</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow h-100">
                <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836"
                     class="card-img-top" style="height:200px; object-fit:cover;">
                <div class="card-body">
                    <h5>Professional Chef Program</h5>
                    <p>Untuk yang ingin jadi chef profesional.</p>
                    <p class="fw-bold text-danger">Rp 500.000</p>
                    <a href="/book" class="btn btn-outline-danger w-100">Book Now</a>
                </div>
            </div>
        </div>

    </div>
</div>


        <!-- PROGRAM 1 -->
        <div class="col-md-4">
            <div class="card text-white"
                style="height:300px; background:url('https://images.unsplash.com/photo-1556910103-1c02745aae4d') center/cover">
                <div class="card-body bg-dark bg-opacity-50 d-flex flex-column justify-content-end">
                    <h4>Program & Pricing</h4>
                    <p>Professional cooking programs.</p>
                </div>
            </div>
        </div>

        <!-- PROGRAM 2 -->
        <div class="col-md-4">
            <div class="card text-white"
                style="height:300px; background:url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092') center/cover">
                <div class="card-body bg-dark bg-opacity-50 d-flex flex-column justify-content-end">
                    <h4>Kid’s Cooking Class</h4>
                    <p>Fun cooking experience for kids.</p>
                </div>
            </div>
        </div>

        <!-- PROGRAM 3 -->
        <div class="col-md-4">
            <div class="card text-white"
                style="height:300px; background:url('https://images.unsplash.com/photo-1504674900247-0877df9cc836') center/cover">
                <div class="card-body bg-dark bg-opacity-50 d-flex flex-column justify-content-end">
                    <h4>Spice Up Your Taste</h4>
                    <p>Improve your taste and skill.</p>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- HOW TO BOOK -->
<div class="container my-5">
    <h2 class="text-center mb-4">How to Book</h2>

    <div class="row text-center">

        <div class="col-md-3">
            <h1 class="text-danger">1</h1>
            <p>Pilih program memasak</p>
        </div>

        <div class="col-md-3">
            <h1 class="text-danger">2</h1>
            <p>Klik tombol Book Now</p>
        </div>

        <div class="col-md-3">
            <h1 class="text-danger">3</h1>
            <p>Isi data pendaftaran</p>
        </div>

        <div class="col-md-3">
            <h1 class="text-danger">4</h1>
            <p>Datang & mulai memasak</p>
        </div>

    </div>

    <div class="text-center mt-4">
        <a href="/book" class="btn btn-danger btn-lg px-5">
            Book Your Class Now
        </a>
    </div>
</div>

@endsection
