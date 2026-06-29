
<?php $__env->startSection('title','|menus'); ?>
<?php $__env->startSection('stylesheet'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="row">
  <div class="col-md-12">
    <form action="<?php echo e(route('reset_now')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="card">
        <div class="card-header header-part">
          <div class="row">
            <div class="col-md-6 card_header_title">
              <h3><i class="fa fa-gg-circle"></i> Reset Now
                
            </div>
            <div class="col-md-6 text-right card_header_btn">
            </div>
          </div>
        </div>
        <div class="card-body">

          <div class="form-group row custom_form">
            <label class="col-sm-3 col-form-label">Reset Biding Price:</label>
            <div class="col-sm-8">
              
              <button type="button" class="btn btn-info" data-toggle="modal" data-target="#exampleModal">
                Biding Price Reset Now
              </button>

              <!-- Modal -->
              <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">Confirm Message</h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body" style="text-transform: capitalize;">
                      Are you sure you want to reset all bidding price is 0?
                    </div>
                    <div class="modal-footer">
                        <button type="Submit" class="btn btn-primary">Yes</button>
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                      
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>




        </div>
        <div class="card-footer header-part text-center">

        </div>
      </div>
    </form>
  </div>
</div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/pages/reset-bid-price/index.blade.php ENDPATH**/ ?>