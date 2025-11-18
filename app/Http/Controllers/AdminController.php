<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\Subscriber;
use App\Models\Section;

use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\OrderDetails;

class AdminController extends Controller
{
    // عرض المشتركين
    // public function subscribers()
    // {
    //     $subscribers = Subscriber::all();
    //     return view('admin.subscribers', compact('subscribers'));
    // }

    // // إضافة مشترك
    // public function storeSubscriber(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email|unique:subscribers,email',
    //         'password' => 'required|min:6',
    //     ]);

    //     Subscriber::create([
    //         'email' => $request->email,
    //         'password' => Hash::make($request->password),
    //     ]);

    //     return redirect()->back()->with('success', 'تمت الإضافة بنجاح!');
    // }

    // // حذف مشترك
    // public function deleteSubscriber($id)
    // {
    //     $subscriber = Subscriber::findOrFail($id);
    //     $subscriber->delete();

    //     return redirect()->back()->with('success', 'تم حذف المشترك بنجاح!');
    // }




    // عرض المستخدمين 

    public function Users()
        {
            $users = User::all();
            return view('admin.users', compact('users'));
        }

    // إضافة مستخدم
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:users,name',
            'email' => 'required|email|unique:users,email',
            'role' => 'required',
            'password' => 'required|min:6',
        ]);

       User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);


        return redirect()->back()->with('success', 'تمت الإضافة بنجاح!');
    }

    // حذف مشترك
   public function deleteUser($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->back()->with('success', 'تم حذف المستخدم بنجاح!');
}


//  عرض الاوردرات  orders

  public function orders()
    {
        $orders = Order::all(); // جلب كل الطلبات
        return view('admin.orders', compact('orders'));
    }


    // حذف الاوردر  orders

    public function deleteOrder($id)
        {
            $order = Order::findOrFail($id);
            $order->delete();

            return redirect()->route('admin.orders')->with('success', 'تم حذف الطلب بنجاح');
        }


        //order_details
        //  عرض الاوردرات 

  public function orderDetails()
        {
            $details = OrderDetails::all(); // جلب كل التفاصيل
            return view('admin.order_details', compact('details'));
        }
 

    // حذف عنصر من order_details

  public function deleteOrderDetail($id)
        {
            $detail = OrderDetails::findOrFail($id);
            $detail->delete();

            return redirect()->route('admin.order.details')->with('success', 'تم حذف العنصر بنجاح');
        }


//  الاقسام 

    public function sections()
        {
            $sections = Section::all();
            return view('admin.sections', compact('sections'));
        }

    public function deleteSection($id)
        {
            $section = Section::findOrFail($id);
            $section->delete();
            return redirect()->route('admin.sections')->with('success', 'تم حذف القسم بنجاح');
        }

    public function createSection()
        {
            return view('admin.create_section');
        }

    public function storeSection(Request $request)
        {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:40960'
            ]);

            $section = new Section();
            $section->name = $request->name;
            $section->description = $request->description;

            if($request->hasFile('image')){
                $imageName = time().'.'.$request->image->extension();
                $request->image->move(public_path('uploads/sections'), $imageName);
                $section->image = $imageName;
            }

            $section->save();

            return redirect()->route('admin.sections')->with('success', 'تم إضافة القسم بنجاح');
        }




}
