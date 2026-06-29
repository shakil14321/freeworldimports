<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FeaturedSupplierProductsController extends Controller
{
    //
    public function index()
    {
        $suppliers = DB::table('users')->where('group_id', '=', '4')->get();

        $products = DB::table('products')
            // ->join('users', 'products.user_id', '=', 'users.id')
            // ->join('brands', 'products.brand', 'brands.id')
            ->get();

        return view('admin.pages.featured_supplier_product.index', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        // return $request->all();

        $suppliers = $request->supplier_id;
        $check = $request->checkbox;
        $checkd = json_encode($check);

        DB::table('fetured_supplier_product')->insert([
            'supplier_id' => $suppliers,
            'fs_product' => $checkd,
            'creator' => Auth::user()->id,
        ]);
        DB::table('users')->where('id', $suppliers)->update([
            'supplier_status' => 1,
        ]);

        return redirect()->route('featured-supplier-products');
    }
    //    Edit Featured Supplier Product
    public function edit($id)
    {

        $feature_supplier = DB::table('fetured_supplier_product')
            ->where('id', '=', $id)
            ->first();
        $supplier = DB::table('users')->where('id', '=', $feature_supplier->supplier_id)->first();
        $products = DB::table('products')
            // ->join('users', 'products.user_id', '=', 'users.id')
            // ->join('brands', 'products.brand', 'brands.id')
            ->get();
        if ($feature_supplier->fs_product != "null") {
            $check_product = json_decode($feature_supplier->fs_product);
        } else {
            $check_product = [];
        }

        return view('admin.pages.featured_supplier_product.edit', compact('feature_supplier', 'supplier', 'products', 'check_product'));
    }

    // Update Featured Supplier Product
    public function update(Request $request, $id)
    {
        $supplier = $request->supplier_id;
        $check = $request->checkbox;
        if ($check) {
            $supplier_product = array_unique($check);
            $checkd = json_encode($supplier_product);
        } else {
            $checkd = [];
        }
        $checkd = json_encode($check);
        DB::table('fetured_supplier_product')->where('id', $id)->update([
            'supplier_id' => $supplier,
            'fs_product' => $checkd,
            'creator' => Auth::user()->id,
        ]);
        DB::table('users')->where('id', $supplier)->update([
            'supplier_status' => 1,
        ]);
        return redirect()->back()->with('success', 'Featured Supplier Product Updated Successfully');
    }

    // Delete Featured Supplier Product
    public function delete($id)
    {
        DB::table('fetured_supplier_product')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Featured Supplier Product Deleted Successfully');
    }
}
