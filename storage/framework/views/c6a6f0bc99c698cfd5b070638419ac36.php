
<?php $__env->startSection('title', '|menus'); ?>
<?php $__env->startSection('stylesheet'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-md-12">
            <?php
                $prefix = Request::route()->getPrefix();
            ?>
            <form method="post" action="<?php echo e(url($prefix.'units', $unit->id)); ?>" id="add_data" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="card">
                    <div class="card-header header-part">
                        <div class="row">
                            <div class="col-md-6 card_header_title">
                                <h3><i class="fa fa-gg-circle"></i> Update Units</h3>
                            </div>
                            <div class="col-md-6 text-right card_header_btn">
                                <a href="<?php echo e(url($prefix . 'units')); ?>" class="btn"><i class="fa fa-reply"
                                        aria-hidden="true"></i>
                                    Back</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if(Session::has('success')): ?>
                            <script>
                                swal({
                                    title: "Successfully!",
                                    text: "Updated Information.",
                                    timer: 5000,
                                    icon: "success",
                                });
                            </script>
                        <?php endif; ?>
                        <?php if(Session::has('error')): ?>
                            <script>
                                swal({
                                    title: "Opps!",
                                    text: "Updated Failed.",
                                    timer: 5000,
                                    icon: "warning",
                                });
                            </script>
                        <?php endif; ?>



                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">unit Name</label>
                            <div class="col-sm-8">
                                <input type="text" name="unit" class="form-control" id="unit"
                                    value="<?php echo e($unit->unit); ?>" required>
                            </div>
                        </div>
                        <?php if(auth()->user()->user_type == 'admin'): ?>
                            <div class="form-group row custom_form">
                                <label class="col-sm-3 col-form-label"></label>
                                <div class="col-sm-8">
                                    <select name="status" id="status" class="form-control" required>
                                        <option value="0" <?php if($unit->status == 0): ?> selected <?php endif; ?>>Unpublish
                                        </option>
                                        <option value="1" <?php if($unit->status == 1): ?> selected <?php endif; ?>>Publish
                                        </option>
                                    </select>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>

                </div>
                <div class="card-footer header-part text-center">
                    <button type="submit" class="btn btn-info">Update</button>
                </div>
        </div>
        </form>
    </div>


<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/pages/units/edit.blade.php ENDPATH**/ ?>