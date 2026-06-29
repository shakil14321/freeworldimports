
<?php $__env->startSection('title', '|Product'); ?>
<?php $__env->startSection('stylesheet'); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="<?php echo e(route('frontMain')); ?>">Main</a>
                <span>Wishlist</span>
            </div>
        </div>
    </div>

    <section class="mt-50 mb-50">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table shopping-summery text-center">
                            <thead>
                                <tr class="main-heading">
                                    <th scope="col">Image</th>
                                    <th scope="col">Product</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Bundle Price</th>
                                    <th scope="col">Action</th>
                                    <th scope="col">Remove</th>
                                </tr>
                            </thead>
                            <tbody id="wishlist_remove">
                                <?php
                                    $auth_user = Auth::user();
                                    
                                ?>
                                <?php if(isset($auth_user)): ?>
                                    <?php
                                        $wishlist = DB::table('wish_lists')
                                            ->where('user_id', $auth_user->id)
                                            ->get();
                                        
                                    ?>
                                    <?php $__currentLoopData = $wishlist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $sp = DB::table('products')
                                                ->where('id', $data->product_id)
                                                ->first();
                                        ?>
                                        <?php
                                            $val = $sp->image;
                                            $v = json_decode($val);
                                        ?>
                                        <tr>
                                            <td class="image product-thumbnail"><img
                                                    src="<?php echo e(asset('images/product')); ?>/<?php echo e($v[0]); ?>" alt="#"></td>
                                            <td class="product-des product-name">
                                                <h5 class="product-name"><a
                                                        href="/product-details/<?php echo e($sp->id); ?>/<?php echo e($sp->slug); ?>"><?php echo e($sp->p_name); ?></a>
                                                </h5>
                                            </td>
                                            <td class="price" data-title="Price"><span>$ <?php echo e($sp->price); ?></span>
                                            </td>
                                            <td class="price" data-title="Price"><span>$ <?php echo e($sp->bundle_price); ?>

                                                </span></td>
                                            <td class="text-right" data-title="Cart">
                                                <a href="javascript:void(0)"
                                                    class="btn btn-sm btn-outline-primary text-uppercase add_to_cart">

                                                    <input type="hidden" class="p_id" value="<?php echo e($sp->id); ?>" >
                                                    <input type="hidden" class="p_name" value="<?php echo e($sp->p_name); ?>" >
                                                    <input type="hidden" class="bundle_price"
                                                        value="<?php echo e($sp->bundle_price); ?>" >
                                                    <input type="hidden" class="quantites" value="1">
                                                    <i class="fi-rs-shopping-bag-add"></i> Add to cart
                                                </a>
                                            </td>
                                            <td class="action product_remove" data-title="Remove"><a type="submit"
                                                    class="btn-lg remove_wishlist">
                                                    <input type="hidden" value=<?php echo e($data->id); ?>>
                                                    <i class="fi-rs-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                <?php endif; ?>


                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/wishlist.blade.php ENDPATH**/ ?>