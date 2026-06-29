<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OurFeature extends Model
{
    public function getRouteKeyName()
    {
        return 'feature_slug';
    }
}
