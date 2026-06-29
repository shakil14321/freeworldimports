<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@6.6.6/css/flag-icons.min.css" />
<style>
    .custom_scrollbar {
        overflow-y: scroll;
        height: 330px;
    }

    .custom_scrollbar::-webkit-scrollbar {
        width: 5px;
        height: 10px;
    }

    .custom_scrollbar::-webkit-scrollbar-thumb {
        background: #0D1625;
        border-radius: 10px;
    }

    .custom_scrollbar::-webkit-scrollbar-thumb:hover {
        background: #e20505;
    }
</style>
<?php $__env->startSection('content'); ?>
    <?php
        $group_id = Auth::user()->group_id;
    ?>
    <?php if($group_id == 1): ?>
        <div class="row">
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #e20505; color: #fff;"><i class="fa fa-users mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Users</p>
                                <h5 class="mb-0"><?php echo e($totalUser); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #15cc3d; color: #fff;"><i class="fa fa-users mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Total Visitors</p>
                                <h5 class="mb-0"><?php echo e($counter->counter); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #e2053c; color: #fff;"><i class="fa fa-users mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Total Supplier</p>
                                <h5 class="mb-0"><?php echo e($supplier); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #0288b1; color: #fff;"><i class="fa fa-users mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Total Enterprenor</p>
                                <h5 class="mb-0"><?php echo e($entrepreneur); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #15cc3d; color: #fff;"><i
                                    class="fa fa-hand-pointer-o mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Total Clicks</p>
                                <h5 class="mb-0"><?php echo e(max(0, $counter->counter - 328307)); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #0288b1; color: #fff;"><i class="fa fa-users mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Total Unique Visitors</p>
                                <h5 class="mb-0"><?php echo e($unique_visitors); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #0288b1; color: #fff;"><i class="fa fa-user mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Today's Unique Visitors</p>
                                <h5 class="mb-0"><?php echo e($today_visitors); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #15cc3d; color: #fff;"><i
                                    class="fa fa-hand-pointer-o mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Today's Clicks</p>
                                <h5 class="mb-0"><?php echo e($counter->today_counter); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <div class="card radius-10 border shadow-none overflow-hidden m-2">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="">Today by Country</h4>
                        <h5 class="">Unique Visitors</h5>
                    </div>
                    <hr class="my-0">
                    <div class="card-body p-3 custom_scrollbar">
                        <ul class="list-group list-group-flush radius-10">
                            <?php $__empty_1 = true; $__currentLoopData = $todayVisitorsByCountry; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <li class="list-group-item d-flex justify-content-between radius-10 shadow-sm mb-2">
                                    <h5 class="mb-0">
                                        <?php if($country->iso_code): ?>
                                            <i class="fi fi-<?php echo e($country->iso_code); ?>"></i>
                                        <?php else: ?>
                                            <i class="fa fa-globe"></i>
                                        <?php endif; ?>
                                        <?php echo e($country->country); ?>

                                    </h5>
                                    <strong><?php echo e($country->total); ?></strong>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <li class="list-group-item radius-10 shadow-sm mb-2">
                                    No visitor data recorded for today yet.
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="card radius-10 border shadow-none overflow-hidden m-2">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="">Total by Country</h4>
                        <h5 class="">Unique Visitors</h5>
                    </div>
                    <hr class="my-0">
                    <div class="card-body p-3 custom_scrollbar">
                        <ul class="list-group list-group-flush radius-10">
                            <?php $__empty_1 = true; $__currentLoopData = $totalVisitorsByCountry; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <li class="list-group-item d-flex justify-content-between radius-10 shadow-sm mb-2">
                                    <h5 class="mb-0">
                                        <?php if($country->iso_code): ?>
                                            <i class="fi fi-<?php echo e($country->iso_code); ?>"></i>
                                        <?php else: ?>
                                            <i class="fa fa-globe"></i>
                                        <?php endif; ?>
                                        <?php echo e($country->country); ?>

                                    </h5>
                                    <strong><?php echo e($country->total); ?></strong>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <li class="list-group-item radius-10 shadow-sm mb-2">
                                    No visitor data recorded yet.
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>