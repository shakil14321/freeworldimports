<div class="leftbar">
    <!-- Start Sidebar -->
    <div class="sidebar">
        <!-- Start Logobar -->
        <div class="logobar">
            <a href="/dashboard" class="logo logo-large"><img src="<?php echo e(asset('admin/assets/images/logo.png')); ?>"
                    class="img-fluid" alt="logo"></a>
            <a href="/dashboard" class="logo logo-small"><img src="<?php echo e(asset('admin/assets/images/icon.png')); ?>"
                    class="img-fluid" alt="logo"></a>
        </div>
        
        <!-- End Logobar -->
        <!-- Start Navigationbar -->
        <div class="navigationbar">
            
            <?php
                $group_id = Auth::user()->group_id;
            ?>
            <ul class="vertical-menu">
                <?php if($group_id == 1): ?>
                    <li>
                        <a href="/dashboard">
                            <img src="<?php echo e(asset('admin/assets/images/svg-icon/dashboard.svg')); ?>" class="img-fluid"
                                alt="dashboard"><span>Dashboard</span></i>
                        </a>
                    </li>
                <?php endif; ?>

                
                <?php if($group_id == 1): ?>
                    <li><a href="<?php echo e(route('reset_bid_price')); ?>"><i class="dripicons-scale"></i>Bid Price Reset
                            Now</a></li>
                    <li><a href="<?php echo e(route('bid_reset')); ?>"><i class="dripicons-scale"></i></i>Bid reset time</a></li>
                    <li><a href="<?php echo e(route('big_sales')); ?>"><i class="dripicons-scale"></i></i>Big Sale Contents</a>
                    </li>
                    <li><a href="<?php echo e(route('blogpopupProduct')); ?>"><i class="dripicons-scale"></i></i>Add Popup</a>
                    </li>

                    <li><a href="#"><i class="dripicons-scale"></i></i>Home Page Manager<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            <li><a href="<?php echo e(url('/pages/menus')); ?>">Menus</a></li>
                            <li><a href="<?php echo e(url('/pages/submenus')); ?>">Sub Menus</a></li>
                            <li><a href="<?php echo e(url('/pages/megamenus')); ?>">Mega Menus</a></li>
                            <li><a href="<?php echo e(url('/pages/services')); ?>">How It Works</a></li>
                            
                            <li><a href="<?php echo e(url('/pages/sliders')); ?>">Sliders</a></li>
                            <li><a href="<?php echo e(route('homeProduct')); ?>">Home Product</a></li>
                            <li><a href="<?php echo e(url('/pages/homecat_product')); ?>">Home Product Category</a></li>
                            <li><a href="<?php echo e(url('/pages/arrival_product')); ?>">New Arrival</a></li>
                            <li><a href="<?php echo e(route('hotsaleProduct')); ?>">Hot Sell offer Product</a></li>
                            <li><a href="<?php echo e(route('dealsandsteals_heading')); ?>">Deals & steleas Heading Tag</a></li>
                            <li><a href="<?php echo e(url('pages/deals_and_deals')); ?>">Deals & Deals</a></li>
                            <li><a href="<?php echo e(url('pages/popular_items')); ?>">Popular Items</a></li>
                            <li><a href="<?php echo e(url('pages/partner_recs')); ?>">Partners Recommendations</a></li>
                            <li><a href="<?php echo e(route('featured-supplier-products')); ?>">Feature Supplier Product</a></li>
                            <li><a href="<?php echo e(route('marketplaceNews')); ?>">Marketplace News & Updates</a></li>

                        </ul>
                    </li>
                    <li><a href="#"><i class="dripicons-scale"></i></i>Page Manager<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            <li><a href="<?php echo e(url('/pages/contact')); ?>">Contact Us</a></li>
                            <li><a href="<?php echo e(url('/pages/aboutOne')); ?>">About Us</a></li>
                            <li><a href="<?php echo e(url('/pages/services')); ?>">Services</a></li>
                            <li><a href="<?php echo e(url('/pages/faqs')); ?>">FAQ</a></li>
                            <li><a href="<?php echo e(url('/pages/policy')); ?>">Privency Policy</a></li>
                            <li><a href="<?php echo e(url('/pages/terms')); ?>">Terms And Condition</a></li>
                            <li><a href="<?php echo e(route('supplier-forum.index')); ?>"><span>Supplier</span></a></li>
                            <li><a href="<?php echo e(route('enterprenor-forum.index')); ?>"><span>Entrepreneur</span></a></li>
                            <li class=""><a href="<?php echo e(route('commentSection')); ?>">Comment Section</a></li>

                        </ul>
                    </li>
                    <li><a href="#"><i class="dripicons-scale"></i></i>E-Commerce <br> Functionality<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">

                            <li><a href="<?php echo e(url('/pages/subCategory')); ?>">Sub Category</a></li>
                            <li><a href="<?php echo e(url('admin/pages/units')); ?>">Unit</a></li>
                            <li><a href="<?php echo e(route('brand')); ?>">Brand</a></li>
                            
                            <li><a href="<?php echo e(url('/pages/p_category')); ?>">Product Category</a></li>
                            <li><a href="<?php echo e(url('/pages/product')); ?>">Product</a></li>
                            <!--<li><a href="<?php echo e(url('/pages/slider_product')); ?>">Slider Product</a></li>-->
                            <!--<li><a href="<?php echo e(url('/pages/homecat_product')); ?>">Home Product Category</a></li>-->
                            <!--<li class=""><a href="<?php echo e(route('discount')); ?>">Home Product Category Discount</a></li>-->
                            <!--<li class=""><a href="<?php echo e(route('discountProduct')); ?>">Discount Product List</a></li>-->
                            
                            
                            <li><a href="<?php echo e(route('gadgetscatProduct')); ?>">Gadgets Product Category</a></li>
                            <li><a href="<?php echo e(url('/pages/hot_sale_product')); ?>">Hot Sale Product</a></li>
                            <li><a href="<?php echo e(url('/pages/counting_offer_product')); ?>">Counting Offer Product</a></li>
                            <li><a href="<?php echo e(url('/pages/bidding-list')); ?>">Bidding List</a></li>

                            
                            <li><a href="<?php echo e(url('/pages/product_link')); ?>">Product Link</a></li>
                            <!--<li><a href="<?php echo e(route('homeProduct')); ?>">Home Product</a></li>-->
                            <li><a href="<?php echo e(route('auctionProduct')); ?>">Current Auction</a></li>
                            <?php if(Auth::user()->group_id != 1): ?>
                                <li><a href="<?php echo e(url('/pages/supplier-product-approved')); ?>">Supplier Products</a></li>
                            <?php endif; ?>
                            <li><a href="<?php echo e(route('supplier_pro_request')); ?>">Supplier Products Request</a></li>
                            <li><a href="<?php echo e(route('supplier_pro_approve')); ?>">Supplier Approved Products</a></li>
                            <li><a href="<?php echo e(route('enterprenorApprove')); ?>">Enterprenor Products</a></li>



                        </ul>
                    </li>
                    <li><a href="#"><i class="dripicons-scale"></i></i>Partner<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            <li><a href="<?php echo e(route('userSuppliers')); ?>">Suppler Request</a></li>
                            <li><a href="<?php echo e(route('userEntrepreneurs')); ?>">Enterprenor Request</a></li>
                            <li><a href="<?php echo e(route('suppliersList')); ?>">Suppler List</a></li>
                            <li><a href="<?php echo e(route('enterprenorList')); ?>">Enterprenor List</a></li>
                            <li><a href="<?php echo e(url('admin/enterprenor-sales')); ?>">Enterprenor Seles</a></li>

                        </ul>
                    </li>

                    <li><a href="#"><i class="dripicons-scale"></i></i>Our Feature<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            
                            <li><a href="<?php echo e(route('feature')); ?>">Feature List</a></li>
                            

                        </ul>
                    </li>

                    <li><a href="#"><i class="dripicons-scale"></i></i>Forums Post<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            <li><a href="<?php echo url('pages/blog'); ?>">Post a Forums</a></li>
                            <li><a href="<?php echo e(route('related_blog')); ?>">Related Blog & Flash Sale</a></li>
                            <li><a href="<?php echo url('pages/request-blog'); ?>">Request Blog</a></li>
                            <li><a href="<?php echo url('pages/blog-list'); ?>">Forums List</a></li>
                            <li><a href="<?php echo e(route('b_cat_index')); ?>">Forums Category</a></li>
                            <li><a href="<?php echo e(route('b_sub_cat_index')); ?>">Forums Sub Category</a></li>

                        </ul>
                    </li>
                    <li><a href="#"><i class="dripicons-scale"></i></i>User Manager<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            <li><a href="<?php echo e(url('/user-list/create')); ?>">Add User</a></li>
                            <li><a href="<?php echo url('user-list'); ?>">User List</a></li>
                            <li><a href="<?php echo url('user-manager'); ?>">User Management</a></li>
                            <li><a href="<?php echo e(route('passwordReset')); ?>">Reset Password</a></li>

                        </ul>
                    </li>

                    <li class=""><a href="<?php echo e(route('deal_manager')); ?>"><i
                                class="dripicons-scale"></i></i>Deal Manager</a></li>
                    <li class=""><a href="<?php echo e(route('getSubscribe')); ?>"><i
                                class="dripicons-scale"></i></i>Subscribe List</a></li>
                    <li class=""><a href="<?php echo e(url('/pages/orders')); ?>"><i
                                class="dripicons-scale"></i></i>Orders List</a></li>
                    <?php if(Auth::user()->email == 'hsblco_admin@gmail.com'): ?>
                        <li class=""><a href="<?php echo e(url('/pages/orders-logs')); ?>"><i
                                    class="dripicons-scale"></i></i>Orders Logs</a></li>
                    <?php endif; ?>
                    <li>
                        <a href="#"><i class="dripicons-scale"></i>Shipping<i
                                class="feather icon-chevron-right pull-right"></i>
                        </a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            <li><a href="<?php echo e(url('/pages/verification-status')); ?>">Verification Status</a></li>
                            <li><a href="<?php echo e(url('/pages/shipping')); ?>">Shipping List</a></li>
                            <li><a href="<?php echo url('pages/shipping-delivered'); ?>">Delivery List</a></li>
                        </ul>
                    </li>


                    <li class=""><a href="<?php echo e(url('/pages/vpos')); ?>"><i class="dripicons-scale"></i></i>VPOS
                            Operator</a></li>

                    <li><a href="#"><i class="dripicons-scale"></i></i>Footer Section<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            <li><a href="<?php echo e(route('facebookFeed')); ?>">Facebook Feed</a></li>
                            <li><a href="<?php echo e(route('news-feed.index')); ?>">News Feed</a></li>
                            <li><a href="<?php echo e(route('quickContact')); ?>">Quick Contact</a></li>
                            <li><a href="<?php echo e(route('partners.index')); ?>">Partners</a></li>

                        </ul>
                    </li>
                    <li class=""><a href="https://s2.mylivechat.com/webconsole/"><i
                                class="dripicons-scale"></i></i>Live Chat</a></li>
                    

                    <li><a href="#"><i class="dripicons-scale"></i></i>Setting<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            
                            <li><a href="<?php echo e(url('pages/setting/16/edit')); ?>">Setting</a></li>
                            
                            <li><a href="<?php echo e(url('pages/meta-tag-edit/1')); ?>">Meta Tag </a></li>

                        </ul>
                    </li>


                    <li class=""><a href="<?php echo e(url('/pages/contactMessage')); ?>"><i
                                class="dripicons-scale"></i></i>Contact Message</a></li>
                    <li class=""><a href="<?php echo e(url('/pages/spam-registrations')); ?>"><i
                                class="dripicons-scale"></i></i>Spam Registration</a></li>
                <?php elseif($group_id == 4): ?>
                    <li><a href="#"><i class="dripicons-scale"></i></i>E-Commerce <br> Functionality<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            <li><a href="<?php echo e(url('supplier/pages/units')); ?>">Unit</a></li>
                            <li><a href="<?php echo e(url('supplier/pages/product')); ?>">Product</a></li>
                            <li><a href="<?php echo e(url('supplier/pages/supplier-product-approved')); ?>">Approved Product</a></li>
                        </ul>
                    </li>

                    <li class=""><a href="<?php echo e(url('supplier/pages/orders')); ?>"><i
                                class="dripicons-scale"></i></i>Orders List</a></li>

                    <li><a href="#"><i class="dripicons-scale"></i></i>Shipping<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            <li><a href="<?php echo url('supplier/pages/shipping-delivered'); ?>">Delivery List</a></li>

                        </ul>
                    </li>
                    <li><a href="#"><i class="dripicons-scale"></i></i>Forums Post<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            <li><a href="<?php echo url('supplier/pages/blog'); ?>">Post a Forums</a></li>
                            <li><a href="<?php echo url('supplier/pages/blog-list'); ?>">Forums List</a></li>

                        </ul>
                    </li>
                    <li><a href="#"><i class="dripicons-scale"></i></i>Manage Sales<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            <li><a href="<?php echo e(url('supplier/pages/manage-sales')); ?>">Sales Management</a></li>

                        </ul>
                    </li>
                    <li><a href="<?php echo e(url('supplier/pages/blog')); ?>"><i class="dripicons-scale"></i></i> Manage
                            Posted Item
                        </a></li>
                <?php elseif($group_id == 5): ?>
                    <li><a href="#"><i class="dripicons-scale"></i></i>Manage Product<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            <li><a href="<?php echo e(url('entrepreneur/pages/product_link')); ?>">Product Link</a></li>

                        </ul>
                    </li>
                    <li><a href="#"><i class="dripicons-scale"></i></i>Manage Sales<i
                                class="feather icon-chevron-right pull-right"></i></a>
                        <ul class="vertical-submenu vertical-submenu-two">
                            <li><a href="<?php echo e(url('/manage-sales')); ?>">Sales Management</a></li>
                            <li><a href="<?php echo e(url('/enterprenor-sales')); ?>">Entrepreneur Sales</a></li>

                        </ul>
                    </li>
                    <li><a href="<?php echo e(url('entrepreneur/pages/blog')); ?>"> <i class="dripicons-scale"></i></i>Manage
                            Forum Post
                        </a>
                    </li>
                    <li><a href="<?php echo e(route('deal_registration')); ?>"><i class="dripicons-scale"></i></i> Deals
                            Registration </a></li>
                <?php elseif($group_id == 2): ?>
                    <!-- For VPOS -->
                    <li class=""><a href="<?php echo e(url('/pages/vpos')); ?>"><i class="dripicons-scale"></i></i>VPOS
                            Operator</a></li>
                    <li class=""><a href="<?php echo e(url('/pages/orders')); ?>"><i class="dripicons-scale"></i></i>All
                            Orders</a></li>
                <?php elseif($group_id == 3): ?>
                    <!-- For Shipping -->
                    <li class=""><a href="<?php echo e(url('/pages/orders')); ?>"><i class="dripicons-scale"></i></i>All
                            Orders</a></li>

                <?php endif; ?>

                

                <?php if($group_id == 1): ?>
                    <li>
                        <a href="<?php echo e(url('admin/addbanner')); ?>"><i class="dripicons-scale"></i></i>
                            <span>Add Banner</span></i>
                        </a>
                    </li>
                <?php endif; ?>
                <li>
                    <a href="<?php echo e(url('/pages/customer-review')); ?>"><i class="dripicons-scale"></i></i>
                        <span>Customer Reviews</span></i>
                    </a>
                </li>


                
                <li>
                    <a href="<?php echo e(url('/')); ?>" target="_blank">
                        <img src="<?php echo e(asset('admin/assets/images/svg-icon/widgets.svg')); ?>" class="img-fluid"
                            alt="banner"><span>Visit Site</span></i>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('logout')); ?>"
                        onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                        <img src="<?php echo e(asset('admin/assets/images/svg-icon/logout.svg')); ?>" class="img-fluid"
                            alt="logout"><span>Logout</span></i>
                    </a>
                </li>




            </ul>
            

        </div>
    </div>
</div>
<?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/admin/layouts/sidebar.blade.php ENDPATH**/ ?>