<?php if(Session::has('test')): ?>
    <div class="catalog-empty-state">
        <div class="alert alert-danger mb-0">
            No Product Found. Please contact us via email: bizdev@freeworldimports.com and we will source the items on your behalf.
        </div>
    </div>
    <?php
        Session::forget('test');
    ?>
<?php endif; ?>

<?php if(Session::has('category')): ?>
    <div class="catalog-empty-state">
        <div class="alert alert-danger mb-0">
            Please check back later. We are constantly updating our catalog.
        </div>
    </div>
    <?php
        Session::forget('category');
    ?>
<?php endif; ?>

<?php
    Session::forget('section');
?>

<?php echo $__env->make('front_end.pages.partials.product-grid-items', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php if(method_exists($product, 'links') && $product->hasPages()): ?>
    <div class="catalog-pagination">
        <?php echo $product->links(); ?>


        <?php if(method_exists($product, 'total')): ?>
            <h5 class="text-primary p-2 mb-0"><strong>Total Products : <?php echo e($product->total()); ?></strong></h5>
        <?php endif; ?>
    </div>
<?php endif; ?>
<?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/product_paginate.blade.php ENDPATH**/ ?>