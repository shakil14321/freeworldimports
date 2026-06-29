<header class="header-area header-style-2 header-height-2">
    <div class="header-top header-top-ptb-1 d-none d-lg-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-3 col-lg-4">
                    <div class="header-info">
                        <ul>
                            <li><i class="fi-rs-headset"></i> <a><?php echo e($storefrontQuickContact->phone ?? ''); ?></a></li>

                        </ul>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-4">
                    <div class="text-center">
                        <div id="news-flash" class="d-inline-block">
                            <ul>
                                <li><a href="javascript:void(0)"> <?php echo e($storefrontQuickContact->address_first ?? ''); ?> <?php echo e($storefrontQuickContact->address_second ?? ''); ?>

                                        <?php echo e($storefrontQuickContact->address_third ?? ''); ?></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4">
                    <div class="header-info header-info-right">
                        <ul>
                            <li>
                                
                            </li>
                            <!--<li><i class="fi-rs-user"></i><a href="<?php echo e(url('user-login')); ?>">Log In</a></li>-->
                            <!--<li><i class="fi-rs-marker"></i><a href="javascript:void(0)">Our location</a></li>-->
                            <?php if(!Auth::user()): ?>
                                <li>
                                    <a href="<?php echo e(url('/user-login')); ?>">Sign In</a>
                                </li>
                                <li>
                                    <a href="<?php echo e(url('/login-register')); ?>">Sign Up</a>
                                </li>
                            <?php endif; ?>
                            <!--<li><i class=""></i><a href="http://oldsite.freeworldimports.com/" target="blank">Old Site</a></li>-->
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-middle header-middle-ptb-1 d-none d-lg-block">
        <div class="container">
            <div class="header-wrap">
                <div class="logo logo-width-1">
                    <a href="<?php echo e(('/')); ?>"><img src="<?php echo e(image_url($storefrontSettings->logo ?? null, 'medium')); ?>" alt="logo"></a>
                </div>
                <div class="header-right">
                    <div class="search-style-2">
                        <form action="<?php echo e(route('serach_item_roduct')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <select class="select-active" name="select" id="categori2">
                                <option selected value="1">ALL PRODUCT CATEGORIES</option>
                                <?php $__currentLoopData = $storefrontCategoryOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($items->id); ?>"><?php echo e($items->cat_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="">
                                <input type="text" name="search" class="form-control custom-form-control" aria-label="Username" placeholder="Search for Products ">
                                <button class="btn text-white" type="submit" style="background-color: #1b5aa4">Search</button>
                            </div>
                        </form>
                    </div>
                    <div class="header-action-right">
                        <div class="header-action-2">
                            <div class="header-action-icon-2">
                                <a href="<?php echo e(route('wishlist_page')); ?>">
                                    <img class="svgInject" alt="Evara" src="<?php echo e(asset('front_end/assets/imgs/theme/icons/heart.png')); ?>">
                                    <span class="wishlist_count wishlist_updatecount pro-count blue"><?php echo e($storefrontWishlistCount); ?></span>
                                </a>
                            </div>
                            <div class="header-action-icon-2">
                                <a class="mini-cart-icon" href="<?php echo e(url('/cart')); ?>">
                                    <img alt="Evara" src="<?php echo e(asset('front_end/assets/imgs/theme/icons/shopping-bag.png')); ?>">
                                    <span class="pro-count blue cart_count">
                                        <?php echo e($r ?? $storefrontCartCount ?? $i ?? '0'); ?>

                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-bottom header-bottom-bg-color sticky-bar">
        <div class="container" style="display:flex;justify-content:space-between;align-items:center">
            <div class="header-wrap header-space-between position-relative" >
                <div class="logo logo-width-1 d-block d-lg-none">
                    <a href="<?php echo e(('/')); ?>"><img src="<?php echo e(image_url($storefrontSettings->logo ?? null, 'medium')); ?>" alt="logo"></a>
                </div>
                <div class="header-nav d-none d-lg-flex"> 
    <div class="main-categori-wrap d-none d-lg-block" style="position: relative;"> 
        <a class="categori-button-active" href="javascript:void(0)"> 
            <span class="fi-rs-apps" style="font-size: 16px;"></span> PRODUCT CATEGORIES 
        </a> 
        <div class="categori-dropdown-wrap categori-dropdown-active-large" style="position: absolute; top: calc(100% + 10px); left: 0; width: 1300px; background: white; border-radius: 16px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15); padding: 20px; opacity: 0; visibility: hidden; transform: translateY(-10px); transition: all 0.3s ease; z-index: 1000; max-height: 700px; height: 600px; overflow-y: auto; display: none;"> 
            <ul class="custom_home_category" style="list-style: none; padding: 0; margin: 0; display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;"> 
                <?php $__currentLoopData = $storefrontCategoryTree; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                <li class="has-children" style="position: relative;"> 
                    <div style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 12px; padding: 16px; height: 100%; border: 2px solid transparent; transition: all 0.3s ease;"> 
                        <!-- Category Header --> 
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px; padding-bottom: 12px; border-bottom: 2px solid #dee2e6;"> 
                            <i class="evara-font-dress" style="font-size: 22px; color: #667eea;"></i> 
                            <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #2d3748; flex: 1;"><?php echo e($cat['cat_name']); ?></h3> 
                            <span style="background: #667eea; color: white; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 600;"><?php echo e($cat['product_count']); ?></span> 
                        </div> 
                        <?php if(count($cat['subcategories']) > 0): ?> 
                        <ul class="subcategory-list" style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px;"> 
                            <?php $__currentLoopData = $cat['subcategories']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $scat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                            <li class="subcategory-item" style="display: <?php echo e($index < 5 ? 'block' : 'none'); ?>;"> 
                                <a href="<?php echo e(url('/home-select-category/' . $scat['id'])); ?>" style="display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; background: white; border-radius: 8px; text-decoration: none; color: #4a5568; font-size: 13px; font-weight: 500; transition: all 0.3s ease; border: 1px solid #e2e8f0;"> 
                                    <span style="flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo e($scat['name']); ?></span> 
                                    <span style="background: #e9ecef; color: #667eea; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: 600; margin-left: 8px;"><?php echo e($scat['product_count']); ?></span> 
                                </a> 
                            </li> 
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
                            <?php if(count($cat['subcategories']) > 5): ?> 
                            <li class="view-all-btn"> 
                                <a href="javascript:void(0)" onclick="toggleViewAll(this)" style="display: flex; align-items: center; justify-content: center; padding: 8px 12px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; text-decoration: none; color: white; font-size: 12px; font-weight: 600; transition: all 0.3s ease; cursor: pointer;"> 
                                    <span class="view-all-text">View All (<?php echo e(count($cat['subcategories']) - 5); ?> more)</span> 
                                    <span class="view-less-text" style="display: none;">View Less</span> 
                                </a> 
                            </li> 
                            <?php endif; ?> 
                        </ul> 
                        <?php else: ?> 
                        <p style="margin: 0; color: #a0aec0; font-size: 12px; font-style: italic; text-align: center; padding: 12px 0;">No subcategories available</p> 
                        <?php endif; ?> 
                    </div> 
                </li> 
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> 
            </ul> 
        </div> 
    </div> 

    <style> 
        /* Initial hidden state - prevents flicker */
        .categori-dropdown-wrap {
            display: none !important;
        }
        
        /* Show dropdown when open */ 
        .categori-button-active.open + .categori-dropdown-wrap { 
            display: block !important;
            opacity: 1 !important; 
            visibility: visible !important; 
            transform: translateY(0) !important; 
        } 
        
        /* Category card hover */ 
        .has-children > div { 
            cursor: pointer; 
        } 
        
        .has-children > div:hover { 
            background: white !important; 
            border-color: #667eea !important; 
            transform: translateY(-4px); 
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.2); 
        } 
        
        /* Subcategory item hover */ 
        .has-children a:hover { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; 
            color: white !important; 
            transform: translateX(4px); 
            border-color: #667eea !important; 
        } 
        
        .has-children a:hover span:last-child { 
            background: white !important; 
            color: #667eea !important; 
        } 
        
        /* Custom scrollbar */ 
        .categori-dropdown-wrap::-webkit-scrollbar { 
            width: 8px; 
        } 
        
        .categori-dropdown-wrap::-webkit-scrollbar-track { 
            background: #f1f1f1; 
            border-radius: 10px; 
        } 
        
        .categori-dropdown-wrap::-webkit-scrollbar-thumb { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
            border-radius: 10px; 
        } 
        
        .categori-dropdown-wrap::-webkit-scrollbar-thumb:hover { 
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%); 
        } 
        
        /* Responsive grid */ 
        @media (max-width: 1200px) { 
            .custom_home_category { 
                grid-template-columns: repeat(2, 1fr) !important; 
            } 
            .categori-dropdown-wrap { 
                width: 600px !important; 
            } 
        } 
        
        @media (max-width: 768px) { 
            .custom_home_category { 
                grid-template-columns: 1fr !important; 
            } 
            .categori-dropdown-wrap { 
                width: 400px !important; 
            } 
        } 
    </style> 

    <script> 
        // Toggle View All/View Less functionality 
        function toggleViewAll(button) { 
            const subcategoryList = button.closest('.subcategory-list'); 
            const hiddenItems = subcategoryList.querySelectorAll('.subcategory-item[style*="display: none"]'); 
            const viewAllText = button.querySelector('.view-all-text'); 
            const viewLessText = button.querySelector('.view-less-text'); 
            
            if (hiddenItems.length > 0) { 
                // Show all items 
                subcategoryList.querySelectorAll('.subcategory-item').forEach(item => { 
                    item.style.display = 'block'; 
                }); 
                viewAllText.style.display = 'none'; 
                viewLessText.style.display = 'block'; 
            } else { 
                // Hide items after first 5 
                const allItems = subcategoryList.querySelectorAll('.subcategory-item'); 
                allItems.forEach((item, index) => { 
                    if (index >= 5) { 
                        item.style.display = 'none'; 
                    } 
                }); 
                viewAllText.style.display = 'block'; 
                viewLessText.style.display = 'none'; 
            } 
        } 
        
        document.addEventListener('DOMContentLoaded', function() { 
            // Desktop category toggle 
            var category_toggle_button = document.querySelector('.categori-button-active'); 
            if (category_toggle_button) { 
                category_toggle_button.onclick = function(e) { 
                    e.preventDefault(); 
                    if (category_toggle_button.classList.contains('open')) { 
                        category_toggle_button.classList.remove('open'); 
                    } else { 
                        category_toggle_button.classList.add('open'); 
                    } 
                }; 
                
                // Close dropdown when clicking outside 
                document.addEventListener('click', function(event) { 
                    if (!event.target.closest('.main-categori-wrap')) { 
                        category_toggle_button.classList.remove('open'); 
                    } 
                }); 
            } 
            
            // Mobile category toggle (categori-button-active-2) 
            var mobile_category_toggle = document.querySelector('.categori-button-active-2'); 
            if (mobile_category_toggle) { 
                mobile_category_toggle.onclick = function(e) { 
                    e.preventDefault(); 
                    var dropdown = this.nextElementSibling; 
                    if (dropdown.classList.contains('open')) { 
                        dropdown.classList.remove('open'); 
                        this.classList.remove('open'); 
                    } else { 
                        dropdown.classList.add('open'); 
                        this.classList.add('open'); 
                    } 
                }; 
            } 
        }); 
    </script>
</div>
                    <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block">
                        <nav>
                            <ul>
                                <?php $__currentLoopData = $storefrontMenuTree; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="">
                                    <a class="" href="<?php echo ($m->slug == '/partners') ? url('#') : url($m->slug); ?>"><?php echo e($m->menu); ?></a>
                                    <?php if($m->submenus->count() > 0): ?>

                                    <ul class="sub-menu">
                                        <?php $__currentLoopData = $m->submenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                                        <li><a href="<?php echo url($submenu->link); ?>">
                                                <?php echo e($submenu->submenu); ?>

                                            </a>
                                        </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>

                                    <?php endif; ?>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php if(Auth::user()): ?>
                                <li>
                                    <a href="<?php echo e(url('/contact')); ?>">CONTACT</a>
                                </li>
                                <li>
                                    <a href="<?php echo e(route('my-profile')); ?>">MY PROFILE</a>
                                    <ul class="sub-menu">
                                        <li> <a href="<?php echo e(route('my-order')); ?>"> MY ORDER</a></li>
                                        <li>
                                            <a class="" href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault();
                                                document.getElementById('logout-form').submit();">
                                               LOGOUT</a>
                                            <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                                                <?php echo csrf_field(); ?>
                                            </form>
                                        </li>
                                    </ul>

                                </li>

                                <?php else: ?>
                                <li>
                                    <a href="<?php echo e(url('/contact')); ?>">CONTACT</a>
                                </li>
                                <!--<li>-->
                                <!--    <a href="<?php echo e(url('/user-login')); ?>">LOGIN</a>-->
                                <!--</li>-->
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>

                </div>
                <p class="mobile-promotion">Happy <span class="text-brand">Mother's Day</span>. Big Sale Up to 40%</p>
                <div class="header-action-right d-block d-lg-none">
                    <div class="header-action-2">
                        <div class="header-action-icon-2">
                            <a href="<?php echo e(route('wishlist_page')); ?>">
                                <img class="svgInject" alt="Evara" src="<?php echo e(asset('front_end/assets/imgs/theme/icons/heart.png')); ?>">
                                <span class="wishlist_count wishlist_updatecount pro-count blue"><?php echo e($storefrontWishlistCount); ?></span>
                            </a>
                        </div>
                        <div class="header-action-icon-2">
                            <a class="mini-cart-icon" href="<?php echo e(url('/cart')); ?>">
                                <img alt="Evara" src="<?php echo e(asset('front_end/assets/imgs/theme/icons/shopping-bag.png')); ?>">
                                <span class="pro-count blue cart_count">
                                    <?php echo e($r ?? $storefrontCartCount ?? $i ?? '0'); ?>

                                </span>
                            </a>
                          
                        </div>
                        <div class="header-action-icon-2 d-block d-lg-none">
                            <div class="burger-icon burger-icon-white">
                                <span class="burger-icon-top"></span>
                                <span class="burger-icon-mid"></span>
                                <span class="burger-icon-bottom"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</header>
<?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/layouts/header.blade.php ENDPATH**/ ?>