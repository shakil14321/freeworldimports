<?php $__env->startSection('title','|Terms And Conditions'); ?>
<?php $__env->startSection('stylesheet'); ?>
<style>
    .legal-page {
        padding: 30px 0 50px;
    }

    .legal-page .card {
        width: 100%;
    }

    .legal-page .card + .card {
        margin-top: 20px;
    }

    .legal-content {
        width: 100%;
        max-width: 100%;
        overflow-wrap: anywhere;
        word-break: normal;
        line-height: 1.7;
    }

    .legal-content img,
    .legal-content iframe,
    .legal-content video {
        max-width: 100% !important;
        height: auto !important;
    }

    .legal-content table {
        width: 100% !important;
        max-width: 100%;
    }

    @media (max-width: 767.98px) {
        .legal-page {
            padding-top: 18px;
        }

        .legal-page h3 {
            font-size: 22px;
            line-height: 1.3;
        }
    }
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="legal-page">
    <div class="container-fluid px-3 px-lg-5">
        <?php $__currentLoopData = $terms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title"><?php echo e($data->title); ?></h3>
                    <div class="card-text legal-content"><?php echo $data->description; ?></div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/terms.blade.php ENDPATH**/ ?>