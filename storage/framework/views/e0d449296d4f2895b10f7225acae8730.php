
<?php $__env->startSection('title', '|menus'); ?>
<?php $__env->startSection('stylesheet'); ?>
  <!--add drag and drop -->
    <link rel="stylesheet" href="<?php echo e(asset('admin/plugins/drag-and-drop/imageuploadify.min.css')); ?>">
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <?php
        $prefix = Request::route()->getPrefix();
        $productBaseUrl = rtrim($prefix, '/') . '/product';
    ?>
    <div class="row">
        <div class="col-md-12">
            <form action="<?php echo e(url($productBaseUrl . '/' . $product->id)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo e(csrf_field()); ?>

                <?php echo method_field('PUT'); ?>
                <?php echo e(csrf_field()); ?>

                <div class="card">
                    <div class="card-header header-part">
                        <div class="row">
                            <div class="col-md-6 card_header_title">
                                <h3><i class="fa fa-gg-circle"></i> Update Product</h3>
                            </div>
                            <div class="col-md-6 text-right card_header_btn">
                                <a href="<?php echo e(url($productBaseUrl)); ?>" class="btn"><i class="fa fa-reply"
                                        aria-hidden="true"></i>
                                    Back</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">





                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Product Category</label>
                            <div class="col-sm-8">
                                <select name="cat_id" id="" class="form-control" required>
                                    <option value="">Select Category</option>
                                    <?php $__currentLoopData = $category; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($c->id); ?>"
                                            <?php if($c->id == $product->cat_id): ?> selected <?php endif; ?>><?php echo e($c->cat_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Sub Category</label>
                            <div class="col-sm-8">
                                <select name="sub_cat_id" id="" class="form-control" required>
                                    <option value="">Select Sub Category</option>
                                    <?php $__currentLoopData = $subCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($cc->id); ?>"
                                            <?php if($cc->id == $product->sub_cat_id): ?> selected <?php endif; ?>><?php echo e($cc->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Product Name</label>
                            <div class="col-sm-8">
                                <input type="text" name="p_name" class="form-control" value="<?php echo e($product->p_name); ?>">
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Product Unit</label>
                            <div class="col-sm-8">
                                <select name="unit" class="form-control" required>
                                    <option value="">Select Category</option>
                                    <?php $__currentLoopData = $unit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($u->id); ?>"
                                            <?php if($u->id == $product->unit): ?> selected <?php endif; ?>><?php echo e($u->unit); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label" for="description">Product Description</label>
                            <div class="col-sm-8">
                                <textarea name="p_description" id="my-editor" cols="30" rows="10" class="form-control" required><?php echo e($product->p_description); ?></textarea>
                                <script src="<?php echo e(asset('admin/assets/js/ckeditor/ckeditor.js')); ?>"></script>
                                <script>
                                    var options = {
                                        width: "100%",
                                    };
                                    CKEDITOR.replace('my-editor', options);
                                </script>
                            </div>
                        </div>
                        
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label" for="description">Meta Description</label>
                            <div class="col-sm-8">
                                <textarea name="meta_description" id="my-editor" cols="30" rows="5" class="form-control" required><?php echo e($product->meta_description); ?></textarea>
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label" for="description">Additional Information</label>
                            <div class="col-sm-8">
                                <textarea name="additional_info" id="additional_info" cols="30" rows="10" class="form-control" required><?php echo e($product->additional_info); ?></textarea>
                                <script src="<?php echo e(asset('admin/assets/js/ckeditor/ckeditor.js')); ?>"></script>
                                <script>
                                    var options = {
                                        width: "100%",
                                    };
                                    CKEDITOR.replace('additional_info', options);
                                </script>
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Product Link Share</label>
                            <div class="col-sm-8">
                                <input type="text" name="link" class="form-control" value="<?php echo e($product->link); ?>">
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Product Quantity</label>
                            <div class="col-sm-8">
                                <input type="text" name="p_quientity" class="form-control"
                                    value="<?php echo e($product->p_quientity); ?>" required>
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Bundle Quantity</label>
                            <div class="col-sm-8">
                                <input type="number" name="min_quientity" id="min_quientity" class="form-control"
                                    value="<?php echo e($product->min_quientity); ?>" required>
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Unit Price</label>
                            <div class="col-sm-8">
                                <input type="number" name="price" id="price" class="form-control"
                                    value="<?php echo e($product->price); ?>" required step="0.01">
                            </div>
                        </div>
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Bundle Price</label>
                            <div class="col-sm-8">
                                <input type="number" name="bundle_price" id="bundle_price" class="form-control"
                                    value="<?php echo e($product->bundle_price); ?>" required step="0.01">
                            </div>
                        </div>

                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Product Model</label>
                            <div class="col-sm-8">
                                <input type="text" name="model" class="form-control" value="<?php echo e($product->model); ?>"
                                    required>
                            </div>
                        </div>
                        

                        <div class="form-group row custom_form">
                            <label for="tag" class="col-sm-3 col-form-label font-weight-bold">Tags</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="tags" data-role="tagsinput"
                                    id="tag" value="<?php echo e($product->tags); ?>" placeholder="Enter tags">
                            </div>
                        </div>


                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Product Brand</label>
                            <div class="col-sm-8">
                                <select name="brand" id="" class="form-control" required>
                                    <option value="">Select Brand</option>
                                    <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($item->id); ?>"
                                            <?php if($item->id == $product->brand): ?> selected <?php endif; ?>><?php echo e($item->brand); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>


                        
                        <?php if(Auth::user()->group_id !== 5 && Auth::user()->group_id !== 4): ?>
                            <div class="form-group row custom_form">
                                <label class="col-sm-3 col-form-label">Product status</label>
                                <div class="col-sm-8">
                                    <select name="status" id="" class="form-control" required>
                                        <option value="1" <?php if($product->status == 1): ?> selected <?php endif; ?>>Publish
                                        </option>
                                        <option value="0" <?php if($product->status == 0): ?> selected <?php endif; ?>>Unpublish
                                        </option>
                                        <option value="2" <?php if($product->status == 2): ?> selected <?php endif; ?>>Sold Out
                                        </option>
                                    </select>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if(Auth::user()->group_id == 5 || Auth::user()->group_id == 4): ?>
                            <input type="hidden" name="status" value="0">
                        <?php endif; ?>
                         <!--Multiple Image -->
                        <div class="form-group row custom_form">
                            <label class="col-sm-3 col-form-label">Product
                                Images</label>
                            <div class="col-sm-8">
                                <input class="form-control image-uploadify" id="new_image" type="file" name="image[]"
                                    accept="image/*" multiple>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer header-part text-center">
                        <button type="submit" class="btn btn-info">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
    <script src="<?php echo e(asset('admin/plugins/drag-and-drop/imageuploadify.js')); ?>"></script>
    <script type="text/javascript">
        $(document).ready(function() {

            $(".add").click(function() {
                var html = $(".clone").html();
                $(".increment").after(html);
            });

            $("body").on("click", ".btn-danger", function() {
                $(this).parents(".control-group").remove();

            });

            // Summernote Editor

            $("#min_quientity, #price").keyup(function() {
                var minQuientity = $('#min_quientity').val();
                var unitPrice = $('#price').val();
                var bundlePrice = minQuientity * unitPrice
                $('#bundle_price').val(bundlePrice);
            });
        });
        
        // Get image from database where image is json format and show in from backend/images/product/ edit page imageUploadify 
        $(document).ready(function() {
            $(".image-uploadify").imageuploadify();

            var images = <?php echo json_encode($product->image, 15, 512) ?>;
            var imageArray = JSON.parse(images);
            var image = [];
            $.each(imageArray, function(key, value) {
                image.push(value);
            });
            // console.log(image);
            for (var i = 0; i < image.length; i++) {
                var new_container = `<div class='imageuploadify-container' style="margin-left: 9px; height="100px";>
                                            <button type='button' class='btn btn-danger dripicons-cross del-btn'>
                                            </button>
                                            <img src="<?php echo e(asset('/images/product/')); ?>/${image[i]}">
                                            <span style="display:none;">${image[i]}</span>
                                        </div>`;

                $('.imageuploadify-images-list').append(new_container);
            }
            let deleteBtn = $('.del-btn');
            deleteBtn.on("click", function() {
                //delete image from database
                var image = $(this).parent().find('span').text();
                // console.log(image);
                var deletedImage = [];
                deletedImage.push(image);
                //hidden input
                var new_input = `<input type='hidden' name='old_image[]' value='${deletedImage}'>`;
                $('#new_image').parent().append(new_input);
                $(this.parentElement).remove();
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/pages/product/edit.blade.php ENDPATH**/ ?>