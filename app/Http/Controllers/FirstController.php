<?php
namespace App\Http\Controllers;
use App\Models\product;
use App\Models\Section;
use App\Models\Review;

use Illuminate\Http\Request;




class FirstController extends Controller
{
     public function mainPage()
    {
        $sections = Section::all();
        $review = Review::all();
        
        return view('welcome', compact('sections', 'review'));
    }




    public function Reviews()
    {
        $reviews = Review::all();
        return view('reviews', ['reviews' => $reviews]);
    }

    public function storeReviews(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|numeric',
            'address' => 'required|string|max:255',
            'email' => 'required|email',
            'massage' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $newreview = new Review();
        $newreview->name = $request->name;
        $newreview->phone = $request->phone;
        $newreview->address = $request->address;
        $newreview->email = $request->email;
        $newreview->massage = $request->massage;

        // ✅ حفظ الصورة لو المستخدم رفعها
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/reviews'), $imageName);
            $newreview->image = $imageName;
        } else {
            $newreview->image = null; // لو مرفعش صورة
        }

        $newreview->save();

        return redirect('/reviews')->with('success', 'تم إرسال رأيك بنجاح!');
    }


 




public function getproduct($secid = null)
{
    $sections = Section::all();

    if ($secid == null) {
        $products = Product::paginate(3);
    } else {
        $products = Product::where('section_id', $secid)->paginate(3);
    }

    return view('products', [
        'sections' => $sections,
        'products' => $products,
    ]);
}



  public function getsection() {

      $sections= section::all();
      $products= product::all();
    return view('section', ['sections'=>$sections , 'products'=>$products]);
}
}


