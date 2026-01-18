@extends('layouts.app')

@section('content')


<div class="container my-5">
    <h2 class="text-center mb-4">Our Programs</h2>
    <div class="container my-5">
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow program-card">
                <img src="https://images.unsplash.com/photo-1556910103-1c02745aae4d" class="card-img-top">
                <div class="card-body">
                    <h5>Basic Cooking</h5>
                    <p>Rp 500.000 / bulan</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow program-card">
                <img src="https://images.unsplash.com/photo-1600891964599-f61ba0e24092" class="card-img-top">
                <div class="card-body">
                    <h5>Professional Chef</h5>
                    <p>Rp 1.200.000 / bulan</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow program-card">
                <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836" class="card-img-top">
                <div class="card-body">
                    <h5>Master Class</h5>
                    <p>Rp 2.000.000 / bulan</p>
                </div>
            </div>
        </div>

    </div>
</div>


    <div class="row g-4 justify-content-center">

        <div class="col-md-4">
            <div class="card text-white shadow"
                 style="height:300px; background:url('https://images.unsplash.com/photo-1551218808-94e220e084d2') center/cover">

                <div class="card-body bg-dark bg-opacity-50 h-100 d-flex flex-column justify-content-end">
                    <h4>Program & Pricing</h4>
                    <p>Professional cooking programs.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white shadow"
                 style="height:300px; background:url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092') center/cover">

                <div class="card-body bg-dark bg-opacity-50 h-100 d-flex flex-column justify-content-end">
                    <h4>Kid’s Cooking Class</h4>
                    <p>Fun cooking experience for kids.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white shadow"
                 style="height:300px; background:url('https://images.unsplash.com/photo-1543352634-8730f7b0a6e9') center/cover">

                <div class="card-body bg-dark bg-opacity-50 h-100 d-flex flex-column justify-content-end">
                    <h4>Spice Up Your Taste</h4>
                    <p>Improve your taste and skill.</p>
                </div>
            </div>
        </div>

    </div>
</div>
<!-- WHAT'S ON OUR MENU -->
<div class="container my-5">

    <h2 class="text-center fw-bold mb-2">What's On Our Menu?</h2>
    <p class="text-center text-muted mb-4">
        Real Indonesian Cuisines! <br>
        Standard or by request
    </p>

    <p class="text-center mb-5">
        Sanur cooking class offers four standard combinations of recipes you can choose from.
        But if you have a special request, please ask us — because if we can cook it, we can teach you!
    </p>

    <!-- MENU PACKAGE -->
    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="fw-bold">Menu A</h5>
                    <ul class="mb-0">
                        <li>Soto Ayam</li>
                        <li>Gado Gado</li>
                        <li>Kolak</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="fw-bold">Menu B</h5>
                    <ul class="mb-0">
                        <li>Rendang</li>
                        <li>Dadar Jagung</li>
                        <li>Kolak</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="fw-bold">Menu C</h5>
                    <ul class="mb-0">
                        <li>Ayam Betutu</li>
                        <li>Satay Lilit</li>
                        <li>Dadar Gulung</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow h-100">
                <div class="card-body">
                    <h5 class="fw-bold">Menu D</h5>
                    <ul class="mb-0">
                        <li>Pepes Ikan</li>
                        <li>Sayur Urap</li>
                        <li>Dadar Gulung</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <!-- MENU DETAIL -->
    <div class="row g-4">

        <div class="col-md-6">
            <h4>Soto Ayam</h4>
            <p>
                Possibly the most popular variation of the traditional Indonesian soto soup.
                This chicken-based version includes vermicelli or noodles, while turmeric gives it a yellow color.
            </p>
            <a href="#" class="text-danger fw-bold">Get Recipe</a>
        </div>

        <div class="col-md-6">
            <h4>Gado Gado</h4>
            <p>
                Indonesian salad with creamy peanut sauce, sweet, sour, and spicy flavor.
                Often considered Indonesia’s national salad.
            </p>
            <a href="#" class="text-danger fw-bold">Get Recipe</a>
        </div>

        <div class="col-md-6">
            <h4>Rendang</h4>
            <p>
                Famous Indonesian meat dish from West Sumatra with long cooking process and rich spices.
            </p>
            <a href="#" class="text-danger fw-bold">Get Recipe</a>
        </div>

        <div class="col-md-6">
            <h4>Dadar Gulung</h4>
            <p>
                Traditional Indonesian dessert made of pandan crepe filled with sweet grated coconut.
            </p>
            <a href="#" class="text-danger fw-bold">Get Recipe</a>
        </div>

    </div>

</div>
@endsection
