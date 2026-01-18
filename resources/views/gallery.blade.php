@extends('layouts.app')

@section('content')



<div class="hero-section">
    <h1 class="text-center">Our Cooking Gallery</h1>
</div>

<div class="container my-5">
    <div class="row g-4">

        @foreach ([1,2,3] as $img)
        <div class="col-md-4">
            <img src="{{ asset('images/gallery'.$img.'.jpg') }}"
                 class="img-fluid rounded shadow">
        </div>
        @endforeach

    </div>
</div>

<div class="container my-5">
    <div class="row g-4">

        @for ($i = 1; $i <= 12; $i++)
        <div class="col-md-4 col-sm-6">
            <div class="card shadow-sm h-100">
                <img
                    src="{{ asset('images/gallery/gallery'.$i.'.jpg') }}"
                    class="card-img-top"
                    alt="Cooking Class Gallery {{ $i }}"
                    onerror="this.src='https://via.placeholder.com/400x300?text=Gallery'"
                >
            </div>
        </div>
        @endfor

    </div>
</div>
<div class="container my-5 text-center">
    <h1 class="mb-3">Our Photos</h1>
    <h4 class="mb-4">View Our Chefs & Dishes!</h4>

    <p>
        Kelas memasak kami bersifat interaktif dan praktik langsung, memberikan Anda
        kesempatan belajar dari chef Indonesia yang berpengalaman serta bertemu
        sesama pecinta kuliner.
    </p>

    <p>
        Kami berkomitmen menghadirkan pengalaman kuliner yang menyenangkan dan edukatif,
        sehingga Anda memiliki apresiasi baru terhadap masakan Indonesia.
    </p>
</div>

@endsection
