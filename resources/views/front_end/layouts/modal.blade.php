<div class="modal fade custom-modal" id="onloadModal" tabindex="-1" aria-labelledby="onloadModal"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            @php
                $current_time = Carbon\Carbon::now();

                $counting_offer = DB::table('counting_offers')
                    ->join('products', 'counting_offers.product_id', 'products.id')
                    ->select('counting_offers.*','products.slug', 'products.p_name', 'products.price','products.image')
                    ->where('counting_offers.start', '!=', NULL)
                    ->where('counting_offers.end', '>=', $current_time)
                    ->get();
                // return response()->json($counting_offer);

                $active = 'active';

            @endphp
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

            @if (count($counting_offer) > 0)

                <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">


                        @foreach ($counting_offer as $data)
                            @php
                                $current_time = Carbon\Carbon::now();
                                $val = $data->image;
                                $v = json_decode($val);


                            @endphp
                            {{-- @if ($current_time >= $data->start && $current_time <= $data->end) --}}

                            <div class="carousel-item {{ $active }}">

                                <div class="modal-body">

                                    <div class="deal" style="background : url('{{ asset('images/product/'.$v[0]) }}'); background-repeat: no-repeat, repeat; background-position: right;">

                                        <div class="deal-top">
                                            <h2 class="text-brand">{{ $data->offer_title }}</h2>
                                            <h5>{{ $data->offer_sub_title ?? null }}.</h5>
                                        </div>
                                        <div class="deal-content">
                                            <h6 class="product-title"><a>{{ $data->p_name }}</a></h6>
                                            <div class="product-price"><span
                                                    class="new-price" style="color:#1b5aa4">${{ $data->price }}</span>
                                                {{-- <span class="old-price">$160.99</span> --}}
                                            </div>
                                        </div>
                                        @if($data->start>$current_time)
                                        <div class="deal-bottom">
                                            <div class="btn">Comming Soon</div>
                                        </div>
                                        @else
                                        <div class="deal-bottom">
                                            <p>Hurry Up! Offer End In:</p>

                                            {{-- <div class="deals-countdown" data-countdown="2022/03/13 00:00:00"></div> --}}
                                            <div class="deals-countdown" data-countdown="{{ $data->end }}"></div>
                                            <a href="/product-details/{{ $data->product_id }}/{{ $data->slug }}" class="btn hover-up">Shop Now <i
                                                    class="fi-rs-arrow-right"></i></a>
                                        </div>
                                        @endif
                                    </div>

                                </div>


                            </div>
                            @php
                                $active = '';
                            @endphp
                        @endforeach

                    </div>
                    <button class="carousel-control-prev" style="height:2rem; width:2rem; margin:auto;" type="button" data-bs-target="#carouselExampleControls"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"  aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" style="height:2rem; width:2rem; margin:auto;" type="button" data-bs-target="#carouselExampleControls"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon"  aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>

                </div>
            @else
                <div class="modal-body">
                    <img src="{{ asset('front_end/assets/imgs/banner/menu-banner-7.png') }}" alt="">
                </div>
            @endif


        </div>
    </div>
</div>
