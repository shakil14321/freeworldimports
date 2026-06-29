@extends('front_end.layouts.master')
@php
//get full url
$full_url = url()->full();
$images = $product['image'];
$image = json_decode($images);

@endphp
@push('meta')
<meta name="og:url" content="{{ $full_url }}">
<meta name="og:title" content="{{ $product->p_name }}">
<meta name="og:type" content="product">
@if ($product->tags)
<meta name="keywords" content="{{ $product->tags }}">
@else
<meta name="keywords" content="{{ $storefrontMeta->keywords ?? '' }}">
@endif
<meta name="og:description" content="{{ $product->meta_description }}">
<meta name="og:image" content="{{ image_url($product->image, 'large') }}">
@endpush
@section('title', '|Product')
@section('stylesheet')
<style>
    .description-container {
        position: relative;
    }
   

    #toggleDescription {
        background: linear-gradient(45deg, #6a11cb, #2575fc); 
        color: #fff; 
        border: none;
        border-radius: 25px; /* Rounded corners */
        padding: 10px 20px; /* Padding for size */
        font-size: 16px; /* Font size */
        font-weight: bold; /* Bold text */
        cursor: pointer; /* Pointer on hover */
        transition: all 0.3s ease; /* Smooth transition */
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2); /* Shadow */
    }

    #toggleDescription:hover {
        background: linear-gradient(45deg, #2575fc, #6a11cb); /* Reverse gradient on hover */
        box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.3); /* Stronger shadow on hover */
        transform: scale(1.05); /* Slightly larger on hover */
    }

    .review-comment-text {
        color: #000;
        font-size: 17px;
        line-height: 1.7;
    }
</style>

@endsection
@section('content')
<?php
$val = $product['image'];
$v = json_decode($val);
// for ($i=0; $i <count($v) ; $i++) {
// }
?>
<main class="main">
    <div class=container>
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="{{ route('frontMain') }}">Main</a>
                    <span>Product Details</span>
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="product-detail accordion-detail">
                            <div class="row mb-50">
                                <div class="col-md-6 col-sm-12 col-xs-12">
                                    <div class="detail-gallery">
                                        <span class="zoom-icon"></span>
                                        <!-- MAIN SLIDES -->
                                        <div class="product-image-slider">
                                            <?php
                                            if (is_array($v)) {
                                                for ($x = 0; $x < count($v); $x++) {
                                            ?>
                                                    <figure class="border-radius-10">
                                                        <img src="{{ image_url($v[$x], 'large') }}"
                                                            data-zoom-image="{{ image_url($v[$x], 'large') }}"
                                                            style="height:450px; width:100%;" alt="product image">
                                                    </figure>
                                            <?php
                                                }
                                            }
                                            ?>
    
                                        </div>
                                        <!-- THUMBNAILS -->
                                        <div class="slider-nav-thumbnails pl-15 pr-15">
                                            <?php
                                            if (is_array($v)) {
                                                for ($x = 0; $x < count($v); $x++) {
                                            ?>
                                                    <div><img src="{{ image_url($v[$x], 'thumbnail') }}"
                                                            data-image="{{ image_url($v[$x], 'large') }}"
                                                            data-zoom-image="{{ image_url($v[$x], 'large') }}"
                                                            alt="product image"></div>
    
    
                                            <?php
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <!-- End Gallery -->
                                </div>
                                <div class="col-md-6 col-sm-12 col-xs-12" style="padding-left:20px">
                                    @if ($product)
                                    <div class="detail-info">
                                        <h3 class="title-detail">{{ $product->p_name }}</h3>
                                        <div class="product-detail-rating">
                                            <div class="pro-details-brand">
                                                <span> Brand: <a
                                                        href="/product-brand/{{ $product->brand }}">{{ $product->brandRelation->brand ?? 'Brand' }}</a></span>
                                            </div>
                                            <div class="product-rate-cover text-end">
                                                <div class="product-rate d-inline-block">
                                                    <div class="product-rating" style="width:<?php if ($averageRating > 0) {
                                                                                                    echo $averageRating;
                                                                                                } else {
                                                                                                    echo 0;
                                                                                                } ?>%">
                                                    </div>
                                                </div>
                                                <span class="font-small ml-5 text-muted">
                                                    ({{ $reviewCount }})</span>
                                            </div>
                                        </div>
                                        <div class="clearfix product-price-cover">
                                            <div class="product-price primary-color float-left">
                                                <ins><span class="currency">“UNIT: $</span><span
                                                        class="num">{{ number_format($product->price,2) }}</span></ins><br>
                                                <ins><span class=" font-md ml-15" style="font-size:20px;">LOT
                                                        PRICE:$
                                                        {{ number_format($product->bundle_price,2) }}/{{ $product->unitRelation->unit ?? 'Lot' }}</span></ins>
                                            </div>
                                        </div>
                                        <div class="bt-1 border-color-1 mt-15 mb-15"></div>
                                        <div class="short-desc mb-30">
                                            @php
                                            $description = html_entity_decode($product->p_description);
                                            $description2 = Str::limit($description, 1500);
                                            $isLong = strlen($description) > 1500;
                                            $shortDescription = Str::limit($description, 500);
                                            @endphp
    
                                            <div class="description-container">
                                                <p id="description">
                                                   
                                                
                                                  
                                                </p>
                                                
                                                <button id="toggleDescription" onclick="toggleDescription()">Read more</button>
                                            </div>
    
                                        </div>
                                        <div class="bt-1 border-color-1 mt-30 mb-30"></div>
                                        <div class="detail-extralink">
                                            <!--<form action="{{ url('add-cart') }}" method="POST">-->
                                            <!--    @csrf-->
    
                                            <div class="checkout">
                                                <div class="row ">
                                                    @if (isset($_GET['ref']))
                                                    <input type="hidden" name="reference"
                                                        value="{{ $_GET['ref'] }}">
                                                    @endif
                                                    <div class="col-sm-4">
    
                                                        <dl class="param param-inline">
                                                            <dt>LOT : </dt>
                                                            <dd>
                                                                <!--<input type="number"  value="1" onKeyUp="multiply()" class="form-control form-control-sm quantity" style="width:70px;">-->
                                                                <input type="number" name="quantity"
                                                                    class="quantity form-control" value="1"
                                                                    min="1">
                                                                <input type="hidden" name="product_id"
                                                                    class="quantity form-control"
                                                                    value="{{ $product->id }}">
                                                                <input type="hidden" name="product_name"
                                                                    class="quantity form-control"
                                                                    value="{{ $product->p_name }}">
    
                                                            </dd>
                                                        </dl> <!-- item-property .// -->
                                                    </div> <!-- col.// -->
                                                    <div class="col-sm-4">
                                                        <dl class="param param-inline">
                                                            <dt>LOT Price: </dt>
                                                            <dd>
                                                                <label class="form-check form-check-inline">
                                                                    <p class="price"
                                                                        data-price="{{ $product->bundle_price }}">
                                                                        ${{ number_format($product->bundle_price,2) }}
                                                                    </p>
                                                                    <input type="hidden" name="price"
                                                                        value="{{ $product->bundle_price }}">
                                                                </label>
                                                            </dd>
                                                        </dl> <!-- item-property .// -->
                                                    </div> <!-- col.// -->
                                                    <div class="col-sm-4">
                                                        <dl class="param param-inline">
                                                            <dt>Total Price: </dt>
                                                            <dd>
                                                                <label class="form-check form-check-inline">
                                                                    <p class="total"> <span
                                                                            id="total">${{ number_format($product->bundle_price,2) }}</span>
                                                                    </p>
                                                                </label>
    
                                                            </dd>
                                                        </dl> <!-- item-property .// -->
                                                    </div> <!-- col.// -->
                                                </div> <!-- row.// -->
                                                <hr>
    
                                                @if ($product->status == 2)
                                                <button type="submit" disabled
                                                    class="btn btn-outline-primary text-uppercase">Sold
                                                    Out </button>
                                                @else
                                                <a href="javascript:void(0)"
                                                    class="btn btn-outline-primary text-white text-uppercase add_to_cart">
                                                    <input type="hidden" class="p_id"
                                                        value="{{ $product->id }}">
                                                    <input type="hidden" class="p_name"
                                                        value="{{ $product->p_name }}" /class>
                                                    <input type="hidden" class="bundle_price"
                                                        value="{{ $product->bundle_price }}">
                                                    <input type="hidden" class="quantites" value="1">
                                                    <i class="fi-rs-shopping-bag-add"></i> Add to cart
                                                </a>
    
                                                <a class="add_towishlist btn text-white btn-outline-primary text-uppercase"
                                                    href="javascript:void(0)">
                                                    <input type="hidden" value="{{ $product->id }}">
                                                    <i class="fi-rs-heart"></i>
                                                    Add to wishlist</a>
                                                @endif
                                            </div>
                                            <!--</form>-->
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                <div class="tab-style3">
                                    <ul class="nav nav-tabs text-uppercase">
                                        <li class="nav-item">
                                            <a class="nav-link" id="Description-tab" data-bs-toggle="tab"
                                                href="#Description">Description</a>
                                        </li>
    
                                        {{-- <li class="nav-item">
                                                <a href="{{ $product->link }}" class="nav-link" id="additional_info"
                                        id="product_link" data-toggle="modal" data-target="#myModal"
                                        style="color: #1664c1;">Additional info</a>
                                        {{  $product->link }}
                                        <input type="hidden" name="pdfLink" id="pdfLink"
                                            value="{{ $product->link }}">
                                        <!-- Modal -->
                                        <div class="modal fade" id="myModal" role="dialog">
                                            <div class="modal-dialog" style="max-width: 960px;">
    
                                                <!-- Modal content-->
                                                <div class="modal-content" style="top: 5vh;">
                                                    <div class="modal-header">
                                                        <button type="button" class="close"
                                                            data-dismiss="modal">&times;</button>
                                                        <h4 class="modal-title"
                                                            style="left: 30px;position: absolute;">Product
                                                            Information</h4>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div id="example1" style="height: 800px;">pdf loading ....
                                                        </div>
    
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default"
                                                            data-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
    
                                            </div>
                                        </div>
                                        </li> --}}
                                        <li class="nav-item">
                                            <a class="nav-link" id="additional-tab" data-bs-toggle="tab"
                                                href="#additional_info">Additional info</a>
                                        </li>
    
                                        <li class="nav-item">
    
                                            <a class="nav-link" id="Reviews-tab" data-bs-toggle="tab"
                                                href="#Reviews{{ $product->id }}">Reviews (
                                                {{ $reviewCount }}
                                                )</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content shop_info_tab entry-main-content">
                                        <!---- Descrption start--->
                                        <div class="tab-pane fade show " id="Description">
                                            <style>
                                                #Description li {
                                                    list-style-type: square;
                                                }
                                                #Description li li {
                                                    list-style-type: circle;
                                                }
                                            
</style>
                                                
                                            <div class="">
                                                <p>{!! html_entity_decode($product->p_description) !!}</p>
                                            </div>
                                        </div>
                                        <!---- Descrption start--->
                                        <!---- additio information  start--->
                                        <div class="tab-pane fade show active" id="additional_info">
                                            <div class="">
                                                @if (isset($product->link))
                                                <a href="{{ $product->link }}" class="nav-link" id="product_link"
                                                    data-toggle="modal" data-target="#myModal"
                                                    style="color: #1664c1;">ADDITIONAL INFORMATION ABOUT THIS PRODUCT</a>
    
                                                <input type="hidden" name="pdfLink" id="pdfLink"
                                                    value="{{ $product->link }}">
    
    
                                                <!--==== ADDITIONAL MORE INOF MODAL START=====------>
                                                <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 960px;">
        <div class="modal-content">
            <div class="modal-header" style="position: relative;">
                <h4 class="modal-title" id="myModalLabel" style="margin: 0; padding-right: 30px;">
                    Product Information
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; right: 15px; top: 15px; font-size: 28px; color: red; background: none; border: none; cursor: pointer; z-index: 9999;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="example1" style="height: 800px;">pdf loading....</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
                                                @endif
    
                                                @if ($product->additional_info != '')
                                                <!--==== ADDITIONAL MORE INOF MODAL END=====------>
                                                <p>{!! html_entity_decode($product->additional_info) !!}</p>
                                                @else
                                                <table border="0" cellpadding="0" cellspacing="1"
                                                    style="width:100%">
                                                    <tbody>
                                                        <tr>
                                                            <td style="text-align:center"><span
                                                                    style="font-size:18px"><strong>WE MUST LIQUIDATE |
                                                                        ANTI-COVID-19 PRODUCTS - READY FOR IMMEDIATE
                                                                        DELIVERY | PICKUP</strong></span><br />
                                                                <em><strong>Click on the image below to learn
                                                                        more...</strong></em>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td style="text-align:center"><a
                                                                    href="https://freeworldimports.com/blog-details/63/we-must-liquidate-anti-covid-19-products-ready-for-immediate-delivery-pickup"
                                                                    target="_self"><img
                                                                        src="https://freeworldbrand.com/ADDL-IMGS-PRODUCTS/FWB/TAI-MUST-LIQUIDATE-COVID-19-IMG-01.jpg"
                                                                        style="height:100%; width:100%"></a></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                @endif
                                            </div>
                                        </div>
                                        <!---- additio information  End--->
                                        <!---- Review start --->
                                        <div class="tab-pane fade" id="Reviews{{ $product->id }}">
                                            <!--Comments-->
                                            <div class="comments-area">
                                                <div class="row">
                                                    <div class="col-lg-8">
                                                        <h4 class="mb-30">Customers' and Other Reviews</h4>
                                                        {{-- <h1>{{$product->id}}</h1> --}}
                                                        <div class="comment-list">
    
                                                            @foreach ($review as $item)
                                                            <div class="single-comment justify-content-between d-flex">
                                                                <div class="user justify-content-between d-flex">
                                                                    <div class="thumb text-center">
                                                                        {{-- <img src="assets/imgs/page/avatar-6.jpg" alt=""> --}}
                                                                        <h6><a>{{ $item->author_name }}</a></h6>
                                                                        {{-- <p class="font-xxs">Since 2012</p> --}}
                                                                    </div>
                                                                    <div class="desc">
                                                                        <div class=" d-inline-block">
    
                                                                            <p class="starability-result"
                                                                                data-rating="{{ $item->rating }}">
                                                                                Rated: 3 stars
                                                                            </p>
    
                                                                        </div>
                                                                        <p class="review-comment-text">{{ $item->comment }}</p>
                                                                        <div class="d-flex justify-content-between">
                                                                            <div class="d-flex align-items-center">
                                                                                <p class="font-xs mr-30">
                                                                                    {{ Carbon\Carbon::parse($item->created_at)->format('d M y') }}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--comment form-->
                                            <div class="comment-form">
                                                <h4 class="mb-15">Add a review</h4>
                                                <div class=" d-inline-block mb-30">
                                                    <form action="{{ route('review_store') }}" method="POST"
                                                        class="form-contact comment_form" action="#"
                                                        id="commentForm">
                                                        @csrf
                                                        <input type="hidden" name="product_id"
                                                            value="{{ $product->id }}">
                                                        <fieldset class="starability-basic">
                                                            <input type="radio" id="rate1" name="rating"
                                                                value="1">
                                                            <label for="rate1">1 star.</label>
    
                                                            <input type="radio" id="rate2" name="rating"
                                                                value="2">
                                                            <label for="rate2">2 stars.</label>
    
                                                            <input type="radio" id="rate3" name="rating"
                                                                value="3">
                                                            <label for="rate3">3 stars.</label>
    
                                                            <input type="radio" id="rate4" name="rating"
                                                                value="4">
                                                            <label for="rate4">4 stars.</label>
    
                                                            <input type="radio" id="rate5" name="rating"
                                                                value="5">
                                                            <label for="rate5">5 stars.</label>
    
                                                            <span class="starability-focus-ring"></span>
                                                        </fieldset>
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-8 col-md-12">
    
                                                        <div class="row">
                                                            @guest
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <input class="form-control" name="author_name"
                                                                        id="author_name" type="text"
                                                                        placeholder="Name">
                                                                </div>
                                                            </div>
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <input class="form-control" name="author_email"
                                                                        id="author_email" type="email"
                                                                        placeholder="Email">
                                                                </div>
                                                            </div>
                                                            @else
                                                            <input class="form-control" name="author_name"
                                                                id="author_name" type="hidden"
                                                                value="{{ Auth::user()->first_name }}">
                                                            <input class="form-control" name="author_email"
                                                                id="author_email" type="hidden"
                                                                value="{{ Auth::user()->email }}">
                                                            <input class="form-control" name="user_id" id="author_email"
                                                                type="hidden" value="{{ Auth::user()->id }}">
                                                            @endguest
    
                                                            <div class="col-12">
                                                                <div class="form-group">
                                                                    <textarea class="form-control w-100" name="comment" id="comment" cols="30" rows="9"
                                                                        placeholder="Write Comment"></textarea>
                                                                </div>
                                                            </div>
    
                                                        </div>
                                                        <div class="form-group">
                                                            <button type="submit"
                                                                class="button button-contactForm">Submit
                                                                Review</button>
                                                        </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!---- Review End--->
                                    </div>
                                </div>
    
                            </div>
    
                            <div class="row pt-3">
                                <div class="col-md-12">
                                        <div class="addvertise">
                                        <div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel">
                                            <div class="carousel-inner">
                                                @foreach ($productDetailBanners as $key => $data)
                                                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                                    <a href="{{ $data->add_url }}" target="{{ $data->target }}">
                                                        <img src="{{ image_url($data->addbanner_image, 'large') }}"
                                                            alt="" style="width:1500px; height:120px;">
                                                    </a>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
@endsection
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfobject/2.1.1/pdfobject.min.js"></script>
<script>
$(document).ready(function() {
    // Ensure Bootstrap modal is properly initialized
    $('#myModal').modal({
        backdrop: 'static',
        keyboard: true,
        show: false
    });

    // Open modal when link is clicked
    $('#product_link').on('click', function(e) {
        e.preventDefault();
        var link = $('#pdfLink').val();
        
        // Clear previous PDF content
        $('#example1').html('pdf loading....');
        
        // Show modal
        $('#myModal').modal('show');
        
        // Load PDF after modal is shown
        setTimeout(function() {
            PDFObject.embed(link, "#example1");
        }, 300);
    });

    // Multiple ways to close the modal - one of these should work
    
    // Method 1: Close button with data-dismiss
    $('#myModal .close').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $('#myModal').modal('hide');
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
        return false;
    });

    // Method 2: Close button in footer
    $('#myModal .modal-footer .btn-default').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $('#myModal').modal('hide');
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
        return false;
    });

    // Method 3: Any element with data-dismiss attribute
    $('[data-dismiss="modal"]').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).closest('.modal').modal('hide');
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
        return false;
    });

    // Method 4: Close on backdrop click
    $('#myModal').on('click', function(e) {
        if ($(e.target).hasClass('modal')) {
            $('#myModal').modal('hide');
        }
    });

    // Method 5: ESC key to close
    $(document).on('keydown', function(e) {
        if (e.key === "Escape" || e.keyCode === 27) {
            $('#myModal').modal('hide');
        }
    });

    // Clean up PDF and backdrop when modal is hidden
    $('#myModal').on('hidden.bs.modal', function () {
        $('#example1').html('pdf loading....');
        // Remove any leftover backdrops
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
        $('body').css('padding-right', '');
    });

    // Original window load code
    $(window).on('load', function() {
        var product_link = $('#product_link').attr('href');
        $('#product_link').attr('href', product_link.replace('https://freeworldimports.com', 'https://freeworldimports.com'));
        $('#pdfLink').attr('value', product_link.replace('https://freeworldimports.com', 'https://freeworldimports.com'));
    });
});

// Toggle description function
function toggleDescription() {
    var description = document.getElementById("description");
    var toggleButton = document.getElementById("toggleDescription");
    
    if (toggleButton.innerText === "Read more") {
        description.innerHTML = `{!! $description2 !!}`;
        toggleButton.innerText = "Read less";
    } else {
        description.innerHTML = `{!! $shortDescription !!}`;
        toggleButton.innerText = "Read more";
    }
}



// Initialize description on page load
if (document.getElementById("description")) {
    toggleDescription();
}
</script>


<script>
$(document).ready(function () {

    function calculateLotPrice() {
        var lot = parseFloat($('.quantity[name="quantity"]').val()) || 1;
        var basePrice = parseFloat($('.price').data('price')) || 0;

        var totalPrice = lot * basePrice;

        $('.price').html('$' + totalPrice.toFixed(2));
        $('#total').html('$' + totalPrice.toFixed(2));

        $('input[name="price"]').val(totalPrice.toFixed(2));
    }

    $(document).on('keyup change click', '.quantity[name="quantity"]', function () {
        calculateLotPrice();
    });

});
</script>

@endsection
