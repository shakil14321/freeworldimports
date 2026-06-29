<footer class="main">
    <section class="newsletter p-30 text-white wow fadeIn animated">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-md-3 mb-lg-0">
                    <div class="row align-items-center">
                        <div class="col flex-horizontal-center">
                            <img class="icon-email" src="<?php echo e(asset('front_end')); ?>/assets/imgs/theme/icons/icon-email.svg" alt="">
                            <h4 class=" mb-0 ml-3" style="font-size:16px">Register to receive our circulars and promotions and receive a $250.00 Coupon</h4>
                        </div>
                        <!--<div class="col my-4 my-md-0 des">-->
                        <!--    <h5 class="font-size-15 ml-4 mb-0">...and receive <strong>$25 coupon for first shopping.</strong></h5>-->
                        <!--</div>-->
                    </div>
                </div>
                <div class="col-lg-5">
                    <!-- Subscribe Form -->
                   <div class="form-subcriber d-flex wow fadeIn animated">

                        <input type="email" id="sub_email" name="email"
                            class="form-control bg-white font-small custom-form-control" aria-label="Username"
                            placeholder="Enter your email" aria-describedby="sub_email" required >
                        <button class="btn text-white" id="sub_button" type="submit">Subscribe</button>
                    </div>
                    <!-- End Subscribe Form -->
                </div>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModal"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close text-danger" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <div>
                            <div class="form-group">
                                <p>We have sent you a code to your email address. Please enter the code sent in order to verify your email address</p>
                                <label style="color:black;">Enter Email Verification Code</label>
                                <input type="text" id="otp_code" name="otp" class="form-control"
                                    aria-describedby="otp_code" required placeholder="OTP">
                                    <input type="hidden" id="hide_email" value="">
                            </div>
                            <button type="button" id="submit_otp" class="btn btn-info">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ========== FOOTER MID SECTION ========== -->
<section class="section-padding footer-mid">
  <div class="container pt-15 pb-20">
    <div class="row">
      <!-- SOCIAL MEDIA FEEDS -->
      <div class="col-lg-4 col-md-6">
        <div class="widget-about font-md mb-md-5 mb-lg-0">
          <h5 class="widget-title wow fadeIn animated text-grey-4">SOCIAL MEDIA FEEDS</h5>
          <div class="aff_content">
            <iframe
              src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Ffreeworldimports%2F&tabs=timeline&width=340&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId"
              width="400" height="400" style="border:none;overflow:hidden"
              allow="encrypted-media" loading="lazy"></iframe>
          </div>
        </div>
      </div>

      <!-- FWI NEWS FEEDS & BLOGS -->
      <div class="col-lg-3 col-md-3">
        <h5 class="widget-title wow fadeIn animated text-grey-4">FWI NEWS FEEDS & BLOGS</h5>
        <ul class="footer-list wow fadeIn animated mb-sm-5 mb-md-0" style="padding-right:10px">
          <?php $__currentLoopData = $storefrontFooterFeeds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li><a href="<?php echo e($value->link); ?>" style="color:#4a5a79;"><?php echo e($value->title); ?></a></li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      </div>

      <!-- PARTNERS -->
      <div class="col-lg-2 col-md-3">
        <h5 class="widget-title wow fadeIn animated text-grey-4">Partners</h5>
        <div class="footer_menu small text-center">
          <?php $__currentLoopData = $storefrontFooterPartners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $partner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="media mb-3">
            <div class="media-left me-2">
              <img src="<?php echo e(image_url($partner->image, 'medium')); ?>" style="width:145px" alt="Partner Image">
            </div>
            <div class="media-body text-start">
              <strong><?php echo e($partner->title); ?></strong>
              <p style="font-size:15px;"><?php echo e(substr($partner->description, 0, 40)); ?></p>
            </div>
          </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>

      <!-- QUICK CONTACT -->
      <div class="col-lg-3 col-md-12">
        <h5 class="widget-title wow fadeIn animated text-grey-4">QUICK CONTACT</h5>
        <p><i class="fa-solid fa-location-dot"></i> 309 Fellowship Road, Suite 200, Mt. Laurel, NJ 08054 USA</p>
        <p><i class="fa-solid fa-phone"></i> <?php echo e($storefrontQuickContact->phone ?? ''); ?></p>
        <p><i class="fa-solid fa-envelope"></i> <?php echo e($storefrontQuickContact->email ?? ''); ?></p>
        <div class="mobile-social-icon py-3">
          <a href="<?php echo e($storefrontQuickContact->facebook ?? '#'); ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="<?php echo e($storefrontQuickContact->twitter ?? '#'); ?>" target="_blank"><i class="fa-brands fa-twitter"></i></a>
          <a href="<?php echo e($storefrontQuickContact->gmail ?? '#'); ?>" target="_blank"><i class="fa-solid fa-envelope"></i></a>
          <a href="<?php echo e($storefrontQuickContact->linkedin ?? '#'); ?>" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="<?php echo e($storefrontQuickContact->taking_tota ?? '#'); ?>" target="_blank" class="takingtota"><img src="<?php echo e(asset('front_end')); ?>/assets/imgs/theme/icons/takingtota.png" alt="" style="width:20px; height:20px;"></a>
        </div>
        <p class="wow fadeIn animated">Secure Payment Enablement</p>
        <a href="https://epaymaker.com/" target="_blank">
          <img src="<?php echo e(asset('front_end/assets/imgs/theme/epay.png')); ?>" style="height:52px;" alt="">
        </a>
      </div>
    </div><!-- /.row -->
  </div><!-- /.container -->
</section>
<!-- ========== END FOOTER MID ========== -->

<!-- ========== FOOTER BOTTOM ========== -->
<div class="container pb-20 wow fadeIn animated footer-bottom-container">
  <div class="container py-3 border-top">
  <div class="row text-center text-lg-start align-items-center">
    <!-- Left -->
    <div class="col-12 col-lg-4 mb-2 mb-lg-0">
      &copy; <strong class="text-brand">FreeWorldImports <span id="currentYear"></span></strong>
    </div>

    <!-- Center -->
    <div class="col-12 col-lg-4 mb-2 mb-lg-0 text-center">
      <a href="<?php echo e(url('/terms')); ?>" class="text-decoration-none text-muted">
        <strong class="text-brand">Terms And Conditions | Privacy Policy</strong>
      </a>
    </div>

    <!-- Right -->
    <div class="col-12 col-lg-4 text-lg-end text-center">
      <p class="font-sm text-muted mb-0">
        Development, Support & Maintenance By:
        <a href="http://hsblco.com/" target="_blank">
          <strong class="text-danger">HSBLCO</strong>
        </a>
      </p>
    </div>
  </div>
</div>

</div>
<!-- ========== END FOOTER BOTTOM ========== -->

</footer>
<script>
  document.getElementById("currentYear").textContent = new Date().getFullYear();
</script>
<!-- Google tag (gtag.js) - Google Analytics -->
<?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/layouts/footer.blade.php ENDPATH**/ ?>