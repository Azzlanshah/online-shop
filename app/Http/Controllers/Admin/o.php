<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Pillar;
use App\Models\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        // return Product::all();
        return view('admin.products.index', [
            'products' => Product::all()
        ]);
    }

    public function create()
    {
        // return Product::all();
        $products =  Product::all();
        $pillars =  Pillar::all();
        return view('admin.products.tambah-product', compact('products', 'pillars'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required',
            'stock' => 'required',
            'pillars' => 'required|min:1',
            'pillars.*' => 'exists:pillars,id',
            'image' => 'required|image|mimes:jpg,bmp,png|file|max:2048',
        ]);

        $slug = Str::slug($request['name']);

        // Mengambil extension seperti jpg, bmp, atau png
        $extension = $request->file('image_path')->getClientOriginalExtension();
        // Membuat ulang nama untuk produk yang dikirim
        // dengan format => [slug].[extensions], contohnya => product-a.jpg
        $filename  = $slug . '.' . $extension;
        // Setelah mengirim gambar produk, 
        // Cloudinary mengembalikkan image_path tipe string seperti => 'product-a.jpg'
        $image_path = $request->file('image')->storeAs('products', $filename, 'cloudinary');

        $prod = DB::transaction(function () use ($validatedData, $slug, $image_path) {
            $product = Product::create([
                'name' => $validatedData['name'],
                'slug' => $slug,
                'description' => $validatedData['description'],
                'price' => $validatedData['price'],
                'stock' => $validatedData['stock'],
                'image_path' => $image_path,
                'is_active' => 1,
                'is_trending' => 0,
                'is_best_seller' => 0,
                'is_featured' => 0,
            ]);

            $product->pillars()->sync($validatedData['pillars']);

            return $product;
        });

        // return $product;
        return redirect()->route('admin.products.index')
            ->with('successProductCreate', "Produk '{$prod->name}' berhasil ditambahkan.");
    }
}
