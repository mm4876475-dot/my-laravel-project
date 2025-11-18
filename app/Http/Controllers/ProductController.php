<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Section;
use App\Models\ProductPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // ✅ عرض صفحة إضافة صور لمنتج معين
    public function AddproductImages($productid)
    {
        $product = Product::find($productid);
        $productImages = ProductPhoto::where('product_id', $productid)->get();

        return view('admin.addproductImage', [
            'product' => $product,
            'productImages' => $productImages,
            'productid' => $productid
        ]);
    }

    // ✅ عرض منتج واحد بالتفاصيل والصور
    public function show($id)
    {
        $product = Product::with('images')->findOrFail($id);
        return view('products.show', compact('product'));
    }

    // ✅ حفظ الصور الخاصة بمنتج موجود
    public function StorProductImages(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'photos.*' => 'image|mimes:jpg,jpeg,png,gif|max:40960',
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $image = new ProductPhoto();
                $image->product_id = $request->product_id;

                $filename = Str::uuid()->toString() . '-' . $photo->getClientOriginalName();
                $photo->move('uploads', $filename);

                $image->image = $filename;
                $image->save();
            }
        }

        return redirect('/addproductimages/' . $request->product_id)
               ->with('success', 'تم رفع الصور بنجاح');
    }

    // ✅ عرض وصف المنتج + المنتجات المشابهة
    public function ShowProduct($productid)
    {
        $product = Product::find($productid);

        $relatedProducts = Product::where('section_id', $product->section_id)
            ->where('id', '!=', $productid)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('products.showProduct', [
            'product' => $product,
            'relatedProducts' => $relatedProducts
        ]);
    }

    // ✅ حذف صورة معينة
    public function RemoveProductImage($imageid = null)
    {
        if ($imageid != null) {
            $image = ProductPhoto::find($imageid);

            if ($image) {
                $productid = $image->product_id;
                $image->delete();

                $product = Product::find($productid);
                $productImages = ProductPhoto::where('product_id', $productid)->get();

                return view('admin.addproductImage', [
                    'product' => $product,
                    'productImages' => $productImages
                ]);
            } else {
                return redirect()->back();
            }
        } else {
            abort(403);
        }
    }

    // ✅ جدول المنتجات (مثلاً في لوحة التحكم)
    public function ProductsTable()
    {
        $productstable = Product::all();
        return view('admin.productstable', ['products' => $productstable]);
    }

    // ✅ حذف منتج بالكامل
    public function removeProduct($productid = null)
    {
        if ($productid != null) {
            $currentproduct = Product::find($productid);

            if ($currentproduct) {
                // حذف الصور المرتبطة من مجلد uploads
                foreach ($currentproduct->images as $img) {
                    $path = public_path('uploads/' . $img->image);
                    if (file_exists($path)) unlink($path);
                    $img->delete();
                }

                $currentproduct->delete();
            }

            return redirect('/productstable')->with('success', 'تم حذف المنتج بنجاح');
        } else {
            abort(403);
        }
    }

    // ✅ صفحة تعديل منتج
    public function EditProduct($productid = null)
    {
        if ($productid != null) {
            $currentproduct = Product::findOrFail($productid);
            $allsection = Section::all();

            return view('admin.editproduct', [
                'product' => $currentproduct,
                'allsection' => $allsection
            ]);
        } else {
            return redirect('/productstable');
        }
    }

    // ✅ صفحة إضافة منتج جديد
    public function addproduct()
    {
        $allsection = Section::all();
        return view('admin.addproduct', ['allsection' => $allsection]);
    }

    // ✅ إضافة أو تعديل منتج مع صور
    public function StoreProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'count' => 'required|integer',
            'photos.*' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:40960',
        ]);

        // تعديل منتج
        if ($request->id) {
            $currentproduct = Product::findOrFail($request->id);
            $currentproduct->update([
                'name' => $request->name,
                'price' => $request->price,
                'count' => $request->count,
                'section_id' => $request->section_id,
                'description' => $request->description,
            ]);

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $fileName = Str::uuid()->toString() . '-' . $photo->getClientOriginalName();
                    $photo->move(public_path('uploads'), $fileName);

                    $currentproduct->images()->create(['image' => $fileName]);
                }

                // ✅ تعيين أول صورة رئيسية فقط لو مفيش صورة رئيسية قبل كده
                if (empty($currentproduct->image) && $currentproduct->images()->exists()) {
                    $currentproduct->update([
                        'image' => $currentproduct->images()->first()->image
                    ]);
                }
            }

            return redirect('/productstable')->with('success', 'تم تحديث المنتج بنجاح');
        }

        // إضافة منتج جديد
        else {
            $newProduct = Product::create([
                'name' => $request->name,
                'price' => $request->price,
                'count' => $request->count,
                'section_id' => $request->section_id,
                'description' => $request->description,
            ]);

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $fileName = Str::uuid()->toString() . '-' . $photo->getClientOriginalName();
                    $photo->move(public_path('uploads'), $fileName);

                    $newProduct->images()->create(['image' => $fileName]);
                }

                // ✅ تعيين أول صورة رئيسية
                if ($newProduct->images()->exists() && empty($newProduct->image)) {
                    $newProduct->update([
                        'image' => $newProduct->images()->first()->image
                    ]);
                }
            }

            return redirect('/productstable')->with('success', 'تم إضافة المنتج والصور بنجاح');
        }
    }

    // ✅ البحث عن منتج
    public function search(Request $request)
    {
        $products = Product::where('name', 'like', '%' . $request->searchkey . '%')->paginate(9);
        $sections = Section::all();

        return view('products', compact('products', 'sections'));
    }


    // المنتجات الجديده  

    public function NewProducts()
    {
        // ✅ جلب أحدث المنتجات بترتيب تنازلي حسب تاريخ الإنشاء
        $products = Product::orderBy('created_at', 'desc')->paginate(9);

        // ✅ جلب الأقسام للفلاتر
        $sections = Section::all();

        return view('newproducts', compact('products', 'sections'));
    }


    //   المنتجات الاثر مبيها

    public function TopSelling()
{
    // ✅ ترتيب المنتجات حسب عدد المبيعات (عمود count)
    $products = Product::orderBy('count', 'desc')->paginate(9);

    // ✅ جلب الأقسام للفلاتر
    $sections = Section::all();

    return view('topselling', compact('products', 'sections'));
}




}
