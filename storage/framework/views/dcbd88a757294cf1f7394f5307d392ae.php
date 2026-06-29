
<?php $__env->startSection('title','|menus'); ?>
<?php $__env->startSection('stylesheet'); ?>
    <link href="http://cdn.datatables.net/1.10.24/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="row">
	<div class="col-md-12">

		<div class="card">
			<div class="card-header header-part">
				<div class="row">
					<div class="col-md-6 card_header_title">
						<h3><i class="fa fa-gg-circle"></i> All Spam Registration</h3>
					</div>
					<div class="col-md-6 text-right card_header_btn">
					</div>
				</div>
			</div>
			<div id="printableTable" class="card-body table-responsive">
				<div class="row">
					<?php if(Session::has('success')): ?>
					<div class="alert alert-info" style="text-align: center;width: 100%;"><?php echo e(Session::get('success')); ?></div>
					<?php endif; ?>

					<?php if($errors->has('message_id')): ?>
						<div class="col-md-12" style="text-align: center; margin-bottom: 10px;">
							<div class="alert alert-danger">
								<span><?php echo e($errors->first()); ?></span>
							</div>
						</div>
					<?php endif; ?>

				</div>

					<table cellspacing="0" bordercolor="gray" id="myTable" class="table table-bordered custom_table custom_table_btn">
						<thead>
							<tr>
								<th style="">#</th>
								<th>Email</th>
								<th>User Type</th>
								<th>Email Verified</th>
								<th>Phone</th>
								<th>Phone Verified</th>
								<th>Manage</th>
							</tr>
						</thead>

						<tbody>
							<?php $i=0; ?>
							<?php $__currentLoopData = $spam_registration; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<?php $i++; ?>
							<tr>
								<td><?php echo e($i); ?></td>
								<td><?php echo e($data->email); ?></td>
                                <td><?php echo e($data->user_type); ?></td>
                                <td><?php echo e(($data->email_verified_at == null) ? "Not Verified" : 'Verified'); ?></td>
                                <td><?php echo e($data->phone); ?></td>
                                <td><?php echo e(($data->phone_verified_at == null) ? "Not Verified" : 'Verified'); ?></td>
								<td>
									<div class="btn-group btn-group-sm btn-color-ceate">

										<a class="btn btn-danger delete-btn" href="<?php echo e(route('delete_spam_registration', $data->id)); ?>">
											<button class="" style="
																background: none;
																border: none;
																color: #ffffff;
																text-align: center;">Delete</button>
										</a>
									</div>
								</td>
							</tr>
							<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
						</tbody>
					</table>
			</div>
		</div>
	</div>
</div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
    <script src="http://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready( function () {
        $('#myTable').DataTable();
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/pages/spam-registrations/index.blade.php ENDPATH**/ ?>