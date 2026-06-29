<section class="home-slider" style="z-index:-999">
    <div class="hero-slider-1 dot-style-1 dot-style-1-position-1">
        @foreach ($slider as $data)
            <div class="single-hero-slider single-animation-wrap">
                <a href="{{ $data->link }}">
                    <div class="container">
                        <div class="row align-items-center slider-animated-1">
                            <div class="col-lg-5 col-md-6">
                                <div class="hero-slider-content-2">
                                    <h4 class="animated">{{ $data->subtitle }}</h4>
                                    <h2 class="animated fw-900">{{ $data->meta_titile}}</h2>
                                    <h1 class="animated fw-900 text-brand">{{ $data->title }}</h1>
                                    <p class="animated">{!! $data->description !!}</p>
                                    <div class="animated btn btn-brush btn-brush-3"> Shop Now
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-7 col-md-6">
                                
                                    <div class="single-slider-img single-slider-img-1">
                                        <img class="animated slider-1-1"
                                            src="{{ asset('images/slider') }}/{{ $data->image }}" alt="">
                                    </div>
                               
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
    <div class="slider-arrow hero-slider-1-arrow"></div>
</section>
