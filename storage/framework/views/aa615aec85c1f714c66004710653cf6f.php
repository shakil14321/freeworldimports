
<?php $__env->startSection('title', '|Product'); ?>
<style>
    button.submit,
    button[type="submit"] {
        font-size: 15px;
        font-weight: 500;
        /* padding: 0px 0px !important; */
        color: #ffffff;
        /* border: none; */
        background-color: #133663;
        border: 1px solid #133663;
        border-radius: 50%;
    }

    .product-cart-wrap .product-action-1 button,
    .product-cart-wrap .product-action-1 a.action-btn {
        padding-top: 10px;
    }
</style>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<?php $__env->startSection('content'); ?>
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="supplier_header_image">
                    <img src="<?php echo e(asset('front_end')); ?>/assets/img/supplier_header_image.jpeg" alt="suppler header">
                    <div class="supplier_log">
                        <?php
                            $supplier_logo = $supplier->supplier_logo;
                        ?>
                        <?php if(!empty($supplier_logo)): ?>
                            <img src="<?php echo e(asset('images/supplier/' . $supplier_logo)); ?>" alt="suppler logo">
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <section class="product-tabs pt-25 pb-20 wow fadeIn animated">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tab-content wow fadeIn animated" id="myTabContent">
                            <div class="tab-pane fade show active" id="tab-one" role="tabpanel" aria-labelledby="tab-one">
                                <div class="row product-grid-4 productlistPaginate" id="productlist">
                                    
                                    <?php                           
                                        foreach($supplier_product as $sp_id){
                                        $suppllier_product = App\Product::where('id', $sp_id)->get();
                                        ?>

                                    <?php if(count($suppllier_product) > 0): ?>
                                        <?php $__currentLoopData = $suppllier_product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="col-lg-3 col-md-3 col-12 col-sm-6">
                                                <div class="product-cart-wrap mb-30">
                                                    <div class="product-badges product-badges-position product-badges-mrg">
                                                        <?php if($p->status == 2): ?>
                                                            <span class="btn btn-small">Countdown Finished
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php
                                                    $val = $p['image'];
                                                    $v = json_decode($val);
                                                    
                                                    ?>
                                                    <div class="product-img-action-wrap">
                                                        <div class="product-img product-img-zoom">
                                                            <a href="/product-details/<?php echo e($p->id); ?>/<?php echo e($p->slug); ?>">
                                                                <img class="default-img"
                                                                    style="height: 210px; padding: 10px 0px 0px 10px;"
                                                                    src="<?php echo e(URL::to('/')); ?>/images/product/<?php echo e($v['0']); ?>"
                                                                    alt="">

                                                            </a>
                                                        </div>
                                                        <div class="product-action-1">
                                                            <a aria-label="Quick view" class="action-btn hover-up"
                                                                href="/product-details/<?php echo e($p->id); ?>/<?php echo e($p->slug); ?>"><i
                                                                    class="fi-rs-eye"></i></a>

                                                            <a aria-label="Add To Wishlist" href="javascript:void(0)"
                                                                class="add_towishlist action-btn hover-up"
                                                                title="Add to Wishlist">
                                                                <input type="hidden" value="<?php echo e($p->id); ?>">
                                                                <i class="fi-rs-heart"></i>
                                                            </a>

                                                        </div>
                                                        <div
                                                            class="product-badges product-badges-position product-badges-mrg">
                                                            
                                                        </div>
                                                    </div>
                                                    <div class="product-content-wrap">
                                                        <div class="product-category">
                                                            <?php
                                                                $brandz = DB::table('brands')
                                                                    ->where('id', $p->brand)
                                                                    ->first();
                                                            ?>
                                                            <a href="shop-grid-right.html"><?php echo e(@$brandz->brand); ?></a>
                                                        </div>
                                                        <h2><a
                                                                href="/product-details/<?php echo e($p->id); ?>/<?php echo e($p->slug); ?>"><?php echo e($p->p_name); ?></a>
                                                        </h2>
                                                        <div class="rating-result" title="90%">
                                                            <span>
                                                                <span>90%</span>
                                                            </span>
                                                        </div>
                                                        <div class="product-price">
                                                            <span class="current_price" style="display: inline-flex;">Unit
                                                                Price: $<?php echo e(number_format($p->price,2)); ?> </span>

                                                                    <?php
                                                                        $start_time = DB::table('bid_resets')
                                                                            ->latest()
                                                                            ->first()->reset_at;
                                                                        $start_time = Carbon\Carbon::parse($start_time)->subdays(1);
                                                                        $end_time = Carbon\Carbon::parse(
                                                                            DB::table('bid_resets')
                                                                                ->latest()
                                                                                ->first()->reset_at,
                                                                        );
                                                                        if (
                                                                            DB::table('all_bids')
                                                                                ->where('product_id', $p->id)
                                                                                ->whereBetween('created_at', [$start_time, $end_time])
                                                                                ->orderBy('id', 'DESC')
                                                                                ->exists()
                                                                        ) {
                                                                            $bidPrice = DB::table('all_bids')
                                                                                ->where('product_id', $p->id)
                                                                                ->whereBetween('created_at', [$start_time, $end_time])
                                                                                ->orderBy('id', 'DESC')
                                                                                ->first();
                                                                            // dd($all_bids);
                                                                        } else {
                                                                            $bidPrice = new App\AllBid();
                                                                        }
                                                                        // dd($bidPrice->your_bid);
                                                                        //
                                                                        $bidPrice = DB::table('all_bids')
                                                                            ->where('product_id', $p->id)
                                                                            ->orderBy('id', 'DESC')
                                                                            ->first();
                                                                    ?>
                                                                    <span>
                                                                        <?php if(isset($bidPrice->your_bid)): ?>
                                                                            <?php echo e(number_format(($bidPrice->your_bid != null ? $bidPrice->your_bid : 0),2)); ?>

                                                                        <?php else: ?>
                                                                           
                                                                        <?php endif; ?>
                                                                    </span>

                                                                </span>
                                                            </span><br>
                                                            <?php
                                                                $productss = DB::table('units')
                                                                    ->where('id', $p->unit)
                                                                    ->get();
                                                            ?>
                                                            <?php $__currentLoopData = $productss; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <p style="font-size:10px;">LOT
                                                                    PRICE:$
                                                                    <?php echo e(number_format($p->bundle_price,2)); ?>|<?php echo e($pr->unit); ?>

                                                                </p>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </div>

                                                        <div class="product-action-1 show ">
                                                            <a aria-label="Add To Cart" href="javascript:void(0)"
                                                                class="action-btn hover-up add_to_cart" style="color:black">

                                                                <input type="hidden" class="p_id"
                                                                    value="<?php echo e($p->id); ?>" >
                                                                <input type="hidden" class="p_name"
                                                                    value="<?php echo e($p->p_name); ?>" >
                                                                <input type="hidden" class="bundle_price"
                                                                    value="<?php echo e($p->bundle_price); ?>" >
                                                                <input type="hidden" class="quantites" value="1"
                                                                     >
                                                                <i class="fi-rs-shopping-bag-add"></i>
                                                            </a>


                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                                    <?php endif; ?>
                                    <?php  } ?>

                                   
                                    

                                </div>


                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </section>
        <?php if(count($supplier_product) == 0): ?>
        
        <div class="row">
            <div class="col">
                <div class="alert  text-center" role="alert">
                    <img src="<?php echo e(asset('front_end')); ?>/assets/img/no_product.png" alt="" style="height: 200px;">
                </div>


            </div>
        </div>
       
       <?php endif; ?>


    </main>
    <script type="text/javascript">
        $(document).ready(function() {

            $(document).on('click', '.pagination a', function(event) {
                event.preventDefault();
                var page = $(this).attr('href').split('page=')[1];
                fetch_data(page);
            });

            function fetch_data(page) {
                $.ajax({
                    url: "product/fetch_data?page=" + page,
                    success: function(data) {
                        $('.productlistPaginate').html(data);
                    }
                });
            }

        });
    </script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/supplier_product.blade.php ENDPATH**/ ?>