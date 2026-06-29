
<?php $__env->startSection('title', '|Blog'); ?>
<?php $__env->startSection('stylesheet'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="row">
        <div class="col-md-12">
            <?php if(Session::has('success')): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <strong>Added Successfully</strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <?php if(Session::has('success-u')): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <strong>Update Successfully</strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <?php if(Session::has('success-two')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Delete Successfully</strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <?php if(Session::has('error')): ?>
                <div class="alert alert-danger"><?php echo e(Session::get('error')); ?></div>
            <?php endif; ?>
            <div class="card">
                <div class="card-header header-part">
                    <div class="row">
                        <div class="col-md-6 card_header_title">
                            <h3><i class="fa fa-gg-circle"></i> Related Blog</h3>
                        </div>
                        <div class="col-md-6 text-right card_header_btn">
                            <a href="javascript:void(0)" class="btn" data-toggle="modal" data-target="#bd-example-modal-lg"><i
                                    class="fa fa-plus-circle"></i> Add Related Blog & Action Product</a>
                            <div class="modal fade bd-example-modal-lg" id="bd-example-modal-lg">
                                <form action="<?php echo e(route('related_blog_add')); ?>" method="post" id="add_data"
                                    enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header modal-header-color">
                                                <h5 class="modal-title">Related Blog</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span></button>
                                            </div>
                                            <?php
                                                $user_groups = DB::table('user_group')
                                                    ->orderBy('name', 'asc')
                                                    ->get();
                                            ?>
                                            <div class="modal-body text-left" style="height:54vh;">
                                                <div class="form-group">
                                                    <label for="">Select Blog</label>
                                                    <select class="js-example-basic-single form-control" name="blog_id"
                                                        style="border: 1px solid rgba(0, 0, 0, 0.281);
                                                            border-radius: 3px;">
                                                        <?php
                                                            $categories = DB::table('blogs')
                                                                ->where('status', 1)
                                                                ->select('id', 'category', 'title', 'image')
                                                                ->orderBy('category', 'desc')
                                                                ->get();
                                                        ?>
                                                        <option value=""> -- Select Blog -- </option>
                                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($category->id); ?>"><?php echo e($category->title); ?> |
                                                                <?php echo e($category->category == 34 ? 'Flash Sale' : 'Blog'); ?>

                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="">Related Non-Auction Products</label>
                                                    <select class="js-example-basic-multiple  form-control"
                                                        name="related_blog[]" multiple="multiple"
                                                        style="border: 1px solid rgba(0, 0, 0, 0.281);
                                                        border-radius: 3px;">
                                                        <?php
                                                            $categories = DB::table('blogs')
                                                                ->where('status', 1)
                                                                ->select('id', 'category', 'title', 'image')
                                                                ->orderBy('category', 'desc')
                                                                ->get();
                                                        ?>
                                                        <option value="">-- Related Non-Auction Products --</option>
                                                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($category->id); ?>"><?php echo e($category->title); ?> |
                                                                <?php echo e($category->category == 34 ? 'Flash Sale' : 'Blog'); ?>

                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="">Related Auction Products</label>
                                                    <select class="js-example-basic-multiple  form-control"
                                                        name="action_product[]" multiple="multiple"
                                                        style="border: 1px solid rgba(0, 0, 0, 0.281);
                                                        border-radius: 3px;">
                                                        
                                                        <?php
                                                            $currentaction = DB::table('current_auction_product')
                                                                ->join('products', 'current_auction_product.product_id', '=', 'products.id')
                                                                ->where('products.status', 1)
                                                                ->select('products.id', 'products.p_name')
                                                                ->get();
                                                        ?>
                                                        <option value="">-- Related Auction Products --</option>
                                                        <?php $__currentLoopData = $currentaction; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($item->id); ?>"><?php echo e($item->p_name); ?>

                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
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
                                <th>Blog Id</th>
                                <th>Blog</th>
                                <th>Non Action Product</th>
                                
                                <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0; ?>
                            <?php $__currentLoopData = $blog; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $rb = DB::table('blogs')
                                        ->where('id', $data->blog_id)
                                        ->first();
                                ?>
                                <?php
                                    $val = $data->related_blog;
                                    $v = json_decode($val);
                                    $fval = $data->flash_sale;
                                    $f = json_decode($fval);
                                ?>
                                <?php
                                    $i++;
                                ?>
                                <?php if(isset($rb)): ?>
                                    <tr>
                                        <td><?php echo e($i); ?></td>
                                        <td><?php echo e($rb->id ?? null); ?></td>
                                        <td><?php echo e($rb->title ?? null); ?></td>
                                        <?php if(isset($v)): ?>
                                            <td>
                                                <?php
                                          $j=1;
                                         for ($x=0; $x < count($v) ; $x++) {
                                             ?>
                                                
                                                <?php
                                                    $rbr = DB::table('blogs')
                                                        ->where('id', $v[$x])
                                                        ->first();
                                                    // dd($rbr);
                                                ?>

                                                <div><?php echo e($j); ?>. <?php echo e($rbr->title ?? null); ?></div> <br>
                                                <?php
                                                    $j++;
                                                ?>
                                                <?php } ?>
                                            </td>
                                        <?php endif; ?>                                  
                                        <td>
                                            <div class="btn-group btn-group-sm btn-color-ceate">
                                                <a href="<?php echo e(route('update_releted_blog', $data->id)); ?>"
                                                    class="btn btn-info">Edit</a>
                                                <a href="<?php echo e(route('delete_releted_blog', $data->id)); ?>"
                                                    class="btn btn-danger">DELETE</a>
                                            </div>

                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

<?php $__env->startSection('scripts'); ?>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style media="screen">
        .select2-container .select2-selection--multiple {
            overflow: auto;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            color: black;
        }

        .select2-container--default .select2-results>.select2-results__options {
            max-height: 40vh;
        }
    </style>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.js-example-basic-single').select2();
        });
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2();
        });
    </script>
<?php $__env->stopSection(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/pages/blog/related_blog.blade.php ENDPATH**/ ?>