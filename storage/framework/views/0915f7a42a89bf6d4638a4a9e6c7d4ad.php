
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

    #contact {
        margin-top: 40px;
    }

    #contact .contact-banner h3 {
        margin-bottom: 18px;
        line-height: 1.25;
    }

    .contact-form.mt-5 {
        margin-top: 0 !important;
    }
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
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
        <h3 class="text-center">Enter Your Email Address to Begin : </h3>
    </div>

</section>

<div class="container">

    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <div class="contact-form mt-5">

                <form method="post" action="<?php echo e(route('email_otp_send')); ?>">
                    <?php echo e(csrf_field()); ?>

                    <div class="form-group">
                        <input type="email" class="form-control custom-form-control" name="email" placeholder="Email * " required>
                    </div>
                    <div class="form-group">
                        <input type="submit" class="btn btn-info custom-btn-info" value="Submit" style="background-color: #1b5aa4;color:white;">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/verification/email_verification.blade.php ENDPATH**/ ?>