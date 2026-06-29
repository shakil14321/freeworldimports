<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EcomarceFunctioalityController extends Controller
{
    public function brand()
    {
        return view('admin.pages.brand.index');
    }
}
