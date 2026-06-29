<?php

namespace App;

use App\Services\StorefrontCacheInvalidator;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    protected $fillable = [
        'status',
    ];

    protected static function booted(): void
    {
        $clearCatalog = static function (): void {
            app(StorefrontCacheInvalidator::class)->clearCatalog();
        };

        static::saved($clearCatalog);
        static::deleted($clearCatalog);
    }

    public function getBidPriceYourBidAttribute()
    {
        $start_time =  DB::table('bid_resets')->latest()->first()->reset_at;
        $start_time = Carbon::parse($start_time)->subdays(1);
        $end_time = Carbon::parse(DB::table('bid_resets')->latest()->first()->reset_at);
        if(DB::table('all_bids')->where('product_id',$this->id)->whereBetween('created_at',[$start_time,$end_time])->orderBy('id',"DESC")->exists()){
            $bidPrice = DB::table('all_bids')
            ->where('product_id',$this->id)
            ->whereBetween('created_at',[$start_time,$end_time])
            ->orderBy('id',"DESC")
            ->first();
        // dd($all_bids);
        }else{
            $bidPrice = new AllBid();
        }

        // $bidPrice = DB::table('all_bids')->where('product_id',$this->id)->orderBy("id",'DESC')->first();

        if(isset($bidPrice->your_bid))
            return number_format(($bidPrice->your_bid != null ? $bidPrice->your_bid : 0),2);
        else
            return 0;
    }

    public function getRelatedImageAttribute()
    {
        return json_decode($this->image);
    }

    public function getNumberPriceAttribute()
    {
        return number_format($this->price,2);
    }

    public function getImageListAttribute(): array
    {
        $images = json_decode((string) $this->image, true);

        return is_array($images) ? $images : [];
    }

    public function getPrimaryImageAttribute(): ?string
    {
        return $this->image_list[0] ?? null;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'cat_id');
    }

    public function brandRelation(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand');
    }

    public function unitRelation(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit');
    }

    public function Brand(): BelongsTo
    {
        return $this->brandRelation();
    }

    public function Unit(): BelongsTo
    {
        return $this->unitRelation();
    }

//     public function children()
// {
//     return $this->hasMany('App\Brand', 'id', 'brand');
// }
}
