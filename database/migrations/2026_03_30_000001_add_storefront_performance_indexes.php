<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->addIndexIfMissing('products', 'products_slug_index', ['slug']);
        $this->addIndexIfMissing('products', 'products_cat_id_index', ['cat_id']);
        $this->addIndexIfMissing('products', 'products_sub_cat_id_index', ['sub_cat_id']);
        $this->addIndexIfMissing('products', 'products_brand_index', ['brand']);
        $this->addIndexIfMissing('products', 'products_status_index', ['status']);
        $this->addIndexIfMissing('products', 'products_created_at_index', ['created_at']);
        $this->addIndexIfMissing('products', 'products_cat_status_created_at_index', ['cat_id', 'status', 'created_at']);
        $this->addIndexIfMissing('products', 'products_sub_cat_status_created_at_index', ['sub_cat_id', 'status', 'created_at']);

        $this->addIndexIfMissing('orders', 'orders_user_id_index', ['user_id']);
        $this->addIndexIfMissing('orders', 'orders_status_index', ['status']);
        $this->addIndexIfMissing('orders', 'orders_user_id_status_index', ['user_id', 'status']);

        $this->addIndexIfMissing('users', 'users_email_index', ['email']);

        $this->addIndexIfMissing('reviews', 'reviews_product_id_created_at_index', ['product_id', 'created_at']);
        $this->addIndexIfMissing('wish_lists', 'wish_lists_user_id_product_id_index', ['user_id', 'product_id']);
        $this->addIndexIfMissing('carts', 'carts_session_id_index', ['session_id']);
        $this->addIndexIfMissing('blogs', 'blogs_status_marketplace_news_created_at_index', ['status', 'marketplace_news', 'created_at']);
        $this->addIndexIfMissing('blogs', 'blogs_type_status_created_at_index', ['type', 'status', 'created_at']);
        $this->addIndexIfMissing('front_page_product', 'front_page_product_product_id_index', ['product_id']);
        $this->addIndexIfMissing('slider_products', 'slider_products_slider_position_pro_id_index', ['slider_position', 'pro_id']);
        $this->addIndexIfMissing('hotsale_offer_products', 'hotsale_offer_products_pro_id_index', ['pro_id']);
        $this->addIndexIfMissing('counting_offers', 'counting_offers_product_id_start_end_index', ['product_id', 'start', 'end']);
        $this->addIndexIfMissing('auction_product_bids', 'auction_product_bids_product_id_created_at_index', ['product_id', 'created_at']);
    }

    public function down(): void
    {
        $this->dropIndexIfExists('products', 'products_slug_index');
        $this->dropIndexIfExists('products', 'products_cat_id_index');
        $this->dropIndexIfExists('products', 'products_sub_cat_id_index');
        $this->dropIndexIfExists('products', 'products_brand_index');
        $this->dropIndexIfExists('products', 'products_status_index');
        $this->dropIndexIfExists('products', 'products_created_at_index');
        $this->dropIndexIfExists('products', 'products_cat_status_created_at_index');
        $this->dropIndexIfExists('products', 'products_sub_cat_status_created_at_index');

        $this->dropIndexIfExists('orders', 'orders_user_id_index');
        $this->dropIndexIfExists('orders', 'orders_status_index');
        $this->dropIndexIfExists('orders', 'orders_user_id_status_index');

        $this->dropIndexIfExists('users', 'users_email_index');

        $this->dropIndexIfExists('reviews', 'reviews_product_id_created_at_index');
        $this->dropIndexIfExists('wish_lists', 'wish_lists_user_id_product_id_index');
        $this->dropIndexIfExists('carts', 'carts_session_id_index');
        $this->dropIndexIfExists('blogs', 'blogs_status_marketplace_news_created_at_index');
        $this->dropIndexIfExists('blogs', 'blogs_type_status_created_at_index');
        $this->dropIndexIfExists('front_page_product', 'front_page_product_product_id_index');
        $this->dropIndexIfExists('slider_products', 'slider_products_slider_position_pro_id_index');
        $this->dropIndexIfExists('hotsale_offer_products', 'hotsale_offer_products_pro_id_index');
        $this->dropIndexIfExists('counting_offers', 'counting_offers_product_id_start_end_index');
        $this->dropIndexIfExists('auction_product_bids', 'auction_product_bids_product_id_created_at_index');
    }

    private function addIndexIfMissing(string $table, string $indexName, array $columns): void
    {
        if (! Schema::hasTable($table) || $this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns, $indexName) {
            $blueprint->index($columns, $indexName);
        });
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if (! Schema::hasTable($table) || ! $this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($indexName) {
            $blueprint->dropIndex($indexName);
        });
    }

    private function indexExists(string $table, string $indexName): bool
    {
        return DB::table('information_schema.statistics')
            ->where('table_schema', DB::getDatabaseName())
            ->where('table_name', $table)
            ->where('index_name', $indexName)
            ->exists();
    }
};
