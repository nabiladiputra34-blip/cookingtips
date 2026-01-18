<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cooking Tips</title>

    <!-- ✅ BOOTSTRAP CSS (WAJIB DI HEAD) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ✅ CUSTOM CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- ✅ BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            padding-top: 80px;
        }

        .hero-section {
            height: 60vh;
            background: linear-gradient(rgba(0,0,0,.6),rgba(0,0,0,.6)),
            url('https://images.unsplash.com/photo-1504674900247-0877df9cc836');
            background-size: cover;
            background-position: center;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .hero-section h1 {
            color:#fff;
            font-size:3rem;
            font-weight:bold;
        }
    </style>
</head>

<body>

<!-- ✅ NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/tips">
            Cooking<span class="text-danger">Tips</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto align-items-center gap-3">
                <li class="nav-item"><a class="nav-link" href="/tips">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/program">Program & Pricing</a></li>
                <li class="nav-item"><a class="nav-link" href="/kids">Kid’s Cooking Class</a></li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-danger" href="/book">Spice Up Your Taste</a>
                </li>
                <li class="nav-item"><a class="nav-link" href="/gallery">Gallery</a></li>
            </ul>

            <a href="/tips/create" class="btn btn-danger px-4">Book Now</a>
        </div>

    </div>
</nav>

<!-- ✅ KONTEN HALAMAN -->
@yield('content')

<!-- ✅ FOOTER -->
<footer class="bg-light text-center py-3 mt-5">
    © {{ date('Y') }} Cooking Tips — UAS Laravel
</footer>

</body>
</html>
