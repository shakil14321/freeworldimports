<?php $__empty_1 = true; $__currentLoopData = $product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="catalog-product-item">
        <div class="product-cart-wrap catalog-product-card">
            <?php if($p->status == 2): ?>
                <div class="product-badges product-badges-position product-badges-mrg">
                    <span class="btn btn-small" style="border:1px solid #ff0000; background-color:#ff0000 !important;">SOLD OUT</span>
                </div>
            <?php endif; ?>

            <div class="product-img-action-wrap">
                <div class="product-img product-img-zoom catalog-product-media">
                    <a href="<?php echo e(url('/product-details/' . $p->id . '/' . $p->slug)); ?>">
                        <img
                            class="default-img catalog-product-image"
                            src="<?php echo e(image_url($p->image, 'medium')); ?>"
                            alt="<?php echo e($p->p_name); ?>"
                            loading="lazy"
                            decoding="async"
                        >
                    </a>
                </div>
                <div class="product-action-1">
                    <a aria-label="Quick view" class="action-btn hover-up" href="<?php echo e(url('/product-details/' . $p->id . '/' . $p->slug)); ?>"><i class="fi-rs-eye"></i></a>

                    <a aria-label="Add To Wishlist" href="javascript:void(0)" class="add_towishlist action-btn hover-up" title="Add to Wishlist">
                        <input type="hidden" value="<?php echo e($p->id); ?>">
                        <i class="fi-rs-heart"></i>
                    </a>
                </div>
            </div>

            <div class="product-content-wrap catalog-product-content">
                <div class="product-category">
                    <a href="<?php echo e(url('/product-brand/' . $p->brand)); ?>"><?php echo e($p->brandRelation->brand ?? 'Brand'); ?></a>
                </div>

                <h2>
                    <a href="<?php echo e(url('/product-details/' . $p->id . '/' . $p->slug)); ?>"><?php echo e($p->p_name); ?></a>
                </h2>

                <div class="product-price">
                    <span class="current_price">Unit Price: $<?php echo e(number_format($p->price, 2)); ?></span>
                    <p class="catalog-lot-price">Lot Price: $<?php echo e(number_format($p->bundle_price, 2)); ?> | <?php echo e($p->unitRelation->unit ?? 'Lot'); ?></p>
                </div>

                <div class="product-action-1 show">
                    <a aria-label="Add To Cart" href="javascript:void(0)" class="action-btn hover-up add_to_cart" style="color:black">
                        <input type="hidden" class="p_id" value="<?php echo e($p->id); ?>">
                        <input type="hidden" class="p_name" value="<?php echo e($p->p_name); ?>">
                        <input type="hidden" class="bundle_price" value="<?php echo e($p->bundle_price); ?>">
                        <input type="hidden" class="quantites" value="1">
                        <i class="fi-rs-shopping-bag-add"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="catalog-empty-state">
        <div class="alert alert-warning mb-0">
            No products matched this selection. Please adjust the filters and try again.
        </div>
    </div>
<?php endif; ?>
<?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/partials/product-grid-items.blade.php ENDPATH**/ ?>