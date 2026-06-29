@section('stylesheet')
    <style>
        #myBtn {
            height: 300px;
            overflow: hidden;
        }

        #BtnHide {
            display: none;
        }

        #myBtn_two {
            height: 200px;
            overflow: hidden;
        }

        #BtnHide_two {
            display: none;
        }

    </style>
@endsection
<div class="col-lg-3 primary-sidebar sticky-sidebar">
    {{--
    <aside class="sidebar_widget sidebar_widget_two">
        <div class="widget-category  widget_list widget_categories">
             
            <h5 class="section-title style-1 mb-30 wow fadeIn animated">INVENTORY CATEGORIES</h5>
            <ul class="categories" id="myBtn">
                @foreach ($categories as $cat)
                    @php
                        $jid = $cat['id'];
                        $items = DB::table('products')
                            ->where('cat_id', $cat['id'])
                            ->where('status', 1)
                            ->count();
                    @endphp
                    <li class="cat"><a style="text-transform: uppercase;">{{ $cat['cat_name'] }}
                            ({{ $items }}) </a>

                        @if (count($cat['subcategories']))
                            <ul class="widget_dropdown_categories" style="display: none;">
                                @foreach ($cat['subcategories'] as $scat)
                                    @php
                                        $items = DB::table('products')
                                            ->where('sub_cat_id', $scat['id'])
                                            ->where('status', 1)
                                            ->count();
                                    @endphp

                                    <li>

                                        <a class="get_subcat_product" href="#">{{ $scat['name'] }}
                                            <input type="hidden" value="{{ $scat['id'] }}">
                                            <span>({{ $items }})</span></a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                    </li>
                @endforeach
            </ul>

            <div class="text-center">
                <button id="BtnShow" class="btn btn-primary custom-btn">View More</button>
                <button id="BtnHide" class="btn btn-primary custom-btn">View less</button>

            </div>
       
        </div>

    </aside>
    <br>
     --}}


    <!-- Fillter By Price -->
    <div class="sidebar-widget price_range range mb-30">
        <div class="widget-header position-relative mb-20 pb-10">
            <h5 class="section-title style-1 mb-30 wow fadeIn animated">Price Range</h5>
            <div class="bt-1 border-color-1"></div>
        </div>

        <div class="widgets_inner">
            <div class="range_item">
                <div id="slider-range" class="ui-slider ui-corner-all ui-slider-horizontal ui-widget ui-widget-content">
                    <div class="ui-slider-range ui-corner-all ui-widget-header" style="left: 2%; width: 98%;">
                    </div>
                </div>
                <div class="">
                    <label for="ammount_start">Price : </label>
                    <input type="text" id="ammount_start" name="start_price" style="border: 1px solid #a1a1a1;"
                        value="{{ $storefrontPriceRange['min'] }}"><br><br>
                    <input type="text" id="ammount_end" name="end_price" style="border: 1px solid #a1a1a1;"
                        value="{{ $storefrontPriceRange['max'] }}">
                </div>
            </div>
        </div>

    </div>


    

    <br>

    <!-- Product sidebar Widget -->
    <div class="banner-img wow fadeIn mb-45 animated d-lg-block d-none">
        @foreach ($storefrontProductSideBanners as $data)
           <a href="{{ $data->add_url }}"  target="{{ $data->target }}"><img src="{{ image_url($data->addbanner_image, 'large') }}" alt="" style="padding-bottom:25px;"></a>
            <!--<div class="banner-text">-->
            <!--    <a href="{{ $data->add_url }}">Shop Now <i class="fi-rs-arrow-right"></i></a>-->
            <!--</div>-->
        @endforeach


    </div>
</div>

@section('scripts')
    <script>
        $('#BtnShow').click(function() {
            $('#myBtn').height('auto');
            $('#BtnShow').hide(0);
            $('#BtnHide').show(0);
        });
        $('#BtnHide').click(function() {
            $('#myBtn').height('200');
            $('#BtnShow').show(0);
            $('#BtnHide').hide(0);
        });
    </script>
    <script>
        $('#BtnShow_two').click(function() {
            $('#myBtn_two').height('auto');
            $('#BtnShow_two').hide(0);
            $('#BtnHide_two').show(0);
        });
        $('#BtnHide_two').click(function() {
            $('#myBtn_two').height('200');
            $('#BtnShow_two').show(0);
            $('#BtnHide_two').hide(0);
        });
    </script>
    <script>
        $(function() {
            $("#slider-range").slider({
                range: true,
                min: {{ $storefrontPriceRange['min'] }},
                max: {{ $storefrontPriceRange['max'] }},
                values: [{{ $storefrontPriceRange['min'] }}, {{ $storefrontPriceRange['max'] }}],
                slide: function(event, ui) {
                    $("#ammount_start").val(ui.values[0]);
                    $("#ammount_end").val(ui.values[1]);
                    var ammount_start = $('#ammount_start').val();
                    var ammount_end = $('#ammount_end').val();
                    // console.log(ammount_start);
                    // console.log(ammount_end);
                    $.ajax({
                        type: 'POST',
                        url: '/product-price-range',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "ammount_start": ammount_start,
                            "ammount_end": ammount_end
                        },
                        success: function(data) {

                            // console.log(data);
                            $("#productlist").html(data);
                            $(".shop_toolbar").hide();
                        }
                    });
                }
            });



            $(document).on('click', '#brand_id_p', function() {
                let id = $(this).attr('data-id');
                // console.log(id);

                $.ajax({
                    type: 'POST',
                    url: '/product-brand',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "sub_brand_id": id
                    },
                    success: function(data) {

                        // console.log(data);
                        $("#productlist").html(data);
                        $(".shop_toolbar").hide();
                    }
                });
            });








            // console.log(brand_id);




        });
    </script>
@endsection
