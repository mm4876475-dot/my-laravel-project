@extends('layouts.admin')

@section('content')
<div class="container mt-5" style="margin-left:240px; width:calc(100% - 240px)">
    <h2>قائمة المستخدمين</h2>

    @if(session('success'))
         <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- نموذج إضافة مستخدم --}}
    <form action="{{ url('/admin/users') }}" method="POST" class="mb-3">
        @csrf
        <div class="form-group mb-3">
            <label for="name">الاسم</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="أدخل الاسم" required>
            @error('name')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="email">البريد الإلكتروني</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="أدخل البريد الإلكتروني" required>
            @error('email')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="role">الصلاحية</label>
            <select name="role" id="role" class="form-control" required>
                <option value="user">مستخدم</option>
                <option value="admin">أدمن</option>
            </select>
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

        <button type="submit" class="btn btn-primary">إضافة مستخدم</button>
    </form>

    {{-- جدول المستخدمين --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>الرقم</th>
                <th>الاسم</th>
                <th>البريد الإلكتروني</th>
                <th>الصلاحية</th>
                <th>تاريخ الإضافة</th>
                <th>التحكم</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->role }}</td>
                    <td>{{ $item->created_at->format('Y-m-d') }}</td>
                    <td>
                        {{-- زر حذف المستخدم --}}
                        <form action="{{ url('/admin/users/' . $item->id) }}" method="POST" 
                              onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">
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
