
<?php $__env->startSection('title', '|menus'); ?>

<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-md-12">
            <?php if(Session::has('success')): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <h4><i class="icon fa fa-check"></i> Alert!</h4>
                    <?php echo e(Session::get('success')); ?>

                </div>
            <?php endif; ?>
            <?php
                $prefix = Request::route()->getPrefix();
                $productBaseUrl = rtrim($prefix, '/') . '/product';
            ?>
            <div class="card">
                <div class="card-header header-part">
                    <div class="row">
                        <div class="col-md-6 card_header_title">
                            <h3><i class="fa fa-gg-circle"></i> All Product</h3>
                        </div>
                        <div class="col-md-6 text-right card_header_btn">
                            <a href="javascript:void(0)" class="btn" data-toggle="modal"
                                data-target="#bd-example-modal-lg"><i class="fa fa-plus-circle"></i> Add
                                Product</a>

                            <div class="modal fade bd-example-modal-xl" id="bd-example-modal-lg">
                                <form action="<?php echo e(url($productBaseUrl)); ?>" method="post" id="add_data"
                                    enctype="multipart/form-data">
                                    <?php echo e(csrf_field()); ?>

                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                            <div class="modal-header modal-header-color">
                                                <h5 class="modal-title">Product</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span></button>

                                            </div>
                                            <div class="modal-body text-left">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Product Category</label>
                                                            <select name="cat_id" id="" class="form-control"
                                                                required>
                                                                <option value="">Select Category</option>
                                                                <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <option value="<?php echo e($c->id); ?>"><?php echo e($c->cat_name); ?>

                                                                    </option>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Sub Category</label>
                                                            <select name="sub_cat_id" id="" class="form-control"
                                                                required>
                                                                <option value="">Select Sub Category</option>
                                                                <?php $__currentLoopData = $subCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <option value="<?php echo e($c->id); ?>"><?php echo e($c->name); ?>

                                                                    </option>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Product Name</label>
                                                            <input type="text" name="p_name" class="form-control"
                                                                required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Product Unit</label>
                                                            <select name="unit" id="" class="form-control"
                                                                required>
                                                                <option value="">Select Unit</option>
                                                                <?php $__currentLoopData = $unit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <option value="<?php echo e($u->id); ?>">
                                                                        <?php echo e($u->unit); ?>

                                                                    </option>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Product Brand</label>
                                                            <select name="brand" id="" class="form-control"
                                                                required>
                                                                <option value="">Select Brand</option>
                                                                <?php $__currentLoopData = $brand; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <option value="<?php echo e($c->id); ?>">
                                                                        <?php echo e($c->brand); ?>

                                                                    </option>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Product Description</label>
                                                            <textarea name="p_description" id="p_description" cols="30" rows="10" class="form-control" required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Meta Description</label>
                                                            <textarea name="meta_description" id="meta_description" cols="30" rows="5" class="form-control" required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Additional Information</label>
                                                            <textarea name="additional_info" id="additional_info" cols="30" rows="10" class="form-control" required></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Product Link Share</label>
                                                            <input type="text" name="link" class="form-control"
                                                                required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Product Quantity</label>
                                                            <input type="text" name="p_quientity" class="form-control"
                                                                required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Bundle Quantity</label>
                                                            <input type="number" name="min_quientity" id="min_quientity"
                                                                class="form-control" required>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Unit Price</label>
                                                            <input type="number" name="price" id="price"
                                                                class="form-control" required step="0.01">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Bundle Price</label>
                                                            <input type="number" name="bundle_price" id="bundle_price"
                                                                class="form-control" required step="0.01">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold">Product Model</label>
                                                            <input type="text" name="model" class="form-control"
                                                                required>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="tag" class="font-weight-bold">Tags</label>
                                                            <input type="text" class="form-control" name="tags"
                                                                data-role="tagsinput" id="tag"
                                                                placeholder="Enter tags">
                                                        </div>
                                                    </div>
                                                    <?php if(Auth::user()->group_id == '1'): ?>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="font-weight-bold">Product Status</label>
                                                                <select name="status" id=""
                                                                    class="form-control" required>
                                                                    <option value="1">Publish</option>
                                                                    <option value="0">Unpublish</option>
                                                                    <option value="2">Sold Out</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if(Auth::user()->group_id == 4 || Auth::user()->group_id == 5): ?>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label class="font-weight-bold">Product Status</label>
                                                                <select class="form-control" required>
                                                                    <option>Submit</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if(Auth::user()->group_id == 5 || Auth::user()->group_id == 4): ?>
                                                        <input type="hidden" name="status" value="0">
                                                    <?php endif; ?>
                                                    <div class="col-md-12">
                                                        <div class="input-group control-group increment">
                                                            <input type="file" name="image[]" class="form-control">
                                                            <div class="input-group-btn">
                                                                <button class="btn btn-info" type="button"><i
                                                                        class="fa fa-plus" aria-hidden="true"></i>
                                                                    Add</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="clone hide">
                                                            <div class="control-group input-group"
                                                                style="margin-top:10px">
                                                                <input type="file" name="image[]"
                                                                    class="form-control">
                                                                <div class="input-group-btn">
                                                                    <button class="btn btn-danger" type="button"><i
                                                                            class="fa fa-remove" aria-hidden="true"></i>
                                                                        Remove
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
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
                                <th>Product Name</th>
                                <th> Category</th>
                                <th>Product Unit</th>
                                <th>Product Price</th>
                                <th>Product Quantity</th>
                                <th>Status</th>
                                <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0; ?>
                            <?php $__currentLoopData = $product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $i++; ?>

                                <tr>
                                    <td><?php echo e($i); ?></td>

                                    <td><?php echo e($sp->p_name); ?></td>
                                    <td><?php echo e($sp->Category->cat_name ?? null); ?></td>
                                    <td><?php echo e(@$sp->Unit->unit); ?></td>
                                    <td><?php echo e(number_format($sp->bundle_price,2)); ?></td>
                                    <td><?php echo e($sp->p_quientity); ?></td>
                                    <td>
                                        <?php if($sp->status == 1): ?>
                                            Publish
                                        <?php elseif($sp->status == 0): ?>
                                            Unpublish
                                        <?php elseif($sp->status == 2): ?>
                                            Sold Out
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div class="btn-group btn-group-sm btn-color-ceate">

                                            <a href="<?php echo e(url($productBaseUrl . '/' . $sp->id . '/edit')); ?>"
                                                class="btn btn-info view-btn">Edit</a>
                                            <a class="btn btn-danger delete-btn">
                                                <form action="<?php echo e(url($productBaseUrl . '/' . $sp->id)); ?>" method="POST">
                                                    <?php echo method_field('DELETE'); ?>
                                                    <?php echo e(csrf_field()); ?> <button class=""
                                                        style="background: none;border: none;color: #ffffff;text-align: center;">Delete</button>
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

<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
    <script type="text/javascript">
        $(document).ready(function() {

            $(".btn-info").click(function() {
                var html = $(".clone").html();
                $(".increment").after(html);
            });

            $("body").on("click", ".btn-danger", function() {
                $(this).parents(".control-group").remove();
            });

            // Summernote Editor
            // $('#p_description').summernote({
            // 	height: 200,
            // });

            $("#min_quientity, #price").keyup(function() {
                // console.log('ok');
                var minQuientity = $('#min_quientity').val();
                var unitPrice = $('#price').val();
                var bundlePrice = minQuientity * unitPrice
                $('#bundle_price').val(bundlePrice);

            });

        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/pages/product/index.blade.php ENDPATH**/ ?>