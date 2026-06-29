
<?php $__env->startSection('title','|About'); ?>
<?php $__env->startSection('stylesheet'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('front_end/css/about.css')); ?>">
    <style>
    .how-img img{
        height: 200px;
        width: 200px;
        border-radius: 50%;
    }
    .supplier-login{
        border: 3px solid #ddd;
        padding: 25px;
    }
    .enterpreuner-list ul, .enterpreuner-list ol {
        margin-left: 25px;
    }
    .enterpreuner-list {
        font-family: 'Lato', sans-serif !important;
    }
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <br><br>

    <div class="container">
        <h3 class="text-center" style="background: #1C4D88;padding: 10px;color: #ffffff;border-radius: 5px;text-transform: uppercase;">BECOME A FREEWORLDIMPORTS AFFILIATE</h3>
        <br><br>
        <div class="row">
            <?php
                $enterpriner = DB::table('enter_com_forums')->get();
            ?>
            <div class="col-md-6">
                <ul class="list-group enterpreuner-list">
                    <?php $__currentLoopData = $enterpriner; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="list-group-item "> <?php echo $value->enterpreuner_item; ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <div class="col-md-6">
                <div class="supplier-login">
                    <?php if(Session::has('error')): ?>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <?php echo session('error'); ?>

                        </div>
                    <?php endif; ?>
                    <?php if(Session::has('success')): ?>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <?php echo session('success'); ?>

                        </div>
                    <?php endif; ?>
                    <?php if(auth()->guard()->check()): ?>
                        <h4 class="login-box-msg" style="padding: 20px;text-align: center;">Please Logout Before Sign in</h4>
                    <?php endif; ?>
                    <?php if(auth()->guard()->guest()): ?>
                        <form action="<?php echo e(route('enterpreunerLogin')); ?>" method="post">
                            <?php echo e(csrf_field()); ?>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Email address</label>
                                <input name="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="exampleInputEmail1" placeholder="Enter email">

                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1">Password</label>
                                <input name="password" type="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
                            </div>
                            <div class="form-group ">
                                         <div class="chek-form">
                                            <div class="custome-checkbox">
                                                <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheckbox1" value="">
                                                <label class="form-check-label" for="exampleCheckbox1"><span>Remember me</span></label>
                                            </div>
                                        </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Sign In</button> <span>Or</span>  <a href="<?php echo e(url('/entrepreneur/register')); ?>" class="text-info">Register</a>
                        </form>
                        <a href="<?php echo e(route('password.request')); ?>" style="margin-top: 8px;display: inline-block;">I forgot my password</a><br>
                        <a href="#" style="margin-top: 8px;display: inline-block;">Resend Email Verification </a>
                        
                        
                        
                                <div style="text-align:center; margin-top: 30px"><span style="font-size:16px"><u><strong><a href="https://freeworldimports.com/entrepreneur/register" style="color: rgb(114, 175, 210); outline: none;"><span style="color:#2ecc71">FWI LIQUIDITY SERVICES AFFILIATE REGISTRATION</span></a></strong></u></span>
                                <p style="text-align:center"><span style="font-size:12px"><span style="color:#000000"><em><strong>Click on the text hyperlink above or the image hyperlink below to register as an affiliate.</strong></em></span></span>&nbsp;<a href="https://www.freeworldimports.com/entrepreneur/register" style="color: rgb(114, 175, 210); outline: none;"><img alt="AFFILIATE PROGRAM" src="https://freeworldbrand.com/FWI-AFFILIATE/FWI-AFFILIATE-IMG-0823.JPG" style="border-style:solid; border-width:3px; height:98%; width:98%"></a></p>
                                </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/enterpreuner.blade.php ENDPATH**/ ?>