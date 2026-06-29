
<?php $__env->startSection('title','|Product'); ?>
<?php $__env->startSection('stylesheet'); ?>
<link rel="stylesheet" href="<?php echo e(asset('front_end/css/style.css')); ?>">
<style>
    /* Chrome, Safari, Edge, Opera */
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    /* Firefox */
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <?php
        $data = DB::table('verification')
            ->where('token', $_GET['token'])
            ->first();
    ?>
<div class="page-header breadcrumb-wrap">
    <div class="container">
        <div class="breadcrumb">
            <a href="<?php echo e(route('frontMain')); ?>">Main</a>
            <span>Email</span>
        </div>
    </div>
</div>
<section id="contact">
    <div class="contact-banner">
    <!--    <p class="text-center">-->
    <!--    We have sent a Verification Code to your email - Please check your email for this code. Please check all your email folders to include your SPAM folder for this message.-->
    <!--</p>-->
    <div class="text-center">
                <h3 class="p-3">We sent you an email</h3>
                <p>We sent a verification code to <strong><?php echo e($data->email); ?></strong></p>
                <p>Please check all your email folders to include your SPAM folder
                    for
                    this message.</p>
            </div>
    </div>

</section>

</div>
<div class="container">

    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <div class="contact-form mt-5">

                <form method="post" action="<?php echo e(route('email_otp_submit')); ?>">
                    <?php echo e(csrf_field()); ?>

                    <input type="hidden" name="token" value="<?php echo e($_GET['token']); ?>">
                    <div class="form-group">
                        <input type="number" class="form-control custom-form-control" name="otp" placeholder="Verification Code * " required>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="btn btn-info custom-btn-info" value="Submit" style="background-color: #1b5aa4;color:white">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/verification/email_verify_now.blade.php ENDPATH**/ ?>