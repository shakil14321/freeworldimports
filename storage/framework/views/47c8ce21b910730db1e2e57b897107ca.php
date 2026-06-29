<?php $__env->startSection('title', '| Product'); ?>

<?php
    $catalogState = isset($listingState) && is_array($listingState) ? $listingState : null;
    $supportsInfiniteScroll = $catalogState !== null;
    $catalogPriceRange = $storefrontPriceRange ?? [
        'min' => 0,
        'max' => 1000000,
    ];
    $catalogHeading = optional($selectedBrand ?? null)->brand
        ?? optional($selectedCategory ?? null)->name
        ?? (isset($selectedDiscount) ? $selectedDiscount . '% Discount Deals' : ((($catalogState['search'] ?? '') !== '') ? 'Search Results' : 'All Products'));
?>

<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <style>
        .catalog-shell {
            padding: 24px 0 0;
        }

        .catalog-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 28px;
        }

        .catalog-copy {
            flex: 1 1 320px;
            min-width: 0;
        }

        .catalog-overline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            color: #1b5aa4;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }

        .catalog-copy h1 {
            margin-bottom: 8px;
            font-size: clamp(30px, 3vw, 44px);
            line-height: 1.05;
        }

        .catalog-copy p {
            margin-bottom: 0;
            color: #556070;
        }

        .catalog-filter-panel {
            flex: 0 1 620px;
            width: 100%;
            max-width: 620px;
            padding: 18px 20px;
            border: 1px solid #e3e8ef;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 18px 45px rgba(17, 24, 39, 0.06);
        }

        .catalog-filter-heading {
            margin-bottom: 14px;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #1f2937;
        }

        #catalog-price-slider {
            margin: 0 4px 18px;
        }

        .catalog-filter-controls {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .catalog-price-field {
            flex: 1 1 130px;
            min-width: 120px;
        }

        .catalog-price-field label {
            display: block;
            margin-bottom: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #556070;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .catalog-price-field input {
            width: 100%;
            height: 44px;
            border: 1px solid #d5dce6;
            border-radius: 12px;
            padding: 0 14px;
        }

        .catalog-filter-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-left: auto;
        }

        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            align-items: stretch;
        }

        .catalog-product-item,
        .catalog-empty-state,
        .catalog-pagination {
            min-width: 0;
        }

        .catalog-product-item {
            display: flex;
        }

        .catalog-product-card {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100%;
            margin-bottom: 0;
        }

        .catalog-product-card .product-img-action-wrap {
            padding: 14px 14px 10px;
        }

        .catalog-product-media {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 230px;
            padding: 14px;
        }

        .catalog-product-image {
            width: 100%;
            height: 210px;
            padding: 0 !important;
            object-fit: contain;
        }

        .catalog-product-content {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 0 18px 18px;
        }

        .catalog-product-content h2 {
            min-height: 48px;
            margin-bottom: 0;
            font-size: 16px;
            line-height: 1.45;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .catalog-product-content .product-price {
            margin-top: auto;
        }

        .catalog-product-content .current_price {
            display: inline-flex;
            font-weight: 700;
        }

        .catalog-lot-price {
            margin: 4px 0 0;
            font-size: 11px;
            color: #6b7280;
        }

        .catalog-empty-state,
        .catalog-pagination {
            grid-column: 1 / -1;
        }

        .catalog-pagination {
            padding-top: 8px;
        }

        .catalog-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 24px 0 0;
        }

        .catalog-status-note {
            color: #556070;
            font-size: 14px;
        }

        .catalog-load-indicator,
        .catalog-end-note {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 48px;
            padding: 14px 18px;
            border: 1px solid #dce5f0;
            border-radius: 999px;
            background: #fff;
            color: #1b5aa4;
            font-weight: 600;
        }

        .catalog-load-indicator.is-visible,
        .catalog-end-note.is-visible {
            display: inline-flex;
        }

        .catalog-load-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: #1b5aa4;
            animation: catalogPulse 0.9s ease-in-out infinite alternate;
        }

        .catalog-sentinel {
            width: 100%;
            height: 1px;
        }

        .catalog-banner {
            margin-top: 28px;
        }

        .catalog-banner img {
            width: 100%;
            height: 120px;
            object-fit: cover;
        }

        @keyframes catalogPulse {
            from {
                opacity: 0.35;
                transform: scale(0.8);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @media (max-width: 1199px) {
            .catalog-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 18px;
            }
        }

        @media (max-width: 991px) {
            .catalog-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }

            .catalog-product-media {
                min-height: 220px;
                padding: 14px;
            }

            .catalog-product-image {
                height: 185px;
            }

            .catalog-footer {
                flex-direction: column;
                align-items: stretch;
            }
        }

        @media (max-width: 575px) {
            .catalog-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px;
            }

            .catalog-filter-panel {
                padding: 16px;
                border-radius: 16px;
            }

            .catalog-filter-actions {
                width: 100%;
                margin-left: 0;
            }

            .catalog-filter-actions .btn {
                flex: 1 1 auto;
            }

            .catalog-product-card .product-img-action-wrap {
                padding: 12px 12px 8px;
            }

            .catalog-product-media {
                min-height: 180px;
                padding: 10px;
            }

            .catalog-product-image {
                height: 150px;
            }

            .catalog-product-content {
                padding: 0 14px 14px;
            }
        }

        @media (max-width: 420px) {
            .catalog-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="<?php echo e(route('frontMain')); ?>">Main</a>
                    <span><?php echo e($catalogHeading); ?></span>
                </div>
            </div>
        </div>

        <section class="product-tabs pt-25 pb-20 wow fadeIn animated">
            <div class="container">
                <div class="catalog-shell">
                <?php if(Session::has('test')): ?>
                    <div class="alert alert-danger mb-4">
                        No Product Found. Please contact us via email: bizdev@freeworldimports.com and we will source the items on your behalf.
                    </div>
                    <?php
                        Session::forget('test');
                    ?>
                <?php endif; ?>

                <?php if(Session::has('category')): ?>
                    <div class="alert alert-danger mb-4">
                        Please check back later. We are constantly updating our catalog.
                    </div>
                    <?php
                        Session::forget('category');
                    ?>
                <?php endif; ?>

                <div class="catalog-toolbar">
                    <div class="catalog-copy">
                        <span class="catalog-overline">
                            <span class="fi-rs-apps"></span>
                            Marketplace Catalog
                        </span>
                        <h1><?php echo e($catalogHeading); ?></h1>
                        <p>
                            Product cards are now aligned with consistent spacing across the page.
                            <span id="catalogSummaryLoaded"><?php echo e($product->count()); ?></span> items loaded.
                        </p>
                    </div>

                    <?php if($supportsInfiniteScroll): ?>
                        <div class="catalog-filter-panel">
                            <div class="catalog-filter-heading">Price Range</div>
                            <div id="catalog-price-slider"></div>

                            <div class="catalog-filter-controls">
                                <div class="catalog-price-field">
                                    <label for="catalog-price-min">Min Price</label>
                                    <input type="number" id="catalog-price-min" min="0" step="0.01" value="<?php echo e($catalogState['price_min'] ?? $catalogPriceRange['min']); ?>">
                                </div>

                                <div class="catalog-price-field">
                                    <label for="catalog-price-max">Max Price</label>
                                    <input type="number" id="catalog-price-max" min="0" step="0.01" value="<?php echo e($catalogState['price_max'] ?? $catalogPriceRange['max']); ?>">
                                </div>

                                <div class="catalog-filter-actions">
                                    <button type="button" class="btn btn-primary" id="catalogApplyFilters">Apply</button>
                                    <button type="button" class="btn btn-outline-secondary" id="catalogResetFilters">Reset</button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="catalog-grid productlistPaginate" id="productlist">
                    <?php if($supportsInfiniteScroll): ?>
                        <?php echo $__env->make('front_end.pages.partials.product-grid-items', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php else: ?>
                        <?php echo $__env->make('front_end.pages.product_paginate', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php endif; ?>
                </div>

                <div class="catalog-footer">
                    <div class="catalog-status-note" id="catalogStatusNote">
                        <?php echo e($supportsInfiniteScroll ? 'Scroll to keep loading more products.' : 'Browse the available products below.'); ?>

                    </div>

                    <?php if($supportsInfiniteScroll): ?>
                        <div class="catalog-load-indicator" id="catalogLoadIndicator">
                            <span class="catalog-load-dot"></span>
                            Loading more products
                        </div>

                        <div class="catalog-end-note" id="catalogEndNote">
                            You have reached the end of this product list.
                        </div>
                    <?php endif; ?>
                </div>

                <?php if($supportsInfiniteScroll): ?>
                    <div class="catalog-sentinel" id="catalogSentinel" aria-hidden="true"></div>
                <?php endif; ?>
                </div>
            </div>
        </section>

        <div class="container">
            <div class="catalog-shell catalog-banner">
                <div class="addvertise">
                    <div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner">
                            <?php $__currentLoopData = $storefrontProductMainBanners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="carousel-item <?php echo e($key == 0 ? 'active' : ''); ?>">
                                    <a href="<?php echo e($data->add_url); ?>" target="<?php echo e($data->target); ?>">
                                        <img src="<?php echo e(image_url($data->addbanner_image, 'large')); ?>" alt="Storefront banner" loading="lazy">
                                    </a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php $__env->stopSection(); ?>

<?php if($supportsInfiniteScroll): ?>
    <?php $__env->startPush('js'); ?>
        <script>
            (function() {
                const root = document.getElementById('productlist');
                const sentinel = document.getElementById('catalogSentinel');

                if (!root || !sentinel) {
                    return;
                }

                const loadedCounter = document.getElementById('catalogSummaryLoaded');
                const statusNote = document.getElementById('catalogStatusNote');
                const loadIndicator = document.getElementById('catalogLoadIndicator');
                const endNote = document.getElementById('catalogEndNote');
                const minInput = document.getElementById('catalog-price-min');
                const maxInput = document.getElementById('catalog-price-max');
                const applyButton = document.getElementById('catalogApplyFilters');
                const resetButton = document.getElementById('catalogResetFilters');
                const initialMin = <?php echo e((float) $catalogPriceRange['min']); ?>;
                const initialMax = <?php echo e((float) $catalogPriceRange['max']); ?>;

                const state = <?php echo json_encode($catalogState, 15, 512) ?>;
                let nextCursor = <?php echo json_encode(optional($product->nextCursor())->encode(), 15, 512) ?>;
                let isLoading = false;
                let loadedCount = root.querySelectorAll('.catalog-product-item').length;
                let observer = null;

                const updateLoadedCount = () => {
                    loadedCounter.textContent = loadedCount.toLocaleString();
                };

                const setStatus = (message) => {
                    statusNote.textContent = message;
                };

                const toggleLoader = (visible) => {
                    loadIndicator.classList.toggle('is-visible', visible);
                };

                const toggleEndNote = (visible) => {
                    endNote.classList.toggle('is-visible', visible);
                };

                const currentMinValue = () => minInput.value === '' ? '' : Number(minInput.value);
                const currentMaxValue = () => maxInput.value === '' ? '' : Number(maxInput.value);

                const syncSlider = () => {
                    $('#catalog-price-slider').slider('values', [
                        Number(minInput.value || initialMin),
                        Number(maxInput.value || initialMax),
                    ]);
                };

                const buildRequestUrl = () => {
                    const params = new URLSearchParams({
                        json: '1',
                        context: state.context || 'all',
                        select: state.select || 1,
                    });

                    if (state.context_id) {
                        params.set('context_id', state.context_id);
                    }

                    if (state.search) {
                        params.set('search', state.search);
                    }

                    if (minInput.value !== '') {
                        params.set('price_min', minInput.value);
                    }

                    if (maxInput.value !== '') {
                        params.set('price_max', maxInput.value);
                    }

                    if (nextCursor) {
                        params.set('cursor', nextCursor);
                    }

                    return "<?php echo e(url('product/fetch_data')); ?>?" + params.toString();
                };

                const refreshObserver = () => {
                    if (observer) {
                        observer.disconnect();
                    }

                    if (!nextCursor) {
                        toggleEndNote(loadedCount > 0);
                        setStatus(loadedCount > 0 ? 'All matching products are loaded.' : 'No products matched this selection.');
                        return;
                    }

                    observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                fetchProducts();
                            }
                        });
                    }, {
                        rootMargin: '700px 0px 700px 0px',
                    });

                    observer.observe(sentinel);
                };

                const fetchProducts = async (replace = false) => {
                    if (isLoading) {
                        return;
                    }

                    if (!replace && !nextCursor) {
                        refreshObserver();
                        return;
                    }

                    isLoading = true;
                    toggleLoader(true);
                    toggleEndNote(false);
                    setStatus(replace ? 'Refreshing products...' : 'Loading more products...');

                    if (replace) {
                        nextCursor = null;
                    }

                    try {
                        const response = await fetch(buildRequestUrl(), {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });

                        if (!response.ok) {
                            throw new Error('Catalog request failed');
                        }

                        const payload = await response.json();

                        if (replace) {
                            root.innerHTML = payload.html;
                        } else {
                            root.insertAdjacentHTML('beforeend', payload.html);
                        }

                        nextCursor = payload.next_cursor;
                        loadedCount = root.querySelectorAll('.catalog-product-item').length;
                        updateLoadedCount();

                        setStatus(loadedCount > 0
                            ? 'Scroll to keep loading more products.'
                            : 'No products matched this selection.'
                        );
                    } catch (error) {
                        setStatus('We could not load more products. Please try again.');
                    } finally {
                        isLoading = false;
                        toggleLoader(false);
                        refreshObserver();
                    }
                };

                const applyFilters = () => {
                    const minValue = currentMinValue();
                    const maxValue = currentMaxValue();

                    if (minValue !== '' && maxValue !== '' && minValue > maxValue) {
                        minInput.value = maxValue;
                        maxInput.value = minValue;
                    }

                    syncSlider();
                    fetchProducts(true);
                };

                $(function() {
                    $('#catalog-price-slider').slider({
                        range: true,
                        min: initialMin,
                        max: initialMax,
                        values: [
                            Number(minInput.value || initialMin),
                            Number(maxInput.value || initialMax),
                        ],
                        slide: function(event, ui) {
                            minInput.value = ui.values[0];
                            maxInput.value = ui.values[1];
                        },
                        stop: function(event, ui) {
                            minInput.value = ui.values[0];
                            maxInput.value = ui.values[1];
                            applyFilters();
                        }
                    });

                    applyButton.addEventListener('click', applyFilters);

                    resetButton.addEventListener('click', function() {
                        minInput.value = initialMin;
                        maxInput.value = initialMax;
                        syncSlider();
                        fetchProducts(true);
                    });

                    [minInput, maxInput].forEach((input) => {
                        input.addEventListener('keydown', function(event) {
                            if (event.key === 'Enter') {
                                applyFilters();
                            }
                        });
                    });

                    updateLoadedCount();
                    refreshObserver();
                });
            })();
        </script>
    <?php $__env->stopPush(); ?>
<?php endif; ?>

<?php echo $__env->make('front_end.layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /www/wwwroot/freeworldimports.com/resources/views/front_end/pages/product.blade.php ENDPATH**/ ?>