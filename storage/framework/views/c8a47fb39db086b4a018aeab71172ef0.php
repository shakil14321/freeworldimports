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
            <div class="card">
                <div class="card-header header-part">
                    <div class="row">
                        <div class="col-md-6 card_header_title">
                            <h3><i class="fa fa-gg-circle"></i> Forum</h3>
                        </div>
                        <div class="col-md-6 text-right card_header_btn">
                            <a href="javascript:void(0)" class="btn" data-toggle="modal" data-target="#bd-example-modal-lg"><i
                                    class="fa fa-plus-circle"></i> Add New post</a>

                            <div class="modal fade bd-example-modal-lg" id="bd-example-modal-lg">
                                <form action="<?php echo e(url($prefix . 'blog')); ?>" method="post" id="add_data"
                                    enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header modal-header-color">
                                                <h5 class="modal-title">Write Your Forum</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span></button>

                                            </div>
                                            <?php
                                                $user_groups = DB::table('user_group')
                                                    ->orderBy('name', 'asc')
                                                    ->get();
                                            ?>
                                            <div class="modal-body text-left">

                                                <input type="hidden" name="auther_id" value="<?php echo e(Auth::user()->id); ?> ">
                                                <?php if(Auth::user()->group_id == 1): ?>
                                                    <div class="form-group">
                                                        <label for=""> Type</label>
                                                        <select class="form-control" name="type">

                                                            <?php $__currentLoopData = $user_groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user_group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <option value="<?php echo e($user_group->name); ?>">
                                                                    <?php echo e($user_group->name); ?>

                                                                </option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if(Auth::user()->group_id == 4): ?>
                                                    <div class="form-group">
                                                        <label for=""> Type</label>
                                                        <input class="form-control" type="text" name="type"
                                                            value="Supplier" disabled>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if(Auth::user()->group_id == 5): ?>
                                                    <div class="form-group">
                                                        <label for=""> Type</label>
                                                        <input class="form-control" type="text" name="type"
                                                            value="Entrepreneur" disabled>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="form-group">
                                                    <label for=""> Title</label>
                                                    <input type="text" name="title" class="form-control">
                                                </div>
                                                <div class="form-group">
                                                    <label for=""> Details</label>
                                                    <textarea name="details" id="my-editor" cols="30" rows="10" class="form-control"></textarea>
                                                    <script src="<?php echo e(asset('admin/assets/js/ckeditor/ckeditor.js')); ?>"></script>
                                                    <script>
                                                        var options = {
                                                            width: "100%",
                                                        };
                                                        CKEDITOR.replace('my-editor', options);
                                                    </script>
                                                </div>
                                                <div class="form-group">
                                                    <label for=""> Category</label>
                                                    <select class="form-control" name="category">
                                                        <?php
                                                            $categories = DB::table('blog_category')
                                                                ->where('status', 1)
                                                                ->orderBy('cat_name', 'asc')
                                                                ->get();
                                                        ?>
                                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($category->id); ?>">
                                                                <?php echo e($category->cat_name); ?>

                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for="">Sub Category</label>
                                                    <select class="form-control" name="sub_category">
                                                        <?php
                                                            $sub_cats = DB::table('blog_sub_cat')
                                                                ->where('status', 1)
                                                                ->orderBy('sub_cat_name', 'asc')
                                                                ->get();
                                                        ?>
                                                        <option value=" ">-- Select Option --</option>
                                                        <?php $__currentLoopData = $sub_cats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub_cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($sub_cat->id); ?>">
                                                                <?php echo e($sub_cat->sub_cat_name); ?>

                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                </div>

                                                <div class="form-group">
                                                    <label for=""> File</label>
                                                    <input type="file" name="image" class="form-control">
                                                </div>
                                            </div>
                                            <div class="modal-footer">

                                                <button type="submit" class="btn btn-secondary modal-close-btn"
                                                    data-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary modal-delete-btn">Save
                                                    changes</button>
                                            </div>
                                        </div>
                                        <!-- /.modal-content -->

                                    </div>
                                </form>
                                <!-- /.modal-dialog -->
                            </div>
                        </div>
                    </div>
                </div>
                <div id="printableTable" class="card-body table-responsive">
                    <table cellspacing="0" bordercolor="gray" id="allTable"
                        class=" table table-bordered custom_table custom_table_btn">
                        <thead>
                            <tr>

                                <th style="">#</th>
                                <th>Type</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Sub Category</th>
                                <th>Status</th>
                                <th>Published At</th>
                                <th>Images</th>
                                <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0; ?>
                            <?php $__currentLoopData = $blog; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $i++;
                                ?>
                                <tr>
                                    <td><?php echo e($i); ?></td>
                                    <td><?php echo ucfirst($data->type); ?></td>
                                    <td><?php echo e($data->title); ?></td>
                                    <td>
                                        <?php
                                            $blog_cat = DB::table('blog_category')
                                                ->where('id', $data->category)
                                                ->first();
                                        ?>

                                        <?php echo e(isset($blog_cat->cat_name) ? $blog_cat->cat_name : ''); ?>

                                    </td>
                                    <td>
                                        <?php
                                            $blog_cat = DB::table('blog_sub_cat')
                                                ->where('id', $data->sub_category)
                                                ->first();
                                        ?>

                                        <?php echo e(isset($blog_cat->sub_cat_name) ? $blog_cat->sub_cat_name : ''); ?>

                                    </td>

                                    <?php if($data->status == 0): ?>
                                        <td> Unpublish </td>
                                    <?php elseif($data->status == 1): ?>
                                        <td> Publish </td>
                                    <?php else: ?>
                                        <td> Pending </td>
                                    <?php endif; ?>
                                    <td><?php echo e(date('j F,y', strtotime($data->created_at))); ?></td>
                                    <td>
                                        <?php if($data->image != null): ?>
                                            <img src="<?php echo e(url('/')); ?>/images/blog/<?php echo e($data->image); ?>"
                                                style="height:50;width: 50px;">
                                        <?php endif; ?>
                                    </td>


                                    <td>
                                        <div class="btn-group btn-group-sm btn-color-ceate">

                                            <a href="<?php echo e(url($prefix . 'blog', $data->id . '/edit')); ?>"
                                                class="btn btn-info view-btn">Edit</a>
                                            <a class="btn btn-danger delete-btn">
                                                <form action="<?php echo e(url($prefix . 'blog', $data->id)); ?>" method="POST">
                                                    <?php echo method_field('DELETE'); ?>
                                                    <?php echo e(csrf_field()); ?> <button class=""
                                                        style="
											background: none;
											border: none;
											color: #ffffff;
											text-align: center;
											
										">Delete</button>
                                                </form>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                    <div id="editor"></div>
                    <iframe name="print_frame" width="0" height="0" frameborder="0"
                        src="about:blank"></iframe>
                </div>
                <div class="card-footer header-part">
                    <button onclick="generatePDF()" class="btn btn-sm btn-danger">PDF</button>
                    <button onclick="$('table').tblToExcel();" class="btn btn-sm btn-success">EXCEL</button>
                    <button id="csv" class="btn btn-sm btn-info">CSV</button>
                    <button id="json" class="btn btn-sm btn-warning">JSON</button>
                    <button onclick="printDiv()" class="btn btn-sm btn-primary">PRINT</button>
                </div>
            </div>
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

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/pages/blog/index.blade.php ENDPATH**/ ?>