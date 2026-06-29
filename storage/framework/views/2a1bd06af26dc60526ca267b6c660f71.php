
<?php $__env->startSection('title', '|Slider Product'); ?>
<?php $__env->startSection('stylesheet'); ?>
    <style media="screen">
        form.example input[type=text] {
            padding: 5px;
            padding-left: 15px;
            font-size: 17px;
            border: 1px solid grey;
            float: left;
            width: 80%;
            background: #f1f1f1;
        }

        form.example button {
            float: left;
            width: 20%;
            padding: 5px;
            background: #2196F3;
            color: white;
            font-size: 17px;
            border: 1px solid grey;
            border-left: none;
            cursor: pointer;
        }

        form.example button:hover {
            background: #0b7dda;
        }

        form.example::after {
            content: "";
            clear: both;
            display: table;
        }
    </style>
<?php $__env->stopSection(); ?>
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
            <div class="card">
                <div class="card-header header-part">
                    <div class="row">
                        <div class="col-md-6 card_header_title">
                            <h3><i class="fa fa-gg-circle"></i> All Arrival Product</h3>
                        </div>
                        <div class="col-md-6 text-right card_header_btn">
                            <a href="<?php echo e(route('addArrival')); ?>" class="btn"><i class="fa fa-plus-circle"></i> Add
                                Arrival</a>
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
                                <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0; ?>
                            <?php $__empty_1 = true; $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $sp = DB::table('products')
                                        ->where('id', $slider->pro_id)
                                        ->first();
                                ?>
                                <?php $i++; ?>

                                <tr>
                                    <td><?php echo e($i); ?></td>
                                    <?php
                                        $p_cat = DB::table('product_categories')
                                            ->where('id', $sp->cat_id)
                                            ->first();
                                        $p_unit = DB::table('units')
                                            ->where('id', $sp->unit)
                                            ->first();
                                    ?>
                                    <td><?php echo e($sp->p_name); ?></td>
                                    <td><?php echo e($p_cat->cat_name); ?></td>
                                    <td><?php echo e($p_unit->unit); ?></td>
                                    <td><?php echo e($sp->price); ?></td>
                                    <td><?php echo e($sp->p_quientity); ?></td>


                                    <td style="display: block ruby;">
                                        <form class="form-inline" action="<?php echo e(route('editSlider')); ?>" method="post"
                                            style="display: inline;">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PUT'); ?>
                                            <input type="hidden" name="pro_id" value="<?php echo e($sp->id); ?>">
                                            <input type="hidden" name="slider_id" value="<?php echo e($slider->id); ?>">
                                            <div class="form-group">
                                                <select class="form-control" id="sel1" name="status" required>
                                                    <option value="1"
                                                        <?php echo e($slider->slider_position == 1 ? 'selected' : ''); ?>>Up
                                                    </option>
                                                    <option value="0"
                                                        <?php echo e($slider->slider_position == 0 ? 'selected' : ''); ?>>
                                                        Down</option>
                                                </select>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </form>
                                        <form method="POST" action="<?php echo e(route('sliderDelete', $slider->id)); ?>"
                                            accept-charset="UTF-8" style="display:inline">
                                            <?php echo e(method_field('DELETE')); ?>

                                            <?php echo e(csrf_field()); ?>

                                            <button type="submit" class="btn btn-danger" title="Remove From List"
                                                onclick="return confirm(&quot;Confirm Remove?&quot;)">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                No Slider
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div id="editor"></div>
                    <iframe name="print_frame" width="0" height="0" frameborder="0" src="about:blank"></iframe>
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
    <script type="text/javascript"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/pages/sliderProduct/index.blade.php ENDPATH**/ ?>