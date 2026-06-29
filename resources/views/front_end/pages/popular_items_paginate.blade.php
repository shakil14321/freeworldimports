<h4 class="section-title style-1 mb-30 wow fadeIn animated">POPULAR PRODUCTS</h4>
                    <div class="product-list-small wow fadeIn animated">
                        @foreach($popular_items as $data)
                        @php
                        $val = $data->image;
                        $v = json_decode($val);
                        @endphp
                        <article class="row align-items-center">
                            <figure class="col-md-4 mb-0">
                                <a href="/product-details/{{ $data->product_id }}/{{ $data->slug }}"><img src="{{ asset('images/product') }}/{{ $v['0'] }}"   alt=""></a>
                            </figure>
                            <div class="col-md-8 mb-0">
                                <h4 class="title-small">
                                    <a href="/product-details/{{ $data->product_id }}/{{ $data->slug }}">{{$data->p_name}}</a>
                                </h4>
                                <div class="product-price">
                                    <span>${{$data->price}}</span>
                                    <!--<span class="old-price">$245.8</span>-->
                                </div>
                            </div>
                        </article>
                        @endforeach
                        <div id="popular">
                               {!! $popular_items->links() !!}
                            
                        </div>
                     
                        
                    </div>