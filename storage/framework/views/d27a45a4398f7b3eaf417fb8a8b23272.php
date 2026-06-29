<?php echo $__env->make('admin.layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<!-- Content Wrapper. Contains page content -->
<div class="contentbar">
  <?php echo $__env->yieldContent('content'); ?>
</div>
<div class="footerbar">
	<footer class="footer">

	  <p class="mb-0">© 2020 <a href="http://www.hsblco.com" target="_blank" style="color:red;"> || Design & Developed by : <span style="color: #ff0019;">
		  HSBLCO</span>
	  </p>

	</footer>
  </div>

<?php echo $__env->make('admin.layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->yieldPushContent('js'); ?>
<?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/layouts/master.blade.php ENDPATH**/ ?>