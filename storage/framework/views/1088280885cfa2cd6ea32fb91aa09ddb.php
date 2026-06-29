
<?php $__env->startSection('content'); ?>
    <main class="main catalog-page featured-deals-page">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="<?php echo e(route('frontMain')); ?>" rel="nofollow">Main</a>
                    <span>Featured Deals</span>
                </div>
            </div>
        </div>
        <?php if(Session::has('success')): ?>
            <!-- /.box-header -->
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-check"></i> Success</h4>
                <?php echo session('success'); ?>

            </div>
        <?php endif; ?>
        <section class="mt-50 mb-50 catalog-list-section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="row product-grid-3">
                            <?php
                                $t = 0;
                                $specialProduct = DB::table('current_auction_product')
                                    ->orderBy('id', 'DESC')
                                    ->paginate(20);
                            ?>
                            <?php $__currentLoopData = $specialProduct; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $p = DB::table('products')
                                        ->where('id', $product->product_id)
                                        ->first();
                                ?>
                                <?php if(isset($p)): ?>
                                    <div class="col-lg-3 col-md-4">
                                        <div class="product-cart-wrap mb-30">
                                            <div class="product-img-action-wrap">
                                                <div class="product-img product-img-zoom">
                                                    <?php
                                                    $val = $p->image;
                                                    $v = json_decode($val);
                                                    ?>
                                                    <a href="/product-details/<?php echo e($p->id); ?>/<?php echo e($p->slug); ?>">
                                                        <img class="default-img"
                                                            src="<?php echo e(URL::to('/')); ?>/images/product/<?php echo e($v['0']); ?>"
                                                            style="height:250px;width:350px;" alt="">
                                                        <img class="hover-img"
                                                            src="<?php echo e(URL::to('/')); ?>/images/product/<?php echo e($v['0']); ?>"
                                                            style="height:250px;width:350px;" alt="">
                                                    </a>
                                                </div>
                                                <div class="product-action-1">
                                                    <a aria-label="Quick view" class="action-btn hover-up"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#quickViewModal<?php echo e($p->id); ?>">
                                                        <i class="fi-rs-eye"></i>
                                                    </a>
                                                    <a aria-label="Add To Wishlist " title="Add to Wishlist" href="javascript:void(0)"
                                                        class="action-btn hover-up add_towishlist">
                                                        <input type="hidden" value="<?php echo e($p->id); ?>" >
                                                        <i class="fi-rs-heart"></i>
                                                    </a>
                                                </div>
                                                <div class="product-badges product-badges-position product-badges-mrg">
                                                    <?php if($p->status == 2): ?>
                                                        <span class="btn btn-small">Countdown Finished
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="btn btn-small">AVAILABLE</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <h2><a href="/product-details/<?php echo e($p->id); ?>/<?php echo e($p->slug); ?>"><?php echo e($p->p_name); ?></a>
                                                </h2>
                                                <div class="rating-result" title="90%">
                                                    <span>
                                                        <span>SUPER VALUE</span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                 <!--<span class="current_price" style="display: inline-flex;">Biding-->
                                                        <!--    Price: $-->
                                                        <span>
                        
                                                            <?php
                                                            $start_time =
                                                            DB::table('bid_resets')->latest()->first()->reset_at;
                                                            $start_time =
                                                            Carbon\Carbon::parse($start_time)->subdays(1);
                                                            $end_time =
                                                            Carbon\Carbon::parse(DB::table('bid_resets')->latest()->first()->reset_at);
                                                            if(DB::table('all_bids')->where('product_id',$p->id)->whereBetween('created_at',[$start_time,$end_time])->orderBy('id',"DESC")->exists()){
                                                            $bidPrice = DB::table('all_bids')
                                                            ->where('product_id',$p->id)
                                                            ->whereBetween('created_at',[$start_time,$end_time])
                                                            ->orderBy('id',"DESC")
                                                            ->first();
                                                            // dd($all_bids);
                                                            }else{
                                                            $bidPrice = new App\AllBid;
                                                            }
                                                            // dd($bidPrice->your_bid);
                                                            //
                                                            $bidPrice=DB::table('all_bids')->where('product_id',$p->id)->orderBy("id",'DESC')->first();
                                                            ?>
                                                            <!--<span>-->
                                                            <!--    <?php if(isset($bidPrice->your_bid)): ?>-->
                                                            <!--    <?php echo e(number_format($bidPrice->your_bid != null ? $bidPrice->your_bid : 0)); ?>-->
                                                            <!--    <?php else: ?>-->
                                                            <!--    0-->
                                                            <!--    <?php endif; ?>-->
                                                            <!--</span>-->
                        
                                                        </span>
                                                    <!--</span>-->
                                                    <!--<br>-->
                                                <span class="current_price" style="display: inline-flex;">Unit Price: $<?php echo e(number_format($p->price,2)); ?> </span>
                                                <br>
                                                <?php
                                                    $productss = DB::table('units')
                                                        ->where('id', $p->unit)
                                                        ->get();
                                                ?>
                                                <?php $__currentLoopData = $productss; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <p style="font-size:10px;">LOT
                                                    PRICE:$
                                                    <?php echo e(number_format($p->bundle_price,2)); ?>|<?php echo e($pr->unit); ?></p>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                                <div class="product-action-1 show">
                                                    <?php if($p->status == 2): ?>
                                                        <input type="submit" disabled class="btn btn-primary custom-btn"
                                                            value="Sold Out">
                                                    <?php else: ?>
                                                        <a aria-label="Add To Cart" href="javascript:void(0)"
                                                            class="action-btn hover-up add_to_cart" style="color:black">

                                                            <input type="hidden" class="p_id" value="<?php echo e($p->id); ?>" >
                                                            <input type="hidden" class="p_name" value="<?php echo e($p->p_name); ?>" >
                                                            <input type="hidden" class="bundle_price"
                                                                value="<?php echo e($p->bundle_price); ?>" >
                                                            <input type="hidden" class="quantites" value="1" >
                                                            <i class="fi-rs-shopping-bag-add"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Quick view modal -->
                                    <div class="modal fade custom-modal" id="quickViewModal<?php echo e($p->id); ?>" tabindex="-1"
                                        aria-labelledby="quickViewModal<?php echo e($p->id); ?>" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <?php
                                                $product = DB::table('products')
                                                    ->join('brands', 'products.brand', 'brands.id')
                                                    ->where('products.id', $p->id)
                                                    ->select('products.*', 'brands.brand')
                                                    ->get();
                                            ?>
                                            <?php $__currentLoopData = $product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $products): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $val = $products->image;
                                                    $v = json_decode($val);
                                                ?>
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
    
                                                                            <img src="/images/product/<?php echo e($v[$x]); ?>"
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
    
                                                                            <img src="/images/product/<?php echo e($v[$x]); ?>"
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
                                                                    <h3 class="title-detail mt-30"><?php echo e($products->p_name); ?>

                                                                    </h3>
                                                                    <div class="product-detail-rating">
                                                                        <div class="pro-details-brand">
                                                                            <span> BRAND: <?php echo e($products->brand); ?></span>
                                                                        </div>
                                                                        <div class="product-rate-cover text-end">
                                                                            
                                                                            
                                                                        </div>
                                                                    </div>
                                                                    <div class="clearfix product-price-cover">
                                                                        <div class="product-price primary-color float-left">
                                                                            <ins><span class="text-brand">PRICE:
                                                                                    $<?php echo e($products->price); ?></span></ins><br><br>
                                                                            <span class="save-price  font-md color3">LOT
                                                                                PRICE:
                                                                                $<?php echo e($products->bundle_price); ?></span>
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
                                                                        <?php if($products->status == 2): ?>
                                                                            <input type="submit" disabled
                                                                                class="btn btn-primary custom-btn"
                                                                                value="Sold Out">
                                                                        <?php else: ?>
                                                                            <a aria-label="Add To Cart" href="javascript:void(0)"
                                                                                class="action-btn btn btn-primary hover-up add_to_cart text-light"
                                                                                style="color:black">
    
                                                                                <input type="hidden" class="p_id"
                                                                                    value="<?php echo e($products->id); ?>" >
                                                                                <input type="hidden" class="p_name"
                                                                                    value="<?php echo e($products->p_name); ?>" >
                                                                                <input type="hidden" class="bundle_price"
                                                                                    value="<?php echo e($products->bundle_price); ?>" >
                                                                                <input type="hidden" class="quantites" value="1"
                                                                                     >
                                                                                <i class="fi-rs-shopping-bag-add"></i>
                                                                                Add to cart
                                                                            </a>
                                                                        <?php endif; ?>
                                                                         <a aria-label="Add To Wishlist" href="javascript:void(0)"
                                                                            class="add_towishlist action-btn hover-up btn btn-primary"
                                                                            title="Add to Wishlist">
                                                                            <input type="hidden" value="<?php echo e($p->id); ?>">
                                                                            <i class="fi-rs-heart"></i>
                                                                            Add to wishlist
                                                                        </a> 
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <!--pagination-->
                        <div class="pagination-area mt-15 mb-sm-5 mb-lg-0">
                            <?php echo e($specialProduct->links()); ?>

                        </div>
                    </div>
                    <div class="row pt-3 mx-auto">
                        <div class="col-md-12">
                            <div class="addvertise">
                                <?php
                                    $items = App\AddBanner::latest()
                                        ->where('status', 1)
                                        ->where('type', 'auction_deals')
                                        ->get();
                                ?>
                                <div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel">
                                    <div class="carousel-inner">
                                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="carousel-item <?php echo e($key == 0 ? 'active' : ''); ?>">
                                                <p style="margin-left:10px;"><a href="<?php echo e($data->add_url); ?>" target="<?php echo e($data->target); ?>">
                                                    <img src="/images/add/<?php echo e($data->addbanner_image); ?>" alt=""
                                                        style="width:1500px; height:120px;">
                                                </a></p>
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
    </main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/current_auction.blade.php ENDPATH**/ ?>