<?php $__env->startSection('title','|About'); ?>

<?php $__env->startSection('content'); ?>
<!--about bg area start-->
<div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="<?php echo e(route('frontMain')); ?>">Main</a>
                <span>Faq</span>
            </div>
        </div>
    </div>
<div class="about_bg_area">
   
    <div class="container">

        <!--testimonial area start-->
        <div class="faq-client-say-area">
            <div class="row">
                <div class="col-lg-12 col-md-6 ">
                    <div class="section_title">
                        <h2>FREQUENTLY ASKED QUESTIONS</h2>
                    </div>
                    <div class="faq-style-wrap" id="faq-five">
                        <div class="row">

                            <div class="col-lg-6" style="height: 500px; overflow-y: scroll;">
                                <?php
                                $p=2;
                                ?>
                                   <?php $__currentLoopData = $faq; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($data->id ==1): ?>


                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h5 class="panel-title">
                                            <a id="octagon" class="collapsed" role="button" data-toggle="collapse"
                                                data-target="#faq-collapse1" aria-expanded="true"
                                                aria-controls="faq-collapse1"> <span
                                                    class="button-faq"></span><?php echo e($data->title); ?></a>
                                        </h5>
                                    </div>

                                </div>
                                <?php endif; ?>
                                <?php if($data->id > 1): ?>
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <h5 class="panel-title">
                                            <a class="collapsed" role="button" data-toggle="collapse"
                                                data-target="#faq-collapse2<?php echo e($p); ?>" aria-expanded="false"
                                                aria-controls="faq-collapse2<?php echo e($p); ?>"> <span
                                                    class="button-faq"></span><?php echo e($data->title); ?></a>
                                        </h5>
                                    </div>

                                </div>
                                <?php endif; ?>
                                <?php
                                $p++;
                                ?>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <div class="col-lg-6">
                                <?php
                                $p=2;
                                ?>
                                 <?php $__currentLoopData = $faq; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($data->id ==1): ?>
                                <div id="faq-collapse1" class="collapse show" aria-expanded="true" role="tabpanel"
                                    data-parent="#faq-five">
                                    <div class="panel-body">
                                        <?php echo $data->description; ?>


                                    </div>
                                </div>
                                <?php endif; ?>
                                <?php if($data->id > 1): ?>
                                <div id="faq-collapse2<?php echo e($p); ?>" class="collapse" aria-expanded="false" role="tabpanel"
                                    data-parent="#faq-five">
                                    <div class="panel-body">

                                        <?php echo $data->description; ?>

                                    </div>
                                </div>
                                <?php endif; ?>
                                <?php
                                $p++;
                                ?>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>


                        </div>

                    </div>

                </div>

            </div>
        </div>
        <!--testimonial area end-->
    </div>
</div>
<!--about bg area end-->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/faq.blade.php ENDPATH**/ ?>