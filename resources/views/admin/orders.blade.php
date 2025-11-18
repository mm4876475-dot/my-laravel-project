@extends('layouts.admin')

@section('content')
<div class="container mt-5" style="margin-left:240px; width:calc(100% - 240px)">
    <h2>الطلبات</h2>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>الاسم</th>
                <th>الإيميل</th>
                <th>العنوان</th>
                <th>رقم الهاتف</th>
                <th>ملاحظات</th>
                <th>User ID</th>
                <th>تاريخ الإنشاء</th>
                <th>التحكم</th> 
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->name }}</td>
                <td>{{ $order->email }}</td>
                <td>{{ $order->address }}</td>
                <td>{{ $order->phone }}</td>
                <td>{{ $order->note }}</td>
                <td>{{ $order->user_id }}</td>
                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <form action="{{ route('admin.orders.delete', $order->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الطلب؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
