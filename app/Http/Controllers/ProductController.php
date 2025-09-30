<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function viewProduct()
    {
        $product = Product::query()
                ->orderBy('id', 'ASC')
                ->paginate(5);
        return view('pages.viewProduct', ['products' => $product]);
    }
    public function showForm()
    {
        return view('pages.addProduct');
    }
    public function addProduct(Request $request)
    {
        $product = $request->validate([
            'name'  => 'required|string',
            'price' => 'required|numeric',
        ]); 
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = $file->getClientOriginalName();
            $file->move('upload', $fileName);
            $data['image'] = 'upload/' . $fileName;
        } else {
            $data['image'] = $request->old_image;
        }
        $btn = $request->btn;
        if ($btn == "Add Product") {
            $insert = Product::create($product);
            if($insert) {
                return redirect('/show-form-product')->with('success', 'Add Product Success');
            } else {
                return redirect('/show-form-product')->with('error', 'Something when wrong!');
            }
        } else {
            $id = $request->id;
            $update = Product::query()->where('id', $id)->update($product);
            if ($update) {
                return redirect('/view-product');
            }
        }
    }
    public function deleteProduct($id)
    {
        $delete = Product::query()->where('id', $id)->delete();
        if ($delete) {
            return redirect('/view-product');
        }
    }
    public function showFormEdit(Product $product)
    {
        return view('pages.addProduct', compact('product'));
    }
}
