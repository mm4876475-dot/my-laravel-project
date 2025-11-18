<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Mail;

class SubscriberController extends Controller
{
    public function store(Request $request)
    {
        // تحقق من وجود البريد مسبقًا
        if (Subscriber::where('email', $request->email)->exists()) {
            return response()->json([
                'message' => 'هذا البريد موجود بالفعل!'
            ], 422); // كود الخطأ 422 مناسب للـ validation errors
        }

        // تحقق من البيانات
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        // إنشاء المشترك
        $subscriber = Subscriber::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // إرسال الإيميل (أو تسجيله في log)
        Mail::send('emails.welcome_subscriber', ['subscriber' => $subscriber], function ($message) use ($subscriber) {
            $message->to($subscriber->email)
                    ->subject('مرحبًا بك في بيرد للمفروشات 🕊️');
        });

        return response()->json([
            'message' => 'تم الاشتراك بنجاح! تم إرسال رسالة إلى بريدك الإلكتروني.'
        ]);
    }
}
