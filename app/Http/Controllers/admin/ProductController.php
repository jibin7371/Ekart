<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductSaveRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function list()
    {
        $products = Product::latest()->paginate(5);
        return view('admin.products.list', compact('products'));
    }

    public function productCreate()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function productStore(ProductSaveRequest $request){
        $input = $request->validated();
        if($request->hasFile('image')){
            $extension = $request->image->extension();
            $filename = Str::random(6).'_'.time().'_product.'.$extension;
            $request->image->storeAs('images', $filename);
            $input['image'] = $filename;
        }
        Product::create($input);
        return redirect()->route('admin.list')->with('message', 'Product saved successfully');
    }

    public function productDelete($id){  
       $product = Product::find(decrypt($id));
       if(!empty($product)){
        Storage::delete('images/'.$product->image);
       }
       $product->delete();
        return redirect()->route('admin.list')->with('message', 'Product deleted successfully');
    }

    public function productEdit($id){
        $product = Product::find(decrypt($id));
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function productUpdate(ProductSaveRequest $request){
        $input = $request->validated();
        $product = Product::find(decrypt($request->product_id));
        if($request->hasFile('image')){
            Storage::delete('images/'.$product->image); // delete existing one before add new one
            $extension = $request->image->extension();
            $filename = Str::random(6).'_'.time().'_product.'.$extension;
            $request->image->storeAs('images', $filename);
            $input['image'] = $filename;
        }
        $product->update($input);
        return redirect()->route('admin.list')->with('message', 'Product updated successfully');
    }
}
