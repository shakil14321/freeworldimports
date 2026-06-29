<?php $__env->startSection('title','|User Registration'); ?>
<?php $__env->startPush('css'); ?>
<!-- iCheck -->
<link rel="stylesheet" href="<?php echo e(asset('admin/plugins/iCheck/square/blue.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<main class="main">
    <section class="auth-page register-page">
        <div class="container">
            <div class="login-box">

        <!-- /.login-logo -->
        <div class="login-box-body">
            <?php if(auth()->guard()->check()): ?>
            <h4 class="login-box-msg" style="padding: 20px;">Please Logout Before Registration</h4>
            <?php endif; ?>
            <?php if(auth()->guard()->guest()): ?>
            <h2 class="text-center">FreeWorldImports Member Registration</h2>
            <hr>
            <?php if(Session::has('error')): ?>

            <!-- /.box-header -->
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h4><i class="icon fa fa-ban"></i> Alert!</h4>
                    <?php echo session('error'); ?>

                </div>
            <?php endif; ?>
                <form method="POST" action="<?php echo e(route('user_register')); ?>">
                    <?php echo e(csrf_field()); ?>

                    <input type="hidden" name="token" value="<?php echo e($_GET['token']); ?>">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group has-feedback">
                                <label for="">Cell Phone</label>
                                <input id="name" type="number"
                                    class="form-control<?php echo e($errors->has('cell_phone') ? ' is-invalid' : ''); ?>"
                                    name="cell_phone" value="<?php echo e(Session::get('phone')); ?>" required disabled>

                                <?php if($errors->has('cell_phone')): ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($errors->first('cell_phone')); ?></strong>
                                </span>
                                <?php endif; ?>
                                <span class="glyphicon glyphicon-user form-control-feedback"></span>
                            </div>

                            <div class="form-group has-feedback">
                                <label for="home_phone">Alternate Phone</label>
                                <input id="home_phone" type="number"
                                    class="form-control<?php echo e($errors->has('home_phone') ? ' is-invalid' : ''); ?>"
                                    name="home_phone" value="<?php echo e(old('home_phone')); ?>" required>

                                <?php if($errors->has('home_phone')): ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($errors->first('home_phone')); ?></strong>
                                </span>
                                <?php endif; ?>
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                            </div>


                            <div class="form-group has-feedback">
                                <label for="email">Email</label>
                                <input id="email" type="email"
                                    class="form-control<?php echo e($errors->has('email') ? ' is-invalid' : ''); ?>" name="email"
                                    value="<?php echo e(Session::get('email')); ?>" disabled required>

                                <?php if($errors->has('email')): ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($errors->first('email')); ?></strong>
                                </span>
                                <?php endif; ?>
                                <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
                            </div>
                            <div class="form-group has-feedback">
                                <label for="password">Password</label>
                                <input id="password" type="password"
                                    class="form-control<?php echo e($errors->has('password') ? ' is-invalid' : ''); ?>"
                                    name="password" required>

                                <?php if($errors->has('password')): ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($errors->first('password')); ?></strong>
                                </span>
                                <?php endif; ?>
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                            </div>

                            <div class="form-group has-feedback">
                                <label for="">Confirm Password</label>
                                <input id="password-confirm" type="password" class="form-control"
                                    name="password_confirmation" required>
                                <span class="glyphicon glyphicon-log-in form-control-feedback"></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group has-feedback">
                                <label for="first_name">First Name</label>
                                <input id="first_name" type="text"
                                    class="form-control<?php echo e($errors->has('first_name') ? ' is-invalid' : ''); ?>"
                                    name="first_name" value="<?php echo e(old('first_name')); ?>" required>

                                <?php if($errors->has('first_name')): ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($errors->first('first_name')); ?></strong>
                                </span>
                                <?php endif; ?>
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                            </div>

                            <div class="form-group has-feedback">
                                <label for="last_name">Last Name</label>
                                <input id="last_name" type="text"
                                    class="form-control<?php echo e($errors->has('last_name') ? ' is-invalid' : ''); ?>"
                                    name="last_name" value="<?php echo e(old('last_name')); ?>" required>

                                <?php if($errors->has('last_name')): ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($errors->first('last_name')); ?></strong>
                                </span>
                                <?php endif; ?>
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                            </div>

                            <div class="form-group has-feedback">
                                <label for="dop">Date of Birth</label>
                                <input id="dop" type="date"
                                    class="form-control<?php echo e($errors->has('dop') ? ' is-invalid' : ''); ?>" name="dop"
                                    value="<?php echo e(old('dop')); ?>" required>

                                <?php if($errors->has('dop')): ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($errors->first('dop')); ?></strong>
                                </span>
                                <?php endif; ?>
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                            </div>

                            <div class="form-group has-feedback">
                                <label for="street_address">Street Address</label>
                                <textarea name="address" id="street_address" cols="30" rows="5"
                                    class="form-control<?php echo e($errors->has('address') ? ' is-invalid' : ''); ?>"
                                    required><?php echo e(old('dop')); ?></textarea>
                                <?php if($errors->has('address')): ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($errors->first('address')); ?></strong>
                                </span>
                                <?php endif; ?>
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                            </div>

                        </div>

                        <div class="col-md-4">

                            <div class="form-group has-feedback">
                                <label for="apt">Apt/Suite</label>
                                <input id="apt" type="text"
                                    class="form-control<?php echo e($errors->has('apts') ? ' is-invalid' : ''); ?>" name="apts"
                                    value="<?php echo e(old('apts')); ?>" required>

                                <?php if($errors->has('apts')): ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($errors->first('apts')); ?></strong>
                                </span>
                                <?php endif; ?>
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                            </div>

                            <div class="form-group has-feedback">
                                <label for="city">City</label>
                                <input id="city" type="text"
                                    class="form-control<?php echo e($errors->has('city') ? ' is-invalid' : ''); ?>" name="city"
                                    value="<?php echo e(old('city')); ?>" required>

                                <?php if($errors->has('city')): ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($errors->first('city')); ?></strong>
                                </span>
                                <?php endif; ?>
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                            </div>

                            <div class="form-group has-feedback">
                                <label for="country">Country</label>
                                
                                <select class="form-control <?php echo e($errors->has('states') ? ' is-invalid' : ''); ?>"
                                    name="country" id="country" required>
                                    <option>-- Select Country --</option>
                                    <?php
                                    $countries = DB::table('countries')->select('id', 'name')->get();
                                    ?>
                                    <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($country->id); ?>"><?php echo e($country->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php if($errors->has('states')): ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($errors->first('states')); ?></strong>
                                </span>
                                <?php endif; ?>
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                            </div>

                            <div class="form-group has-feedback">
                                <label for="states">States</label>
                                
                                <select class="form-control <?php echo e($errors->has('states') ? ' is-invalid' : ''); ?>"
                                    name="states" id="states" required>
                                    <option>-- Select State --</option>
                                </select>
                                <?php if($errors->has('states')): ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($errors->first('states')); ?></strong>
                                </span>
                                <?php endif; ?>
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                            </div>


                            <div class="form-group has-feedback">
                                <label for="zip_code">Zip Code</label>
                                <input id="zip_code" type="text"
                                    class="form-control<?php echo e($errors->has('zip_code') ? ' is-invalid' : ''); ?>"
                                    name="zip_code" value="<?php echo e(old('zip_code')); ?>" required>

                                <?php if($errors->has('zip_code')): ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($errors->first('zip_code')); ?></strong>
                                </span>
                                <?php endif; ?>
                                <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                            </div>

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 col-xs-12" style="padding-top: 35px;">
                            <div class="checkbox icheck">
                                <label>
                                    <input type="checkbox" required> I agree to the <a href="<?php echo e(url('/terms')); ?>"
                                        style="color: #007bff;">Terms & Conditions</a> <br>
                                </label>
                            </div>
                            <div class="form-group">
                                <div class="g-recaptcha" data-sitekey="6LdlEmAaAAAAAPsZMkkEkUwLEkkYjC8LKaLE4wDj"
                                data-callback="enableBtn"></div>
                            </div>
                            <button type="submit" id="button1" disabled="disabled" class="btn btn-primary">Register</button>
                        </div>
                        <div class="col-md-4">
                            <p style="padding-top: 30px;font-weight: bold" ;>
                                <a href="https://vrdusa.com/gcardsignup.php" target="_blank">
                                    Apply for a Genie Platinum Card and a Checking Account to simplify your shopping
                                    experience with FreeWorldImports
                                </a>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <a href="https://vrdusa.com/gcardsignup.php" target="_blank">
                                <img style="width: 40%" src="https://vrdusa.com/img/try_genie_card.jpg" alt="IMAGE">
                            </a>
                        </div>
                    </div>
                </form>
            </div>
            <?php endif; ?>
        </div>
        </div>
    </section>
</main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('js'); ?>
<script src="<?php echo e(asset('admin/plugins/iCheck/icheck.min.js')); ?>"></script>
<script>
    $(function () {
        if ($.fn.iCheck) {
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%' /* optional */
            });
        }

        $("#country").change( function () {
            var classId = $(this).val();
            $.ajax({
                type:'POST',
                url:'/statesName',
                data: {
                    id : classId,
                    _token: "<?php echo e(csrf_token()); ?>",
                },
                datatype: 'html',
                success:function(response){
                    //console.log(response);
                    $('#states').html(response);
                }
            });

        } );
    });
</script>
<script>
    function enableBtn(){
	       document.getElementById("button1").disabled = false;
	     }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/user/login_register.blade.php ENDPATH**/ ?>