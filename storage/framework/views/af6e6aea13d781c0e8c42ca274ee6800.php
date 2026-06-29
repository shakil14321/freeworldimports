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

            <div class="card">
                <div class="card-header header-part">
                    <div class="row">
                        <div class="col-md-6 card_header_title">
                            <h3><i class="fa fa-gg-circle"></i> All Product List</h3>
                        </div>
                        <div class="col-md-6 text-right card_header_btn">
                            <a href="<?php echo e(route('auctionProduct')); ?>" class="btn"><i class="fa fa-reply"
                                    aria-hidden="true"></i>
                                Back To Auction Product</a>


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
                            <?php $__empty_1 = true; $__currentLoopData = $product; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $sliderPro = DB::table('current_auction_product')
                                        ->where('product_id', $sp->id)
                                        ->get();
                                ?>
                                <?php if(count($sliderPro) < 1): ?>
                                    <?php $i++; ?>
                                    <tr>
                                        <td><?php echo e($i); ?></td>
                                        <?php
                                            /*$p_cat=DB::table('product_categories')->where('id',$sp->cat_id)->get();
                                                                                                                                                                                $p_unit=DB::table('units')->where('id',$sp->unit)->get();*/
                                        ?>
                                        <td><?php echo e($sp->p_name); ?></td>
                                        <td><?php echo e($sp->Category->cat_name ?? null); ?></td>
                                        <td><?php echo e(@$sp->Unit->unit); ?></td>
                                        <td><?php echo e($sp->price); ?></td>
                                        <td><?php echo e($sp->p_quientity); ?></td>
                                        <td>
                                            <form class="form-inline" action="<?php echo e(route('addToAuction')); ?>" method="post"
                                                style="display: inline-block;">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="pro_id" value="<?php echo e($sp->id); ?>">
                                                <button type="submit" class="btn btn-info">Make Auction</button>
                                            </form>
                                        </td>

                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <h3>No Product Found Or This Product is already Special</h3>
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

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/pages/auctionProduct/add_auction_product.blade.php ENDPATH**/ ?>