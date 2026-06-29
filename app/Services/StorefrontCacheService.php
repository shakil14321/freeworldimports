<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use stdClass;

class StorefrontCacheService
{
    public const TTL = 3600;
    private const HOT_SALE_LIMIT = 16;
    private const FEATURED_BRAND_LIMIT = 18;

    public function settings(): ?object
    {
        return $this->rememberRecord('settings', function () {
            return DB::table('settings')
                ->select(['id', 'logo', 'favicon'])
                ->first();
        });
    }

    public function metaTag(): ?object
    {
        return $this->rememberRecord('meta-tag', function () {
            return DB::table('meta_tags')
                ->select(['id', 'description', 'author', 'keywords'])
                ->where('id', 1)
                ->first();
        });
    }

    public function quickContact(): ?object
    {
        return $this->rememberRecord('quick-contact', function () {
            return DB::table('quick_contacts')->first();
        });
    }

    public function menuTree(): Collection
    {
        $menus = $this->rememberRecords('menus', function () {
            return DB::table('menus')
                ->select(['id', 'menu', 'slug', 'status'])
                ->where('status', 1)
                ->orderBy('id')
                ->get();
        });

        $submenus = $this->rememberRecords('submenus', function () {
            return DB::table('submenus')
                ->select(['id', 'menu_id', 'submenu', 'link'])
                ->orderBy('id')
                ->get();
        })->groupBy('menu_id');

        return $menus->map(function (object $menu) use ($submenus) {
            $menu->submenus = ($submenus->get($menu->id) ?? collect())->values();

            return $menu;
        });
    }

    public function categoryTree(): array
    {
        return Cache::remember('storefront:category-tree', self::TTL, function () {
            $categories = DB::table('product_categories')
                ->select(['id', 'cat_name'])
                ->where('status', 1)
                ->orderBy('cat_name')
                ->get()
                ->map(function (object $category) {
                    return [
                        'id' => (int) $category->id,
                        'cat_name' => $category->cat_name,
                        'product_count' => 0,
                        'subcategories' => [],
                    ];
                })
                ->keyBy('id')
                ->all();

            $subCategoryCounts = DB::table('products')
                ->select('cat_id', 'sub_cat_id', DB::raw('COUNT(*) as product_count'))
                ->where('status', 1)
                ->groupBy('cat_id', 'sub_cat_id')
                ->get();

            $subCategories = DB::table('subcategories')
                ->select(['id', 'name'])
                ->whereIn('id', $subCategoryCounts->pluck('sub_cat_id')->filter()->unique()->all())
                ->get()
                ->keyBy('id');

            foreach ($subCategoryCounts as $row) {
                $categoryId = (int) $row->cat_id;

                if (! array_key_exists($categoryId, $categories)) {
                    continue;
                }

                $categories[$categoryId]['product_count'] += (int) $row->product_count;

                $subCategory = $subCategories->get($row->sub_cat_id);

                if (! $subCategory) {
                    continue;
                }

                $categories[$categoryId]['subcategories'][] = [
                    'id' => (int) $subCategory->id,
                    'name' => $subCategory->name,
                    'product_count' => (int) $row->product_count,
                ];
            }

            return collect($categories)
                ->map(function (array $category) {
                    usort($category['subcategories'], function (array $left, array $right) {
                        return strcmp($left['name'], $right['name']);
                    });

                    return $category;
                })
                ->values()
                ->all();
        });
    }

    public function categoryOptions(): Collection
    {
        return collect($this->categoryTree())->map(function (array $category) {
            return (object) [
                'id' => $category['id'],
                'cat_name' => $category['cat_name'],
            ];
        });
    }

    public function footerFeeds(): Collection
    {
        return $this->rememberRecords('footer-feeds', function () {
            return DB::table('news_feeds')
                ->select(['id', 'title', 'link'])
                ->where('status', 1)
                ->latest('id')
                ->limit(6)
                ->get();
        });
    }

    public function footerPartners(): Collection
    {
        return $this->rememberRecords('footer-partners', function () {
            return DB::table('partners')
                ->select(['id', 'title', 'description', 'image'])
                ->where('status', 1)
                ->latest('id')
                ->limit(4)
                ->get();
        });
    }

    public function sideProductBanners(): Collection
    {
        return $this->rememberRecords('product-side-banners', function () {
            return DB::table('add_banners')
                ->select(['id', 'add_url', 'addbanner_image', 'target'])
                ->where('status', 1)
                ->where('size', 'side')
                ->where('type', 'products')
                ->latest('id')
                ->limit(8)
                ->get();
        });
    }

    public function productMainBanners(): Collection
    {
        return $this->rememberRecords('product-main-banners', function () {
            return DB::table('add_banners')
                ->select(['id', 'add_url', 'addbanner_image', 'target'])
                ->where('status', 1)
                ->where('size', 'main')
                ->where('type', 'products')
                ->latest('id')
                ->get();
        });
    }

    public function productDetailBanners(): Collection
    {
        return $this->rememberRecords('product-detail-banners', function () {
            return DB::table('add_banners')
                ->select(['id', 'add_url', 'addbanner_image', 'target'])
                ->where('status', 1)
                ->where('type', 'product_details')
                ->latest('id')
                ->get();
        });
    }

    public function productPriceRange(): array
    {
        return Cache::remember('storefront:product-price-range', self::TTL, function () {
            $priceRange = DB::table('products')
                ->where('status', 1)
                ->selectRaw('MIN(CAST(NULLIF(price, "") AS DECIMAL(15,2))) as min_price')
                ->selectRaw('MAX(CAST(NULLIF(price, "") AS DECIMAL(15,2))) as max_price')
                ->first();

            return [
                'min' => (float) ($priceRange->min_price ?? 0),
                'max' => (float) ($priceRange->max_price ?? 0),
            ];
        });
    }

    public function homepageSliders(): Collection
    {
        return $this->rememberRecords('homepage-sliders', function () {
            return DB::table('sliders')
                ->select(['id', 'title', 'subtitle', 'meta_titile', 'image', 'link'])
                ->where('status', 1)
                ->latest('id')
                ->limit(6)
                ->get();
        });
    }

    public function homepageCategories(): Collection
    {
        return $this->rememberRecords('homepage-categories', function () {
            return DB::table('home_product_categories')
                ->join('product_categories', 'home_product_categories.cat_id', '=', 'product_categories.id')
                ->select([
                    'home_product_categories.id',
                    'home_product_categories.cat_id',
                    'product_categories.cat_name',
                    'product_categories.category_image',
                ])
                ->where('home_product_categories.cat_status', 1)
                ->whereNotNull('product_categories.category_image')
                ->orderBy('home_product_categories.id')
                ->get();
        });
    }

    public function newArrivalProducts(): Collection
    {
        return $this->rememberRecords('homepage-new-arrivals', function () {
            return DB::table('slider_products')
                ->join('products', 'slider_products.pro_id', '=', 'products.id')
                ->select([
                    'products.id',
                    'products.slug',
                    'products.p_name',
                    'products.price',
                    'products.bundle_price',
                    'products.status',
                    'products.image',
                ])
                ->where('slider_products.slider_position', 1)
                ->where('products.status', 1)
                ->inRandomOrder()
                ->limit(10)
                ->get();
        });
    }

    public function featureCards(): Collection
    {
        return $this->rememberRecords('homepage-features', function () {
            return DB::table('our_features')
                ->select(['id', 'feature_title', 'feature_url', 'feature_image'])
                ->where('status', 1)
                ->latest('id')
                ->get();
        });
    }

    public function featuredProducts(): Collection
    {
        return $this->rememberRecords('homepage-featured-products', function () {
            return DB::table('front_page_product')
                ->join('products', 'front_page_product.product_id', '=', 'products.id')
                ->leftJoin('brands', 'products.brand', '=', 'brands.id')
                ->select([
                    'products.id',
                    'products.slug',
                    'products.p_name',
                    'products.price',
                    'products.bundle_price',
                    'products.status',
                    'products.image',
                    'brands.brand as brand_name',
                ])
                ->where('products.status', 1)
                ->inRandomOrder()
                ->limit(8)
                ->get();
        });
    }

    public function activeCountingOffer(): ?object
    {
        return $this->rememberRecord('homepage-counting-offer', function () {
            $currentTime = now();

            $offer = DB::table('counting_offers')
                ->join('products', 'counting_offers.product_id', '=', 'products.id')
                ->select([
                    'counting_offers.id',
                    'counting_offers.product_id',
                    'counting_offers.offer_title',
                    'counting_offers.offer_sub_title',
                    'counting_offers.start',
                    'counting_offers.end',
                    'products.slug',
                    'products.p_name',
                    'products.price as unit_price',
                    'products.min_quientity',
                    'products.image',
                ])
                ->where('counting_offers.start', '<=', $currentTime)
                ->where('counting_offers.end', '>=', $currentTime)
                ->orderByDesc('counting_offers.id')
                ->first();

            if (! $offer) {
                return null;
            }

            $lastBid = DB::table('auction_product_bids')
                ->where('product_id', $offer->product_id)
                ->latest('id')
                ->first();

            $offer->last_bid_price = $lastBid->bid_price ?? ((float) $offer->unit_price * (int) $offer->min_quientity);

            return $offer;
        });
    }

    public function hotSaleProducts(): Collection
    {
        return $this->rememberRecords('homepage-hot-sale-products', function () {
            return DB::table('hotsale_offer_products')
                ->join('products', 'hotsale_offer_products.pro_id', '=', 'products.id')
                ->leftJoin('brands', 'products.brand', '=', 'brands.id')
                ->select([
                    'products.id',
                    'products.slug',
                    'products.p_name',
                    'products.price',
                    'products.bundle_price',
                    'products.status',
                    'products.image',
                    'brands.brand as brand_name',
                ])
                ->where('products.status', 1)
                ->inRandomOrder()
                ->limit(self::HOT_SALE_LIMIT)
                ->get();
        });
    }

    public function featuredSuppliers(): Collection
    {
        return $this->rememberRecords('homepage-featured-suppliers', function () {
            return DB::table('users')
                ->select(['id', 'first_name', 'supplier_logo'])
                ->where('supplier_status', 1)
                ->whereNotNull('supplier_logo')
                ->where('supplier_logo', '!=', '')
                ->latest('id')
                ->get();
        });
    }

    public function featuredBrands(): Collection
    {
        return $this->rememberRecords('homepage-featured-brands', function () {
            return DB::table('brands')
                ->select(['id', 'brand', 'brand_image'])
                ->whereNotNull('brand_image')
                ->where('brand_image', '!=', '')
                ->latest('id')
                ->limit(self::FEATURED_BRAND_LIMIT)
                ->get();
        });
    }

    public function homepageSpecialDealsBanner(): ?object
    {
        return $this->rememberRecord('homepage-special-deals-banner', function () {
            return DB::table('add_banners')
                ->select(['id', 'add_url', 'addbanner_image'])
                ->where('status', 1)
                ->where('type', 'home')
                ->where('size', 'side')
                ->latest('id')
                ->first();
        });
    }

    public function homepageBlogBanner(): ?object
    {
        return $this->rememberRecord('homepage-blog-banner', function () {
            return DB::table('add_banners')
                ->select(['id', 'add_url', 'addbanner_image'])
                ->where('status', 1)
                ->where('type', 'home')
                ->where('size', 'h_blog')
                ->latest('id')
                ->first();
        });
    }

    public function homepageBlogs(): Collection
    {
        return $this->rememberRecords('homepage-blogs', function () {
            return DB::table('blogs')
                ->select(['id', 'slug', 'image', 'title'])
                ->where('status', 1)
                ->where('marketplace_news', 1)
                ->latest('created_at')
                ->limit(4)
                ->get();
        });
    }

    public function cartCount(): int
    {
        $sessionId = Session::get('session_id');

        if (! $sessionId) {
            return 0;
        }

        return DB::table('carts')
            ->where('session_id', $sessionId)
            ->count();
    }

    public function wishlistCount(): int
    {
        if (! Auth::check()) {
            return 0;
        }

        return DB::table('wish_lists')
            ->where('user_id', Auth::id())
            ->count();
    }

    private function rememberRecord(string $key, callable $callback): ?object
    {
        $payload = Cache::remember("storefront:{$key}", self::TTL, function () use ($callback) {
            $record = $callback();

            return $record ? $this->normalize($record) : null;
        });

        if (! is_array($payload)) {
            return null;
        }

        return $this->hydrateObject($payload);
    }

    private function rememberRecords(string $key, callable $callback): Collection
    {
        $payload = Cache::remember("storefront:{$key}", self::TTL, function () use ($callback) {
            return collect($callback())
                ->map(function ($record) {
                    return $this->normalize($record);
                })
                ->values()
                ->all();
        });

        return collect($payload)->map(function (array $record) {
            return $this->hydrateObject($record);
        });
    }

    private function normalize($value): array
    {
        return json_decode(json_encode($value, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);
    }

    private function hydrateObject(array $payload): object
    {
        $object = new stdClass();

        foreach ($payload as $key => $value) {
            if (is_array($value)) {
                $object->{$key} = array_is_list($value)
                    ? collect($value)->map(function ($item) {
                        return is_array($item) ? $this->hydrateObject($item) : $item;
                    })
                    : $this->hydrateObject($value);

                continue;
            }

            $object->{$key} = $value;
        }

        return $object;
    }
}
