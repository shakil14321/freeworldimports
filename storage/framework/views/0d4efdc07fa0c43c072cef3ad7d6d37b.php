<?php $__env->startSection('title', '|Blog'); ?>
<?php $__env->startSection('content'); ?>
    <?php if(Session::has('success')): ?>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h4><i class="icon fa fa-ban"></i> Alert!</h4>
                <?php echo session('success'); ?>

            </div>
        </div>
    <?php endif; ?>
    <?php if(Session::has('errorl')): ?>
        <!-- Button trigger modal -->
        <script>
            Swal.fire({
                title: '',
                type: 'info',
                html: '<h4>Please ' +
                    'Login ' +
                    'Or Register to comment</h4> <br><br>' +
                    '<a class="btn btn-info" href="/login">Login</a> <a class="btn btn-info" href="/register">Register</a>',
                showCloseButton: true,
                showCancelButton: false,
                showConfirmButton: false
            })
        </script>
    <?php endif; ?>
    <!--breadcrumbs area end-->
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="<?php echo e(route('frontMain')); ?>">Main</a>
                    <span> Deal Details</span>
                </div>
            </div>
        </div>
        <section class="mt-50 mb-50">
            <div class="container custom">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="single-page pr-30">
                            <div class="single-header style-2">
                                <h1 class="mb-10"><?php echo e($blog->title); ?></h1>
                            </div>
                            <?php
                                $blog_comment = DB::table('blog_comments')
                                    ->where('blog_id', $blog->id)
                                    ->where('status', 1)
                                    ->orderBy('created_at', 'desc')
                                    ->get();
                            ?>
                            <figure class="single-thumbnail">
                                <?php if($blog->image != ''): ?>
                                    <img src="<?php echo e(URL::to('/')); ?>/images/blog/<?php echo e($blog->image); ?>" alt="blog_image">
                                <?php endif; ?>
                            </figure>
                            <div class="single-content popup_pdf">
                                <p><?php echo $blog->details; ?></p>
                            </div>
                            <div class="single-header-meta">
                                <div class="social-icons single-share">
                                    <ul class="text-grey-5 d-inline-block">
                                        <li>
                                            Share This:
                                        </li>
                                        <div class="social_icon_footer d-flex">
                                            <a href="https://twitter.com/intent/tweet?text=<?php echo e(Request::url()); ?>"
                                                target="_balnk" class="p-2"><i
                                                    class="fa-brands fa-facebook-f "></i>
                                            </a>
                                            <a href="https://twitter.com/intent/tweet?text=<?php echo e(Request::url()); ?>"
                                                target="_balnk" class="p-2"><i
                                                    class="fa-brands fa-twitter"></i></a>
                                            <a href="http://pinterest.com/pin/create/button/?url=<?php echo e(Request::url()); ?>"
                                                target="_balnk" class="p-2" title="pinterest"><i
                                                    class="fa-brands fa-pinterest"></i></a>
                                            <a href="https://www.linkedin.com/cws/share?url=<?php echo e(Request::url()); ?>"
                                                target="_balnk" class="p-2"><i
                                                    class="fa-brands fa-linkedin-in"></i></a>
                                            <a href="http://www.talkingtota.com/thread/?url=<?php echo e(Request::url()); ?>"
                                                target="_balnk" class="p-2" title="talkingtota">
                                                <img src="<?php echo e(asset('front_end')); ?>/assets/imgs/theme/icons/takingtota.png"
                                                    style="width:45px;height: 45px;"  alt="">
                                            </a>
                                        </div>
                                    </ul>
                                </div>
                            </div>
                            <div class="comment-form">
                                <h4 class="mb-15">Leave a Comment</h4>
                                <div class="row">
                                    <div class="col-lg-8 col-md-12">
                                        <form class="form-contact comment_form" action="<?php echo e(route('commentStore')); ?>"
                                            id="commentForm" method="post">
                                            <?php echo csrf_field(); ?>
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="form-group">
                                                        <input type="hidden" name="blog_id" value="<?php echo e($blog->id); ?>">
                                                        <textarea class="form-control w-100" name="comment" id="comment" cols="30" rows="9" placeholder="Write Comment"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <button type="submit" class="button button-contactForm">Post
                                                    Comment</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 primary-sidebar sticky-sidebar">
                        <!--Realated blog area start-->
                        <div class="widget-area">
                            <div class="sidebar-widget widget_alitheme_lastpost mb-20">
                                <div class="widget-header position-relative mb-20 pb-10">
                                    <?php if(App\RelatedForum::where('blog_id', $blog->blog_id)->get()): ?>
                                        <h5 class="widget-title"> RELATED SPECIAL DEALS </h5>
                                </div>
                                <div class="row">
                                    <?php
                                        $relb = DB::table('related_forums')
                                            ->orderby('id', 'desc')
                                            ->get();
                                    ?>
                                    <?php $__currentLoopData = $relb; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $itemb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($blog->id == $itemb->blog_id): ?>
                                            <?php
                                                $rb = DB::table('blogs')
                                                    ->where('id', $itemb->blog_id)
                                                    ->first();
                                            ?>
                                            <?php
                                                $val = $itemb->related_blog;
                                                $v = json_decode($val);
                                                $fval = $itemb->action_product;
                                                $f = json_decode($fval);
                                            ?>
                                            <?php
                                              for ($x=0; $x < count($v); $x++) {
                                             ?>
                                            <?php
                                                $rbr = DB::table('blogs')
                                                    ->where('id', $v[$x])
                                                    ->first();
                                                //dd($rbr);
                                            ?>
                                            <?php if($rbr): ?>
                                                <div class="col-12 sm-grid-content mb-30">
                                                    <div class="post-thumb d-flex border-radius-5 img-hover-scale mb-15">
                                                        <?php if($rbr->image != ''): ?>
                                                            <a href="<?php echo url('blog-details/' . $rbr->id.'/'.$rbr->slug); ?>">
                                                                <img src="<?php echo e(URL::to('/')); ?>/images/blog/<?php echo e($rbr->image); ?>"
                                                                    alt="blog_side_image">
                                                        <?php endif; ?>
                                                        </a>
                                                    </div>
                                                    <div class="post-content media-body">
                                                        <p class="post-title mb-10 text-limit-2-row" style="margin-left:10px;margin-right:10px">
                                                            <?php echo e($rbr->title ?? null); ?> </p>
                                                        <div class="entry-meta meta-13 font-xxs color-grey">
                                                            <span class="current_price "> <a href="<?php echo url('blog-details/' . $rbr->id.'/'.$rbr->slug); ?>"
                                                                    class="btn btn-sm " style="width: 100%"> Read
                                                                    More</a></span>
                                                            <br />
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            <?php }  ?>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <!--Realated blog area end-->
                        <!--Action Product start-->
                        <div class="widget-area">
                            <div class="sidebar-widget widget_alitheme_lastpost mb-20">
                                <div class="widget-header position-relative mb-20 pb-10">
                                    <h5 class="widget-title"> RELATED FEATURED & OTHER DEALS</h5>
                                </div>
                                <div class="row">
                                    <?php
                                        // dd($blog->id);
                                        $ralblog = DB::table('related_forums')
                                            ->where('blog_id', $blog->id)
                                            ->select('action_product')
                                            ->first();
                                        // dd($ralblog);
                                        if ($ralblog) {
                                            $ral = json_decode($ralblog->action_product);
                                        } else {
                                            $ral = [];
                                        }
                                        // dd($ral);
                                        // dd(count($ral));
                                    ?>
                                    <?php
                                        if($ral!=null){
                                        for($i=0; $i < count($ral); $i++) {
                                       
                                    ?> 
                                    <?php
                                        $product = DB::table('products')
                                            ->where('id', $ral[$i])
                                            ->first();    
                                    ?>
                                    <?php if($product): ?>
                                        <div class="product-cart-wrap mb-xs-30 mb-3">
                                            <div class="product-img-action-wrap">
                                                <?php if($product->image != ''): ?>
                                                    <?php
                                                        $pic = json_decode($product->image);
                                                    ?>
                                                    <?php if(count($pic) > 0): ?>
                                                        <div class="product-img product-img-zoom">
                                                            <a href="<?php echo url('product-details/' . $product->id.'/'.$product->slug); ?>">
                                                                <img src="<?php echo e(URL::to('/')); ?>/images/product/<?php echo e($pic[0]); ?>"
                                                                    alt="blog_side_image"></a>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                                <div class="product-action-1">
                                                    <a href="/product-details/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>" aria-label="Quick view"
                                                        class="action-btn hover-up"><i class="fi-rs-eye"></i></a>
                                                    <a aria-label="Add To Wishlist" href="javascript:void(0)"
                                                        class="add_towishlist action-btn hover-up"
                                                        title="Add to Wishlist">
                                                        <input type="hidden" value="<?php echo e($product->id); ?>">
                                                        <i class="fi-rs-heart"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="product-content-wrap">
                                                <h2><a href="/product-details/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"> <?php echo e($product->p_name ?? null); ?></a></h2>
                                                <div class="" title="">
                                                    <span>
                                                        <span>Lot Price: $<?php echo e($product->bundle_price); ?></span>
                                                    </span>
                                                </div>
                                                <div class="product-price">
                                                    <span>$<?php echo e($product->price); ?> </span>
                                                </div>
                                                <div class="product-action-1 show">
                                                    <a aria-label="Add To Cart" href="javascript:void(0)"
                                                        class="action-btn hover-up add_to_cart" style="color:black">
                                                        <input type="hidden" class="p_id" value="<?php echo e($product->id); ?>">
                                                        <input type="hidden" class="p_name"
                                                            value="<?php echo e($product->p_name); ?>" >
                                                        <input type="hidden" class="bundle_price"
                                                            value="<?php echo e($product->bundle_price); ?>" >
                                                        <input type="hidden" class="quantites" value="1" >
                                                        <i class="fi-rs-shopping-bag-add"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <?php
                                        } }
                                    ?>

                                </div>

                            </div>
                        </div>
                        <!--Action Product start-->
                    </div>

                </div>
            </div>
        </section>
       <!-- Modal 1 - PDF Modal -->
<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 960px;">
        <div class="modal-content">
            <div class="modal-header" style="position: relative;">
                <h4 class="modal-title" id="myModalLabel" style="margin: 0; padding-right: 30px;">Information</h4>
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

<!-- Modal 2 - External Link Modal -->
<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModal2Label" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 960px;">
        <div class="modal-content">
            <div class="modal-header" style="position: relative;">
                <h4 class="modal-title" id="myModal2Label" style="margin: 0; padding-right: 30px;">Information</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; right: 15px; top: 15px; font-size: 28px; color: red; background: none; border: none; cursor: pointer; z-index: 9999;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="example22" style="height: 700px; overflow-y: scroll;">loading....</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal 3 - URL Modal -->
<div class="modal fade" id="urlModal" tabindex="-1" role="dialog" aria-labelledby="urlModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 1120px;">
        <div class="modal-content">
            <div class="modal-header" style="position: relative;">
                <h4 class="modal-title" id="urlModalLabel" style="margin: 0; padding-right: 30px;">Information</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; right: 15px; top: 15px; font-size: 28px; color: red; background: none; border: none; cursor: pointer; z-index: 9999;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="example2" style="height: 800px;">
                    <iframe id="urlshow" src="#" style="border:none;height:100%;width:100%;"></iframe>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
    </main>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfobject/2.1.1/pdfobject.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize all three modals
    $('#myModal, #myModal2, #urlModal').each(function() {
        $(this).modal({
            backdrop: true,
            keyboard: true,
            show: false
        });
    });

    // Function to close any modal and clean up backdrop
    function closeModal(modalId) {
        $(modalId).modal('hide');
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
        $('body').css('padding-right', '');
    }

    // Close button handlers for all modals
    $('.close, [data-dismiss="modal"]').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var modalId = $(this).closest('.modal').attr('id');
        closeModal('#' + modalId);
        return false;
    });

    // Clean up when any modal is hidden
    $('#myModal, #myModal2, #urlModal').on('hidden.bs.modal', function () {
        var modalId = $(this).attr('id');
        
        // Clear content based on modal type
        if (modalId === 'myModal') {
            $('#example1').html('pdf loading....');
        } else if (modalId === 'myModal2') {
            $('#example22').html('loading....');
        } else if (modalId === 'urlModal') {
            $('#urlshow').attr('src', '#');
        }
        
        // Force remove backdrop
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
        $('body').css('padding-right', '');
    });

    // Close on backdrop click
    $('#myModal, #myModal2, #urlModal').on('click', function(e) {
        if ($(e.target).hasClass('modal')) {
            var modalId = $(this).attr('id');
            closeModal('#' + modalId);
        }
    });

    // ESC key to close any open modal
    $(document).on('keydown', function(e) {
        if (e.key === "Escape" || e.keyCode === 27) {
            $('.modal.show').each(function() {
                var modalId = $(this).attr('id');
                closeModal('#' + modalId);
            });
        }
    });

    // Handle PDF modal (myModal) opening
    $(document).on('click', '.popup_pdf a[href$=".pdf"]', function(e) {
        e.preventDefault();
        var pdfUrl = $(this).attr('href');
        $('#example1').html('pdf loading....');
        $('#myModal').modal('show');
        setTimeout(function() {
            if (typeof PDFObject !== 'undefined') {
                PDFObject.embed(pdfUrl, "#example1");
            }
        }, 300);
    });

    // Handle external link modal (myModal2) opening
    $(document).on('click', '.popup_external', function(e) {
        e.preventDefault();
        var externalUrl = $(this).attr('href');
        $('#example22').html('loading....');
        $('#myModal2').modal('show');
        setTimeout(function() {
            $('#example22').html('<iframe src="' + externalUrl + '" style="border:none;height:100%;width:100%;"></iframe>');
        }, 300);
    });

    // Handle URL modal (urlModal) opening
    $(document).on('click', '.popup_url', function(e) {
        e.preventDefault();
        var url = $(this).attr('href');
        $('#urlshow').attr('src', url);
        $('#urlModal').modal('show');
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/blog_details.blade.php ENDPATH**/ ?>