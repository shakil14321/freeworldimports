 <div class="post-list mb-4 mb-lg-0">
     <?php $__currentLoopData = $blog; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
         <article class="wow fadeIn animated">
             <div class="d-md-flex d-block">
                 <div class="post-thumb d-flex mr-15">
                     <a class="color-white" href="<?php echo url('blog-details/' . $b->id . '/' . $b->slug); ?>">
                         <img src="<?php echo e(URL::to('/')); ?>/images/blog/<?php echo e($b->image); ?>" alt=""
                             style="height:130px;width:388px;">
                     </a>
                 </div>
                 <div class="post-content">
                     <div class="entry-meta mb-10 mt-10">
                         <a class="entry-meta meta-2" href="<?php echo url('blog-details/' . $b->id . '/' . $b->slug); ?>">
                             <h4 class="post-in font-x-small">
                                 <?php echo e($b->title); ?>

                             </h4>
                         </a>
                     </div>
                     <div class="entry-meta meta-1 font-xs color-grey mt-10 pb-10">
                         <a href="<?php echo url('blog-details/' . $b->id . '/' . $b->slug); ?>">Read More</a>
                     </div>
                 </div>
             </div>
         </article>
     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
 </div>
<?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/blog_paginate.blade.php ENDPATH**/ ?>