 <?php $__env->startSection('title', '|menus'); ?> <?php $__env->startSection('stylesheet'); ?> <?php $__env->stopSection(); ?> <?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-md-12">
        <?php if(Session::has('success')): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <strong>Update Successfully</strong>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <form method="post" action="<?php echo e(route('edit_releted_blog')); ?>" id="add_data" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="card">
                <div class="card-header header-part">
                    <div class="row">
                        <div class="col-md-6 card_header_title">
                            <h3><i class="fa fa-gg-circle"></i> Update Related Blog</h3>
                        </div>
                        <div class="col-md-6 text-right card_header_btn">
                            <a href="<?php echo e(route('related_blog')); ?>" class="btn"><i class="fa fa-reply"
                                    aria-hidden="true"></i> Back</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <input type="hidden" name="id" value="<?php echo e($blog->id); ?>" />
                    <div class="form-group row custom_form">
                        <label class="col-sm-3 col-form-label" for="">Select Blog</label>
                        <div class="col-sm-8">
                            <select class="js-example-basic-single form-control" name="blog_id"
                                style="border: 1px solid rgba(0, 0, 0, 0.281); border-radius: 3px;">
                                <?php
                                    $blogs = App\Blog::all();
                                ?>
                                <?php
                                    $rb = App\Blog::find($blog->blog_id);
                                ?>
                                <option value="<?php echo e($blog->blog_id); ?>"><?php echo e($rb->title ?? null); ?></option>
                                <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->id); ?>"><?php echo e($category->title); ?> |
                                        <?php echo e($category->category == 34 ? 'Flash Sale' : 'Blog'); ?> </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <?php
                        $related = [];
                        // dd($blog->id);
                        if (
                            DB::table('related_forums')
                                ->where('id', $blog->id)
                                ->exists()
                        ) {
                            $related = DB::table('related_forums')
                                ->where('id', $blog->id)
                                ->first()->related_blog;
                            // dd($related);
                            $related = json_decode($related);
                        }
                    ?>
                    <?php
                        $flash = [];
                        // dd('lkasjflkasjf');
                        if (
                            DB::table('related_forums')
                                ->where('id', $blog->id)
                                ->exists()
                        ) {
                            $flash = DB::table('related_forums')
                                ->where('id', $blog->id)
                                ->first()->action_product;
                            // dd($related);
                            if ($flash) {
                                $flash = json_decode($flash);
                            } else {
                                $flash = [];
                            }
                            // $flash = json_decode($flash);
                        }
                    ?>
                    <div class="form-group row custom_form">
                        <label class="col-sm-3 col-form-label" for="">Related Non-Auction Products</label>
                        <div class="col-sm-8">
                            <select class="js-example-basic-multiple form-control" name="related_blog[]"
                                multiple="multiple" style="border: 1px solid rgba(0, 0, 0, 0.281); border-radius: 3px;">
                                <?php
                                    $bloglist = DB::table('blogs')
                                        ->where('status', 1)
                                        ->select('id', 'category', 'title', 'image')
                                        ->orderBy('id', 'desc')
                                        ->get();
                                    
                                ?>
                                <option value="">--Related Non-Auction Products --</option>
                                <?php $__currentLoopData = $bloglist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option <?php echo e(in_array($bl->id, $related) ? 'selected' : ''); ?>

                                        value="<?php echo e($bl->id); ?>">
                                        <?php echo e($bl->title); ?> | <?php echo e($bl->category == 34 ? 'Flash Sale' : 'Blog'); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row custom_form">
                        <label class="col-sm-3 col-form-label" for="">Related Auction Products</label>
                        <div class="col-sm-8">
                            <select class="js-example-basic-multiple form-control" name="action_product[]"
                                multiple="multiple" style="border: 1px solid rgba(0, 0, 0, 0.281); border-radius: 3px;">
                                
                                <?php
                                    $currentaction = DB::table('current_auction_product')
                                        ->join('products', 'current_auction_product.product_id', '=', 'products.id')
                                        ->where('products.status', 1)
                                        ->select('products.id', 'products.p_name')
                                        ->get();
                                ?>
                                <option value="">-- Related Auction Products --</option>
                                
                                <?php $__currentLoopData = $currentaction; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ca): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option <?php echo e(in_array($ca->id, $flash) ? 'selected' : ''); ?>

                                        value="<?php echo e($ca->id); ?>">
                                        <?php echo e(@$ca->p_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-footer header-part text-center">
                    <button type="submit" class="btn btn-info">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->startSection('scripts'); ?>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style media="screen">
        .select2-container .select2-selection--multiple {
            overflow: auto;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            color: black;
        }

        .select2-container--default .select2-results>.select2-results__options {
            max-height: 40vh;
        }
    </style>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2();
        });
    </script>
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/pages/blog/edit_rblog.blade.php ENDPATH**/ ?>