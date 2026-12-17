<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Pillar;
use App\Models\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\DB;
// use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.products.index', [
            'products' => Product::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $products =  Product::all();
        $pillars =  Pillar::all();
        return view('admin.products.create', compact('products', 'pillars'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'pillars' => 'required|array|min:1',
            'pillars.*' => 'exists:pillars,id',
            'image_path' => 'required|image|mimes:jpg,bmp,png|file|max:2048',
        ]);

        $slug = Str::slug($request['name']);

        // $extension => Mengambil extension seperti jpg, bmp, atau png
        // $filename => Membuat ulang nama untuk produk yang dikirim dengan format => [slug].[extensions], contohnya => product-a.jpg
        $extension = $request->file('image_path')->getClientOriginalExtension();
        $filename  = $slug . '.' . $extension;
        // Mengirim data gambar produk (yang berada di dalam variable image_path) ke = cloudinary, dengan folder di cloudinary = products, dan file gambarnya bernama = $filename; setelah itu
        // Cloudinary mengembalikkan variable image_path tipe string seperti => 'product-a.jpg'
        $image_path = $request->file('image_path')->storeAs('products', $filename, 'cloudinary');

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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // $product = Product::where('id', $id);
        $product = Product::findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $pillars =  Pillar::all();

        // dd($product->pillars->pluck('id'));

        return view('admin.products.edit', compact('product', 'pillars'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'pillars' => 'required|array|min:1',
            'pillars.*' => 'exists:pillars,id',
            'image_path' => 'nullable|image|mimes:jpg,bmp,png|file|max:2048',
        ]);

        $slug = Str::slug($request['name']);

        if ($request->hasFile('image_path')) {
            // $extension => Mengambil extension seperti jpg, bmp, atau png
            // $filename => Membuat ulang nama untuk produk yang dikirim dengan format => [slug].[extensions], contohnya => product-a.jpg
            $extension = $request->file('image_path')->getClientOriginalExtension();
            $filename  = $slug . '.' . $extension;
            // Mengirim data gambar produk (yang berada di dalam variable image_path) ke = cloudinary, dengan folder di cloudinary = products, dan file gambarnya bernama = $filename; setelah itu
            // Cloudinary mengembalikkan variable image_path tipe string seperti => 'product-a.jpg'
            $image_path = $request->file('image_path')->storeAs('products', $filename, 'cloudinary');
        } else {
            $oldPath = $product->image_path;

            // Hanya proses rename jika file lama memang ada di Cloudinary
            if (Str::startsWith($oldPath, 'products/') && Storage::disk('cloudinary')->exists($oldPath)) {
                $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
                $filename  = $slug . '.' . $extension;
                $newPath   = 'products/' . $filename;

                if ($oldPath !== $newPath) {
                    try {
                        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
                        $disk = Storage::disk('cloudinary');
                        $oldUrl = $disk->url($oldPath);
                        $content = file_get_contents($oldUrl);

                        if ($content !== false) {
                            Storage::disk('cloudinary')->put($newPath, $content, [
                                'display_name' => $filename,
                            ]);
                            Storage::disk('cloudinary')->delete($oldPath);
                        } else {
                            Storage::disk('cloudinary')->move($oldPath, $newPath);
                        }
                    } catch (\Throwable $e) {
                        Storage::disk('cloudinary')->move($oldPath, $newPath);
                    }
                }
                $image_path = $newPath;
            } else {
                // Gambar seed lokal / tidak ada di Cloudinary → biarkan apa adanya
                $image_path = $oldPath;
            }
        }

        $is_active = $request->boolean('is_active');
        $is_trending = $request->boolean('is_trending');
        $is_best_seller = $request->boolean('is_best_seller');
        $is_featured = $request->boolean('is_featured');

        $product->fill([
            'name' => $validatedData['name'],
            'slug' => $slug,
            'description' => $validatedData['description'],
            'price' => $validatedData['price'],
            'stock' => $validatedData['stock'],
            'image_path' => $image_path,
            'is_active' => $is_active,
            'is_trending' => $is_trending,
            'is_best_seller' => $is_best_seller,
            'is_featured' => $is_featured,
        ]);

        // Ambil data pillars
        $oldPillars = $product->pillars()
            ->pluck('pillars.id')
            ->values()
            ->all();
        $newPillars = $validatedData['pillars'];

        // Urutkan
        sort($oldPillars);
        sort($newPillars);

        // Bandingkan
        $isCleanPillars = $oldPillars == $newPillars;

        if ($product->isClean() && $isCleanPillars) {
            return back()->with('info', 'Tidak ada perubahan data.');
        }

        $prod = DB::transaction(function () use ($product, $validatedData) {
            $product->save();
            $product->pillars()->sync($validatedData['pillars']);

            return $product;
        });

        // return $product;
        return redirect()->route('admin.products.index')
            ->with('successProductUpdate', "Produk '{$prod->name}' berhasil diubah.");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Hanya hapus gambar yang berada di Cloudinary,
        // dengan tanda 'products/'
        if ($product->image_path && Str::startsWith($product->image_path, 'products/')) {
            Storage::disk('cloudinary')->delete($product->image_path);
        }

        DB::transaction(function () use ($product) {
            $product->pillars()->detach();
            $product->delete();
        });

        return redirect()->route('admin.products.index')
            ->with('successProductDelete', "Produk '{$product->name}' berhasil dihapus.");
    }
}
