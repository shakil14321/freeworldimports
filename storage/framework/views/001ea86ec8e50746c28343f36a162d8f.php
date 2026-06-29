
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
<div class="breadcrumbs_area">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumb_content">
                    <ul>
                        <li><a href="<?php echo e(route('frontMain')); ?>">Main</a></li>
                        <li>Phone</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<section id="contact">
    <div class="contact-banner">
        <h3 class="text-center">Phone</h3>
    </div>

</section>

</div>
<div class="container">

    <div class="row">
        <div class="col-md-4"></div>
        <div class="col-md-4">
            <div class="contact-form" style="margin-top: 15px;">

                <form method="post" action="<?php echo e(route('phone_otp_send')); ?>">
                    <?php echo e(csrf_field()); ?>

                    <input type="hidden" name="token" value="<?php echo e($_GET['token']); ?>">
                    <div class="form-group">
                        <?php
                            $country_list = DB::table('phone_code')->select('id', 'nicename', 'phonecode')->get();
                        ?>
                        <select class="form-control" name="country_name" id="country_name">
                            <?php $__currentLoopData = $country_list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($item->phonecode); ?>"><?php echo e($item->nicename); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                           <span class="input-group-text" id="basic-addon1">+93</span>
                         </div>
                        <input type="number" class="form-control custom-form-control" name="phone" placeholder="Phone Number * " required>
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
<script type="text/javascript">
    $(document).ready(function () {
        $("#country_name").on("change", "", function (e) {
            var value_type = '+'+$(this).val();
            $('#basic-addon1').html(value_type);
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/verification/phone_verification.blade.php ENDPATH**/ ?>