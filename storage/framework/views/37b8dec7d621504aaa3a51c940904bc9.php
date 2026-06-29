<div class="mobile-header-active mobile-header-wrapper-style">
    <div class="mobile-header-wrapper-inner">
        <div class="mobile-header-top">
            <div class="mobile-header-logo">
                <a href="<?php echo e('/'); ?>"><img src="<?php echo e(image_url($storefrontSettings->logo ?? null, 'medium')); ?>" alt="logo"></a>
            </div>
            <div class="mobile-menu-close close-style-wrap close-style-position-inherit">
                <button class="close-style search-close">
                    <i class="icon-top"></i>
                    <i class="icon-bottom"></i>
                </button>
            </div>
        </div>
        <div class="mobile-header-content-area">
            <div class="mobile-search search-style-3 mobile-header-border">
                <form action="<?php echo e(route('serach_item_roduct')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="search" placeholder="Search for Products ">
                    <button type="submit"><i class="fi-rs-search"></i></button>
                </form>
            </div>
            <div class="mobile-menu-wrap mobile-header-border">
                <div class="main-categori-wrap mobile-header-border">
                    <a class="categori-button-active-2" href="javascript:void(0)">
                        <span class="fi-rs-apps"></span> PRODUCT CATEGORIES
                    </a>
                    <div class="categori-dropdown-wrap categori-dropdown-active-small">
                        <ul>
                            <?php $__currentLoopData = $storefrontCategoryTree; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="has-children mobile-category-item">
                                    <div class="mobile-category-header">
                                        <span class="category-name"><?php echo e($cat['cat_name']); ?></span>
                                        <span class="category-count">(<?php echo e($cat['product_count']); ?>)</span>
                                        <?php if(count($cat['subcategories']) > 0): ?>
                                        <button class="mobile-category-toggle" type="button">
                                            <i class="fi-rs-angle-small-down"></i>
                                        </button>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if(count($cat['subcategories']) > 0): ?>
                                    <ul class="mobile-subcategory-list">
                                        <?php $__currentLoopData = $cat['subcategories']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $scat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li>
                                                <a href="<?php echo e(url('/home-select-category/' . $scat['id'])); ?>">
                                                    <?php echo e($scat['name']); ?> <span class="sub-count">(<?php echo e($scat['product_count']); ?>)</span>
                                                </a>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
                <!-- mobile menu start -->
                <nav>
                    <ul class="mobile-menu">
                        <?php $__currentLoopData = $storefrontMenuTree; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="menu-item-has-children"><span class="menu-expand"></span>
                                    <a class="" href="<?php echo $m->slug == '/partners' ? url('#') : url($m->slug); ?>"><?php echo e($m->menu); ?></a>
                                    <?php if($m->submenus->count() > 0): ?>
                                        <ul class="dropdown">
                                            <?php $__currentLoopData = $m->submenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li><a href="<?php echo url($submenu->link); ?>"><?php echo e($submenu->submenu); ?></a></li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    <?php endif; ?>
                                </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php if(Auth::user()): ?>
                            <li class="menu-item-has-children"><span class="menu-expand"></span>
                              <a href="<?php echo e(url('/contact')); ?>">CONTACT</a>
                            </li>
                            <li class="menu-item-has-children"><span class="menu-expand"></span>
                                <a href="<?php echo e(route('my-profile')); ?>">My profile</a>
                                <ul class="dropdown">
                                    <li class="menu-item-has-children"><span class="menu-expand"></span>
                                        <a href="javascript:void(0)">My Order</a>
                                    </li>
                                    <li class="menu-item-has-children"><span class="menu-expand"></span>
                                        <a href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault();
                                        document.getElementById('logout-form').submit();">Logout</a>
                                        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                                            <?php echo csrf_field(); ?>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li class="menu-item-has-children"><span class="menu-expand"></span>
                                <a href="<?php echo e(url('/contact')); ?>">CONTACT</a>
                            </li>
                            <li class="menu-item-has-children"><span class="menu-expand"></span>
                                <a href="<?php echo e(url('/user-login')); ?>">Login</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <!-- mobile menu end -->
            </div>
            <div class="mobile-header-info-wrap mobile-header-border">
                <div class="single-mobile-header-info">
                    <a><strong>Phone: </strong> <?php echo e($storefrontQuickContact->phone ?? ''); ?> </a>
                </div>
            </div>
            <div class="mobile-social-icon social_icon_footer text-center">
                <a href="<?php echo e($storefrontQuickContact->facebook ?? '#'); ?>" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="<?php echo e($storefrontQuickContact->twitter ?? '#'); ?>" target="_blank"><i class="fa-brands fa-twitter"></i></a>
                <a href="<?php echo e($storefrontQuickContact->gmail ?? '#'); ?>" target="_blank"><i class="fa-solid fa-envelope"></i></a>
                <a href="<?php echo e($storefrontQuickContact->linkedin ?? '#'); ?>" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
                <a href="<?php echo e($storefrontQuickContact->taking_tota ?? '#'); ?>" target="_blank" class="takingtota">
                    <img src="<?php echo e(asset('front_end')); ?>/assets/imgs/theme/icons/takingtota.png" alt="">
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Mobile Category Styles */
.mobile-category-item {
    margin-bottom: 8px;
}

.mobile-category-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 15px;
    background: #f8f9fa;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    color: #2d3748;
    transition: all 0.3s ease;
    cursor: pointer;
}



.mobile-category-header .category-name {
    flex: 1;
}

.mobile-category-header .category-count {
    font-size: 12px;
    color: #667eea;
    margin-right: 8px;
    transition: color 0.3s ease;
}



.mobile-category-toggle {
    background: none;
    border: none;
    padding: 0;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    color: inherit;
}

.mobile-category-toggle i {
    font-size: 16px;
    transition: transform 0.3s ease;
}

.mobile-category-item.active .mobile-category-toggle i {
    transform: rotate(180deg);
}

.mobile-subcategory-list {
    display: none;
    list-style: none;
    padding: 8px 0 0 0;
    margin: 0;
}

.mobile-category-item.active .mobile-subcategory-list {
    display: block;
}

.mobile-subcategory-list li {
    margin-bottom: 4px;
}

.mobile-subcategory-list li a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 15px;
    background: white;
    border-radius: 6px;
    text-decoration: none;
    color: #4a5568;
    font-size: 13px;
    font-weight: 500;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
}



.mobile-subcategory-list .sub-count {
    font-size: 11px;
    background: #e9ecef;
    color: #667eea;
    padding: 2px 8px;
    border-radius: 10px;
    font-weight: 600;
}

.mobile-subcategory-list li a:hover .sub-count {
    background: white;
    color: #667eea;
}

/* Show/hide category dropdown */
.categori-dropdown-active-small {
    display: none !important;
    max-height: 500px;
    overflow-y: auto;
    padding: 10px;
}

.categori-dropdown-active-small.open {
    display: block !important;
}

/* Style for the category button */
.categori-button-active-2 {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 0px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
}


.categori-button-active-2.open {
    border-radius: 8px 8px 0 0;
}

/* Custom scrollbar for mobile */
.categori-dropdown-active-small::-webkit-scrollbar {
    width: 6px;
}

.categori-dropdown-active-small::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.categori-dropdown-active-small::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 10px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile category toggle (main dropdown) - PRODUCT CATEGORIES button
    var mobile_category_toggle = document.querySelector('.categori-button-active-2');
    
    if (mobile_category_toggle) {
        // Remove any 'open' class on page load to ensure it starts hidden
        mobile_category_toggle.classList.remove('open');
        var dropdown = mobile_category_toggle.nextElementSibling;
        if (dropdown) {
            dropdown.classList.remove('open');
        }
        
        mobile_category_toggle.onclick = function(e) {
            e.preventDefault();
            e.stopPropagation();
            var dropdown = this.nextElementSibling;
            
            console.log('Category button clicked'); // Debug log
            
            if (dropdown.classList.contains('open')) {
                dropdown.classList.remove('open');
                this.classList.remove('open');
                console.log('Closing dropdown'); // Debug log
            } else {
                dropdown.classList.add('open');
                this.classList.add('open');
                console.log('Opening dropdown'); // Debug log
            }
        };
    } else {
        console.log('categori-button-active-2 not found'); // Debug log
    }
    
    // Mobile subcategory toggles (nested categories) - using buttons now
    var categoryToggles = document.querySelectorAll('.mobile-category-toggle');
    
    categoryToggles.forEach(function(toggle) {
        toggle.onclick = function(e) {
            e.preventDefault();
            e.stopPropagation(); // Prevent event bubbling
            var parentLi = this.closest('.mobile-category-item');
            
            // Toggle current category
            parentLi.classList.toggle('active');
        };
    });
    
    // Also allow clicking on the header (but not when clicking the button)
    var categoryHeaders = document.querySelectorAll('.mobile-category-header');
    
    categoryHeaders.forEach(function(header) {
        header.onclick = function(e) {
            // Only toggle if not clicking the button
            if (!e.target.closest('.mobile-category-toggle')) {
                var parentLi = this.closest('.mobile-category-item');
                parentLi.classList.toggle('active');
            }
        };
    });
});
</script>
<?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/layouts/mobile.blade.php ENDPATH**/ ?>