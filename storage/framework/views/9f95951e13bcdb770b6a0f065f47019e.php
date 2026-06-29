<?php $__env->startSection('title'); ?>
    <title>Non Auction Deals</title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <main class="main catalog-page daily-flash-sales">
        <style>
.post-thumb,
.img-hover-scale {
    overflow: visible !important;
    height: auto !important;
}

.post-thumb img {
    width: 100% !important;
    height: auto !important;
    max-height: 200px;
    object-fit: contain !important;
    display: block;
}
   .grid-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px; /* This is the gap between columns AND rows */
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }
        .al{
            align-items: center;
        }
        .mt{
            margin-top: -4px;
        }
         @media (max-width: 992px) {
            .grid-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 576px) {
            .grid-container {
                grid-template-columns: 1fr;
            }
        }
        
</style>
    
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb d-flex">
                    <div class="col-md-4">
                        <a href="<?php echo e(route('frontMain')); ?>">Main</a>
                        <span>Special Deals</span>
                    </div>
                    <div class="col-md-4">
                        <form action="<?php echo e(url('search-non-action')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="search_non_action text-center d-flex al">
                                <input type="text" name="search_non_action" placeholder="Search Special Deals"
                                    required>
                                <button type="submit" class="btn btn-primary mt non_action_btn"><i
                                        class="fa fa-search"></i></button>
                            </div>
                        </form>

                    </div>

                </div>
            </div>
        </div>
        <div class="container custom catalog-list-section">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="loop-grid pr-30">
                            <div class=" grid-container" >
                                <?php $__currentLoopData = $blog; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="" >
                                        <article class="wow fadeIn animated hover-up mb-30">
                                           <div class="post-thumb img-hover-scale">
                                                <a href="<?php echo url('blog-details/' . $b->id . '/' . $b->slug); ?>">
                                                    <img src="/images/blog/<?php echo e($b->image); ?>"
                                                         class=""
                                                         style="height:100%; width:100%"
                                                         alt=""
                                                         loading="lazy">
                                                </a>
                                            </div>
                                            <div class="entry-content-2">
                                                <h5 class="post-title mb-15">
                                                    <a
                                                        href="<?php echo url('blog-details/' . $b->id. '/' . $b->slug); ?>" style="padding-left:10px"><?php echo e(substr(strip_tags($b->title), 0, 30)); ?>....</a>
                                                </h5>
                                                <p class="post-exerpt mb-30"></p>



                                                <div class="entry-meta meta-1 font-xs color-grey mt-10 pb-10">
                                                    <a href="<?php echo url('blog-details/' . $b->id. '/' . $b->slug); ?>" class=" btn btn-sm "
                                                        style="width: 100%">Read more <i class="fi-rs-arrow-right"></i></a>
                                                </div>

                                                <?php if(auth()->guard()->check()): ?>
                                                    <?php if(Auth::user()->user_type == 'admin'): ?>
                                                        

                                                        <?php if($b->add_to_latest == 0): ?>
                                                            <div class="entry-meta meta-1 font-xs color-grey mt-10 pb-10">
                                                                <a href="<?php echo e(route('blog_add_to_latest_flash_sale', $b->id)); ?>"
                                                                    class=" btn btn-sm " style="width: 100%">Add to latest flash
                                                                    sale</a>
                                                            </div>
                                                        <?php else: ?>
                                                            <div class="entry-meta meta-1 font-xs color-grey mt-10 pb-10">
                                                                <a href="<?php echo e(route('blog_remove_from_latest_flash_sale', $b->id)); ?>"
                                                                    class=" btn btn-sm " style="width: 100%">Remove flash sale
                                                                    



                                                                </a>
                                                            </div>
                                                        <?php endif; ?>
                                                    <?php endif; ?>

                                                <?php endif; ?>

                                            </div>
                                        </article>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                            </div>
                        </div>
                        <!--post-grid-->
                        <div class="pagination-area mt-15 mb-lg-0">
                            <?php echo e($blog->links()); ?>

                        </div>
                        <div class="row pt-3">
                            <div class="col-md-12">
                                <div class="addvertise">
                                    <div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel">
                                        <div class="carousel-inner">
                                            <?php $__currentLoopData = $specialDealBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="carousel-item <?php echo e($key == 0 ? 'active' : ''); ?>">
                                                    <a href="<?php echo e($data->add_url); ?>" target="<?php echo e($data->target); ?>">
                                                        <img src="/images/add/<?php echo e($data->addbanner_image); ?>" alt=""
                                                            style="width:1500px; height:120px;" loading="lazy">
                                                    </a>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
    </main>

    <?php $__env->startPush('mjs'); ?>
        $('window').on('load',function(){
        setTimeout(function(){
        $('title').html('Non Auction Deals')
        },2000);
        })
    <?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/daily-flash-sales.blade.php ENDPATH**/ ?>