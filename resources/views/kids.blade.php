@extends('layouts.app')

@section('content')
<div class="container my-5">

    <h1 class="mb-4 text-center">
        Kreasi Kuliner Ramah Anak  
        <br>
        <small class="text-muted">Ayo Seru-Seruan di Kelas Memasak Anak!</small>
    </h1>

    <h4 class="text-center mb-5">Kid's Cooking Class Sanur, Bali</h4>

    <h3>Lira’s Culinary Wonderland</h3>
    <p>
        Di tengah komunitas memasak kami yang penuh warna, ada seorang pemandu kuliner
        penuh semangat bernama <strong>ratu</strong>. Dengan hati yang selaras dengan tawa
        anak-anak, Lira mengajak para chef cilik menjelajahi dunia rasa yang menyenangkan.
    </p>

    <p>
        Di studio memasaknya, aroma kreativitas dan kebersamaan memenuhi udara.
        Lira mengajarkan anak-anak cara mencampur, menakar, dan menciptakan hidangan lezat.
        Setiap kelas menjadi pengalaman magis yang penuh tawa dan keceriaan.
    </p>

    <p>
        Lira juga menyediakan kelas memasak virtual, sehingga anak-anak dapat merasakan
        keseruan memasak langsung dari dapur rumah mereka sendiri.
    </p>

    <p>
        Misinya sederhana namun kuat: menumbuhkan kecintaan memasak seumur hidup
        pada anak-anak, sekaligus membangun kreativitas dan kepercayaan diri.
    </p>

    <hr>

    <h3>Manfaat Kelas Memasak Anak</h3>
    <p>
        Mengadakan kelas memasak anak di rumah memberikan pengalaman belajar yang fleksibel,
        nyaman, serta mempererat hubungan keluarga dan membangun sikap positif terhadap makanan.
    </p>

    <hr>

    <h3>Harga</h3>
    <ul>
        <li>
            <strong>Di studio (maks. 6 anak):</strong> Rp 1.500.000  
            <br>
            Orang tua mengatur transportasi ke dan dari studio
        </li>
        <li class="mt-2">
            <strong>Di rumah (maks. 6 anak):</strong> Rp 2.400.000  
            <br>
            SCC menyediakan semua bahan, peralatan, dan kompor induksi
        </li>
    </ul>

    <hr>

    <h3>Keamanan adalah Prioritas Kami</h3>
    <p>
        Di Sanur Kid’s Cooking Class, keselamatan anak adalah yang utama.
        Kami menggunakan peralatan khusus ramah anak serta kompor induksi
        yang aman dan mudah digunakan.
    </p>

    <p>
        Peralatan dapur kami dirancang agar nyaman dipegang anak-anak dan
        meminimalkan risiko cedera. Kompor induksi hanya memanaskan alat masak,
        sehingga permukaannya tetap aman disentuh.
    </p>

    <p>
        Dengan standar keamanan ini, anak-anak dapat belajar memasak dengan aman,
        menyenangkan, dan penuh percaya diri.
    </p>

</div>


<div class="hero-section">
    <h1 class="text-center">Kid’s Cooking Class</h1>
</div>

<div class="container my-5">
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow">
                <img src="{{ asset('images/kids1.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h5>Fun Cooking</h5>
                    <p>Belajar memasak dengan cara menyenangkan.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <img src="{{ asset('images/kids.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h5>Safe & Guided</h5>
                    <p>Dibimbing chef profesional.</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow">
                <img src="{{ asset('images/kids2.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h5>Creative Kids</h5>
                    <p>Melatih kreativitas sejak dini.</p>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
