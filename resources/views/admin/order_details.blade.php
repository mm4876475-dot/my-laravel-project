@extends('layouts.admin')

@section('content')
<div class="container mt-5" style="margin-left:240px; width:calc(100% - 240px)">
    <h2>تفاصيل الطلبات</h2>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>الكمية</th>
                <th>السعر</th>
                <th>Product ID</th>
                <th>Order ID</th>
                <th>تاريخ الإنشاء</th>
                <th>التحكم</th> <!-- عمود للحذف -->
            </tr>
        </thead>
        <tbody>
            @foreach($details as $detail)
            <tr>
                <td>{{ $detail->id }}</td>
                <td>{{ $detail->count }}</td>
                <td>{{ $detail->price }}</td>
                <td>{{ $detail->product_id }}</td>
                <td>{{ $detail->order_id }}</td>
                <td>{{ $detail->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <form action="{{ route('admin.order.details.delete', $detail->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا العنصر؟')">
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
