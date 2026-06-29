
<?php $__env->startSection('title', '|units'); ?>
<?php $__env->startSection('stylesheet'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="row">
        <?php
            $prefix = Request::route()->getPrefix();
        ?>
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
                            <h3><i class="fa fa-gg-circle"></i> All Units </h3>
                        </div>
                        <div class="col-md-6 text-right card_header_btn">
                            <a href="javascript:void(0)" class="btn" data-toggle="modal" data-target="#bd-example-modal-lg"><i
                                    class="fa fa-plus-circle"></i> Add
                                Units</a>

                            <div class="modal fade bd-example-modal-lg" id="bd-example-modal-lg">
                                <form action="<?php echo e(url($prefix.'units')); ?>" method="post" id="add_data"
                                    enctype="multipart/form-data">
                                    <?php echo csrf_field(); ?>
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header modal-header-color">
                                                <h5 class="modal-title">Units</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span></button>

                                            </div>
                                            <div class="modal-body text-left">

                                                <div class="form-group">
                                                    <label for="">Unit Name</label>
                                                    <input type="text" name="unit" class="form-control" id="unit"
                                                        required>
                                                </div>
                                                <?php if(auth()->user()->user_type == 'admin'): ?>
                                                    <select name="status" id="status" class="form-control" required>
                                                        <option value="0">Unpublish</option>
                                                        <option value="1">Publish</option>
                                                    </select>
                                                <?php endif; ?>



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
                                <th>Unit</th>
                                <th>Status</th>
                                <?php if(auth()->user()->user_type == 'admin'): ?>
                                    <th>Created By</th>
                                <?php endif; ?>
                                <th>Create At</th>
                                <th>Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 0; ?>
                            <?php $__currentLoopData = $unit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $i++; ?>

                                <tr>
                                    <td><?php echo e($i); ?></td>
                                    <td><?php echo e($data->unit); ?></td>
                                    <td>
                                        <?php if($data->status == 1): ?>
                                            <?php echo e('Publish'); ?>

                                        <?php else: ?>
                                            <?php echo e('Unpublish'); ?>

                                        <?php endif; ?>
                                    </td>
                                    <?php if(auth()->user()->user_type == 'admin'): ?>
                                        <td>
                                            <?php echo e($data->createdBy ? $data->createdBy->first_name : 'Admin'); ?>

                                            <?php echo e($data->createdBy ? $data->createdBy->last_name : ''); ?>

                                        </td>
                                    <?php endif; ?>
                                    <td><?php echo e(date('M j,Y h:ia', strtotime($data->create_at))); ?></td>


                                    <td>
                                        <div class="btn-group btn-group-sm btn-color-ceate">

                                            <a href="<?php echo e(url($prefix . 'units/' . $data->id . '/edit')); ?>"
                                                class="btn btn-info view-btn">Edit</a>
                                            <a class="btn btn-danger delete-btn">
                                                <form action="<?php echo e(url($prefix . 'units/' . $data->id)); ?>" method="POST">
                                                    <?php echo method_field('DELETE'); ?>
                                                    <?php echo e(csrf_field()); ?> <button type="submit" class=""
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

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/pages/units/index.blade.php ENDPATH**/ ?>