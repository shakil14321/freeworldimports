
<?php $__env->startSection('title', '|About'); ?>
<?php $__env->startSection('stylesheet'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('front_end/css/about.css')); ?>">
    <style>
        .how-img img {
            height: 200px;
            width: 200px;
            border-radius: 50%;
        }
        .supplier-login {
            border: 3px solid #ddd;
            padding: 25px;
        }
        .nav-tabs .nav-link.active {
            font-weight: bold;
            background-color: transparent;
            border-bottom: 3px solid #dd0000;
            border-right: none;
            border-left: none;
            border-top: none;
        }
        .enterpreuner-list ul,
        .enterpreuner-list ol {
            margin-left: 50px;
        }
        .enterpreuner-list {
            font-family: 'Lato', sans-serif !important;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <br><br>
    <div class="container">
        <h3 class="text-center" style="background: #1C4D88;padding: 10px;color: #ffffff;border-radius: 5px;">BECOME A FREEWORLDIMPORTS SUPPLIER</h3>
        <br><br>
        <div class="row">
            <?php
                $supplier = DB::table('sub_com_forums')->get();
            ?>
            <div class="col-md-6">
                <ul class="list-group enterpreuner-list">
                    <!--<?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>-->
                    <!--    <li class="list-group-item "> <?php echo $value->suppliers_item; ?></li>-->
                    <!--<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>-->
                    <?php $__currentLoopData = $supplier; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(!$loop->last): ?>
                            <li class="list-group-item">
                                <?php echo $value->suppliers_item; ?>

                            </li>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                </ul>
            </div>
            <div class="col-md-6">
                <div class="supplier-login">
                    <?php if(Session::has('error')): ?>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert"
                                    aria-hidden="true">&times;</button>

                                <?php echo session('error'); ?>

                            </div>
                    <?php endif; ?>
                    <?php if(auth()->guard()->check()): ?>
                        <h4 class="login-box-msg" style="padding: 20px;">Please Logout Before Sign in</h4>
                    <?php endif; ?>
                    <?php if(auth()->guard()->guest()): ?>
                        <form action="<?php echo e(route('suppliersLogin')); ?>" method="post">
                            <?php echo e(csrf_field()); ?>

                            <div class="form-group">
                                <label for="exampleInputEmail1">Email address</label>
                                <input name="email" type="email" class="form-control" id="exampleInputEmail1"
                                    aria-describedby="exampleInputEmail1" placeholder="Enter email">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1">Password</label>
                                <input name="password" type="password" class="form-control" id="exampleInputPassword1"
                                    placeholder="Password">
                            </div>
                            <div class="form-group ">
                                <div class="chek-form">
                                    <div class="custome-checkbox">
                                        <input class="form-check-input" type="checkbox" name="checkbox" id="exampleCheck1"
                                            value="">
                                        <label class="form-check-label" for="exampleCheck1"><span>Remember me</span></label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Sign In</button>
                            Or
                            <a href="<?php echo e(route('suppliers_register')); ?>" class="text-info pl-3">Register</a>
                        </form>
                        <a href="<?php echo e(route('password.request')); ?>" style="margin-top: 8px;display: inline-block;">I forgot my
                            password</a><br>
                        <a href="#" style="margin-top: 8px;display: inline-block;">Resend Email Verification</a>
                        
                        
                        <div style="margin-top: 30px;>
                             <p><strong><span style="color:#000000">ENGAGE | CLICK ON&nbsp;THIS HYPERLINK:&nbsp;</span><em><u><a href="https://freeworldimports.com/suppliers-register" style="color: rgb(114, 175, 210); outline: none;" target="_self"><span style="color:#ffffff"><span style="background-color:#2ecc71">SUPPLIER REGISTRATION PROCESS</span></span></a></u></em>&nbsp; <span style="color:#000000">OR THE IMAGE HYPERLINK BELOW AND BEGIN&nbsp;EXPOSING AND SELLING YOUR PRODUCTS USING&nbsp;FREEWORLDIMPORTS - THE&nbsp;LIQUIDITY SERVICES MARKETPLACE.&nbsp;</span></strong></p>

<p><a href="https://freeworldimports.com/suppliers-register" style="color: rgb(114, 175, 210); outline: none;"><img alt="AFFILIATE PROGRAM - SUPPLIER REGISTRATION" src="https://freeworldbrand.com/FWI-AFFILIATE/FWI-SUPPLIER-IMG-923-IMG-002.jpg" style="border-style:solid; border-width:3px; height:98%; width:98%"></a></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
    <script>
        function enableBtn() {
            document.getElementById("button1").disabled = false;
        }
        $(document).ready(function() {
            $("#country").change(function() {
                var classId = $(this).val();
                $.ajax({
                    type: 'POST',
                    url: '/statesName',
                    data: {
                        id: classId,
                        _token: "<?php echo e(csrf_token()); ?>",
                    },
                    datatype: 'html',
                    success: function(response) {
                        //console.log(response);
                        $('#states').html(response);
                    }
                });

            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/suppliers_login.blade.php ENDPATH**/ ?>