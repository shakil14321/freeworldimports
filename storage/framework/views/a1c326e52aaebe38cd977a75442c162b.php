
<?php $__env->startSection('content'); ?>
    <main class="main">
       
       
        
        <section class="home-slider" style="z-index:-999">
            <div class="hero-slider-1 dot-style-1 dot-style-1-position-1">
                <?php $__currentLoopData = $slider->take(5)->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="single-hero-slider single-animation-wrap">
                        <a href="<?php echo e($data->link); ?>">
                            <div class="container">
                                <div class="row align-items-center slider-animated-1">
                                    <div class="col-lg-5 col-md-6">
                                        <div class="hero-slider-content-2">
                                            <h4 class="animated"><?php echo e($data->subtitle); ?></h4>
                                            <h2 class="animated fw-900"><?php echo e($data->meta_titile); ?></h2>
                                            <h1 class="animated fw-900 text-brand"><?php echo e($data->title); ?></h1>
                                            
                                            <div class="animated btn btn-brush btn-brush-3"> Shop Now
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 col-md-6">
                                        
                                            <div class="single-slider-img single-slider-img-1">
                                                <img class="animated slider-1-1"
                                                    src="<?php echo e(image_url($data->image, 'large')); ?>" alt="<?php echo e($data->title); ?>">
                                            </div>
                                       
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="slider-arrow hero-slider-1-arrow"></div>
        </section>
        


        <!--Start POPULAR INVENTORY CARTEGORIES-->
        <section class="popular-categories section-padding mt-15 mb-25">
            <div class="container wow fadeIn animated">
                <h3 class="section-title mb-20"><span>POPULAR</span> PRODUCT CATEGORIES</h3>
                <div class="carausel-6-columns-cover position-relative">
                    <div class="slider-arrow slider-arrow-2 carausel-6-columns-arrow" id="carausel-6-columns-arrows"></div>
                    <div class="carausel-6-columns" id="carausel-6-columns">
                        <?php $__currentLoopData = $homecats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($item->category_image): ?>
                                <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                                    <div class="banner-features wow fadeIn animated hover-up" style="border-style:none;height:230px">
                                        <a href="/product-cat/<?php echo e($item->cat_id); ?>">

                                            <img src="<?php echo e(image_url($item->category_image, 'medium')); ?>"
                                                alt="<?php echo e($item->cat_name); ?>" style="height:120px;width:75%">

                                        </a>
                                        <h4 style="font-size:12px" class="bg-3"><?php echo e($item->cat_name); ?></h4>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </section>
        <!--End POPULAR INVENTORY CARTEGORIES-->


        <!--START NEW ARRIVALS-->
        <section class="section-padding">
            <div class="container wow fadeIn animated">
                <h3 class="section-title mb-20"><span>NEW</span> ARRIVALS</h3>
                <div class="carausel-6-columns-cover position-relative">
                    <div class="slider-arrow slider-arrow-2 carausel-6-columns-arrow" id="carausel-6-columns-2-arrows">
                    </div>
                    <div class="carausel-6-columns carausel-arrow-center" id="carausel-6-columns-2">
                        <?php $__currentLoopData = $sliderProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div style="height:320px;" class="product-cart-wrap small hover-up">
                                <div class="product-img-action-wrap">
                                    <div class="product-img product-img-zoom">
                                        <a href="/product-details/<?php echo e($data->id); ?>/<?php echo e($data->slug); ?>">
                                            <img class="card default-img" style="width:162px;height:162px;object-fit:cover;" src="<?php echo e(image_url($data->image, 'medium')); ?>"
                                                alt="<?php echo e($data->p_name); ?>">
                                            <img class="card hover-img" src="<?php echo e(image_url($data->image, 'medium')); ?>"
                                                alt="<?php echo e($data->p_name); ?>">
                                        </a>
                                    </div>
                                    <div class="product-action-1">
                                        <a href="/product-details/<?php echo e($data->id); ?>/<?php echo e($data->slug); ?>"
                                            aria-label="Details" class="action-btn small hover-up">
                                            <i class="fi-rs-eye"></i>
                                        </a>
                                        <a aria-label="Add To Wishlist" href="javascript:void(0)"
                                            class="action-btn small hover-up add_towishlist"><i class="fi-rs-heart"></i>
                                            <input type="hidden" value="<?php echo e($data->id); ?>">
                                        </a>

                                    </div>
                                    <div class="product-badges product-badges-position product-badges-mrg">
                                    </div>
                                </div>
                                <div style="justify-content:space-between" class="product-content-wrap">
                                    <h2><a style="font-size:12px"
                                            href="/product-details/<?php echo e($data->id); ?>/<?php echo e($data->slug); ?>"><?php echo e($data->p_name); ?></a>
                                    </h2>
                                    <div class="rating-result" title="90%">
                                        <span>
                                        </span>
                                    </div>
                                    <div >
                                        <span style="font-size:14px;color:#1B5AA4; margin-top:5px;font-weight:bold">Unit price: $<?php echo e(number_format($data->price,2)); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </section>
        <!--END NEW ARRIVALS-->


        <!-- FEATURED SECTION START -->
        <section class="featured section-padding">
            <div class="container">
                <div class="row">
                    <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-lg-2 col-md-4 mb-md-3 mb-lg-0">
                            <div class="banner-features wow fadeIn animated hover-up">
                                <a href="<?php echo e($item->feature_url); ?>">
                                    <img src="<?php echo e(image_url($item->feature_image ?: null, 'medium')); ?>"
                                        alt="<?php echo e($item->feature_title); ?>">
                                    <h4 class="bg-3"><?php echo e($item->feature_title); ?></h4>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
        <!-- FEATURED SECTION END -->


        <!-- START PRODUCT SECTION -->
        <section class="product-tabs section-padding position-relative wow fadeIn animated">
            <div class="bg-square"></div>
            <div class="container">
                <div class="tab-content wow fadeIn animated" id="myTabContent">
                    <div class="tab-pane fade show active" id="tab-one" role="tabpanel">
                        <div class="row product-grid-4">
                            <?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $val = $data->image;
                                    $v = json_decode($val);
                                ?>
                                  <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                    <div class="product-cart-wrap mb-30" style="height:450px">
                                        <div class="product-img-action-wrap">
                                            <div class="product-img product-img-zoom">
                                                <a href="/product-details/<?php echo e($data->id); ?>/<?php echo e($data->slug); ?>">
                                                    <img class="default-img" style="width:264px;height:264px;object-fit:cover"
                                                        src="<?php echo e(image_url($data->image, 'medium')); ?>"
                                                        alt="<?php echo e($data->p_name); ?>">
                                                    <img class="hover-img"
                                                        src="<?php echo e(image_url($data->image, 'medium')); ?>"
                                                        alt="<?php echo e($data->p_name); ?>">
                                                </a>
                                            </div>
                                            <div class="product-action-1">
                                                <a aria-label="Quick view" class="action-btn hover-up"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#quickViewModal<?php echo e($data->id); ?>">
                                                    <i class="fi-rs-eye"></i>
                                                </a>
                                                <a aria-label="Add To Wishlist" href="javascript:void(0)"
                                                    class="add_towishlist action-btn hover-up" title="Add to Wishlist">
                                                    <input type="hidden" value="<?php echo e($data->id); ?>">
                                                    <i class="fi-rs-heart"></i>
                                                </a>

                                            </div>
                                            <div class="product-badges product-badges-position product-badges-mrg">
                                            </div>
                                        </div>
                                        <div class="product-content-wrap">
                                            <div class="product-category">
                                                <a><?php echo e($data->brand_name); ?></a>
                                            </div>
                                            <h2><a style="font-size:15px"
                                                    href="/product-details/<?php echo e($data->id); ?>/<?php echo e($data->slug); ?>"><?php echo e($data->p_name); ?></a>
                                            </h2>
                                            <div class="rating-result" title="90%">

                                            </div>
                                            <div class="product-price" >
                                                <span style="font-size:15px">Unit price: $<?php echo e(number_format($data->price,2)); ?> </span>
                                            </div>
                                            <div class="product-action-1 show">
                                                <?php if($data->status == 2): ?>
                                                    <input type="submit" disabled class="btn btn-primary custom-btn"
                                                        value="Sold Out">
                                                <?php else: ?>
                                                    <a aria-label="Add To Cart" href="javascript:void(0)"
                                                        class="action-btn hover-up add_to_cart" style="color:black">

                                                        <input type="hidden" class="p_id"
                                                            value="<?php echo e($data->id); ?>">
                                                        <input type="hidden" class="p_name"
                                                            value="<?php echo e($data->p_name); ?>">
                                                        <input type="hidden" class="bundle_price"
                                                            value="<?php echo e($data->bundle_price); ?>">
                                                        <input type="hidden" class="quantites" value="1">
                                                        <i class="fi-rs-shopping-bag-add"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--Quick view modal Start -->
                                <!--Quick view modal Start -->
                                <div class="modal fade custom-modal" id="quickViewModal<?php echo e($data->id); ?>"
                                    tabindex="-1" aria-labelledby="quickViewModal<?php echo e($data->id); ?>"
                                    aria-hidden="true">
                                    <div class="modal-dialog">
                                            <div class="modal-content">
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                                            <div class="detail-gallery">
                                                                <span class="zoom-icon"><i
                                                                        class="fi-rs-search"></i></span>

                                                                <div class="product-image-slider">
                                                                    <?php
                                                if (is_array($v)) {
                                                    for ($x = 0; $x < count($v); $x++) {
                                                ?>
                                                                    <figure class="border-radius-10">

                                                                        <img src="<?php echo e(image_url($v[$x], 'medium')); ?>"
                                                                            alt="product image"
                                                                            style="height:250px; width:100%;">
                                                                    </figure>
                                                                    <?php
                                                    }
                                                }
                                                ?>
                                                                </div>
                                                                <div class="slider-nav-thumbnails pl-15 pr-15">
                                                                    <?php
                                                if (is_array($v)) {
                                                    for ($x = 0; $x < count($v); $x++) {
                                                ?>
                                                                    <div>

                                                                        <img src="<?php echo e(image_url($v[$x], 'thumbnail')); ?>"
                                                                            alt="product image">
                                                                    </div>
                                                                    <?php
                                                    }
                                                }
                                                ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                                            <div class="detail-info">
                                                                <h3 class="title-detail mt-30"><?php echo e($data->p_name); ?>

                                                                </h3>
                                                                <div class="product-detail-rating">
                                                                    <div class="pro-details-brand">
                                                                        <span> BRAND: <?php echo e($data->brand_name); ?></span>
                                                                    </div>
                                                                </div>
                                                                <div class="clearfix product-price-cover">
                                                                    <div class="product-price primary-color float-left">
                                                                        <ins><span class="text-brand">PRICE:
                                                                                $<?php echo e($data->price); ?></span></ins><br><br>


                                                                        <span class="save-price  font-md color3">LOT PRICE:
                                                                            $<?php echo e($data->bundle_price); ?></span>
                                                                    </div>
                                                                </div>
                                                                <div class="bt-1 border-color-1 mt-15 mb-15">
                                                                </div>

                                                                <div class="bt-1 border-color-1 mt-30 mb-30">
                                                                </div>
                                                                <div class="detail-extralink">
                                                                    <div class="detail-qty border radius">
                                                                        <a href="#" class="qty-down"><i
                                                                                class="fi-rs-angle-small-down"></i></a>
                                                                        <span class="qty-val">1</span>
                                                                        <a href="#" class="qty-up"><i
                                                                                class="fi-rs-angle-small-up"></i></a>
                                                                    </div>
                                                                    <?php if($data->status == 2): ?>
                                                                        <input type="submit" disabled
                                                                            class="btn btn-primary custom-btn"
                                                                            value="Sold Out">
                                                                    <?php else: ?>
                                                                        <a aria-label="Add To Cart"
                                                                            href="javascript:void(0)"
                                                                            class="action-btn btn btn-primary hover-up add_to_cart text-light"
                                                                            style="color:black">
                                                                            <input type="hidden" class="p_id"
                                                                                value="<?php echo e($data->id); ?>">
                                                                            <input type="hidden" class="p_name"
                                                                                value="<?php echo e($data->p_name); ?>">
                                                                            <input type="hidden" class="bundle_price"
                                                                                value="<?php echo e($data->bundle_price); ?>">
                                                                            <input type="hidden" class="quantites"
                                                                                value="1">
                                                                            <i class="fi-rs-shopping-bag-add"></i>
                                                                            Add to cart
                                                                        </a>
                                                                    <?php endif; ?>
                                                                    <a aria-label="Add To Wishlist"
                                                                        href="javascript:void(0)"
                                                                        class="add_towishlist action-btn hover-up btn btn-primary"
                                                                        title="Add to Wishlist">
                                                                        <input type="hidden"
                                                                            value="<?php echo e($data->id); ?>">
                                                                        <i class="fi-rs-heart"></i>
                                                                        Add to wishlist
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <!-- Quick view modal Start - -->
                    </div>
                    <!--End product-grid-4-->
                </div>
            </div>
        </section>
        <!-- END PRODUCT SECTION -->


        <!--START COUNTING OFFER PRODUCT-->
        <section class="deals section-padding">
            <div class="container">
                <?php if($countingOffer): ?>
                    <div class="counting-offer">
                        <?php
                            $val = $countingOffer->image;
                            $v = json_decode($val);
                        ?>
                        <div class="row">
                            <div class="col-lg-12 deal-co">
                                <div class="deal wow fadeIn animated mb-md-4 mb-sm-4 mb-lg-0"
                                    style="background : url('<?php echo e(image_url($v[0] ?? null, 'large')); ?>'); background-repeat: no-repeat, repeat; background-position: right;">
                                    <div class="">
                                        <div class="deal-top">
                                            <h2 class="text-brand" style="text-transform:uppercase">
                                                <?php echo e($countingOffer->offer_title); ?></h2>
                                            <h5><?php echo e($countingOffer->offer_sub_title ?? null); ?>.</h5>
                                        </div>
                                        <div class="deal-content">
                                            <h6 class="product-title"><?php echo e($countingOffer->p_name); ?>

                                            </h6>
                                            <div class="product-price1">
                                                <span class="new-price" style="color:#1b5aa4">Unit
                                                    price: $<?php echo e($countingOffer->unit_price); ?></span>
                                                <span class="new-price" style="color:#1b5aa4">Min Quantity:
                                                    <?php echo e($countingOffer->min_quientity); ?></span>
                                                <span class="new-price" style="color:#1b5aa4">Total
                                                    Price:
                                                    $<?php echo e($countingOffer->unit_price * $countingOffer->min_quientity); ?></span>
                                            </div>
                                        </div>
                                        <div class="deal-bottom">
                                            <p>Hurry Up! Offer End In:</p>
                                            <div class="deals-countdown" data-countdown="<?php echo e($countingOffer->end); ?>">
                                            </div>
                                            <?php if(!auth()->user()): ?>
                                                <a href="javascript:void(0)">
                                                    <div class="btn hover-up">Last Bid Price :
                                                        $<?php echo e($countingOffer->last_bid_price); ?>

                                                    </div>
                                                </a>
                                                <a href="/user-login">
                                                    <div class="btn hover-up">Place Your Bid <i
                                                            class="fi-rs-arrow-right"></i>
                                                    </div>
                                                </a>
                                            <?php else: ?>
                                                <a href="javascript:void(0)">
                                                    <div class="btn hover-up">Last Bid Price :
                                                        $<?php echo e($countingOffer->last_bid_price); ?>

                                                    </div>
                                                </a>
                                                <input type="number" class="form-control btn hover-up"
                                                    style="width: 20%;
                                                cursor: auto;"
                                                    placeholder="Enter Your Bid Price" name="bid_price" id="bid_price"
                                                    min="<?php echo e($countingOffer->last_bid_price + 1); ?>"
                                                    value="<?php echo e($countingOffer->last_bid_price + 1); ?>">
                                                <a href="javascript:void(0)" class="bid_place"
                                                    data-user_id="<?php echo e(auth()->user()->id); ?>"
                                                    data-product_id="<?php echo e($countingOffer->product_id); ?>"
                                                    data-last_bid_price="<?php echo e($countingOffer->last_bid_price); ?>">
                                                    <div class="btn hover-up">Place Your Bid <i
                                                            class="fi-rs-arrow-right"></i>
                                                    </div>
                                                </a>
                                            <?php endif; ?>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <!--END COUNTING OFFER PRODUCT-->


        <!--START HOT SELL DEALS-->
        <section class="bg-grey-9 section-padding">
            <div class="container pt-25 pb-25">
                <div class="heading-tab d-flex">
                    <div class="heading-tab-left wow fadeIn animated">
                        <h3 class="section-title mb-20"><span>HOT </span> SALE | DEALS</h3>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-3 d-none d-lg-flex">
                        <div class="banner-img style-2 wow fadeIn animated">
                            <?php if($homeSideBanner): ?>
                                <img src="<?php echo e(image_url($homeSideBanner->addbanner_image, 'large')); ?>"
                                    alt="Special deals banner">
                                <div class="banner-text">
                                    <a href="<?php echo e($homeSideBanner->add_url); ?>" class="text-white">Shop Now <i
                                            class="fi-rs-arrow-right"></i></a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-12">
                        <div class="tab-content wow fadeIn animated" id="myTabContent-1">
                            <div class="tab-pane fade show active" id="tab-one-1" role="tabpanel"
                                aria-labelledby="tab-one-1">
                                <div class="carausel-4-columns-cover arrow-center position-relative">
                                    <div class="slider-arrow slider-arrow-2 carausel-4-columns-arrow"
                                        id="carausel-4-columns-arrows"></div>
                                    <div class="carausel-4-columns carausel-arrow-center" id="carausel-4-columns">
                                        <?php $__currentLoopData = $hotSaleProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="product-cart-wrap" style="height:367px">
                                                <div class="product-img-action-wrap">
                                                    <div class="product-img product-img-zoom">
                                                        <a href="/product-details/<?php echo e($data->id); ?>/<?php echo e($data->slug); ?>">
                                                            <img class="default-img" style="height:176px;object-fit:cover"
                                                                src="<?php echo e(image_url($data->image, 'medium')); ?>"
                                                                alt="<?php echo e($data->p_name); ?>">
                                                            <img class="hover-img"
                                                                src="<?php echo e(image_url($data->image, 'medium')); ?>"
                                                                alt="<?php echo e($data->p_name); ?>">
                                                        </a>
                                                    </div>
                                                    <div class="product-action-1">
                                                        <a href="/product-details/<?php echo e($data->id); ?>/<?php echo e($data->slug); ?>"
                                                            aria-label="Details" class="action-btn hover-up">
                                                            <i class="fi-rs-eye"></i>
                                                        </a>
                                                        <a aria-label="Add To Wishlist" href="javascript:void(0)"
                                                            class="action-btn hover-up add_towishlist"><i
                                                                class="fi-rs-heart"></i>
                                                            <input type="hidden" value="<?php echo e($data->id); ?>">
                                                        </a>
                                                    </div>
                                                    <div
                                                        class="product-badges product-badges-position product-badges-mrg">
                                                    </div>
                                                </div>
                                                <div class="product-content-wrap">
                                                    <div class="product-category">
                                                        <a><?php echo e($data->brand_name); ?></a>
                                                    </div>
                                                    <h2><a style="font-size:15px"
                                                            href="/product-details/<?php echo e($data->id); ?>/<?php echo e($data->slug); ?>"><?php echo e($data->p_name); ?></a>
                                                    </h2>
                                                    <div class="rating-result" title="90%">
                                                        <span></span>
                                                    </div>
                                                    <div style="font-size:15px;font-weight:bold;color:#1B5AA4">
                                                        <span>Unit price: $<?php echo e(number_format($data->price, 2)); ?></span>
                                                    </div>
                                                    <div class="product-action-1 show">
                                                        <?php if($data->status == 2): ?>
                                                            <input type="submit" disabled
                                                                class="btn btn-primary custom-btn" value="Sold Out">
                                                        <?php else: ?>
                                                            <a aria-label="Add To Cart" href="javascript:void(0)"
                                                                class="action-btn hover-up add_to_cart"
                                                                style="color:black">
                                                                <input type="hidden" class="p_id"
                                                                    value="<?php echo e($data->id); ?>">
                                                                <input type="hidden" class="p_name"
                                                                    value="<?php echo e($data->p_name); ?>">
                                                                <input type="hidden" class="bundle_price"
                                                                    value="<?php echo e($data->bundle_price); ?>">
                                                                <input type="hidden" class="quantites"
                                                                    value="1">
                                                                <i class="fi-rs-shopping-bag-add"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- END HOT SELL DEALS -->


        <!--Featured SUPPLIER  START -->
        <section class="section-padding">
            <div class="container">
                <h3 class="section-title mb-20 wow fadeIn animated"><span>FEATURED </span> SUPPLIERS</h3>

                <div class=" wow fadeIn animated featured_supplier_custom">
                    <div class="slider-arrow slider-arrow-2">
                    </div>
                    <div class="featured_supplier text-center">
                        <?php $__currentLoopData = $featuredSuppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($items->supplier_logo): ?>
                                <div class="brand-logo">
                                    <a href="/supplier-product/<?php echo e($items->id); ?>/<?php echo e($items->first_name); ?>">
                                        <img class="" src="<?php echo e(image_url($items->supplier_logo, 'medium')); ?>"
                                            alt="<?php echo e($items->first_name); ?>" style="height:65px;width:120px;">
                                        <p class="text-grey-3" style="font-weight:bold"><?php echo e($items->first_name); ?></p>
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </section>
        <!--Featured SUPPLIER  end -->


        <!--START FEATURED BRANDS-->
        <section class="section-padding">
            <div class="container">
                <h3 class="section-title mb-20 wow fadeIn animated"><span>FEATURED </span> BRANDS</h3>
                <div class="carausel-6-columns-cover position-relative wow fadeIn animated">
                    <div class="slider-arrow slider-arrow-2 carausel-6-columns-arrow" id="carausel-6-columns-3-arrows">
                    </div>
                    <div class="carausel-6-columns-3 text-center" id="carausel-6-columns-3">
                        <?php $__currentLoopData = $featuredBrands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($items->brand_image): ?>
                                <div class="brand-logo">
                                    <a href="/product-brand/<?php echo e($items->id); ?>">
                                        <img class="" src="<?php echo e(image_url($items->brand_image, 'medium')); ?>"
                                            alt="<?php echo e($items->brand); ?>"
                                            style="height:120px;width:120px;">
                                        <p class="text-grey-3" style="font-weight:bold"><?php echo e($items->brand); ?></p>
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </section>
        <!--END FEATURED BRANDS-->


        <!--START “MARKETPLACE NEWS & OTHER UPDATES-->
        <section class="section-padding">
            <div class="container pt-25 pb-20">
                <div class="row ">
                    <div class="col-lg-6">
                        <h3 class="section-title mb-20"><span>"MARKETPLACE</span> SELECT SPECIAL DEALS"</h3>
                        <div id="blog_paginate">
                            <?php echo $__env->make('front_end.pages.blog_paginate', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                    </div>
                    <div class="col-lg-6" style="padding-left:15px">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="banner-img banner-1 wow fadeIn animated">
                                    <?php if($homeBlogBanner): ?>
                                        <a href="<?php echo e($homeBlogBanner->add_url); ?>">
                                            <img style="border-radius:10px"
                                                src="<?php echo e(image_url($homeBlogBanner->addbanner_image, 'large')); ?>"
                                                alt="Marketplace special deals banner">
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center fw-bold" style="font-size: 18px;">
                    <a href="https://freeworldimports.com/special-deals"><<<< SPECIAL DEALS JUST FOR YOU! >>>></a>
                </div>
            </div>
        </section>
        <!--END “MARKETPLACE NEWS & OTHER UPDATES-->
    </main>

    <script>
        $(document).ready(function() {
            $(document).on('click', '#dealsanddeals .pagination a', function(event) {
                event.preventDefault();
                var page = $(this).attr('href').split('page=')[1];
                fetch_data(page);
            });

            function fetch_data(page) {
                $.ajax({
                    url: "/pagination/fetch_data?page=" + page,
                    success: function(data) {
                        $('#table_data').html(data);
                    }
                });
            }
        });
    </script>
    <!--Popular Item-->
    <script>
        $(document).ready(function() {
            $(document).on('click', '#popular .pagination a', function(event) {
                event.preventDefault();
                var page = $(this).attr('href').split('page=')[1];
                populat_item(page);
            });

            function populat_item(page) {
                $.ajax({
                    url: "/pagination/popular_product?page=" + page,
                    success: function(data) {
                        $('#polular_item').html(data);
                    }
                });
            }
        });
    </script>
    <!--Popular Item-->
    <!--Partner recommentation-->
    <script>
        $(document).ready(function() {
            $(document).on('click', '#partner_rec .pagination a', function(event) {
                event.preventDefault();
                var page = $(this).attr('href').split('page=')[1];
                partner_recommendations(page);
            });

            function partner_recommendations(page) {
                $.ajax({
                    url: "/pagination/partner_recommendation_paginate?page=" + page,
                    success: function(data) {
                        $('#partners').html(data);
                    }
                });
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '#blog_page .pagination a', function(event) {
                event.preventDefault();
                var page = $(this).attr('href').split('page=')[1];
                blog_paginate(page);
            });

            function blog_paginate(page) {
                $.ajax({
                    url: "/pagination/blog-fetch?page=" + page,
                    success: function(data) {
                        $('#blog_paginate').html(data);
                    }
                });
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.counting-offer').slick({
                autoplay: true,
                autoplaySpeed: 3000,
                //arrow icon in left and right side of slider in middle of slider 
                prevArrow: '<span class="slider-btn slider-prev slick-arrow" style="display: block;"><i class="fi-rs-angle-left"></i></span>',
                nextArrow: '<span class="slider-btn slider-next slick-arrow" style="display: block;"><i class="fi-rs-angle-right"></i></span>',

            });
        });
    </script>
    
    <script>
        $('.bid_place').click(function() {
            var user_id = $(this).data('user_id');
            var product_id = $(this).data('product_id');
            var bid_price = $('#bid_price').val();
            var last_bid_price = $(this).data('last_bid_price');
            var _token = $('input[name="_token"]').val();
            // console.log([user_id, product_id, bid_price, _token]);
            if (bid_price <= last_bid_price) {
                toastr.error("Bid Price Must Be Greater Than Last Bid Price");
                return false;
            }
            $.ajax({
                url: "<?php echo e(route('bid_place')); ?>",
                method: "POST",
                data: {
                    user_id: user_id,
                    product_id: product_id,
                    bid_price: bid_price,
                    _token: _token
                },
                success: function(data) {
                    if (data.status == 200) {
                        toastr.success("Bid Place Successfully");
                        location.reload();
                    } else {
                        toastr.error("Bid Place Failed");
                    }
                }
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/home.blade.php ENDPATH**/ ?>