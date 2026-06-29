<?php $__env->startSection('title', '|menus'); ?>
<?php $__env->startSection('stylesheet'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="row">

        <div class="col-md-12">
            <?php if(Session::has('success')): ?>
                <div class="alert alert-info"><?php echo e(Session::get('success')); ?></div>
            <?php endif; ?>
            <?php if(Session::has('error')): ?>
                <div class="alert alert-danger"><?php echo e(Session::get('error')); ?></div>
            <?php endif; ?>
            <?php
                $prefix = Request::route()->getPrefix();
            ?>
            <form method="post" action="<?php echo e(url($prefix . 'blog', $blog->id)); ?>" id="add_data" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="card">
                    <div class="card-header header-part">
                        <div class="row">
                            <div class="col-md-6 card_header_title">
                                <h3><i class="fa fa-gg-circle"></i> Update Your Post</h3>
                            </div>
                            <div class="col-md-6 text-right card_header_btn">
                                <a href="<?php echo e(url($prefix . 'blog')); ?>" class="btn"><i class="fa fa-reply"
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


                        <input type="hidden" name="auther_id" value="<?php echo e(Auth::user()->id); ?> ">

                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label"> Title</label>
                            <div class="col-sm-8">
                                <input type="text" name="title" class="form-control" value="<?php echo e($blog->title); ?>">
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label"> Details</label>
                            <div class="col-sm-8">
                                <textarea name="details" id="my-editor" cols="30" rows="10" class="form-control"><?php echo e($blog->details); ?></textarea>
                                <script src="<?php echo e(asset('admin/assets/js/ckeditor/ckeditor.js')); ?>"></script>
                                <script>
                                    var options = {
                                        width: "100%",
                                    };
                                    CKEDITOR.replace('my-editor', options);
                                </script>
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label"> Category</label>
                            <div class="col-sm-8">

                                <select class="form-control" name="category">
                                    <?php
                                        $categories = DB::table('blog_category')
                                            ->where('status', 1)
                                            ->orderBy('cat_name', 'asc')
                                            ->get();
                                    ?>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($category->id); ?>"
                                            <?php echo e($blog->category == $category->id ? 'selected' : ''); ?>>
                                            <?php echo e($category->cat_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Sub Category</label>
                            <div class="col-sm-8">
                                <select class="form-control" name="sub_category">
                                    <?php
                                        $sub_cats = DB::table('blog_sub_cat')
                                            ->where('status', 1)
                                            ->orderBy('sub_cat_name', 'asc')
                                            ->get();
                                    ?>
                                    <option value=" ">-- Select Option --</option>
                                    <?php $__currentLoopData = $sub_cats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub_cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($sub_cat->id); ?>"
                                            <?php echo e($blog->sub_category == $sub_cat->id ? 'selected' : ''); ?>>
                                            <?php echo e($sub_cat->sub_cat_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <?php if(Auth::user()->group_id == 1): ?>
                            <?php
                                $user_groups = DB::table('user_group')
                                    ->orderBy('name', 'asc')
                                    ->get();
                            ?>
                            <div class="form-group row custom_form">
                                <label class="col-sm-3 col-form-label"> Type</label>
                                <div class="col-sm-8">
                                    <select name="type" id="" class="form-control" required>
                                        <?php $__currentLoopData = $user_groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user_group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e(strtolower($user_group->name)); ?>"
                                                <?php echo e(strtolower($user_group->name) == strtolower($blog->type) ? 'selected' : ''); ?>>
                                                <?php echo e($user_group->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row custom_form">
                                <label class="col-sm-3 col-form-label"> Status</label>
                                <div class="col-sm-8">
                                    <select name="status" id="" class="form-control" required>
                                        <option value="0" <?php if($blog->status == 0): ?> selected <?php endif; ?>>Unpublish
                                        </option>
                                        <option value="1" <?php if($blog->status == 1): ?> selected <?php endif; ?>>Publish
                                        </option>
                                    </select>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label"> File</label>
                            <div class="col-sm-8">
                                <input type="file" name="image" class="form-control">
                            </div>
                        </div>

                    </div>
                    <div class="card-footer header-part text-center">
                        <button type="submit" class="btn btn-info">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php $__env->startSection('scripts'); ?>
    <script type="text/javascript">
        $(document).ready(function() {
            // Summernote Editor
            $('#details').summernote({
                height: 200,
            });
        });
    </script>
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/pages/blog/edit.blade.php ENDPATH**/ ?>