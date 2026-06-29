<?php $__env->startSection('title','|menus'); ?>
<?php $__env->startSection('stylesheet'); ?>
    <style>
        @media print {
            .no-print, .no-print *
            {
                display: none !important;
            }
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
                        <h3><i class="fa fa-gg-circle"></i> Subscribes List</h3>
                    </div>
                    <div class="col-md-6 text-right card_header_btn">

                    </div>
                </div>
            </div>
            <div id="printableTable" class="card-body table-responsive">
                <?php if(Session::has('success')): ?>
                <div class="alert alert-info"><?php echo e(Session::get('success')); ?></div>
                <?php endif; ?>
                <?php if($errors->has('mail_id')): ?>
                    <div class="col-md-12" style="text-align: center; margin-bottom: 10px;">
                        <div class="alert alert-danger">
                            <span><?php echo e($errors->first()); ?></span>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="col-md-12 no-print" style="text-align: center; margin-bottom: 10px;">
                    <button type="button" id="deleteAll" class="btn btn-danger" name="button" style="margin-bottom: 8px;">Delete all selected items</button>

                </div>
                <form action="<?php echo e(route('subscribe_delete')); ?>" method="post" id="subscribe_delete">
                    <?php echo csrf_field(); ?>
                <table cellspacing="0" bordercolor="gray" id="allTable"
                    class=" table table-bordered custom_table custom_table_btn">
                    <thead>
                        <tr>
                            <th>&nbsp;</th>
                            <th style="">#</th>
                            <th>Email</th>
                            <th>Subscribe Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $subscribes = DB::table('subscribes')->orderBy('id', 'Desc')->get();
                        ?>
                        <?php $i=0; ?>
                        <?php $__currentLoopData = $subscribes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $i++; ?>
                            <tr>
                                <td>
									<div class="form-check">
           								<input type="checkbox" class="form-check-input big-checkbox" name="mail_id[]" value="<?php echo e($data->id); ?>">
          							</div>
								</td>
                                <td><?php echo e($i); ?></td>
                                <td><?php echo e($data->email); ?></td>
                                <td><?php echo e(date("d-m-Y || H:i A", strtotime($data->created_at))); ?> </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                </form>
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
<script type="text/javascript">
    $(document).ready(function() {
        $('#tableData').DataTable( {
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        } );

        $('#deleteAll').click(function() {
			$("#subscribe_delete").submit();
		});
    } );
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/pages/subscribe/index.blade.php ENDPATH**/ ?>