@extends('layouts.admin')

@section('content')
<div class="container mt-5" style="margin-left:240px; width:calc(100% - 240px)">
    <h2>قائمة المشتركين</h2>

    @if(session('success'))
         <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.subscribers.store') }}" method="POST" class="mb-3">
        @csrf
        <div class="form-group mb-3">
            <label for="email">البريد الإلكتروني</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="أدخل البريد الإلكتروني" required>
        </div>

        <div class="form-group mb-3">
            <label for="password">كلمة المرور</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="أدخل كلمة المرور" required>
            
             @error('password')
                  <div class="text-danger mt-1">{{ $message }}</div>
             @enderror
            
            
            
            <div class="form-check mt-2">
                <input type="checkbox" class="form-check-input" id="showPassword"
                    onclick="document.getElementById('password').type = this.checked ? 'text' : 'password'">
                <label class="form-check-label" for="showPassword">إظهار كلمة المرور</label>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">إضافة مشترك</button>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>الرقم</th>
                <th>البريد الإلكتروني</th>
                <th>الباسورد</th>
                <th>تاريخ الإضافة</th>
                <th>التحكم</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subscribers as $subscriber)
                <tr>
                    <td>{{ $subscriber->id }}</td>
                    <td>{{ $subscriber->email }}</td>
                    <td>{{ $subscriber->password }}</td>
                    <td>{{ $subscriber->created_at->format('Y-m-d') }}</td>
                    <td>
                        <form action="{{ route('admin.subscribers.delete', $subscriber->id) }}"
                              method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا المشترك؟');">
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

{{-- ✅ هنا جوه نفس الـ section --}}

@endsection
