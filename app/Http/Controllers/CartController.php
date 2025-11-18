<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderDetails;

class CartController extends Controller
{
    public function Cart()
    {
         $user_id= Auth::user() -> id;
         $cartProducts = Cart::with('Product')->where('user_id', $user_id)->get();    
         
        return view('products.cart', ['cartproducts' => $cartProducts]);
    }



 // عرض الاوردر بتاع الزبون

    public function CompleteOrder()
    {
         $user_id= Auth::user() -> id;
         $cartProducts = Cart::with('Product')->where('user_id', $user_id)->get();
         
        return view('products.completeorder', ['cartproducts' => $cartProducts]);
    }


    //  الاوردرات السابقه كلها 
    // public function PreviousOrder()
    // {
    //     $result= Order::with('OrderDetails')->get();
         
    //     return view('products.PreviousOrder' , ['Orders' => $result]);
    // }



    //  الاوردرات السابقه لليوزر الحالي  
    public function PreviousOrder()
    {
              
        $user_id= Auth::user() -> id;

        $result= Order::with('OrderDetails')->where('user_id' , $user_id)->get();
         
        return view('products.PreviousOrder' , ['Orders' => $result]);
    }



    
//   حفظ الطلب أو تخزين الطلب

    
public function StoreOrder(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'address' => 'required|string',
        'phone' => 'required|string',
    ]);

    $user_id = Auth::id();

    DB::beginTransaction();

    try {
        $newOrder = new Order();
        $newOrder->name = $request->name;
        $newOrder->email = $request->email;
        $newOrder->address = $request->address;
        $newOrder->phone = $request->phone;
        $newOrder->note = $request->note;
        $newOrder->user_id = $user_id;
        $newOrder->save();

        $cartProducts = Cart::with('Product')->where('user_id', $user_id)->get();

        foreach ($cartProducts as $item) {
            $newOrderDetails = new OrderDetails();
            $newOrderDetails->product_id = $item->product_id;
            $newOrderDetails->price = $item->product->price;
            $newOrderDetails->count = $item->count;
            $newOrderDetails->order_id = $newOrder->id;
            $newOrderDetails->save();
        }

        Cart::where('user_id', $user_id)->delete();

        DB::commit();

        // ✅ نرجع JSON بدلاً من view
        return response()->json([
            'success' => true,
            'message' => 'تم إرسال طلبك بنجاح، وسيتم الرد عليك خلال دقائق.'
        ]);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'حدث خطأ أثناء إنشاء الطلب. حاول مرة أخرى.',
            'error' => $e->getMessage()
        ], 500);
    }
}




//  إضافة إلى السلة وتحديث عدد المنتج
public function AddProductToCart($productid, Request $request) {
    $product = Product::find($productid);

    if (!$product) {
        return response()->json(['status' => 'error', 'message' => 'المنتج غير موجود'], 404);
    }

    // لو مفيش كمية متاحة
    if ($product->count <= 0) {
        return response()->json(['status' => 'error', 'message' => 'المنتج غير متاح حالياً في المخزون']);
    }

    $user_id = Auth::id();

    $cartItem = Cart::where('user_id', $user_id)
                    ->where('product_id', $productid)
                    ->first();

    if ($cartItem) {
        //  لو موجود بالسلة زوّد الكمية، وقلل من المخزون
        if ($product->count > 0) {
            $cartItem->count += 1;
            $cartItem->save();

            $product->count -= 1;
            $product->save();
        } else {
            return response()->json(['status' => 'error', 'message' => 'نفدت الكمية من المنتج']);
        }

        return response()->json(['status' => 'success', 'message' => 'تم زيادة الكمية في السلة']);
    }

    //  لو مش موجود بالسلة
    $newCart = new Cart();
    $newCart->product_id = $productid;
    $newCart->user_id = $user_id;
    $newCart->count = 1;
    $newCart->price = $product->price;
    $newCart->save();

    // قلل الكمية من المخزون
    $product->count -= 1;
    $product->save();

    return response()->json(['status' => 'success', 'message' => 'تمت الإضافة إلى السلة']);
}




//start delete cart

     //  حذف منتج واحد من السلة وزيادة المخزون
public function RemoveOne($id) {
    $cartItem = Cart::find($id);

    if (!$cartItem) {
        return response()->json(['status' => 'error', 'message' => 'العنصر غير موجود']);
    }

    $product = Product::find($cartItem->product_id);

    if ($cartItem->count > 1) {
        $cartItem->count -= 1;
        $cartItem->save();

        // زوّد المخزون بواحد
        $product->count += 1;
        $product->save();
    } else {
        $cartItem->delete();

        // زوّد المخزون بواحد
        $product->count += 1;
        $product->save();
    }

    return response()->json(['status' => 'success', 'message' => 'تم حذف منتج واحد']);
}




    //  حذف كل الكمية من السلة وزيادة المخزون
public function RemoveAll($id) {
    $cartItem = Cart::find($id);

    if (!$cartItem) {
        return response()->json(['status' => 'error', 'message' => 'العنصر غير موجود']);
    }

    $product = Product::find($cartItem->product_id);

    // زوّد المخزون بعدد القطع اللي كانت في السلة
    $product->count += $cartItem->count;
    $product->save();

    $cartItem->delete();

    return response()->json(['status' => 'success', 'message' => 'تم حذف كل الكمية']);
}

//end delete cart



}
